<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('holdings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('coin_id')->constrained()->cascadeOnDelete();
            $table->decimal('quantity', 20, 8)->default(0);
            $table->decimal('avg_buy_price', 20, 8)->default(0);
            $table->decimal('total_invested', 20, 8)->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'coin_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('holdings');
    }
};
