<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChatMessagesRead implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        private int $farmerId,
        private int $expertId,
        public int $readerId,
        public array $messageIds
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("chat.{$this->farmerId}.{$this->expertId}"),
        ];
    }

    public function broadcastAs(): string
    {
        return 'ChatMessagesRead';
    }

    public function broadcastWith(): array
    {
        return [
            'reader_id' => $this->readerId,
            'message_ids' => $this->messageIds,
        ];
    }
}
