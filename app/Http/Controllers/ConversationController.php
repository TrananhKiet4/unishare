<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Listing;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConversationController extends Controller
{
    public function index(Request $request)
    {
        $conversations = $this->threads($request->user()->id);

        return view('messages.index', compact('conversations'));
    }

    public function notifications(Request $request)
    {
        $id = $request->user()->id;
        $notifications = Message::with(['sender', 'conversation'])
            ->where('sender_id', '!=', $id)
            ->whereHas('conversation', fn ($query) => $query->forParticipant($id))
            ->latest('id')->paginate(20);

        return view('messages.notifications', compact('notifications'));
    }

    public function start(Request $request, Listing $listing)
    {
        $user = $request->user();
        abort_if($listing->user_id === $user->id, 403);
        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);

        $conversation = DB::transaction(function () use ($listing, $user, $data) {
            $current = Listing::lockForUpdate()->findOrFail($listing->id);
            abort_if($current->closed_at !== null, 409, 'Tin đã đóng.');
            $conversation = Conversation::firstOrCreate(
                ['listing_id' => $listing->id, 'buyer_id' => $user->id],
                ['last_message_at' => now()],
            );
            $this->addMessage($conversation, $user->id, $data['body']);

            return $conversation;
        });

        return redirect()->route('messages.show', $conversation);
    }

    public function show(Request $request, Conversation $conversation)
    {
        abort_unless($conversation->includes($request->user()), 404);
        $conversation->load(['listing.user', 'buyer']);
        $messages = $conversation->messages()->latest('id')->paginate(30);
        $conversation->messages()->whereIn('id', $messages->pluck('id'))
            ->where('sender_id', '!=', $request->user()->id)
            ->whereNull('read_at')->update(['read_at' => now()]);
        $conversations = $this->threads($request->user()->id);

        return view('messages.show', compact('conversation', 'messages', 'conversations'));
    }

    public function reply(Request $request, Conversation $conversation)
    {
        abort_unless($conversation->includes($request->user()), 404);
        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);

        DB::transaction(fn () => $this->addMessage($conversation, $request->user()->id, $data['body']));

        return redirect()->route('messages.show', $conversation);
    }

    private function addMessage(Conversation $conversation, int $senderId, string $body): void
    {
        $conversation->messages()->create(['sender_id' => $senderId, 'body' => $body]);
        $conversation->update(['last_message_at' => now()]);
    }

    private function threads(int $userId)
    {
        return Conversation::with(['listing.user', 'buyer', 'latestMessage'])
            ->forParticipant($userId)->latest('last_message_at')->orderByDesc('id')->paginate(15, pageName: 'hop_thu');
    }
}
