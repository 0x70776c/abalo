<?php
namespace App\Events;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MaintenanceEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;
    public $message;
    public function __construct()
    {
        $this->message = "Maintenance starting soon!";
    }
    public function broadcastOn()
    {
        return [new Channel('maintenance')];
    }
    public function broadcastAs()
    {
        return 'MaintenanceEvent';
    }
}
