@extends('layouts.mobile')
@section('title', 'Status Pesanan | Ayamo Mobile')
@section('content')
    @php
        $isTransfer = in_array($order->payment_method, ['whatsapp', 'transfer'], true);
        $paymentChannels = \App\Models\Settings::getPaymentChannels($settings);
        $enabledTransfers = $paymentChannels['enabled_transfers'];
        $qrisChannel = $paymentChannels['qris'];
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

        $isCancelled = $order->status === 'cancelled';
        $stepMap = [
            'pending' => 1,
            'processing' => 2,
            'ready' => 3,
            'confirmed' => 4,
            'completed' => 4,
        ];
        $currentStep = $isCancelled ? 0 : ($stepMap[$order->status] ?? 1);

        $waConfirmMsg = "Halo Ayamo, saya ingin konfirmasi pesanan {$order->code}.\n\nTotal: Rp" . number_format($order->total, 0, ',', '.') . "\nMetode pembayaran: " . ($activeChannel === 'qris' ? 'QRIS' : 'Transfer Bank') . "\n\nBerikut bukti transaksinya. Mohon diproses.";
        $waIssueMsg = "Hai, saya mengalami kendala terkait pesanan dengan kode {$order->code}.\n\nDeskripsi kendala:\n....";
    @endphp

    <main id="main-content" tabindex="-1" class="flex flex-1 flex-col justify-between px-4 pt-3 pb-12">
        <div>
            {{-- Top Bar --}}
            <header class="relative mb-5 flex items-center justify-between pt-1">
                <a href="{{ route('mobile.history') }}"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl border border-[#CBE0E8] bg-[#F3F8FA] text-[#1E1915] shadow-2xs transition hover:bg-[#E5F1F6] active:scale-95"
                    aria-label="Kembali ke Riwayat">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <h1 class="flex-1 px-3 text-center font-['Outfit'] text-xl font-extrabold text-[#1E1915] truncate">
                    Status Pesanan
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

            {{-- Card 2: Info Pembayaran / Lupa Bayar Accordion --}}
            @if (!$isTransfer)
                <section class="mb-4 rounded-[20px] border-[1.4px] border-[#3D312A] bg-[#FFFDF9] px-4 py-3">
                    <p class="text-xs leading-relaxed font-medium text-[#1E1915]">
                        Tunjukkan kode pesanan kepada kasir untuk melakukan pembayaran.
                    </p>
                </section>
            @else
                <section class="mb-4 rounded-[22px] border-[1.4px] border-[#3D312A] bg-[#FFFDF9] p-3.5">
                    <button type="button" onclick="toggleForgotPay()"
                        class="flex w-full cursor-pointer items-center justify-between px-1 text-left">
                        <span class="font-['Outfit'] text-xs font-extrabold text-[#1E1915]">Lupa bayar? klik disini</span>
                        <span id="forgot-pay-chevron" class="text-sm font-extrabold text-[#1E1915] transition-transform">{{ request()->has('channel') ? '<' : '>' }}</span>
                    </button>

                    <div id="forgot-pay-body" style="{{ request()->has('channel') ? '' : 'display: none;' }}" class="mt-3 space-y-3">
                        {{-- Tab Switcher Transfer | QRIS --}}
                        <div class="grid grid-cols-2 gap-2 rounded-2xl border-[1.4px] border-[#3D312A] bg-[#F5EFE2] p-1.5">
                            <button type="button" id="status-tab-bank" onclick="switchStatusChannel('bank')"
                                class="cursor-pointer rounded-xl bg-white py-2 font-['Outfit'] text-xs font-extrabold transition {{ $activeChannel === 'bank' ? 'text-[#B83809] shadow-2xs' : 'text-[#1E1915]' }}">
                                Transfer ({{ count($enabledTransfers) }})
                            </button>
                            <button type="button" id="status-tab-qris" onclick="switchStatusChannel('qris')"
                                class="cursor-pointer rounded-xl bg-white py-2 font-['Outfit'] text-xs font-extrabold transition {{ $activeChannel === 'qris' ? 'text-[#B83809] shadow-2xs' : 'text-[#1E1915]' }}">
                                {{ $qrisChannel['name'] }}
                            </button>
                        </div>

                        {{-- Sub-card Transfer --}}
                        <div id="status-panel-bank"
                            style="{{ $activeChannel === 'bank' ? '' : 'display: none;' }}"
                            class="space-y-3 rounded-2xl border-[1.4px] border-[#3D312A] bg-[#FFFDF9] p-4">
                            <h3 class="font-['Outfit'] text-sm font-extrabold text-[#1E1915]">Transfer Bank</h3>
                            @forelse ($enabledTransfers as $ch)
                                @php $cleanNum = preg_replace('/\s+/', '', $ch['number']); @endphp
                                <div class="rounded-xl border border-[#DFD2BD] bg-[#FAF6EA]/60 p-3">
                                    <p class="text-xs font-extrabold text-[#1E1915]">{{ $ch['name'] }}</p>
                                    <p class="mt-1 text-center font-['Outfit'] text-base font-extrabold text-[#B83809]">{{ $ch['number'] }}</p>
                                    <p class="mb-2.5 text-center text-xs font-medium text-[#1E1915]">a.n {{ $ch['holder'] }}</p>
                                    <button type="button"
                                        onclick="copyStatusBank('{{ $cleanNum }}', this)"
                                        class="mx-auto block w-full cursor-pointer rounded-full border-[1.4px] border-[#3D312A] bg-white py-1.5 text-xs font-extrabold text-[#1E1915] active:scale-95">
                                        Salin nomor rekening
                                    </button>
                                </div>
                            @empty
                                <p class="text-center text-xs font-bold text-[#7C6D5D]">Belum ada rekening transfer aktif.</p>
                            @endforelse
                        </div>

                        {{-- Sub-card QRIS --}}
                        <div id="status-panel-qris"
                            style="{{ $activeChannel === 'qris' ? '' : 'display: none;' }}"
                            class="rounded-2xl border-[1.4px] border-[#3D312A] bg-[#FFFDF9] p-4">
                            <h3 class="mb-2 font-['Outfit'] text-sm font-extrabold text-[#1E1915]">Scan {{ $qrisChannel['name'] }}</h3>
                            <div class="mx-auto flex aspect-square w-full max-w-[240px] items-center justify-center rounded-2xl border border-[#DFD2BD] bg-white p-3 shadow-2xs sm:max-w-[260px]">
                                <img id="qris-payment-image" src="{{ $qrisImgSrc }}" alt="QRIS Ayamo" class="h-full w-full object-contain">
                            </div>
                            <div class="mt-2.5 flex justify-center">
                                <a href="{{ $qrisImgSrc }}"
                                    download="QRIS-Ayamo-{{ $order->code }}.png"
                                    data-download-qris
                                    data-qris-filename="QRIS-Ayamo-{{ $order->code }}.png"
                                    class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-[#DFD2BD] bg-[#FAF4EA] px-3.5 py-1.5 text-[11px] font-extrabold text-[#4A3B31] shadow-2xs transition hover:border-[#B83809] hover:text-[#B83809] active:scale-95">
                                    <svg aria-hidden="true" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                    </svg>
                                    <span>Unduh Gambar QRIS</span>
                                </a>
                            </div>
                            <p class="mt-2 text-center text-[11px] leading-relaxed font-medium text-[#1E1915]">
                                QRIS: Masukkan dengan nominal yang tepat<br>
                                sebesar Rp. {{ number_format($order->total, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </section>
            @endif

            {{-- Card 3: Order Status Stepper Timeline --}}
            @if ($isCancelled)
                <section class="mb-5 rounded-[22px] border-[1.4px] border-[#DC2626] bg-[#FEF2F2] p-5">
                    <div class="flex items-start gap-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#FEE2E2] text-[#991B1B]">
                            <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                        </span>
                        <div>
                            <h2 class="font-['Outfit'] text-base font-extrabold text-[#991B1B]">
                                Pesanan Dibatalkan
                            </h2>
                            <p class="mt-1 text-xs font-medium leading-relaxed text-[#7F1D1D]">
                                Pesanan ini telah dibatalkan. Stok menu sudah dikembalikan ke toko. Silakan buat pesanan baru jika masih membutuhkan.
                            </p>
                        </div>
                    </div>
                </section>
            @else
                @php
                    $steps = [
                        ['num' => '1', 'label' => 'Menunggu konfirmasi', 'active' => $currentStep >= 1],
                        ['num' => '2', 'label' => 'Diproses', 'active' => $currentStep >= 2],
                        ['num' => '3', 'label' => 'Siap diambil', 'active' => $currentStep >= 3],
                        ['num' => '4', 'label' => 'Selesai', 'active' => $currentStep >= 4],
                    ];
                @endphp
                <section class="mb-5 rounded-[22px] border-[1.4px] border-[#3D312A] bg-[#FFFDF9] p-5">
                <div class="relative space-y-5">
                    {{-- Vertical Line --}}
                    <div class="absolute top-4 bottom-4 left-[17px] w-[2px] bg-[#F5DD90]"></div>

                    @foreach ($steps as $idx => $step)
                        <div class="relative z-10 flex items-center gap-4">
                            <span
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-extrabold text-[#1E1915] {{ $step['active'] ? 'bg-[#F3B825]' : 'bg-[#FBF0C4]' }}">
                                {{ $step['num'] }}
                            </span>
                            <span class="font-['Outfit'] text-sm font-extrabold text-[#1E1915]">{{ $step['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>
            @endif

            {{-- Action Buttons --}}
            <div class="space-y-3">
                <a href="{{ route('mobile.orders.status', ['code' => $order->id, 'channel' => $activeChannel]) }}"
                    class="block w-full rounded-2xl border-[1.4px] border-[#B83809] bg-[#FFFDF9] py-3.5 text-center font-['Outfit'] text-sm font-bold text-[#B83809] transition hover:bg-[#FFF5EE] active:scale-[0.99]">
                    Perbarui Status
                </a>

                @if ($isTransfer && !request()->has('channel'))
                    <a href="https://wa.me/{{ $waPhone }}?text={{ rawurlencode($waConfirmMsg) }}"
                        target="_blank" rel="noopener"
                        class="block w-full rounded-full border-[1.4px] border-[#3D312A] bg-[#B83809] py-3.5 text-center font-['Outfit'] text-sm font-bold text-white shadow-xs transition hover:bg-[#992D06] active:scale-[0.99]">
                        Konfirmasi via WhatsApp
                    </a>
                @endif
            </div>
        </div>

        <div>
            {{-- Bottom Support Link (Bantuan - Kendala) --}}
            <div class="mt-8 text-center">
                <a href="https://wa.me/{{ $waPhone }}?text={{ rawurlencode($waIssueMsg) }}"
                    target="_blank" rel="noopener"
                    class="text-xs font-medium text-[#9A948C] transition hover:text-[#B83809]">
                    Butuh bantuan? Silahkan hubungi kami
                </a>
            </div>
        </div>
    </main>

    <script>
        function toggleForgotPay() {
            const body = document.getElementById('forgot-pay-body');
            const chev = document.getElementById('forgot-pay-chevron');
            if (!body) return;
            const isHidden = body.style.display === 'none';
            body.style.display = isHidden ? 'block' : 'none';
            if (chev) chev.innerHTML = isHidden ? '&lt;' : '&gt;';
        }

        function switchStatusChannel(ch) {
            const btnBank = document.getElementById('status-tab-bank');
            const btnQris = document.getElementById('status-tab-qris');
            const panelBank = document.getElementById('status-panel-bank');
            const panelQris = document.getElementById('status-panel-qris');
            if (ch === 'qris') {
                panelBank.style.display = 'none';
                panelQris.style.display = 'block';
                btnQris.classList.add('text-[#B83809]', 'shadow-2xs');
                btnQris.classList.remove('text-[#1E1915]');
                btnBank.classList.remove('text-[#B83809]', 'shadow-2xs');
                btnBank.classList.add('text-[#1E1915]');
            } else {
                panelQris.style.display = 'none';
                panelBank.style.display = 'block';
                btnBank.classList.add('text-[#B83809]', 'shadow-2xs');
                btnBank.classList.remove('text-[#1E1915]');
                btnQris.classList.remove('text-[#B83809]', 'shadow-2xs');
                btnQris.classList.add('text-[#1E1915]');
            }
        }

        async function copyStatusBank(num, triggerBtn) {
            const btn = triggerBtn || document.getElementById('status-copy-btn');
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
