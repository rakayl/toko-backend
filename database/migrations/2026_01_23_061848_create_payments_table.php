<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignId('store_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->integer('total_amount');
            $table->enum('method', [
                'cash',
                'transfer',
                'qris',
                'ewallet'
            ]);
            $table->integer('paid_amount');
            $table->integer('change_amount')->default(0);
            $table->string('reference')->nullable();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
