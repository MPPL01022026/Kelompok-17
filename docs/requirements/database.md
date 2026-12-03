# Skema Basis Data (Database Schema) Sistem Ayamo

Dokumen ini mendokumentasikan **skema basis data terimplementasi** pada aplikasi Ayamo (Laravel 12 · MySQL 8.4 / InnoDB) beserta catatan perancangan **iterasi lanjutan (target v2.1)** untuk laporan akhir **BAB IV (4.2.1 ERD & 4.2.2 Struktur Tabel Database)**.

> **Pembaruan Akhir (BAB IV):** Seluruh skema di bawah telah diverifikasi langsung terhadap `app/database/migrations/` (4 migrasi domain Ayamo + 3 migrasi bawaan Laravel 12) dan Eloquent models di `app/app/Models/`. Perubahan terakhir mencakup flag atomik `orders.stock_reserved` (`2026_11_02_052334_add_stock_reserved_to_orders_table.php`), pelebaran `settings.value` ke `TEXT` (`2026_11_14_000001_widen_settings_value_to_text.php`), dan generator kode pesanan `AYM-YYMMDD-XXXX` (`Order::generateCode()`).

### Ringkasan Implementasi Skema Aktif vs Iterasi Lanjutan (Target v2.1)

| Area                                  | Implementasi aktif (`app/database/migrations/`)                                                                                                                                                                                       | Catatan Iterasi Lanjutan (Target v2.1 — Belum Dimigrasikan)                                          |
| :------------------------------------ | :------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | :--------------------------------------------------------------------------------------------------- |
| Katalog produk (`products`)           | `id` (`VARCHAR(255)` PK), `name`, `category`, `price`, `stock`, `description`, `image_url`, `active`, timestamps (8 menu default via `Product::DEFAULT_PRODUCTS`, fallback `cat-paha.png` -> `/img/cat-dada.png`)                     | Tambah `group_name`, `is_available`, `sort_order` jika diperlukan fase lanjut                        |
| Pesanan & status (`orders`)           | `id` (`AYM-YYMMDD-XXXX`), `customer_name`, `phone`, `items` (`JSON`), `total`, `note`, `payment_method`, `status` (`pending` \| `processing` \| `ready` \| `confirmed` \| `cancelled`), `stock_reserved`, `INDEX(status, created_at)` | Normalisasi tabel `order_items` & kolom terpisah `tracking_token`/`unique_code` pada fase berikutnya |
| Buku kas / transaksi (`transactions`) | Tabel aktif `transactions` (`id`, `source` `'online'` \| `'manual'`, `customer_name`, `items` `JSON`, `total`, timestamps); disinkronkan `1 : 0..1` lewat `Admin\OrderController` (`'order-' . orders.id`)                            | Penyatuan laporan ke query `order_items` apabila tabel ternormalisasi diadopsi                       |
| Pengaturan (`settings`)               | Tabel `settings` (`key` PK `VARCHAR(255)`, `value` `TEXT nullable`, `updated_at` `CURRENT_TIMESTAMP`); menyimpan 8 key utama (`Settings::DEFAULT_SETTINGS`) + key fleksibel JSON multi-rekening                                       | Dikelola via form terstruktur & panel key-value admin                                                |
| Keamanan login (`login_attempts`)     | Tabel `login_attempts` (`identifier` PK, `attempts`, `locked_until`, timestamps)                                                                                                                                                      | Tetap dipertahankan                                                                                  |
| Tabel bawaan Laravel 12               | `users`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`                                                                                                                            | Infrastruktur sesi, autentikasi admin, cache, dan antrean                                            |

Bagian rencana target v2.1 belum memiliki migration aktif dan dipisahkan secara jelas sebagai acuan pengembangan berikutnya.

---

## 1. Entity Relationship Diagram (ERD)

![Entity Relationship Diagram Sistem Ayamo](../diagrams/erd_sistem_ayamo.png)

_(Skrip generator PNG: [generate_erd.py](../generate_erd.py))_

```mermaid
erDiagram
    PRODUCTS }o--o{ ORDERS : "M:N snapshot items JSON & lockForUpdate()"
    ORDERS ||--o| TRANSACTIONS : "1:0..1 sinkronisasi via 'order-' + orders.id (status = confirmed)"
    PRODUCTS }o--o{ TRANSACTIONS : "M:N kasir POS manual (source = manual)"

    PRODUCTS {
        varchar id PK "Slug unik / UUID"
        varchar name "Nama Produk"
        varchar category "Kategori (Ayam / Camilan)"
        int_unsigned price "Harga Jual (Rp)"
        int_unsigned stock "Stok saat ini (default 0)"
        text description "Deskripsi produk"
        varchar image_url "Path gambar (default '')"
        boolean active "Status aktif di katalog (default true)"
        timestamp created_at "Nullable"
        timestamp updated_at "Nullable"
    }

    ORDERS {
        varchar id PK "Kode pesanan (AYM-YYMMDD-XXXX)"
        varchar customer_name "Nama Pemesan"
        varchar phone "Nomor WhatsApp"
        json items "Snapshot array item pesanan"
        int_unsigned total "Total nominal (Rp)"
        text note "Catatan pelanggan (nullable)"
        varchar payment_method "Metode bayar (default 'whatsapp')"
        varchar status "IDX: pending|processing|ready|confirmed|cancelled"
        boolean stock_reserved "Alokasi stok atomik (default false)"
        timestamp created_at "IDX(status, created_at)"
        timestamp updated_at "Nullable"
    }

    TRANSACTIONS {
        varchar id PK "'order-' + orders.id | UUID (manual)"
        varchar source "'online' | 'manual'"
        varchar customer_name "Nama pelanggan / POS"
        json items "Snapshot array item terjual"
        int_unsigned total "Total transaksi (Rp)"
        timestamp created_at "Nullable"
        timestamp updated_at "Nullable"
    }

    SETTINGS {
        varchar key PK "Kunci konfigurasi (e.g. payment_channel)"
        text value "Nilai teks / JSON (nullable)"
        timestamp updated_at "DEFAULT CURRENT_TIMESTAMP"
    }

    LOGIN_ATTEMPTS {
        varchar identifier PK "Identifier login (username / IP)"
        int_unsigned attempts "Jumlah gagal (default 0)"
        timestamp locked_until "Batas waktu lockout (nullable)"
        timestamp created_at "Nullable"
        timestamp updated_at "Nullable"
    }
```

### Karakteristik Relasi Level Aplikasi

1. **`products` — `orders` (`M:N`, Non-FK JSON Snapshot):** Rincian menu yang dipesan disimpan sebagai array JSON tervalidasi di kolom `orders.items`. Pendekatan ini mengunci harga dan nama menu pada saat checkout (_price & name snapshot_) sehingga perubahan harga di tabel `products` tidak mengubah histori nominal pesanan lama, sembari menjaga konsistensi stok via `SELECT ... FOR UPDATE` (`lockForUpdate()`) dan penanda `orders.stock_reserved`.
2. **`orders` — `transactions` (`1 : 0..1`, Relasi Aplikasi Deterministik):** Sebuah pesanan online (`orders`) menghasilkan paling banyak satu entri buku kas (`transactions`) dengan kunci primer `'order-' . orders.id` dan `source = 'online'` ketika status diubah menjadi `confirmed` (`Admin\OrderController`). Jika pesanan dibatalkan atau status dikembalikan dari `confirmed`, entri terkait dihapus secara otomatis.
3. **`products` — `transactions` (`M:N`, Kasir POS Manual):** Pencatatan penjualan tatap muka oleh admin (`Admin\TransactionController`) membuat entri `transactions` ber-ID `UUID` dengan `source = 'manual'` sekaligus mengurangi `products.stock` secara atomik dengan `lockForUpdate()`.

---

## 2. Struktur Tabel Database

### A. Tabel `products`

Menyimpan master katalog menu yang ditampilkan di etalase web/mobile dan dikelola lewat CRUD admin (`App\Models\Product`).

| Kolom         | Tipe Data      | Nullable | Default / Constraint | Keterangan                            |
| :------------ | :------------- | :------- | :------------------- | :------------------------------------ |
| `id`          | `VARCHAR(255)` | No       | **Primary Key**      | Identifier slug/UUID produk           |
| `name`        | `VARCHAR(255)` | No       | —                    | Nama produk                           |
| `category`    | `VARCHAR(255)` | No       | —                    | Kategori (`Ayam` / `Camilan`)         |
| `price`       | `INT UNSIGNED` | No       | —                    | Harga satuan dalam Rupiah             |
| `stock`       | `INT UNSIGNED` | No       | `0`                  | Jumlah stok tersedia                  |
| `description` | `TEXT`         | No       | —                    | Deskripsi produk                      |
| `image_url`   | `VARCHAR(255)` | No       | `''`                 | URL/path foto produk                  |
| `active`      | `BOOLEAN`      | No       | `true` (`1`)         | Menentukan tampil tidaknya di etalase |
| `created_at`  | `TIMESTAMP`    | Yes      | `NULL`               | Waktu dibuat                          |
| `updated_at`  | `TIMESTAMP`    | Yes      | `NULL`               | Waktu diperbarui                      |

### B. Tabel `orders`

Menyimpan seluruh pesanan online pelanggan beserta snapshot keranjang, metode pembayaran, status pemrosesan, dan flag reservasi stok (`App\Models\Order`).

| Kolom            | Tipe Data      | Nullable | Default / Constraint | Keterangan                                                           |
| :--------------- | :------------- | :------- | :------------------- | :------------------------------------------------------------------- |
| `id`             | `VARCHAR(255)` | No       | **Primary Key**      | Kode order anti-collision `AYM-YYMMDD-XXXX`                          |
| `customer_name`  | `VARCHAR(255)` | No       | —                    | Nama pemesan                                                         |
| `phone`          | `VARCHAR(255)` | No       | —                    | Nomor WhatsApp pemesan                                               |
| `items`          | `JSON`         | No       | —                    | Snapshot array item menu `{product_id, name, qty, price, image_url}` |
| `total`          | `INT UNSIGNED` | No       | —                    | Total nominal pesanan (Rp)                                           |
| `note`           | `TEXT`         | Yes      | `NULL`               | Catatan tambahan pelanggan                                           |
| `payment_method` | `VARCHAR(255)` | No       | `'whatsapp'`         | Metode pembayaran yang dipilih                                       |
| `status`         | `VARCHAR(255)` | No       | `'pending'`          | **Composite Index** `(status, created_at)`                           |
| `stock_reserved` | `BOOLEAN`      | No       | `false` (`0`)        | Penanda apakah stok produk sudah dialokasikan                        |
| `created_at`     | `TIMESTAMP`    | Yes      | `NULL`               | **Composite Index** `(status, created_at)`                           |
| `updated_at`     | `TIMESTAMP`    | Yes      | `NULL`               | Waktu pembaruan status                                               |

_Indeks:_ `orders_status_created_at_index` pada `(status, created_at)` untuk mempercepat filter antrean dan pengurutan di panel admin.

**Alur status pesanan aktif (`orders.status`)**

```mermaid
stateDiagram-v2
    [*] --> pending
    pending --> processing : diproses admin
    processing --> ready : pesanan siap diambil/diantar
    ready --> confirmed : pesanan selesai & dicatat ke transactions
    pending --> confirmed : konfirmasi langsung
    pending --> cancelled : dibatalkan (lepas stok jika stock_reserved = true)
    processing --> cancelled : dibatalkan (lepas stok jika stock_reserved = true)
    ready --> cancelled : dibatalkan (lepas stok jika stock_reserved = true)
```

### C. Tabel `transactions`

Menyimpan rekap transaksi buku kas gabungan dari pesanan online terkonfirmasi maupun input kasir manual POS (`App\Models\Transaction`).

| Kolom           | Tipe Data      | Nullable | Default / Constraint | Keterangan                                             |
| :-------------- | :------------- | :------- | :------------------- | :----------------------------------------------------- |
| `id`            | `VARCHAR(255)` | No       | **Primary Key**      | `'order-' . orders.id` (online) atau UUID (POS manual) |
| `source`        | `VARCHAR(255)` | No       | —                    | Sumber transaksi (`'online'` atau `'manual'`)          |
| `customer_name` | `VARCHAR(255)` | No       | —                    | Nama pelanggan                                         |
| `items`         | `JSON`         | No       | —                    | Snapshot item menu terjual                             |
| `total`         | `INT UNSIGNED` | No       | —                    | Total nominal transaksi (Rp)                           |
| `created_at`    | `TIMESTAMP`    | Yes      | `NULL`               | Waktu transaksi tercatat                               |
| `updated_at`    | `TIMESTAMP`    | Yes      | `NULL`               | Waktu diperbarui                                       |

### D. Tabel `settings`

Menyimpan konfigurasi operasional toko dan saluran pembayaran berbasis key–value tanpa perlu deployment ulang (`App\Models\Settings`). Kolom `value` diperlebar dari `VARCHAR(255)` menjadi `TEXT` melalui migrasi `2026_11_14_000001_widen_settings_value_to_text.php`.

| Kolom        | Tipe Data      | Nullable | Default / Constraint | Keterangan                                                       |
| :----------- | :------------- | :------- | :------------------- | :--------------------------------------------------------------- |
| `key`        | `VARCHAR(255)` | No       | **Primary Key**      | Kunci konfigurasi (8 key default + key kustom fleksibel)         |
| `value`      | `TEXT`         | Yes      | `NULL`               | Nilai konfigurasi teks atau string JSON (mis. `payment_channel`) |
| `updated_at` | `TIMESTAMP`    | No       | `CURRENT_TIMESTAMP`  | Waktu perubahan terakhir (tabel tidak memakai `created_at`)      |

### E. Tabel `login_attempts`

Melacak percobaan login gagal admin dan menerapkan pembatasan lockout sementara (`App\Models\LoginAttempt`).

| Kolom          | Tipe Data      | Nullable | Default / Constraint | Keterangan                          |
| :------------- | :------------- | :------- | :------------------- | :---------------------------------- |
| `identifier`   | `VARCHAR(255)` | No       | **Primary Key**      | Username atau IP pemicu autentikasi |
| `attempts`     | `INT UNSIGNED` | No       | `0`                  | Akumulasi percobaan gagal           |
| `locked_until` | `TIMESTAMP`    | Yes      | `NULL`               | Batas waktu pembukaan kunci login   |
| `created_at`   | `TIMESTAMP`    | Yes      | `NULL`               | Waktu percobaan pertama             |
| `updated_at`   | `TIMESTAMP`    | Yes      | `NULL`               | Waktu percobaan terakhir            |

### F. Tabel Sistem Bawaan Laravel 12

Selain 5 tabel domain aplikasi di atas, basis data menyertakan tabel infrastruktur standar dari migrasi bawaan Laravel 12:

- `users` (`id` PK, `name`, `email` UQ, `email_verified_at`, `password`, `remember_token`, timestamps), `password_reset_tokens` (`email` PK, `token`, `created_at`), dan `sessions` (`id` PK, `user_id` IDX, `ip_address`, `user_agent`, `payload`, `last_activity` IDX).
- `cache` (`key` PK, `value`, `expiration`) dan `cache_locks` (`key` PK, `owner`, `expiration`).
- `jobs` (`id` PK, `queue` IDX, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`), `job_batches`, dan `failed_jobs` (`id` PK, `uuid` UQ, `payload`, `exception`, `failed_at`).

