<?php

namespace App\Events;

use App\Models\SupportMessage;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SupportMessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public SupportMessage $message) {}

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        $ticket = $this->message->ticket;

        $channels = [
            new Channel('support.ticket.'.$ticket->public_token),
        ];

        if ($ticket->assigned_to !== null) {
            $channels[] = new PrivateChannel('support.agent.'.$ticket->assigned_to);
        } else {
            $channels[] = new PrivateChannel('support.agents');
        }

        return $channels;
    }

    /**
     * Custom broadcast event name.
     */
    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    /**
     * Payload broadcast to connected clients.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        $ticket = $this->message->ticket;

        return [
            'message' => $this->message->toChatPayload(),
            'ticket' => $ticket->toRealtimePayload(),
        ];
    }
}
