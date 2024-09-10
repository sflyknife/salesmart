<?php

namespace App\Console\Commands;

use App\Mail\OrderDispatched;
use App\Mail\OrderPlaced;
use App\Models\Dispatch;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Console\Command;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Fixes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fixes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->output->title('Test order placed email');
        $order = Order::find(16);

        Mail::to($order->user->email)
            ->send(new OrderPlaced($order));

        $dispatch = Dispatch::find(1);
        $this->output->text(
            (new OrderDispatched($dispatch->order, $dispatch))->render(),
        );

    }
}
