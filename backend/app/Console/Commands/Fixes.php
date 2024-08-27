<?php

namespace App\Console\Commands;

use App\Models\OrderItem;
use Illuminate\Console\Command;
use Illuminate\Database\Schema\Blueprint;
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
        $this->output->title('Fix snapshot');
        $orderItems = OrderItem::all();

        foreach ($orderItems as $orderItem) {
            $product = $orderItem->product;
            $orderItem->snapshot = json_encode([
                'product' => $product->getSnapshot(),
            ]);
            $orderItem->save();
        }
    }
}
