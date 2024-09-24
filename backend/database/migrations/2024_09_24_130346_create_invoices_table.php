<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class () extends Migration {
    private array $actions = ['viewAny', 'view', 'create', 'update', 'delete'];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique();
            $table->foreignId('customer_id')->constrained('users');
            $table->integer('amount');
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('transaction_id')->nullable()->constrained('transactions');
            $table->morphs('invoiceable');

            $table->softDeletes();
            $table->timestamps();
        });

        foreach ($this->actions as $action) {
            DB::table('permissions')->insert([
                'title'      => Str::title(str_replace('_', ' ', Str::snake("$action invoice"))),
                'key'        => "invoice.$action",
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('permissions')->insert([
                'title'      => Str::title(str_replace('_', ' ', Str::snake("$action transaction"))),
                'key'        => "transaction.$action",
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
        DB::table('permissions')->whereIn('key', [
            'invoice.viewAny',
            'invoice.view',
            'invoice.create',
            'invoice.update',
            'invoice.delete',
            'transaction.viewAny',
            'transaction.view',
            'transaction.create',
            'transaction.update',
            'transaction.delete',
        ])->delete();
    }
};
