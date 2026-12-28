<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('door_variants', function (Blueprint $table): void {
            $table->decimal('base_price', 20, 14)->nullable();
        });

        Schema::table('infills', function (Blueprint $table): void {
            $table->decimal('price_per_square_meter', 12, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('infills', function (Blueprint $table): void {
            $table->dropColumn('price_per_square_meter');
        });

        Schema::table('door_variants', function (Blueprint $table): void {
            $table->dropColumn('base_price');
        });
    }
};
