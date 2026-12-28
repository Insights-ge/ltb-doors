<?php

use App\Models\DoorVariant;
use App\Models\Infill;
use Database\Seeders\DoorCatalogSeeder;
use Database\Seeders\DoorVariantPriceSeeder;
use Database\Seeders\InfillPriceSeeder;
use Database\Seeders\InfillSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('catalog price seeders fill matching codes and preserve configured prices', function () {
    $this->seed([DoorCatalogSeeder::class, InfillSeeder::class]);
    $variant = DoorVariant::query()->where('product_code', 'პნლა275041')->sole();
    $infill = Infill::query()->where('code', 'მინ0601')->sole();

    $this->seed([DoorVariantPriceSeeder::class, InfillPriceSeeder::class]);

    expect(DoorVariant::query()->whereNotNull('base_price')->count())->toBe(446)
        ->and(DoorVariant::query()->whereNull('base_price')->count())->toBe(4)
        ->and((float) $variant->refresh()->base_price)->toEqualWithDelta(431.09563636363634, 0.0000000001)
        ->and(Infill::query()->whereNotNull('price_per_square_meter')->count())->toBe(20)
        ->and(Infill::query()->whereNull('price_per_square_meter')->count())->toBe(0)
        ->and(Infill::query()->where('code', 'პნლა275588')->sole()->price_per_square_meter)->toBe('290.60')
        ->and($infill->refresh()->price_per_square_meter)->toBe('52.50');
    $this->assertDatabaseMissing('infills', ['code' => 'მინ1607']);

    $variant->update(['base_price' => '400.25']);
    $infill->update(['price_per_square_meter' => '55.25']);

    $this->seed([DoorVariantPriceSeeder::class, InfillPriceSeeder::class]);

    expect($variant->refresh()->base_price)->toBe('400.25000000000000')
        ->and($infill->refresh()->price_per_square_meter)->toBe('55.25');
});
