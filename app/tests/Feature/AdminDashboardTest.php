<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\Transaction;

it('redirects guests to the admin login page', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
});

it('renders the operational overview and modular admin tabs', function () {
    Product::seedDefaults();
    Product::query()->whereKey('dada-ayam')->update(['stock' => 3]);

    Order::query()->create([
        'id' => 'AYM-8080',
        'customer_name' => 'Pelanggan Admin',
        'phone' => '081234567890',
        'items' => json_encode([[
            'product_id' => 'dada-ayam',
            'name' => 'Dada Ayam',
            'quantity' => 1,
            'price' => 7000,
        ]]),
        'total' => 7000,
        'payment_method' => 'cod',
        'status' => 'pending',
        'stock_reserved' => true,
    ]);

    Transaction::query()->create([
        'id' => 'TRX-8080',
        'source' => 'online',
        'customer_name' => 'Pelanggan Admin',
        'items' => json_encode([[
            'product_id' => 'dada-ayam',
            'name' => 'Dada Ayam',
            'quantity' => 1,
            'price' => 7000,
        ]]),
        'total' => 7000,
    ]);

    $session = ['admin' => 'admin'];

    $this->withSession($session)
        ->get('/admin?tab=overview')
        ->assertOk()
        ->assertSee('Ringkasan toko')
        ->assertSee('Penjualan hari ini')
        ->assertSee('Rp7.000');

    $this->withSession($session)
        ->get('/admin?tab=orders')
        ->assertOk()
        ->assertSee('Pesanan masuk')
        ->assertSee('Pelanggan Admin')
        ->assertSee('Stok direservasi');

    $this->withSession($session)
        ->get('/admin?tab=products')
        ->assertOk()
        ->assertSee('Katalog produk')
        ->assertSee('Tambah produk')
        ->assertSee('Dada Ayam');
});

it('authenticates valid admin credentials, rejects invalid attempts, and sets security headers', function () {
    config([
        'services.ayamo.admin_username' => 'admin',
        'services.ayamo.admin_password_hash' => bcrypt('secret-ayamo'),
    ]);

    $this->from('/admin/login')
        ->post('/admin/login', ['username' => 'admin', 'password' => 'salah'])
        ->assertRedirect('/admin/login')
        ->assertSessionHasErrors('login');

    $loginResponse = $this->post('/admin/login', [
        'username' => 'admin',
        'password' => 'secret-ayamo',
    ]);

    $loginResponse->assertRedirect('/admin')
        ->assertSessionHas('admin', 'admin');

    $dashboardResponse = $this->withSession(['admin' => 'admin'])->get('/admin');
    $dashboardResponse->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN');

    expect((string) $dashboardResponse->headers->get('Cache-Control'))
        ->toContain('no-store');
});

it('transitions order stages, records an idempotent transaction, and restores stock on cancellation', function () {
    Product::seedDefaults();
    $initialStock = Product::query()->findOrFail('dada-ayam')->stock;

    Product::query()->whereKey('dada-ayam')->update(['stock' => $initialStock - 2]);

    Order::query()->create([
        'id' => 'AYM-8181',
        'customer_name' => 'Pelanggan Stage',
        'phone' => '081234567890',
        'items' => json_encode([[
            'product_id' => 'dada-ayam',
            'name' => 'Dada Ayam',
            'quantity' => 2,
            'price' => 7000,
        ]]),
        'total' => 14000,
        'payment_method' => 'cod',
        'status' => 'pending',
        'stock_reserved' => true,
    ]);

    $session = ['admin' => 'admin'];

    $this->withSession($session)->post('/admin/orders/AYM-8181/status', ['status' => 'processing'])->assertRedirect();
    $this->withSession($session)->post('/admin/orders/AYM-8181/status', ['status' => 'ready'])->assertRedirect();
    $this->withSession($session)->post('/admin/orders/AYM-8181/status', ['status' => 'confirmed'])->assertRedirect();
    $this->withSession($session)->post('/admin/orders/AYM-8181/confirm')->assertRedirect();

    expect(Order::query()->findOrFail('AYM-8181')->status)->toBe('confirmed')
        ->and(Transaction::query()->where('id', 'order-AYM-8181')->count())->toBe(1);

    $this->withSession($session)->post('/admin/orders/AYM-8181/status', ['status' => 'cancelled'])->assertRedirect();

    expect(Order::query()->findOrFail('AYM-8181')->status)->toBe('cancelled')
        ->and(Order::query()->findOrFail('AYM-8181')->stock_reserved)->toBeFalse()
        ->and(Transaction::query()->where('id', 'order-AYM-8181')->count())->toBe(0)
        ->and(Product::query()->findOrFail('dada-ayam')->stock)->toBe($initialStock);
});

