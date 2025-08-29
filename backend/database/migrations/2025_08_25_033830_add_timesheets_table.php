<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('business_name')->unique();
            $table->string('email');
            $table->string('phone')->nullable();

            $table->string('contact_name');
            $table->foreignId('billing_address_id')->nullable()->constrained('addresses');
            $table->foreignId('mailing_address_id')->nullable()->constrained('addresses');

            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('tax_codes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('code');
            $table->string('description')->nullable();
            $table->integer('percentage');

            $table->softDeletes();
            $table->timestamps();
        });

        DB::table('tax_codes')->insert([
            ['code' => 'GST', 'title' => 'GST', 'description' => 'Goods and Services Tax', 'percentage' => 15],
        ]);

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->integer('rate');
            $table->boolean('tax_inclusive')->default(false);
            $table->foreignId('tax_code_id')->nullable()->constrained('tax_codes');
            $table->enum('unit', ['hour', 'each']);

            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('timesheets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('client_id')->constrained();
            $table->foreignId('service_id')->constrained();

            $table->dateTimeTz('entered_at');
            $table->dateTimeTz('started_at');
            $table->dateTimeTz('finished_at')->nullable();

            $table->integer('unbillable_minutes')->default(0);

            $table->dateTimeTz('invoiced_at')->nullable();
            $table->dateTimeTz('paid_at')->nullable();

            $table->string('notes')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('write_offs', function (Blueprint $table) {
            $table->id();
            $table->morphs('writable');

            $table->integer('amount');
            $table->string('reason')->nullable();

            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->foreignId('rejected_by')->nullable()->constrained('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('write_offs');
        Schema::dropIfExists('timesheets');
        Schema::dropIfExists('services');
        Schema::dropIfExists('tax_codes');
        Schema::dropIfExists('clients');
    }
};
