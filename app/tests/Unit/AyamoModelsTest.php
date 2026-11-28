<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

it('seeds default products idempotently', function () {
    Product::seedDefaults();
    $firstCount = Product::query()->count();

    Product::seedDefaults();

    expect($firstCount)->toBe(count(Product::DEFAULT_PRODUCTS))
        ->and(Product::query()->count())->toBe(count(Product::DEFAULT_PRODUCTS))
        ->and(Product::query()->find('dada-ayam')?->price)->toBe(7000);
});

it('generates AYM order codes and parses item summaries', function () {
    $code = Order::generateCode();
    $order = new Order([
        'id' => $code,
        'customer_name' => 'Rafi',
        'phone' => '081234567890',
        'items' => json_encode([
            ['product_id' => 'dada-ayam', 'name' => 'Dada Ayam', 'quantity' => 2, 'price' => 7000],
            ['product_id' => 'ceker-ayam', 'name' => 'Ceker Ayam', 'quantity' => 4, 'price' => 500],
        ]),
        'total' => 16000,
    ]);

    expect($code)->toMatch('/^AYM-\d{6}-[2-9A-HJ-NP-Z]{4,8}$/')
        ->and($order->code)->toBe($code)
        ->and($order->parsed_items)->toHaveCount(2)
        ->and($order->items_summary)->toBe('2x Dada Ayam, 4x Ceker Ayam');
});

it('seeds default settings and merges database overrides in getMap', function () {
    Settings::seedDefaults();
    Settings::query()->updateOrCreate(['key' => 'store_name'], ['value' => 'AYAMO LANGSA']);

    $map = Settings::getMap();

    expect(Settings::query()->count())->toBe(count(Settings::DEFAULT_SETTINGS))
        ->and($map['store_name'])->toBe('AYAMO LANGSA')
        ->and($map['store_time'])->not->toBeEmpty();
});

it('seeds all UMKM test data via UmkmTestingSeeder without touching products', function () {
    $this->seed(\Database\Seeders\UmkmTestingSeeder::class);

    expect(Product::query()->count())->toBe(0)
        ->and(\App\Models\Order::query()->count())->toBe(15)
        ->and(\App\Models\Transaction::query()->count())->toBe(19)
        ->and(Settings::query()->where('key', 'promo_text')->exists())->toBeTrue();
});

