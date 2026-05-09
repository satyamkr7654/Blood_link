<?php

namespace App\Events;

use App\Models\BloodRequest;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
// FIX: ShouldBroadcast → ShouldBroadcastNow
// ShouldBroadcast: event queue mein dalta hai → queue worker chahiye
// ShouldBroadcastNow sends directly to Pusher - no queue required
// In development, queue workers may not always run, causing missed notifications
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BloodRequestCreated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public BloodRequest $bloodRequest;

    public function __construct(BloodRequest $bloodRequest)
    {
        $this->bloodRequest = $bloodRequest;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('blood-requests'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'new.request';
    }

    public function broadcastWith(): array
    {
        return [
            'id'             => $this->bloodRequest->id,
            'required_group' => $this->bloodRequest->required_group,
            'urgency_level'  => $this->bloodRequest->urgency_level,
            'user_name'      => $this->bloodRequest->user?->name ?? 'Unknown',
            'notes'          => $this->bloodRequest->notes,
            'created_at'     => $this->bloodRequest->created_at->format('h:i A'),
        ];
    }
}