it('records multi-item manual POS transactions and adjusts stock safely', function () {
    Product::seedDefaults();

    $this->withSession(['admin' => 'admin'])
        ->post('/admin/transactions', [
            'customer_name' => 'Walk-in POS',
            'items' => [
                ['product_id' => 'dada-ayam', 'quantity' => 2],
                ['product_id' => 'bakso-goreng', 'quantity' => 3],
            ],
        ])
        ->assertRedirect('/admin');

    $tx = Transaction::query()->sole();

    expect($tx->source)->toBe('manual')
        ->and($tx->total)->toBe(17000)
        ->and(Product::query()->findOrFail('dada-ayam')->stock)->toBe(48)
        ->and(Product::query()->findOrFail('bakso-goreng')->stock)->toBe(57);
});

it('manages product archive, restore, stock adjustment, settings update, and sanitized CSV export', function () {
    Product::seedDefaults();
    $session = ['admin' => 'admin'];

    $this->withSession($session)
        ->post('/admin/products/dada-ayam/stock', ['delta' => -5])
        ->assertRedirect('/admin?tab=products');
    expect(Product::query()->findOrFail('dada-ayam')->stock)->toBe(45);

    $this->withSession($session)
        ->post('/admin/products/dada-ayam/delete')
        ->assertRedirect();
    expect(Product::query()->findOrFail('dada-ayam')->active)->toBeFalse();

    $this->withSession($session)
        ->post('/admin/products/dada-ayam/restore')
        ->assertRedirect('/admin?tab=products');
    expect(Product::query()->findOrFail('dada-ayam')->active)->toBeTrue();

    $this->withSession($session)
        ->post('/admin/settings', [
            'store_name' => 'AYAMO STUDIO',
            'store_tagline' => 'Kriuk Hangat',
            'store_time' => '16.00 - 02.00',
            'phone_number' => '62895346200506',
            'address' => 'Langsa Kota',
            'bank_name' => 'BSI',
            'bank_account_number' => '99887766',
            'bank_account_holder' => 'Ayamo',
        ])
        ->assertRedirect('/admin?tab=settings');

    Transaction::query()->create([
        'id' => 'TX-CSV-1',
        'source' => 'manual',
        'customer_name' => '=SUM(A1:A2)',
        'items' => json_encode([['product_id' => 'dada-ayam', 'name' => 'Dada Ayam', 'quantity' => 1, 'price' => 7000]]),
        'total' => 7000,
    ]);

    $exportResponse = $this->withSession($session)->get('/admin/reports/export?range=all');
    $exportResponse->assertOk();
    $csvContent = $exportResponse->streamedContent();

    expect($csvContent)
        ->toContain('LAPORAN KEUANGAN & OPERASIONAL UMKM')
        ->toContain("'=SUM(A1:A2)");
});

it('manages flexible key-value settings including reset and custom removal', function () {
    \App\Models\Settings::seedDefaults();
    $session = ['admin' => 'admin'];

    $this->withSession($session)
        ->post('/admin/settings/kv', [
            'key' => 'promo_ramadhan',
            'value' => 'Diskon 10% pembelian sore',
        ])
        ->assertRedirect('/admin?tab=settings');

    expect(\App\Models\Settings::getMap()['promo_ramadhan'] ?? null)->toBe('Diskon 10% pembelian sore');

    $this->withSession($session)
        ->post('/admin/settings/promo_ramadhan/delete')
        ->assertRedirect('/admin?tab=settings');

    expect(\App\Models\Settings::query()->where('key', 'promo_ramadhan')->exists())->toBeFalse();
});

