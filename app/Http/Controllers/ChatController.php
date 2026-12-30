<?php

namespace App\Http\Controllers;

use App\Events\ChatMessageSent;
use App\Events\ChatMessagesRead;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    /**
     * Authorize and resolve [farmerId, expertId, partner] for a farmer-expert chat.
     */
    private function authorizeConversation(User $me, int $partnerId, bool $requireActiveForSend = false): array
    {
        $partner = User::find($partnerId);

        if (!$partner || $partner->id === $me->id) {
            abort(404, 'Conversation partner not found.');
        }

        if ($me->isFarmer()) {
            if (!$me->hasActiveConsultation()) {
                abort(403, app()->getLocale() === 'bn'
                    ? 'বিশেষজ্ঞদের সাথে চ্যাট করতে সক্রিয় ৭ দিনের পরামর্শ পাস প্রয়োজন।'
                    : 'An active 7-day consultation pass is required to chat with experts.');
            }
            if (!$partner->isExpert() || !$partner->is_verified) {
                abort(403, 'Farmers can only chat with verified agricultural experts.');
            }
            return [(int) $me->id, (int) $partner->id, $partner];
        }

        if ($me->isExpert()) {
            abort_unless($me->is_verified, 403, 'Your expert account is waiting for admin verification.');

            if (!$partner->isFarmer()) {
                abort(403, 'Experts can only chat with farmers.');
            }

            if ($requireActiveForSend) {
                $hasPriorMessages = Message::where(function ($q) use ($me, $partner) {
                    $q->where('sender_id', $me->id)->where('receiver_id', $partner->id);
                })->orWhere(function ($q) use ($me, $partner) {
                    $q->where('sender_id', $partner->id)->where('receiver_id', $me->id);
                })->exists();

                if (!$partner->hasActiveConsultation() && !$hasPriorMessages) {
                    abort(403, 'This farmer does not have an active consultation session.');
                }
            }

            return [(int) $partner->id, (int) $me->id, $partner];
        }

        abort(403, 'Only farmers and agricultural experts can access consultation chat.');
    }

    private function formatMessage(Message $m, int $myId): array
    {
        $attachmentUrl = null;
        if ($m->attachment && Storage::disk('public')->exists($m->attachment)) {
            $attachmentUrl = asset('storage/' . $m->attachment);
        }

        return [
            'id' => $m->id,
            'sender_id' => (int) $m->sender_id,
            'receiver_id' => (int) $m->receiver_id,
            'is_mine' => (int) $m->sender_id === $myId,
            'message' => $m->message,
            'attachment' => $attachmentUrl,
            'is_read' => (bool) $m->is_read,
            'time' => $m->created_at->format('h:i A'),
            'date' => $m->created_at->format('d M'),
        ];
    }

    public function getMessages(Request $request)
    {
        $request->validate([
            'partner_id' => 'required|exists:users,id',
        ]);

        $me = auth()->user();
        $myId = (int) $me->id;
        $partnerId = (int) $request->partner_id;

        [$farmerId, $expertId] = $this->authorizeConversation($me, $partnerId, false);

        $messages = Message::where(function ($q) use ($myId, $partnerId) {
            $q->where('sender_id', $myId)->where('receiver_id', $partnerId);
        })->orWhere(function ($q) use ($myId, $partnerId) {
            $q->where('sender_id', $partnerId)->where('receiver_id', $myId);
        })->orderBy('created_at', 'asc')->orderBy('id', 'asc')->get();

        // Mark incoming unread messages as read and notify sender over WebSockets
        $unreadIds = Message::where('sender_id', $partnerId)
            ->where('receiver_id', $myId)
            ->where('is_read', false)
            ->pluck('id')
            ->all();

        if (!empty($unreadIds)) {
            Message::whereIn('id', $unreadIds)->update(['is_read' => true]);

            foreach ($messages as $m) {
                if (in_array($m->id, $unreadIds, true)) {
                    $m->is_read = true;
                }
            }

            try {
                broadcast(new ChatMessagesRead($farmerId, $expertId, $myId, $unreadIds));
            } catch (\Throwable $e) {
                Log::warning('Reverb read receipt broadcast skipped: ' . $e->getMessage());
            }
        }

        return response()->json([
            'status' => 'success',
            'channel' => "chat.{$farmerId}.{$expertId}",
            'messages' => $messages->map(fn ($m) => $this->formatMessage($m, $myId))->values(),
        ]);
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'partner_id' => 'required|exists:users,id',
            'message' => 'nullable|string|max:2000|required_without:attachment',
            'attachment' => 'nullable|file|mimes:jpeg,png,jpg,webp,pdf|max:4096',
        ]);

        $me = auth()->user();
        $myId = (int) $me->id;
        $partnerId = (int) $request->partner_id;

        [$farmerId, $expertId] = $this->authorizeConversation($me, $partnerId, true);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            Storage::disk('public')->makeDirectory('chat_attachments');
            $attachmentPath = $request->file('attachment')->store('chat_attachments', 'public');
        }

        $msg = Message::create([
            'sender_id' => $myId,
            'receiver_id' => $partnerId,
            'message' => trim((string) ($request->message ?? '')),
            'attachment' => $attachmentPath,
            'is_read' => false,
        ]);

        try {
            broadcast(new ChatMessageSent($msg, $farmerId, $expertId));
        } catch (\Throwable $e) {
            Log::warning('Reverb message broadcast skipped: ' . $e->getMessage());
        }

        return response()->json([
            'status' => 'success',
            'message' => $this->formatMessage($msg, $myId),
        ]);
    }

    public function markRead(Request $request)
    {
        $request->validate([
            'partner_id' => 'required|exists:users,id',
        ]);

        $me = auth()->user();
        $myId = (int) $me->id;
        $partnerId = (int) $request->partner_id;

        [$farmerId, $expertId] = $this->authorizeConversation($me, $partnerId, false);

        $unreadIds = Message::where('sender_id', $partnerId)
            ->where('receiver_id', $myId)
            ->where('is_read', false)
            ->pluck('id')
            ->all();

        if (!empty($unreadIds)) {
            Message::whereIn('id', $unreadIds)->update(['is_read' => true]);

            try {
                broadcast(new ChatMessagesRead($farmerId, $expertId, $myId, $unreadIds));
            } catch (\Throwable $e) {
                Log::warning('Reverb read receipt broadcast skipped: ' . $e->getMessage());
            }
        }

        return response()->json([
            'status' => 'success',
            'marked_ids' => $unreadIds,
        ]);
    }

    public function unreadSummary()
    {
        $me = auth()->user();

        if (!$me->isFarmer() && !$me->isExpert()) {
            abort(403);
        }

        if ($me->isFarmer() && !$me->hasActiveConsultation()) {
            return response()->json(['status' => 'error', 'unread_by_sender' => []], 403);
        }

        $unreadBySender = Message::where('receiver_id', $me->id)
            ->where('is_read', false)
            ->selectRaw('sender_id, COUNT(*) as total')
            ->groupBy('sender_id')
            ->pluck('total', 'sender_id');

        return response()->json([
            'status' => 'success',
            'total_unread' => (int) $unreadBySender->sum(),
            'unread_by_sender' => $unreadBySender,
        ]);
    }
}
