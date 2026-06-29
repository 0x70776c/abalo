<?php
namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TestMessage implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $msg;
    public $id;

    public function __construct($msg, $id = null)
    {
        $this->msg = $msg;
        $this->id = $id;
    }

    public function broadcastOn()
    {
        return [new Channel('abalo-channel')];
    }
}
