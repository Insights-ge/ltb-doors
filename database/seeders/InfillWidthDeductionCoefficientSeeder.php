<?php

namespace Database\Seeders;

use App\Enums\ComponentType;
use App\Models\Component;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InfillWidthDeductionCoefficientSeeder extends Seeder
{
    private const DEDUCTIONS = [
        'ალდ4722' => 41.5,
        'გალუ4014' => 40,
        'გალუ4108' => 11.5,
        'გალუ4111' => 1.5,
        'გალუ4171' => 1.5,
        'გალუ4181' => 10,
        'გალუ4206' => 46,
        'გალუ4312' => 11.5,
        'გალუ4323' => 30,
        'გალუ4355' => 18.5,
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            foreach (self::DEDUCTIONS as $code => $deduction) {
                Component::query()
                    ->where('type', ComponentType::SideProfile)
                    ->where('code', $code)
                    ->whereNull('infill_width_deduction_coefficient')
                    ->update(['infill_width_deduction_coefficient' => $deduction]);
            }
        });
    }
}
