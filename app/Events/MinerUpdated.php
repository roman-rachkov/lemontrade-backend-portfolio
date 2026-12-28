<?php

namespace App\Events;

use App\Http\Resources\MinerResource;
use App\Http\Resources\UserResource;
use App\Models\Miner;
use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MinerUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public UserResource $user;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Miner $miner)
    {
        $this->user = new UserResource($miner->user);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('miner.'.$this->user->miner->id);
    }
}
