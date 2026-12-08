<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChatMessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public array $payload;
    private int $farmerId;
    private int $expertId;
    private int $receiverId;

    public function __construct(Message $message, int $farmerId, int $expertId)
    {
        $this->farmerId = $farmerId;
        $this->expertId = $expertId;
        $this->receiverId = (int) $message->receiver_id;

        $this->payload = [
            'id' => $message->id,
            'sender_id' => (int) $message->sender_id,
            'receiver_id' => (int) $message->receiver_id,
            'message' => $message->message,
            'attachment' => $message->attachment ? asset('storage/' . $message->attachment) : null,
            'is_read' => (bool) $message->is_read,
            'time' => $message->created_at->format('h:i A'),
            'date' => $message->created_at->format('d M'),
        ];
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("chat.{$this->farmerId}.{$this->expertId}"),
            new PrivateChannel("chat.user.{$this->receiverId}"),
        ];
    }

    public function broadcastAs(): string
    {
        return 'ChatMessageSent';
    }

    public function broadcastWith(): array
    {
        return ['message' => $this->payload];
    }
}
