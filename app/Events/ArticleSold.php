<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ArticleSold implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $articleName;
    private $sellerName;

    public function __construct($articleName, $sellerName)
    {
        $this->articleName = $articleName;
        $this->sellerName = $sellerName;
    }

    public function broadcastOn()
    {
        return [new Channel('seller.' . $this->sellerName)];
    }
}
