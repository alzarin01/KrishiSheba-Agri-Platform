<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Notifications\PlatformNotification;
use App\Services\Notifier;
use App\Models\AdviceRequest;
use App\Models\Article;
use App\Models\Message;
use App\Models\User;

class ExpertDashboardController extends Controller
{
    public function index()
    {
        $expert = auth()->user();

        $pendingQueriesCount = AdviceRequest::where(function($q) use ($expert) {
            $q->where('expert_id', $expert->id)->orWhereNull('expert_id');
        })->where('status', 'pending')->count();

        $answeredQueriesCount = AdviceRequest::where('expert_id', $expert->id)
            ->where('status', 'answered')->count();

        $myArticlesCount = Article::where('author_id', $expert->id)->count();

        $unreadMessagesCount = Message::where('receiver_id', $expert->id)
            ->where('is_read', false)
            ->count();

        $recentChatMessages = Message::where('receiver_id', $expert->id)
            ->with('sender')
            ->latest('created_at')
            ->latest('id')
            ->get()
            ->unique('sender_id')
            ->take(5)
            ->values();

        $recentQueries = AdviceRequest::where(function($q) use ($expert) {
            $q->where('expert_id', $expert->id)->orWhereNull('expert_id');
        })->with('farmer')->latest()->take(5)->get();

        return view('expert.dashboard', compact(
            'expert', 'pendingQueriesCount', 'answeredQueriesCount', 'myArticlesCount', 'unreadMessagesCount', 'recentChatMessages', 'recentQueries'
        ));
    }

    public function queries()
    {
        $expert = auth()->user();
        $queries = AdviceRequest::where(function($q) use ($expert) {
            $q->where('expert_id', $expert->id)->orWhereNull('expert_id');
        })->with('farmer')->latest()->paginate(10);

        return view('expert.queries.index', compact('queries'));
    }

    /**
     * Questions sent to this expert, plus open ones addressed to nobody.
     */
    private function myQuery($id): AdviceRequest
    {
        return AdviceRequest::with('farmer')
            ->where(fn ($q) => $q->where('expert_id', auth()->id())->orWhereNull('expert_id'))
            ->findOrFail($id);
    }

    public function showQuery($id)
    {
        $query = $this->myQuery($id);
        return view('expert.queries.show', compact('query'));
    }

    public function replyQuery(Request $request, $id)
    {
        $request->validate([
            'expert_reply' => 'required|string|min:10',
        ]);

        $query = $this->myQuery($id);
        $query->expert_id = auth()->id();
        $query->expert_reply = $request->expert_reply;
        $query->status = 'answered';
        $query->replied_at = now();
        $query->save();

        Notifier::send($query->farmer, new PlatformNotification(
            'বিশেষজ্ঞ উত্তর দিয়েছেন', 'An expert has replied',
            "আপনার প্রশ্ন '{$query->title}' এর উত্তর এসেছে।",
            "Your question '{$query->title}' has been answered.",
            route('farmer.advice', [], false), 'fa-user-doctor', true,
        ));

        $msg = app()->getLocale() === 'bn' 
            ? 'পরামর্শ ও প্রেসক্রিপশন সফলভাবে কৃষকের নিকট পাঠানো হয়েছে!' 
            : 'Advice reply has been sent successfully to the farmer!';

        return redirect()->route('expert.queries')->with('success', $msg);
    }

    public function chat(Request $request)
    {
        $expert = auth()->user();

        // Farmers with an active consultation pass OR prior message history with this expert
        $messagedFarmerIds = Message::where('sender_id', $expert->id)
            ->pluck('receiver_id')
            ->merge(Message::where('receiver_id', $expert->id)->pluck('sender_id'))
            ->unique()
            ->values();

        $farmers = User::where('role', 'farmer')
            ->where(function ($q) use ($messagedFarmerIds) {
                $q->where('session_expires_at', '>', now())
                  ->orWhereIn('id', $messagedFarmerIds);
            })
            ->get()
            ->map(function (User $farmer) use ($expert) {
                $lastMsg = Message::where(function ($q) use ($expert, $farmer) {
                    $q->where('sender_id', $expert->id)->where('receiver_id', $farmer->id);
                })->orWhere(function ($q) use ($expert, $farmer) {
                    $q->where('sender_id', $farmer->id)->where('receiver_id', $expert->id);
                })->latest('created_at')->latest('id')->first();

                $farmer->unread_count = Message::where('sender_id', $farmer->id)
                    ->where('receiver_id', $expert->id)
                    ->where('is_read', false)
                    ->count();
                $farmer->last_message_preview = $lastMsg ? $lastMsg->message : null;
                $farmer->last_message_at = $lastMsg ? $lastMsg->created_at : null;

                return $farmer;
            })
            ->sortByDesc(function (User $farmer) {
                return [$farmer->unread_count > 0 ? 1 : 0, optional($farmer->last_message_at)->timestamp ?? 0, $farmer->hasActiveConsultation() ? 1 : 0];
            })
            ->values();

        $selectedFarmerId = $request->get('farmer_id', optional($farmers->first())->id);
        $selectedFarmer = $selectedFarmerId
            ? User::where('role', 'farmer')->find($selectedFarmerId)
            : null;

        return view('expert.chat', compact('expert', 'farmers', 'selectedFarmer'));
    }

    public function articles()
    {
        $articles = Article::where('author_id', auth()->id())->latest()->paginate(10);
        return view('expert.articles.index', compact('articles'));
    }

    public function createArticle()
    {
        return view('expert.articles.create');
    }

    public function storeArticle(Request $request)
    {
        $validated = $request->validate([
            'title_en' => 'required|string|max:255',
            'title_bn' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'summary' => 'required|string|max:500',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'guide_file' => 'nullable|file|mimes:pdf,doc,docx,txt|max:10240',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('articles', 'public');
        }

        $guidePath = null;
        if ($request->hasFile('guide_file')) {
            $guidePath = $request->file('guide_file')->store('guides', 'public');
        }

        Article::create([
            'author_id' => auth()->id(),
            'title_en' => $validated['title_en'],
            'title_bn' => $validated['title_bn'],
            'category' => $validated['category'],
            'summary' => $validated['summary'],
            'content' => $validated['content'],
            'image' => $imagePath,
            'guide_file' => $guidePath,
            'is_published' => true,
        ]);

        $msg = app()->getLocale() === 'bn' ? 'কৃষি পরামর্শ নিবন্ধ সফলভাবে প্রকাশিত হয়েছে!' : 'Article published successfully!';
        return redirect()->route('expert.articles')->with('success', $msg);
    }
}
