<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('components', function (Blueprint $table): void {
            $table->dropColumn('infill_width_deduction');
        });
    }

    public function down(): void
    {
        Schema::table('components', function (Blueprint $table): void {
            $table->unsignedSmallInteger('infill_width_deduction')->nullable();
        });
    }
};