---

## 3. Rancangan Iterasi Lanjutan (Target v2.1 — Belum Dimigrasikan)

Untuk fase pengembangan berikutnya setelah baseline saat ini, tim juga merancang opsi perluasan skema berikut agar tercatat sebagai bahan evaluasi arsitektur:

| Aspek Implementasi Aktif                                  | Opsi Ekspansi Target v2.1                                             | Tujuan Perubahan                                                                   |
| :-------------------------------------------------------- | :-------------------------------------------------------------------- | :--------------------------------------------------------------------------------- |
| `orders.items` & `transactions.items` (`JSON`)            | Tabel relasional `order_items`                                        | Agregasi SQL `GROUP BY` menu terlaris langsung di DB tanpa parsing JSON            |
| Sinkronisasi `orders` -> `transactions` (`'order-' . id`) | Penambahan `payment_status`, `paid_at`, `verified_by`, `expires_at`   | Memisahkan status pembayaran dan dapur lebih rinci                                 |
| `orders.id` (`AYM-YYMMDD-XXXX`)                           | Kolom terpisah `tracking_token` & `unique_code`                       | Pelacakan publik dengan token acak terpisah & pencocokan nominal transfer otomatis |
| `settings`                                                | Konsolidasi penamaan `store_settings` bila dipisah per entitas cabang | Dukungan multi-cabang di pengembangan lanjutan                                     |

