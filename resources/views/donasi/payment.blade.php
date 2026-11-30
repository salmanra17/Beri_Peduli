@extends('layouts.app')

@section('content')

    @php
        $kampanye = $donasi->kampanye;
        $isFromRiwayat = request('from') === 'riwayat';
        $backUrl = $isFromRiwayat ? route('donasi.history') : route('kampanye.show', $donasi->kampanye_id);
        $backLabel = $isFromRiwayat ? __('Kembali ke Riwayat Donasi') : __('Kembali ke Kampanye');
        $expiresAt = $donasi->created_at->copy()->addHours(24);
    @endphp

    {{-- BACKGROUND: HALAMAN ASLI FORM PENGISIAN DONASI (CLEAN & IDENTIK DENGAN CREATE) --}}
    <main class="bg-[#f8faf9] min-h-screen text-gray-900 pointer-events-none select-none" aria-hidden="true">
        <div class="max-w-[1320px] mx-auto px-4 lg:px-6 py-10">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- KOLOM KIRI --}}
                <div class="lg:col-span-2 space-y-8">

                    {{-- 1. NOMINAL DONASI --}}
                    <section class="bg-white rounded-2xl shadow-sm p-6 sm:p-8 border border-gray-100">
                        <div class="flex items-center gap-3.5 mb-6">
                            <span class="w-8 h-8 rounded-full bg-[#134F4F] text-white flex items-center justify-center font-bold text-sm">
                                1
                            </span>
                            <h2 class="text-xl font-bold text-gray-900">
                                {{ __('Pilih Nominal Donasi') }}
                            </h2>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-6">
                            @foreach([50000, 100000, 250000, 500000, 1000000] as $nom)
                                <div class="py-3.5 px-4 rounded-xl border {{ (int)$donasi->jumlah_donasi === $nom ? 'border-[#134F4F] bg-[#F2FAF8] ring-1 ring-[#134F4F]' : 'border-gray-200' }} font-bold text-gray-800 text-center">
                                    Rp {{ number_format($nom, 0, ',', '.') }}
                                </div>
                            @endforeach
                        </div>

                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            {{ __('Atau masukkan nominal khusus') }}
                        </label>

                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 font-semibold text-gray-400">
                                Rp
                            </span>
                            <input type="text" readonly
                                class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-200 bg-white text-base font-semibold text-gray-900"
                                value="{{ number_format($donasi->jumlah_donasi, 0, ',', '.') }}">
                        </div>

                        <p class="text-xs text-gray-400 mt-2 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ __('Minimum donasi Rp10.000') }}
                        </p>
                    </section>

                    {{-- 2. METODE PEMBAYARAN --}}
                    <section class="bg-white rounded-2xl shadow-sm p-6 sm:p-8 border border-gray-100">
                        <div class="flex items-center gap-3.5 mb-6">
                            <span class="w-8 h-8 rounded-full bg-[#134F4F] text-white flex items-center justify-center font-bold text-sm">
                                2
                            </span>
                            <div>
                                <h2 class="text-xl font-bold text-gray-900">
                                    {{ __('Metode Pembayaran') }}
                                </h2>
                                <p class="text-xs text-gray-400 mt-0.5">
                                    {{ __('Pilih salah satu metode pembayaran di bawah ini') }}
                                </p>
                            </div>
                        </div>

                        <div class="border border-[#134F4F] bg-[#F2FAF8] ring-1 ring-[#134F4F] rounded-xl p-4 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-[#D8F0EC] text-[#134F4F] font-bold text-xs flex items-center justify-center border border-[#134F4F]/20">
                                    PAY
                                </div>
                                <div>
                                    <p class="font-bold text-sm text-gray-900">{{ $donasi->metode_pembayaran }}</p>
                                    <p class="text-xs text-gray-500">{{ __('Verifikasi Otomatis') }}</p>
                                </div>
                            </div>
                            <span class="flex w-5 h-5 rounded-full bg-[#134F4F] text-white items-center justify-center text-xs">✓</span>
                        </div>
                    </section>

                    {{-- 3. PESAN & DUKUNGAN --}}
                    <section class="bg-white rounded-2xl shadow-sm p-6 sm:p-8 border border-gray-100">
                        <div class="flex items-center gap-3.5 mb-4">
                            <span class="w-8 h-8 rounded-full bg-[#134F4F] text-white flex items-center justify-center font-bold text-sm">
                                3
                            </span>
                            <h2 class="text-xl font-bold text-gray-900">
                                {{ __('Pesan & Dukungan') }}
                            </h2>
                        </div>

                        @if ($donasi->pesan)
                            <p class="text-xs italic text-gray-600 bg-gray-50 p-3.5 rounded-xl border border-gray-200">
                                "{{ $donasi->pesan }}"
                            </p>
                        @else
                            <p class="text-xs text-gray-400 italic">
                                {{ __('Tidak ada pesan khusus.') }}
                            </p>
                        @endif
                    </section>

                </div>

                {{-- KOLOM KANAN: RINGKASAN KAMPANYE --}}
                <aside class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden sticky top-24 border border-gray-100">
                        @if ($kampanye && $kampanye->gambar)
                            <img src="{{ asset('storage/' . $kampanye->gambar) }}" alt="{{ $kampanye->judul }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-400 text-sm">
                                {{ __('Tidak ada gambar') }}
                            </div>
                        @endif

                        <div class="p-6">
                            @if ($kampanye)
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/60 uppercase">
                                    {{ $kampanye->kategori }}
                                </span>

                                <h3 class="font-bold text-base text-gray-900 mt-3 mb-4 line-clamp-2">
                                    {{ $kampanye->judul }}
                                </h3>

                                <div class="flex justify-between text-sm mb-2">
                                    <span class="text-gray-500">{{ __('Terkumpul') }}</span>
                                    <span class="font-bold text-[#134F4F]">
                                        Rp {{ number_format($kampanye->dana_terkumpul, 0, ',', '.') }}
                                    </span>
                                </div>

                                @php
                                    $progress = $kampanye->target_dana > 0
                                        ? ($kampanye->dana_terkumpul / $kampanye->target_dana) * 100
                                        : 0;
                                @endphp

                                <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden mb-2">
                                    <div class="h-full bg-[#134F4F] rounded-full transition-all duration-300" style="width: {{ min($progress, 100) }}%"></div>
                                </div>

                                <div class="flex justify-between items-center text-xs text-gray-500 mb-4">
                                    <span>{{ number_format(min($progress, 100), 1) }}% tercapai</span>
                                    <span>Target: Rp {{ number_format($kampanye->target_dana, 0, ',', '.') }}</span>
                                </div>

                                <div class="border-t border-gray-100 pt-4 flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-[#134F4F]/10 text-[#134F4F] flex items-center justify-center font-bold text-xs">
                                        {{ strtoupper(substr($kampanye->user->name ?? 'P', 0, 1)) }}
                                    </div>
                                    <div class="text-xs">
                                        <p class="text-gray-400">{{ __('Penggalang dana') }}</p>
                                        <p class="font-semibold text-gray-800">{{ $kampanye->user->name ?? '-' }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </aside>

            </div>
        </div>
    </main>

    {{-- MODAL POP-UP OVERLAY INSTRUKSI PEMBAYARAN --}}
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-black/40 backdrop-blur-sm"
         role="dialog" aria-modal="true" aria-labelledby="modal-payment-title">

        {{-- Backdrop Click Area: Tutup Pop-up Kembali ke Halaman Sebelumnya --}}
        <a href="{{ $backUrl }}" class="fixed inset-0" aria-label="{{ __('Tutup') }}"></a>

        {{-- Pop-up Card Container --}}
        <div class="relative bg-white w-full rounded-3xl shadow-2xl p-6 sm:p-8 border border-gray-100 animate-in fade-in zoom-in-95 duration-150 mx-auto z-10 max-h-[calc(100vh-2.5rem)] overflow-y-auto"
             style="max-width: 480px; width: 100%;">

            {{-- Header Modal Pop-up --}}
            <div class="flex items-center gap-3.5 mb-5">
                <div class="w-12 h-12 rounded-2xl bg-[#D8F0EC] text-[#134F4F] flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h1 id="modal-payment-title" class="text-xl font-bold text-gray-900 truncate">{{ __('Instruksi Pembayaran') }}</h1>
                    <p class="text-xs text-gray-500 mt-0.5 truncate">{{ __('Selesaikan donasi Anda sebelum batas waktu') }}</p>
                </div>
                {{-- Close Button di Kanan Atas --}}
                <a href="{{ $backUrl }}"
                   aria-label="{{ __('Tutup') }}"
                   title="{{ $backLabel }}"
                   class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-500 flex items-center justify-center transition-colors cursor-pointer flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </a>
            </div>

            {{-- Countdown Timer Batas Pembayaran (24 Jam) --}}
            <div class="mb-4 bg-amber-50/90 border border-amber-200/90 rounded-2xl p-3 sm:p-3.5 flex items-center justify-between gap-3 text-xs text-amber-950 shadow-xs">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="font-bold text-gray-900 text-xs sm:text-[13px] truncate">{{ __('Sisa Waktu Pembayaran') }}</p>
                        <p class="text-[11px] text-amber-800/90 truncate">{{ __('Batas pembayaran maks. 24 jam') }}</p>
                    </div>
                </div>
                <div class="flex-shrink-0 text-right">
                    <span id="payment-page-timer" class="font-mono text-sm sm:text-base font-extrabold text-amber-900 bg-white px-2.5 py-1 rounded-xl border border-amber-200 shadow-xs inline-block">23:59:59</span>
                </div>
            </div>

            {{-- Box Info Detail Pembayaran --}}
            <div class="bg-[#F2FAF8] border border-[#d2ebe4] rounded-2xl p-5 space-y-4">

                {{-- Baris: Total Nominal --}}
                <div class="flex items-center justify-between pb-3 border-b border-[#d2ebe4]">
                    <div>
                        <p class="text-xs text-gray-500 font-medium">{{ __('Total Donasi') }}</p>
                        <p class="text-2xl font-extrabold text-[#134F4F] mt-0.5">
                            Rp{{ number_format($donasi->jumlah_donasi, 0, ',', '.') }}
                        </p>
                    </div>
                    <button type="button" onclick="salinTeks('{{ (int) $donasi->jumlah_donasi }}', this)"
                            class="px-3 py-1.5 rounded-lg bg-white border border-[#134F4F]/30 hover:bg-[#134F4F] hover:text-white text-xs font-semibold text-[#134F4F] transition-colors cursor-pointer flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        <span>{{ __('Salin') }}</span>
                    </button>
                </div>

                {{-- Baris: Metode Pembayaran --}}
                <div class="flex items-center justify-between text-xs">
                    <span class="text-gray-500 font-medium">{{ __('Metode Pilihan') }}</span>
                    <span class="font-bold text-gray-800 bg-white px-2.5 py-1 rounded-md border border-gray-200">
                        {{ $donasi->metode_pembayaran }}
                    </span>
                </div>

                {{-- Virtual Account (Jika ada) --}}
                @if ($donasi->midtrans_va_number && !$donasi->midtrans_bill_code)
                    <div class="bg-white rounded-xl p-4 border border-gray-200">
                        <div class="flex items-center justify-between mb-1.5">
                            <p class="text-xs text-gray-500 font-semibold">{{ __('Nomor Virtual Account') }}</p>
                            <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">{{ __('Cek Otomatis') }}</span>
                        </div>
                        <div class="flex items-center gap-2 mt-2 min-w-0">
                            <span id="payment-va-num" class="font-mono text-base font-extrabold text-gray-900 tracking-wider select-all break-all min-w-0 flex-1">
                                {{ $donasi->midtrans_va_number }}
                            </span>
                            <button type="button" onclick="salinTeks('{{ $donasi->midtrans_va_number }}', this)"
                                    class="px-3 py-1.5 rounded-lg bg-[#134F4F] text-white hover:bg-[#0c4444] text-xs font-bold transition-colors cursor-pointer flex items-center gap-1 flex-shrink-0">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                <span>{{ __('Salin VA') }}</span>
                            </button>
                        </div>
                        <p class="text-[11px] text-gray-400 mt-2">
                            {{ __('Nama Akun: BeriPeduli / Merchant Midtrans') }}
                        </p>
                    </div>
                @endif

                {{-- Mandiri Bill Key & Biller Code --}}
                @if ($donasi->midtrans_bill_code)
                    <div class="bg-white rounded-xl p-4 border border-gray-200 space-y-3">
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs text-gray-500">{{ __('Kode Perusahaan (Biller Code)') }}</span>
                                <button type="button" onclick="salinTeks('{{ $donasi->midtrans_bill_code }}', this)" class="text-xs text-[#134F4F] font-bold hover:underline">{{ __('Salin') }}</button>
                            </div>
                            <span class="font-mono text-base font-bold text-gray-900">{{ $donasi->midtrans_bill_code }}</span>
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs text-gray-500">{{ __('Nomor Pembayaran (Bill Key)') }}</span>
                                <button type="button" onclick="salinTeks('{{ $donasi->midtrans_va_number }}', this)" class="text-xs text-[#134F4F] font-bold hover:underline">{{ __('Salin') }}</button>
                            </div>
                            <span class="font-mono text-base font-bold text-gray-900 select-all">{{ $donasi->midtrans_va_number }}</span>
                        </div>
                    </div>
                @endif

                {{-- QRIS Image --}}
                @if ($donasi->midtrans_qr_url)
                    <div class="bg-white rounded-xl p-4 border border-gray-200 text-center">
                        <p class="text-xs font-bold text-gray-700 mb-2">{{ __('Scan QRIS untuk Membayar') }}</p>
                        <div class="w-44 h-44 mx-auto bg-gray-50 rounded-xl border border-gray-200 p-2 flex items-center justify-center">
                            <img src="{{ $donasi->midtrans_qr_url }}" alt="QRIS Code" class="w-full h-full object-contain rounded-lg">
                        </div>
                        <p class="text-xs text-gray-500 mt-2.5">
                            {{ __('Buka aplikasi GoPay, OVO, DANA, BCA Mobile, atau aplikasi QRIS apa saja lalu scan kode di atas.') }}
                        </p>
                    </div>
                @endif

                {{-- Order ID --}}
                <div class="flex items-center justify-between text-[11px] text-gray-400 pt-1">
                    <span>{{ __('Order ID') }}</span>
                    <span class="font-mono select-all">{{ $donasi->midtrans_order_id }}</span>
                </div>

            </div>

            {{-- Alert Pembayaran Kedaluwarsa / Gagal --}}
            <div id="payment-expired-alert" class="hidden mt-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs font-semibold text-red-700 text-center">
                {{ __('Batas waktu pembayaran 24 jam telah berakhir. Status donasi berubah menjadi GAGAL.') }}
            </div>

            {{-- Footer Teks Bantuan --}}
            <div class="mt-4 text-center">
                <p class="text-[11px] text-gray-400 flex items-center justify-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>{{ __('Status pembayaran dicek otomatis oleh sistem') }}</span>
                </p>
            </div>

        </div>

    </div>

    <script>
        // Countdown Timer Batas Pembayaran
        (function() {
            const timerEl = document.getElementById('payment-page-timer');
            if (!timerEl) return;
            const targetTime = new Date(@js($expiresAt->toIso8601String())).getTime();
            let timerInterval = null;

            function tick() {
                const now = Date.now();
                const diff = targetTime - now;

                if (diff <= 0) {
                    timerEl.textContent = '00:00:00';
                    timerEl.classList.add('text-red-600');
                    if (timerInterval) clearInterval(timerInterval);
                    if (typeof cekStatusOtomatis === 'function') {
                        cekStatusOtomatis();
                    }
                    return false;
                }

                const hours = Math.floor(diff / (1000 * 60 * 60));
                const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((diff % (1000 * 60)) / 1000);

                const pad = (n) => String(n).padStart(2, '0');
                timerEl.textContent = `${pad(hours)}:${pad(minutes)}:${pad(seconds)}`;
                return true;
            }

            if (tick()) {
                timerInterval = setInterval(tick, 1000);
            }
        })();

        // Cek Status Pembayaran Otomatis di Background (Polling)
        const checkStatusUrl = @js(route('donasi.check-status', $donasi->id)) + '?from=' + @js(request('from', 'kampanye'));
        let isChecking = false;
        let pollingTimer = null;

        async function cekStatusOtomatis() {
            if (isChecking) return;
            isChecking = true;

            try {
                const res = await fetch(checkStatusUrl, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const data = await res.json();

                if (data.status === 'berhasil') {
                    if (pollingTimer) clearInterval(pollingTimer);
                    // Langsung alihkan ke halaman tujuan dengan notifikasi selebrasi sukses
                    window.location.href = data.redirect_url;
                    return;
                }

                if (data.status === 'gagal') {
                    if (pollingTimer) clearInterval(pollingTimer);
                    const expiredAlert = document.getElementById('payment-expired-alert');
                    if (expiredAlert) {
                        expiredAlert.textContent = data.message || '{{ __('Batas waktu pembayaran 24 jam telah berakhir. Status donasi berubah menjadi GAGAL.') }}';
                        expiredAlert.classList.remove('hidden');
                    }
                    setTimeout(() => {
                        window.location.href = data.redirect_url || @js($backUrl);
                    }, 2000);
                    return;
                }
            } catch (err) {
                console.error('Error auto check status:', err);
            } finally {
                isChecking = false;
            }
        }

        // Jalankan polling otomatis setiap 3.5 detik
        pollingTimer = setInterval(cekStatusOtomatis, 3500);

        // Salin Teks ke Clipboard
        function salinTeks(text, buttonEl) {
            if (!text) return;
            navigator.clipboard.writeText(text).then(() => {
                const span = buttonEl.querySelector('span');
                const original = span ? span.textContent : buttonEl.textContent;
                if (span) {
                    span.textContent = '{{ __('Tersalin!') }}';
                } else {
                    buttonEl.textContent = '{{ __('Tersalin!') }}';
                }
                setTimeout(() => {
                    if (span) {
                        span.textContent = original;
                    } else {
                        buttonEl.textContent = original;
                    }
                }, 1800);
            }).catch(err => {
                console.error('Gagal menyalin:', err);
            });
        }

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (pollingTimer) clearInterval(pollingTimer);
                window.location.href = @js($backUrl);
            }
        });
    </script>

@endsection
