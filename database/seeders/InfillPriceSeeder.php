<?php

namespace Database\Seeders;

use App\Models\Infill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class InfillPriceSeeder extends Seeder
{
    public function run(): void
    {
        $prices = File::json(database_path('seeders/data/infill-prices.json'), JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($prices): void {
            foreach ($prices as $code => $price) {
                Infill::query()->where('code', $code)->whereNull('price_per_square_meter')
                    ->update(['price_per_square_meter' => $price]);
            }
        });
    }
}
