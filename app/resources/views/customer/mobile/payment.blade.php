@extends('layouts.mobile')
@section('title', 'Pembayaran | Ayamo Mobile')
@section('content')
    @php
        $isTransfer = in_array($order->payment_method, ['whatsapp', 'transfer'], true);
        $paymentChannels = \App\Models\Settings::getPaymentChannels($settings);
        $enabledTransfers = $paymentChannels['enabled_transfers'];
        $qrisChannel = $paymentChannels['qris'];
        $waChannel = $paymentChannels['whatsapp'];

        $activeChannel = in_array($channel ?? 'bank', ['bank', 'qris'], true) ? ($channel ?? 'bank') : 'bank';
        if ($activeChannel === 'bank' && empty($enabledTransfers) && $qrisChannel['enable']) {
            $activeChannel = 'qris';
        }

        $waPhone = preg_replace('/[^0-9]/', '', $settings['phone_number'] ?? '62895346200506');
        if (str_starts_with($waPhone, '0')) {
            $waPhone = '62' . substr($waPhone, 1);
        }

        $qrisImgSrc = $qrisChannel['image'] !== ''
            ? (str_starts_with($qrisChannel['image'], 'http') || str_starts_with($qrisChannel['image'], '/') ? $qrisChannel['image'] : '/' . ltrim($qrisChannel['image'], '/'))
            : asset('img/qris-default.png');

        $waMessageBank = "Halo Ayamo, saya ingin konfirmasi pesanan {$order->code}.\n\nTotal: Rp" . number_format($order->total, 0, ',', '.') . "\nMetode pembayaran: Transfer Bank\n\nBerikut bukti transaksinya. Mohon diproses.";
        $waMessageQris = "Halo Ayamo, saya ingin konfirmasi pesanan {$order->code}.\n\nTotal: Rp" . number_format($order->total, 0, ',', '.') . "\nMetode pembayaran: QRIS\n\nBerikut bukti transaksinya. Mohon diproses.";
    @endphp

    <main id="main-content" tabindex="-1" class="flex flex-1 flex-col justify-between px-4 pt-3 pb-12">
        <div>
            {{-- Top Bar --}}
            <header class="relative mb-5 flex items-center justify-between pt-1">
                <a href="{{ route('mobile.cart') }}"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl border border-[#CBE0E8] bg-[#F3F8FA] text-[#1E1915] shadow-2xs transition hover:bg-[#E5F1F6] active:scale-95"
                    aria-label="Kembali ke Keranjang">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <h1 class="flex-1 px-3 text-center font-['Outfit'] text-xl font-extrabold text-[#1E1915] truncate">
                    Pembayaran
                </h1>
                <div class="h-10 w-10 shrink-0"></div>
            </header>

            {{-- Card 1: Kode Pesanan & Total Bayar --}}
            <section class="mb-4 rounded-[22px] border-[1.4px] border-[#3D312A] bg-[#FFFDF9] p-4">
                <p class="text-center text-xs font-medium text-[#3D312A]">Kode pesanan</p>
                <p class="my-2 text-center font-['Outfit'] text-xl font-extrabold text-[#B83809]">{{ $order->code }}</p>
                <div class="my-3 border-b border-dotted border-[#3D312A]"></div>
                <div class="flex items-center justify-between font-['Outfit'] text-base font-extrabold text-[#1E1915]">
                    <span>Total Bayar</span>
                    <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </section>

            @if (!$isTransfer)
                {{-- Metode Tunai (Pembayaran - metode tunai.png) --}}
                <section class="mb-5 rounded-[22px] border-[1.4px] border-[#3D312A] bg-[#FFFDF9] p-4">
                    <h2 class="font-['Outfit'] text-base font-extrabold text-[#1E1915]">Bayar tunai</h2>
                    <p class="mt-1.5 text-xs leading-relaxed text-[#2C241D]">
                        Tunjukan kode pesanan kasir, lalu bayar {{ number_format($order->total, 0, ',', '.') }}
                    </p>
                </section>

                <a href="{{ route('mobile.orders.status', $order->id) }}"
                    class="block w-full rounded-full border-[1.4px] border-[#3D312A] bg-[#B83809] py-3.5 text-center font-['Outfit'] text-sm font-bold text-white shadow-xs transition hover:bg-[#992D06] active:scale-[0.99]">
                    Lihat status pesanan
                </a>
            @else
                {{-- Metode Transfer: Tab Switcher Transfer | QRIS --}}
                <div class="mb-4 grid grid-cols-2 gap-2.5 rounded-[20px] border-[1.4px] border-[#3D312A] bg-[#F5EFE2] p-1.5">
                    <button type="button" id="tab-btn-bank" onclick="switchPaymentChannel('bank')"
                        class="cursor-pointer rounded-2xl bg-white py-2.5 font-['Outfit'] text-sm font-extrabold transition {{ $activeChannel === 'bank' ? 'text-[#B83809] shadow-2xs' : 'text-[#1E1915]' }}">
                        Transfer ({{ count($enabledTransfers) }})
                    </button>
                    <button type="button" id="tab-btn-qris" onclick="switchPaymentChannel('qris')"
                        class="cursor-pointer rounded-2xl bg-white py-2.5 font-['Outfit'] text-sm font-extrabold transition {{ $activeChannel === 'qris' ? 'text-[#B83809] shadow-2xs' : 'text-[#1E1915]' }}">
                        {{ $qrisChannel['name'] }}
                    </button>
                </div>

                {{-- Panel Transfer: Semua Rekening Aktif --}}
                <section id="panel-bank" style="{{ $activeChannel === 'bank' ? '' : 'display: none;' }}"
                    class="mb-6 space-y-3 rounded-[22px] border-[1.4px] border-[#3D312A] bg-[#FFFDF9] p-4">
                    <div class="flex items-center justify-between">
                        <h2 class="font-['Outfit'] text-base font-extrabold text-[#1E1915]">Pilih Rekening Transfer</h2>
                        <span class="rounded-full bg-[#FAF4EA] px-2.5 py-0.5 text-[10px] font-black text-[#7C6D5D]">{{ count($enabledTransfers) }} channel</span>
                    </div>

                    @forelse ($enabledTransfers as $ch)
                        @php $cleanNum = preg_replace('/\s+/', '', $ch['number']); @endphp
                        <div class="rounded-2xl border border-[#DFD2BD] bg-[#FAF6EA]/70 p-4">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-xs font-extrabold text-[#1E1915]">{{ $ch['name'] }}</p>
                                <span class="rounded-md bg-[#FEF3C7] px-2 py-0.5 text-[10px] font-black text-[#92400E] uppercase">{{ $ch['key'] }}</span>
                            </div>
                            <p class="mt-2 text-center font-['Outfit'] text-lg font-extrabold text-[#B83809]">{{ $ch['number'] }}</p>
                            <p class="mt-0.5 mb-3 text-center text-xs font-medium text-[#1E1915]">a.n {{ $ch['holder'] }}</p>

                            <button type="button" onclick="copyBankNumber('{{ $cleanNum }}', this)"
                                class="mx-auto block w-full max-w-[260px] cursor-pointer rounded-full border-[1.4px] border-[#3D312A] bg-white py-2 text-xs font-extrabold text-[#1E1915] transition hover:bg-[#F2E8D0] active:scale-95">
                                Salin nomor rekening
                            </button>
                        </div>
                    @empty
                        <p class="rounded-2xl border border-dashed border-[#DFD2BD] p-4 text-center text-xs font-bold text-[#7C6D5D]">
                            Belum ada rekening transfer aktif. Silakan gunakan tab QRIS.
                        </p>
                    @endforelse
                </section>

                {{-- Panel QRIS --}}
                <section id="panel-qris" style="{{ $activeChannel === 'qris' ? '' : 'display: none;' }}"
                    class="mb-6 rounded-[22px] border-[1.4px] border-[#3D312A] bg-[#FFFDF9] p-5">
                    <h2 class="mb-3 font-['Outfit'] text-base font-extrabold text-[#1E1915]">Scan {{ $qrisChannel['name'] }}</h2>

                    @if (! $qrisChannel['enable'])
                        <p class="py-4 text-center text-xs font-bold text-[#7C6D5D]">Pembayaran QRIS sedang dinonaktifkan sementara.</p>
                    @else
                        <div class="mx-auto flex aspect-square w-full max-w-[260px] items-center justify-center rounded-2xl border border-[#DFD2BD] bg-white p-3.5 shadow-2xs sm:max-w-[280px]">
                            <img id="qris-payment-image" src="{{ $qrisImgSrc }}" alt="QRIS Ayamo" class="h-full w-full object-contain">
                        </div>
                        <div class="mt-3 flex justify-center">
                            <a href="{{ $qrisImgSrc }}"
                                download="QRIS-Ayamo-{{ $order->code }}.png"
                                data-download-qris
                                data-qris-filename="QRIS-Ayamo-{{ $order->code }}.png"
                                class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#DFD2BD] bg-[#FAF4EA] px-4 py-2 text-xs font-extrabold text-[#4A3B31] shadow-2xs transition hover:border-[#B83809] hover:text-[#B83809] active:scale-95">
                                <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                </svg>
                                <span>Unduh Gambar QRIS</span>
                            </a>
                        </div>

                        <p class="mt-3 text-center text-xs leading-relaxed font-medium text-[#1E1915]">
                            QRIS: Masukkan dengan nominal yang tepat<br>
                            sebesar Rp. {{ number_format($order->total, 0, ',', '.') }}
                        </p>
                    @endif
                </section>

                {{-- Action Buttons --}}
                <div class="space-y-3">
                    <a id="wa-confirm-link"
                        href="https://wa.me/{{ $waPhone }}?text={{ rawurlencode($activeChannel === 'qris' ? $waMessageQris : $waMessageBank) }}"
                        target="_blank" rel="noopener"
                        class="block w-full rounded-full border-[1.4px] border-[#3D312A] bg-[#B83809] py-3.5 text-center font-['Outfit'] text-sm font-bold text-white shadow-xs transition hover:bg-[#992D06] active:scale-[0.99]">
                        Konfirmasi via WhatsApp
                    </a>

                    <a id="status-page-link" href="{{ route('mobile.orders.status', ['code' => $order->id, 'channel' => $activeChannel]) }}"
                        class="block w-full rounded-full border-[1.4px] border-[#B83809] bg-[#FFFDF9] py-3.5 text-center font-['Outfit'] text-sm font-bold text-[#B83809] transition hover:bg-[#FFF5EE] active:scale-[0.99]">
                        Lihat status pesanan
                    </a>
                </div>

                <p class="mt-3 text-center text-[11px] font-medium text-[#3D312A]">
                    Pesanan diproses setelah admin memverifikasi pembayaran .
                </p>
            @endif
        </div>
    </main>

    <script>
        const waUrlBank = @json('https://wa.me/' . $waPhone . '?text=' . rawurlencode($waMessageBank));
        const waUrlQris = @json('https://wa.me/' . $waPhone . '?text=' . rawurlencode($waMessageQris));
        const statusBaseUrl = @json(route('mobile.orders.status', $order->id));

        function switchPaymentChannel(ch) {
            const btnBank = document.getElementById('tab-btn-bank');
            const btnQris = document.getElementById('tab-btn-qris');
            const panelBank = document.getElementById('panel-bank');
            const panelQris = document.getElementById('panel-qris');
            const waLink = document.getElementById('wa-confirm-link');
            const statusLink = document.getElementById('status-page-link');

            if (ch === 'qris') {
                panelBank.style.display = 'none';
                panelQris.style.display = 'block';
                btnQris.classList.add('text-[#B83809]', 'shadow-2xs');
                btnQris.classList.remove('text-[#1E1915]');
                btnBank.classList.remove('text-[#B83809]', 'shadow-2xs');
                btnBank.classList.add('text-[#1E1915]');
                if (waLink) waLink.href = waUrlQris;
                if (statusLink) statusLink.href = statusBaseUrl + '?channel=qris';
            } else {
                panelQris.style.display = 'none';
                panelBank.style.display = 'block';
                btnBank.classList.add('text-[#B83809]', 'shadow-2xs');
                btnBank.classList.remove('text-[#1E1915]');
                btnQris.classList.remove('text-[#B83809]', 'shadow-2xs');
                btnQris.classList.add('text-[#1E1915]');
                if (waLink) waLink.href = waUrlBank;
                if (statusLink) statusLink.href = statusBaseUrl + '?channel=bank';
            }
        }

        async function copyBankNumber(num, triggerBtn) {
            const btn = triggerBtn || document.getElementById('copy-bank-btn');
            let copied = false;

            try {
                if (navigator.clipboard) {
                    await navigator.clipboard.writeText(num);
                    copied = true;
                }
            } catch (error) {
                copied = false;
            }

            if (typeof showMobileToast === 'function') {
                showMobileToast(copied ? 'Nomor rekening berhasil disalin!' : 'Salin nomor rekening secara manual.', !copied);
            }

            if (btn && copied) {
                const orig = btn.innerText;
                btn.innerText = 'Nomor rekening disalin!';
                setTimeout(() => { btn.innerText = orig; }, 2000);
            }
        }

        document.querySelectorAll('[data-download-qris]').forEach((link) => {
            link.addEventListener('click', async (event) => {
                const href = link.getAttribute('href');
                const filename = link.getAttribute('data-qris-filename') || 'QRIS-Ayamo.png';
                if (!href || !window.fetch || !window.URL?.createObjectURL) {
                    return;
                }
                event.preventDefault();
                try {
                    const res = await fetch(href, { mode: 'cors' });
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    const blob = await res.blob();
                    const blobUrl = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = blobUrl;
                    a.download = filename;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    setTimeout(() => URL.revokeObjectURL(blobUrl), 1500);
                } catch (e) {
                    const fallback = document.createElement('a');
                    fallback.href = href;
                    fallback.download = filename;
                    fallback.target = '_blank';
                    fallback.rel = 'noopener';
                    document.body.appendChild(fallback);
                    fallback.click();
                    fallback.remove();
                }
            });
        });
    </script>
@endsection
