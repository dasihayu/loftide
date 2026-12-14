<?php

namespace App\Events;

use App\Models\SupportTicket;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SupportTicketUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public SupportTicket $ticket,
        public string $reason = 'updated',
    ) {}

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        $channels = [
            new Channel('support.ticket.'.$this->ticket->public_token),
        ];

        if ($this->ticket->assigned_to !== null) {
            $channels[] = new PrivateChannel('support.agent.'.$this->ticket->assigned_to);

            if ($this->reason === 'claimed') {
                $channels[] = new PrivateChannel('support.agents');
            }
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
        return 'ticket.updated';
    }

    /**
     * Payload broadcast to connected clients.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'reason' => $this->reason,
            'ticket' => $this->ticket->toRealtimePayload(),
        ];
    }
}