---

## 4. Catatan Implementasi Aktif

1. **Snapshot JSON menjaga integritas histori harga:** `orders.items` dan `transactions.items` menyimpan salinan nama, harga, dan kuantitas saat checkout/POS dilakukan.
2. **Stok direservasi secara atomik dalam DB transaction:** Baris pada `products` dikunci berurutan memakai `SELECT ... FOR UPDATE` (`lockForUpdate()`), diperiksa ulang ketersediaannya, lalu dikurangi bersamaan dengan perubahan `orders.stock_reserved = true`.
3. **Konfirmasi & pembatalan idempoten:** `Admin\OrderController` hanya mengurangi stok jika `stock_reserved = false`, mengembalikan stok hanya jika `stock_reserved = true`, dan menyinkronkan record `'order-' . orders.id` pada `transactions` hanya untuk status `confirmed`.
4. **Konfigurasi dinamis via `settings`:** Perubahan jam buka, status toko, nomor WhatsApp, dan saluran pembayaran disimpan sebagai key-value (`TEXT` JSON) sehingga langsung aktif tanpa mengubah kode sumber.

---

## 5. Persyaratan Integritas Stok dan Race Condition

Mekanisme berikut wajib berlaku untuk checkout **mobile dan web**:

1. Keranjang di sisi pelanggan boleh disimpan secara lokal dan baru disinkronkan ketika pelanggan membuka keranjang atau checkout. Nilai harga, status produk, dan stok dari browser **tidak boleh dipercaya** sebagai sumber final.
2. Setiap checkout membawa `checkout_token` unik. Token yang sama tidak boleh menghasilkan lebih dari satu pesanan, termasuk saat tombol checkout ditekan berulang atau dua request tiba hampir bersamaan.
3. Proses checkout wajib memakai database transaction dan `lockForUpdate()` pada seluruh produk yang dipesan. Produk dikunci dalam urutan ID yang konsisten untuk mengurangi risiko deadlock.
4. Setelah lock diperoleh, server wajib membaca ulang produk aktif, harga, dan stok. Pesanan ditolak apabila satu produk hilang, nonaktif, atau stoknya kurang.
5. Pengurangan `products.stock`, pembuatan `orders`, dan perubahan `orders.stock_reserved = true` harus berhasil atau gagal sebagai satu unit atomik.
6. Konfirmasi admin hanya mengurangi stok apabila `stock_reserved = false`. Pesanan baru yang sudah mereservasi stok saat checkout tidak boleh mengurangi stok untuk kedua kalinya.
7. Pesanan lama memiliki nilai default `stock_reserved = false`. Saat dikonfirmasi, sistem menjalankan alokasi stok dengan lock dan kemudian mengubah nilainya menjadi `true`.
8. Saat alur pembatalan atau kedaluwarsa diterapkan, pelepasan stok hanya dilakukan untuk pesanan dengan `stock_reserved = true`, kemudian flag dikembalikan ke `false` dalam transaction yang sama.

