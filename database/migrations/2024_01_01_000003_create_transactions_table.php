<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('coin_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['buy', 'sell']);
            $table->decimal('quantity', 20, 8);
            $table->decimal('price_per_unit', 20, 8);
            $table->decimal('total', 20, 8);
            $table->date('transacted_at');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'coin_id']);
            $table->index('transacted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
