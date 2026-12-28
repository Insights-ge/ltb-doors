<?php

namespace Database\Seeders;

use App\Models\DoorVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class DoorVariantPriceSeeder extends Seeder
{
    public function run(): void
    {
        $prices = File::json(database_path('seeders/data/door-variant-prices.json'), JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($prices): void {
            foreach ($prices as $code => $price) {
                DoorVariant::query()->where('product_code', $code)->whereNull('base_price')
                    ->update(['base_price' => $price]);
            }
        });
    }
}
