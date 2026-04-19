<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coins', function (Blueprint $table) {
            $table->string('coingecko_id')->nullable()->after('symbol');
            $table->decimal('price_change_24h', 10, 4)->default(0)->after('current_price');
            $table->decimal('market_cap', 24, 2)->default(0)->after('price_change_24h');
            $table->decimal('volume_24h', 24, 2)->default(0)->after('market_cap');
            $table->json('sparkline_7d')->nullable()->after('volume_24h');
            $table->timestamp('price_updated_at')->nullable()->after('sparkline_7d');
        });
    }

    public function down(): void
    {
        Schema::table('coins', function (Blueprint $table) {
            $table->dropColumn([
                'coingecko_id', 'price_change_24h', 'market_cap',
                'volume_24h', 'sparkline_7d', 'price_updated_at',
            ]);
        });
    }
};