### Migration & Seeder Aktif

```text
app/database/migrations/
├── 0001_01_01_000000_create_users_table.php
├── 0001_01_01_000001_create_cache_table.php
├── 0001_01_01_000002_create_jobs_table.php
├── 2026_10_01_000000_create_ayamo_tables.php
├── 2026_10_11_051603_tambahan.php
├── 2026_11_02_052334_add_stock_reserved_to_orders_table.php
└── 2026_11_14_000001_widen_settings_value_to_text.php

app/database/seeders/
├── DatabaseSeeder.php        # Memanggil UmkmTestingSeeder
└── UmkmTestingSeeder.php     # Mengisi settings, orders, transactions, & login_attempts (kecuali products)
```

Seluruh migration wajib dijalankan sebelum aplikasi dipublikasikan:

```bash
php artisan migrate
# Opsional data testing UMKM (tanpa tabel products):
php artisan db:seed --class=UmkmTestingSeeder
```

## 6. Eloquent Model Mapping

| Tabel (Aktif)    | Eloquent Model            | Catatan Implementasi                                                    |
| :--------------- | :------------------------ | :---------------------------------------------------------------------- |
| `products`       | `App\Models\Product`      | `DEFAULT_PRODUCTS` (8 item), `seedDefaults()`, `getImageUrlAttribute()` |
| `orders`         | `App\Models\Order`        | `generateCode()` (`AYM-YYMMDD-XXXX`), `stock_reserved`                  |
| `transactions`   | `App\Models\Transaction`  | Mutasi kas `online` (`order-<id>`) dan `manual` (POS)                   |
| `settings`       | `App\Models\Settings`     | Key-value fleksibel, `getPaymentChannels()`, `getStoreStatus()`         |
| `login_attempts` | `App\Models\LoginAttempt` | Pelacak percobaan login gagal & lockout 15 menit                        |
| `users`          | `App\Models\User`         | Akun user aplikasi                                                      |
