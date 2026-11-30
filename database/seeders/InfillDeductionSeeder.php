<?php

namespace Database\Seeders;

use App\Enums\ComponentType;
use App\Models\Component;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InfillDeductionSeeder extends Seeder
{
    // Partial seed. Both colours of გალუ4108 and გალუ4014 await supplier confirmation.
    private const DEDUCTIONS = [
        'ალდ4722' => [52, 85],
        'გალუ4111' => [5, 5],
        'გალუ4171' => [5, 5],
        'გალუ4181' => [59, 22],
        'გალუ4206' => [94, 94],
        'გალუ4312' => [63, 25],
        'გალუ4323' => [63, 62],
        'გალუ4355' => [63, 39],
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            foreach (self::DEDUCTIONS as $code => [$height, $width]) {
                $profiles = Component::query()->where('type', ComponentType::SideProfile)->where('code', $code);

                (clone $profiles)->whereNull('infill_height_deduction')->update(['infill_height_deduction' => $height]);
                $profiles->whereNull('infill_width_deduction')->update(['infill_width_deduction' => $width]);
            }
        });
    }
}
