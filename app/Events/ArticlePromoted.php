<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ArticlePromoted implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $articleId;
    public $articleName;
    public $sellerName;

    public function __construct($articleId, $articleName, $sellerName)
    {
        $this->articleId = $articleId;
        $this->articleName = $articleName;
        $this->sellerName = $sellerName;
    }

    public function broadcastOn()
    {
        return [new Channel('offers')];
    }
}