it('saves structured multi-channel payment settings and renders Transfer vs QRIS on customer pages', function () {
    \App\Models\Settings::seedDefaults();
    $session = ['admin' => 'admin'];

    $this->withSession($session)
        ->post('/admin/settings', [
            'store_name' => 'Ayamo Central',
            'store_tagline' => 'Eat, Chill, Repeat',
            'store_time' => '15.00 - 03.00',
            'phone_number' => '62895346200506',
            'address' => 'Langsa Kota',
            'payment_channel_form' => '1',
            'transfer_channels' => [
                ['key' => 'bsi', 'enable' => '1', 'name' => 'Bank Syariah Indonesia', 'number' => '111222333', 'holder' => 'Ayamo Central'],
                ['key' => 'seabank', 'enable' => '1', 'name' => 'SeaBank', 'number' => '9012345678', 'holder' => 'Ayamo Central'],
            ],
            'qris_enable' => '1',
            'qris_name' => 'QRIS Ayamo',
            'qris_image' => '/img/hero-chicken-mockup.png',
            'wa_enable' => '1',
            'wa_message' => 'Halo Ayamo!',
        ])
        ->assertRedirect('/admin?tab=settings');

    $channels = \App\Models\Settings::getPaymentChannels();
    expect($channels['enabled_transfers'])->toHaveCount(2);
    expect($channels['qris']['image'])->toBe('/img/hero-chicken-mockup.png');

    $this->withSession($session)
        ->get('/admin?tab=settings')
        ->assertOk()
        ->assertSee('Rekening Transfer')
        ->assertDontSee('Konfigurasi JSON Channel Pembayaran');

    $this->withSession($session)
        ->get('/admin?tab=orders')
        ->assertOk()
        ->assertSee('Alur Pesanan');

    $order = Order::query()->create([
        'id' => 'ORD-FEATURE-PAY',
        'customer_name' => 'Rafi Test',
        'phone' => '08123456789',
        'items' => json_encode([['product_id' => 'dada-ayam', 'name' => 'Dada Ayam', 'quantity' => 1, 'price' => 7000]]),
        'items_summary' => 'Dada Ayam x1',
        'total' => 7000,
        'payment_method' => 'transfer',
        'status' => 'pending',
        'stock_reserved' => false,
    ]);

    $this->withSession(['mobile_order_codes' => [$order->id]])
        ->get('/payment/' . $order->code)
        ->assertOk()
        ->assertSee('Bank Syariah Indonesia')
        ->assertSee('SeaBank')
        ->assertSee('9012345678')
        ->assertSee('/img/hero-chicken-mockup.png');

    $this->withSession(['mobile_order_codes' => [$order->id]])
        ->get('/mobile/payment/' . $order->code)
        ->assertOk()
        ->assertSee('Bank Syariah Indonesia')
        ->assertSee('SeaBank')
        ->assertSee('/img/hero-chicken-mockup.png');
});

it('saves structured multi-channel payment settings and renders Transfer vs QRIS on customer pages', function () {
    \App\Models\Settings::seedDefaults();
    $session = ['admin' => 'admin'];

    $this->withSession($session)
        ->post('/admin/settings', [
            'store_name' => 'Ayamo Central',
            'store_tagline' => 'Eat, Chill, Repeat',
            'store_time' => '15.00 - 03.00',
            'phone_number' => '62895346200506',
            'address' => 'Langsa Kota',
            'payment_channel_form' => '1',
            'transfer_channels' => [
                ['key' => 'bsi', 'enable' => '1', 'name' => 'Bank Syariah Indonesia', 'number' => '111222333', 'holder' => 'Ayamo Central'],
                ['key' => 'seabank', 'enable' => '1', 'name' => 'SeaBank', 'number' => '9012345678', 'holder' => 'Ayamo Central'],
            ],
            'qris_enable' => '1',
            'qris_name' => 'QRIS Ayamo',
            'qris_image' => '/img/hero-chicken-mockup.png',
            'wa_enable' => '1',
            'wa_message' => 'Halo Ayamo!',
        ])
        ->assertRedirect('/admin?tab=settings');

    $channels = \App\Models\Settings::getPaymentChannels();
    expect($channels['enabled_transfers'])->toHaveCount(2);
    expect($channels['qris']['image'])->toBe('/img/hero-chicken-mockup.png');

    $this->withSession($session)
        ->get('/admin?tab=settings')
        ->assertOk()
        ->assertSee('Rekening Transfer')
        ->assertDontSee('Konfigurasi JSON Channel Pembayaran');

    $this->withSession($session)
        ->get('/admin?tab=orders')
        ->assertOk()
        ->assertSee('Alur Pesanan');

    $order = Order::query()->create([
        'id' => 'ORD-FEATURE-PAY',
        'customer_name' => 'Rafi Test',
        'phone' => '08123456789',
        'items' => json_encode([['product_id' => 'dada-ayam', 'name' => 'Dada Ayam', 'quantity' => 1, 'price' => 7000]]),
        'items_summary' => 'Dada Ayam x1',
        'total' => 7000,
        'payment_method' => 'transfer',
        'status' => 'pending',
        'stock_reserved' => false,
    ]);

    $this->withSession(['mobile_order_codes' => [$order->id]])
        ->get('/payment/' . $order->code)
        ->assertOk()
        ->assertSee('Bank Syariah Indonesia')
        ->assertSee('SeaBank')
        ->assertSee('9012345678')
        ->assertSee('/img/hero-chicken-mockup.png');

    $this->withSession(['mobile_order_codes' => [$order->id]])
        ->get('/mobile/payment/' . $order->code)
        ->assertOk()
        ->assertSee('Bank Syariah Indonesia')
        ->assertSee('SeaBank')
        ->assertSee('/img/hero-chicken-mockup.png');
});
