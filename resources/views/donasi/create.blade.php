@extends('layouts.app')

@section('content')

    <main class="bg-[#f8faf9] min-h-screen text-gray-900">

        <div class="max-w-[1320px] mx-auto px-4 lg:px-6 py-10">

            <form id="form-donasi" action="{{ route('donasi.store') }}" method="POST">
                @csrf
                <input type="hidden" name="kampanye_id" value="{{ $kampanye->id }}">

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    {{-- LEFT COLUMN --}}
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
                                @foreach([50000, 100000, 250000, 500000, 1000000] as $nominal)
                                    <button type="button" onclick="setNominal({{ $nominal }})"
                                        class="nominal-btn py-3.5 px-4 rounded-xl border border-gray-200 font-bold text-gray-800 hover:border-[#134F4F] hover:bg-[#F2FAF8] transition-all text-center">
                                        Rp {{ number_format($nominal, 0, ',', '.') }}
                                    </button>
                                @endforeach
                            </div>

                            <label for="nominal" class="block text-sm font-bold text-gray-700 mb-2">
                                {{ __('Atau masukkan nominal khusus') }}
                            </label>

                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 font-semibold text-gray-400">
                                    Rp
                                </span>
                                <input id="nominal-display" type="text" inputmode="numeric"
                                    class="w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#134F4F] focus:border-[#134F4F] text-base font-semibold text-gray-900"
                                    placeholder="100.000">
                                <input id="nominal" type="hidden" name="jumlah_donasi" min="10000" required>
                            </div>

                            <p class="text-xs text-gray-400 mt-2 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ __('Minimum donasi Rp10.000') }}
                            </p>
                        </section>

                        {{-- 2. METODE PEMBAYARAN (SEMUA JADI SATU DI HALAMAN) --}}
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

                            {{-- Sub-grup: Transfer Virtual Account --}}
                            <div class="mb-6">
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">
                                    {{ __('Virtual Account (Cek Otomatis)') }}
                                </p>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    {{-- BCA --}}
                                    <label class="cursor-pointer block">
                                        <input type="radio" name="metode_pembayaran" value="BCA Virtual Account" class="hidden peer" checked>
                                        <div class="border border-gray-200 rounded-xl p-4 peer-checked:border-[#134F4F] peer-checked:bg-[#F2FAF8] peer-checked:ring-1 peer-checked:ring-[#134F4F] transition-all hover:border-gray-300 flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-700 font-bold text-xs flex items-center justify-center border border-blue-100">
                                                    BCA
                                                </div>
                                                <div>
                                                    <p class="font-bold text-sm text-gray-900">BCA Virtual Account</p>
                                                    <p class="text-xs text-gray-500">Verifikasi instan 24 jam</p>
                                                </div>
                                            </div>
                                            <span class="hidden peer-checked:flex w-5 h-5 rounded-full bg-[#134F4F] text-white items-center justify-center text-xs">✓</span>
                                        </div>
                                    </label>

                                    {{-- Mandiri --}}
                                    <label class="cursor-pointer block">
                                        <input type="radio" name="metode_pembayaran" value="Mandiri Virtual Account" class="hidden peer">
                                        <div class="border border-gray-200 rounded-xl p-4 peer-checked:border-[#134F4F] peer-checked:bg-[#F2FAF8] peer-checked:ring-1 peer-checked:ring-[#134F4F] transition-all hover:border-gray-300 flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-lg bg-yellow-50 text-yellow-800 font-bold text-xs flex items-center justify-center border border-yellow-100">
                                                    MDR
                                                </div>
                                                <div>
                                                    <p class="font-bold text-sm text-gray-900">Mandiri Virtual Account</p>
                                                    <p class="text-xs text-gray-500">Livin' & ATM Mandiri</p>
                                                </div>
                                            </div>
                                            <span class="hidden peer-checked:flex w-5 h-5 rounded-full bg-[#134F4F] text-white items-center justify-center text-xs">✓</span>
                                        </div>
                                    </label>

                                    {{-- BNI --}}
                                    <label class="cursor-pointer block">
                                        <input type="radio" name="metode_pembayaran" value="BNI Virtual Account" class="hidden peer">
                                        <div class="border border-gray-200 rounded-xl p-4 peer-checked:border-[#134F4F] peer-checked:bg-[#F2FAF8] peer-checked:ring-1 peer-checked:ring-[#134F4F] transition-all hover:border-gray-300 flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-lg bg-orange-50 text-orange-700 font-bold text-xs flex items-center justify-center border border-orange-100">
                                                    BNI
                                                </div>
                                                <div>
                                                    <p class="font-bold text-sm text-gray-900">BNI Virtual Account</p>
                                                    <p class="text-xs text-gray-500">BNI Mobile & ATM</p>
                                                </div>
                                            </div>
                                            <span class="hidden peer-checked:flex w-5 h-5 rounded-full bg-[#134F4F] text-white items-center justify-center text-xs">✓</span>
                                        </div>
                                    </label>

                                    {{-- BRI --}}
                                    <label class="cursor-pointer block">
                                        <input type="radio" name="metode_pembayaran" value="BRI Virtual Account" class="hidden peer">
                                        <div class="border border-gray-200 rounded-xl p-4 peer-checked:border-[#134F4F] peer-checked:bg-[#F2FAF8] peer-checked:ring-1 peer-checked:ring-[#134F4F] transition-all hover:border-gray-300 flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-800 font-bold text-xs flex items-center justify-center border border-blue-100">
                                                    BRI
                                                </div>
                                                <div>
                                                    <p class="font-bold text-sm text-gray-900">BRI Virtual Account (BRIVA)</p>
                                                    <p class="text-xs text-gray-500">BRImo & ATM BRI</p>
                                                </div>
                                            </div>
                                            <span class="hidden peer-checked:flex w-5 h-5 rounded-full bg-[#134F4F] text-white items-center justify-center text-xs">✓</span>
                                        </div>
                                    </label>

                                    {{-- Permata --}}
                                    <label class="cursor-pointer block">
                                        <input type="radio" name="metode_pembayaran" value="Permata Virtual Account" class="hidden peer">
                                        <div class="border border-gray-200 rounded-xl p-4 peer-checked:border-[#134F4F] peer-checked:bg-[#F2FAF8] peer-checked:ring-1 peer-checked:ring-[#134F4F] transition-all hover:border-gray-300 flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-800 font-bold text-xs flex items-center justify-center border border-emerald-100">
                                                    PMT
                                                </div>
                                                <div>
                                                    <p class="font-bold text-sm text-gray-900">Permata Virtual Account</p>
                                                    <p class="text-xs text-gray-500">PermataMobile & ATM</p>
                                                </div>
                                            </div>
                                            <span class="hidden peer-checked:flex w-5 h-5 rounded-full bg-[#134F4F] text-white items-center justify-center text-xs">✓</span>
                                        </div>
                                    </label>

                                    {{-- CIMB --}}
                                    <label class="cursor-pointer block">
                                        <input type="radio" name="metode_pembayaran" value="CIMB Virtual Account" class="hidden peer">
                                        <div class="border border-gray-200 rounded-xl p-4 peer-checked:border-[#134F4F] peer-checked:bg-[#F2FAF8] peer-checked:ring-1 peer-checked:ring-[#134F4F] transition-all hover:border-gray-300 flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-lg bg-red-50 text-red-800 font-bold text-xs flex items-center justify-center border border-red-100">
                                                    CIMB
                                                </div>
                                                <div>
                                                    <p class="font-bold text-sm text-gray-900">CIMB Niaga Virtual Account</p>
                                                    <p class="text-xs text-gray-500">OCTO Mobile & Clicks</p>
                                                </div>
                                            </div>
                                            <span class="hidden peer-checked:flex w-5 h-5 rounded-full bg-[#134F4F] text-white items-center justify-center text-xs">✓</span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            {{-- Sub-grup: E-Wallet & QRIS --}}
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">
                                    {{ __('Dompet Digital & QRIS') }}
                                </p>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    {{-- QRIS --}}
                                    <label class="cursor-pointer block">
                                        <input type="radio" name="metode_pembayaran" value="QRIS" class="hidden peer">
                                        <div class="border border-gray-200 rounded-xl p-4 peer-checked:border-[#134F4F] peer-checked:bg-[#F2FAF8] peer-checked:ring-1 peer-checked:ring-[#134F4F] transition-all hover:border-gray-300 flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-lg bg-teal-50 text-teal-800 font-bold text-xs flex items-center justify-center border border-teal-100">
                                                    QRIS
                                                </div>
                                                <div>
                                                    <p class="font-bold text-sm text-gray-900">QRIS (Semua E-Wallet & M-Banking)</p>
                                                    <p class="text-xs text-gray-500">GoPay, OVO, DANA, BCA, ShopeePay</p>
                                                </div>
                                            </div>
                                            <span class="hidden peer-checked:flex w-5 h-5 rounded-full bg-[#134F4F] text-white items-center justify-center text-xs">✓</span>
                                        </div>
                                    </label>

                                    {{-- GoPay --}}
                                    <label class="cursor-pointer block">
                                        <input type="radio" name="metode_pembayaran" value="GoPay" class="hidden peer">
                                        <div class="border border-gray-200 rounded-xl p-4 peer-checked:border-[#134F4F] peer-checked:bg-[#F2FAF8] peer-checked:ring-1 peer-checked:ring-[#134F4F] transition-all hover:border-gray-300 flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-lg bg-sky-50 text-sky-800 font-bold text-xs flex items-center justify-center border border-sky-100">
                                                    GOPAY
                                                </div>
                                                <div>
                                                    <p class="font-bold text-sm text-gray-900">GoPay</p>
                                                    <p class="text-xs text-gray-500">Scan QR atau aplikasi Gojek</p>
                                                </div>
                                            </div>
                                            <span class="hidden peer-checked:flex w-5 h-5 rounded-full bg-[#134F4F] text-white items-center justify-center text-xs">✓</span>
                                        </div>
                                    </label>

                                    {{-- ShopeePay --}}
                                    <label class="cursor-pointer block">
                                        <input type="radio" name="metode_pembayaran" value="ShopeePay" class="hidden peer">
                                        <div class="border border-gray-200 rounded-xl p-4 peer-checked:border-[#134F4F] peer-checked:bg-[#F2FAF8] peer-checked:ring-1 peer-checked:ring-[#134F4F] transition-all hover:border-gray-300 flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-lg bg-orange-50 text-orange-600 font-bold text-xs flex items-center justify-center border border-orange-100">
                                                    SPAY
                                                </div>
                                                <div>
                                                    <p class="font-bold text-sm text-gray-900">ShopeePay</p>
                                                    <p class="text-xs text-gray-500">Aplikasi Shopee / QRIS</p>
                                                </div>
                                            </div>
                                            <span class="hidden peer-checked:flex w-5 h-5 rounded-full bg-[#134F4F] text-white items-center justify-center text-xs">✓</span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </section>

                        {{-- 3. PESAN & DUKUNGAN --}}
                        <section class="bg-white rounded-2xl shadow-sm p-6 sm:p-8 border border-gray-100">
                            <div class="flex items-center gap-3.5 mb-6">
                                <span class="w-8 h-8 rounded-full bg-[#134F4F] text-white flex items-center justify-center font-bold text-sm">
                                    3
                                </span>
                                <h2 class="text-xl font-bold text-gray-900">
                                    {{ __('Pesan & Dukungan') }}
                                </h2>
                            </div>

                            <div class="flex items-center justify-between mb-6 pb-6 border-b border-gray-100">
                                <div>
                                    <p class="font-semibold text-gray-900 text-sm">
                                        {{ __('Sembunyikan nama saya (Anonim)') }}
                                    </p>
                                    <p class="text-xs text-gray-400 mt-0.5">
                                        {{ __('Nama Anda akan disamarkan pada daftar donatur publik') }}
                                    </p>
                                </div>

                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="anonim" value="1" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#134F4F]"></div>
                                </label>
                            </div>

                            <label for="pesan" class="block font-semibold text-gray-700 text-sm mb-2">
                                {{ __('Beri Pesan atau Doa (Opsional)') }}
                            </label>

                            <textarea id="pesan" name="pesan" rows="4" maxlength="500"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#134F4F] focus:border-[#134F4F] text-sm text-gray-900"
                                placeholder="{{ __('Tuliskan doa atau dukungan terbaikmu untuk penerima manfaat kampanye ini...') }}"></textarea>
                        </section>

                        <button id="btn-submit-donasi" type="submit"
                            class="w-full bg-[#134F4F] hover:bg-[#0c4444] text-white font-bold text-base py-4 rounded-xl shadow-sm transition-all flex items-center justify-center gap-2 cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            <span>{{ __('Lanjut Pembayaran') }}</span>
                        </button>

                    </div>

                    {{-- RIGHT COLUMN: RINGKASAN KAMPANYE --}}
                    <aside class="space-y-6">
                        <div class="bg-white rounded-2xl shadow-sm overflow-hidden sticky top-24 border border-gray-100">
                            @if ($kampanye->gambar)
                                <img src="{{ asset('storage/' . $kampanye->gambar) }}" alt="{{ $kampanye->judul }}" class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-400 text-sm">
                                    {{ __('Tidak ada gambar') }}
                                </div>
                            @endif

                            <div class="p-6">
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
                            </div>
                        </div>
                    </aside>

                </div>
            </form>

        </div>

    </main>

    {{-- ================================================================ --}}
    {{-- MODAL POP-UP INSTRUKSI PEMBAYARAN (DESAIN SENADA & PAS DI WEB)    --}}
    {{-- ================================================================ --}}
    <div id="modal-instruksi-pembayaran"
         class="fixed inset-0 z-[999] hidden items-center justify-center p-4 transition-all duration-200"
         style="background: rgba(0, 0, 0, 0.55); backdrop-filter: blur(4px);"
         role="dialog" aria-modal="true">

        <div class="relative bg-white w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-3xl shadow-2xl p-6 sm:p-8 animate-in fade-in zoom-in-95 duration-150">

            {{-- Header Modal --}}
            <div class="flex items-center gap-3.5 mb-5">
                <div class="w-12 h-12 rounded-2xl bg-[#D8F0EC] text-[#134F4F] flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="text-xl font-bold text-gray-900">{{ __('Instruksi Pembayaran') }}</h3>
                    <p class="text-xs text-gray-500 mt-0.5">{{ __('Selesaikan donasi Anda sebelum batas waktu') }}</p>
                </div>
                {{-- Close Button --}}
                <button type="button" onclick="tutupModalInstruksi()"
                        aria-label="Tutup"
                        class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-500 flex items-center justify-center transition-colors cursor-pointer flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Countdown Timer Batas Pembayaran (Maks. 24 Jam) --}}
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
                    <span id="modal-pay-timer" class="font-mono text-sm sm:text-base font-extrabold text-amber-900 bg-white px-2.5 py-1 rounded-xl border border-amber-200 shadow-xs inline-block">23:59:59</span>
                </div>
            </div>

            {{-- Box Info Detail Pembayaran --}}
            <div class="bg-[#F2FAF8] border border-[#d2ebe4] rounded-2xl p-5 mb-5 space-y-4">

                {{-- Baris: Total Nominal --}}
                <div class="flex items-center justify-between pb-3 border-b border-[#d2ebe4]">
                    <div>
                        <p class="text-xs text-gray-500 font-medium">{{ __('Total Donasi') }}</p>
                        <p id="modal-pay-nominal" class="text-2xl font-extrabold text-[#134F4F] mt-0.5">Rp0</p>
                    </div>
                    <button type="button" onclick="salinTeks(document.getElementById('modal-pay-nominal-raw').value, this)"
                            class="px-3 py-1.5 rounded-lg bg-white border border-[#134F4F]/30 hover:bg-[#134F4F] hover:text-white text-xs font-semibold text-[#134F4F] transition-colors cursor-pointer flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        <span>{{ __('Salin') }}</span>
                    </button>
                    <input type="hidden" id="modal-pay-nominal-raw" value="">
                </div>

                {{-- Baris: Metode Pembayaran --}}
                <div class="flex items-center justify-between text-xs">
                    <span class="text-gray-500">{{ __('Metode Pilihan') }}</span>
                    <span id="modal-pay-metode" class="font-bold text-gray-800 bg-white px-2.5 py-1 rounded-md border border-gray-200">-</span>
                </div>

                {{-- Virtual Account Number (Jika ada) --}}
                <div id="section-va" class="hidden bg-white rounded-xl p-4 border border-gray-200">
                    <div class="flex items-center justify-between mb-1.5">
                        <p class="text-xs text-gray-500 font-semibold" id="label-bank-va">{{ __('Nomor Virtual Account') }}</p>
                        <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">Otomatis</span>
                    </div>
                    <div class="flex items-center gap-2 mt-2 min-w-0">
                        <span id="modal-pay-va" class="font-mono text-base font-extrabold text-gray-900 tracking-wider select-all break-all min-w-0 flex-1"></span>
                        <button type="button" onclick="salinTeks(document.getElementById('modal-pay-va').textContent, this)"
                                class="px-3 py-1.5 rounded-lg bg-[#134F4F] text-white hover:bg-[#0c4444] text-xs font-bold transition-colors cursor-pointer flex items-center gap-1 flex-shrink-0">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            <span>{{ __('Salin VA') }}</span>
                        </button>
                    </div>
                    <p class="text-[11px] text-gray-400 mt-2">
                        {{ __('Nama Akun: BeriPeduli / Merchant Midtrans') }}
                    </p>
                </div>

                {{-- Mandiri Bill Key & Biller Code (Khusus Mandiri) --}}
                <div id="section-mandiri" class="hidden bg-white rounded-xl p-4 border border-gray-200 space-y-3">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs text-gray-500">{{ __('Kode Perusahaan (Biller Code)') }}</span>
                            <button type="button" onclick="salinTeks(document.getElementById('modal-pay-billcode').textContent, this)" class="text-xs text-[#134F4F] font-bold hover:underline">Salin</button>
                        </div>
                        <span id="modal-pay-billcode" class="font-mono text-base font-bold text-gray-900">70012</span>
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs text-gray-500">{{ __('Nomor Pembayaran (Bill Key)') }}</span>
                            <button type="button" onclick="salinTeks(document.getElementById('modal-pay-billkey').textContent, this)" class="text-xs text-[#134F4F] font-bold hover:underline">Salin</button>
                        </div>
                        <span id="modal-pay-billkey" class="font-mono text-base font-bold text-gray-900 select-all"></span>
                    </div>
                </div>

                {{-- QRIS Code (Jika ada) --}}
                <div id="section-qris" class="hidden bg-white rounded-xl p-4 border border-gray-200 text-center">
                    <p class="text-xs font-bold text-gray-700 mb-2">{{ __('Scan QRIS untuk Membayar') }}</p>
                    <div class="w-48 h-48 mx-auto bg-gray-50 rounded-xl border border-gray-200 p-2 flex items-center justify-center">
                        <img id="modal-pay-qr-img" src="" alt="QRIS Code" class="w-full h-full object-contain rounded-lg">
                    </div>
                    <p class="text-xs text-gray-500 mt-2.5">
                        {{ __('Buka aplikasi GoPay, OVO, DANA, BCA Mobile, atau aplikasi QRIS apa saja lalu scan kode di atas.') }}
                    </p>
                </div>

                {{-- Order ID --}}
                <div class="flex items-center justify-between text-[11px] text-gray-400 pt-1">
                    <span>{{ __('Order ID') }}</span>
                    <span id="modal-pay-orderid" class="font-mono select-all"></span>
                </div>

            </div>

            {{-- Alert Pembayaran Kedaluwarsa / Gagal --}}
            <div id="create-pay-expired-alert" class="hidden mt-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs font-semibold text-red-700 text-center">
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

    {{-- ================================================================ --}}
    {{-- MODAL ESTETIK PERINGATAN NOMINAL MINIMUM (SWEET ALERT STYLE)     --}}
    {{-- ================================================================ --}}
    <div id="modal-nominal-warning"
         class="fixed inset-0 z-[1000] hidden items-center justify-center p-4 transition-all duration-200"
         style="background: rgba(0, 0, 0, 0.55); backdrop-filter: blur(4px);"
         role="dialog" aria-modal="true">

        <div class="relative bg-white w-full max-w-sm rounded-3xl shadow-2xl p-6 sm:p-7 text-center animate-in fade-in zoom-in-95 duration-150">
            {{-- Warning Icon Estetik --}}
            <div class="w-16 h-16 rounded-2xl bg-amber-50 border border-amber-100 text-amber-500 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                          d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>

            <h3 class="text-xl font-bold text-gray-900 mb-1.5">{{ __('Nominal Belum Sesuai') }}</h3>
            <p class="text-xs sm:text-sm text-gray-500 leading-relaxed mb-6">
                {{ __('Minimum donasi adalah') }} <span class="font-bold text-[#134F4F]">Rp 10.000</span>.<br>
                {{ __('Silakan masukkan nominal minimal Rp 10.000 atau pilih nominal yang tersedia.') }}
            </p>

            <button type="button" onclick="tutupModalNominalWarning()"
                    class="w-full bg-[#134F4F] hover:bg-[#0c4444] text-white font-bold py-3 px-5 rounded-xl text-sm transition-colors cursor-pointer shadow-sm">
                {{ __('Mengerti, Saya Ubah') }}
            </button>
        </div>
    </div>

    {{-- SweetAlert2 CDN untuk animasi & popup modern --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Script interaktif --}}
    <script>
        let currentDonasiData = null;
        let countdownInterval = null;

        function startCountdown(expiresAtIso) {
            if (countdownInterval) clearInterval(countdownInterval);

            const timerEl = document.getElementById('modal-pay-timer');
            if (!timerEl) return;
            timerEl.classList.remove('text-red-600');

            const targetTime = expiresAtIso ? new Date(expiresAtIso).getTime() : Date.now() + 24 * 3600 * 1000;

            function tick() {
                const now = Date.now();
                const diff = targetTime - now;

                if (diff <= 0) {
                    timerEl.textContent = '00:00:00';
                    timerEl.classList.add('text-red-600');
                    if (countdownInterval) clearInterval(countdownInterval);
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
                countdownInterval = setInterval(tick, 1000);
            }
        }

        function formatRibuan(val) {
            return val.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function setNominal(value) {
            const disp = document.getElementById('nominal-display');
            disp.classList.remove('border-rose-400', 'ring-2', 'ring-rose-200');
            document.getElementById('nominal').value = value;
            disp.value = formatRibuan(String(value));
            document.querySelectorAll('.nominal-btn').forEach(btn => {
                btn.classList.remove('border-[#134F4F]', 'bg-[#F2FAF8]');
            });
            if (window.event && window.event.currentTarget) {
                window.event.currentTarget.classList.add('border-[#134F4F]', 'bg-[#F2FAF8]');
            }
        }

        document.getElementById('nominal-display').addEventListener('input', function () {
            this.classList.remove('border-rose-400', 'ring-2', 'ring-rose-200');
            const raw = this.value.replace(/\./g, '');
            this.value = formatRibuan(this.value);
            document.getElementById('nominal').value = raw || '';
            // Reset pilihan preset
            document.querySelectorAll('.nominal-btn').forEach(btn => btn.classList.remove('border-[#134F4F]', 'bg-[#F2FAF8]'));
        });

        // Tampilkan Modal Peringatan Nominal (SweetAlert2 atau Custom Modal)
        function showNominalAlert() {
            const disp = document.getElementById('nominal-display');
            disp.classList.add('border-rose-400', 'ring-2', 'ring-rose-200');

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: '{{ __('Nominal Belum Sesuai') }}',
                    html: `
                        <div class="text-sm text-gray-600 mt-2">
                            {{ __('Minimum donasi untuk kampanye ini adalah') }}
                            <span class="font-bold text-[#134F4F]">Rp 10.000</span>.
                            <br class="hidden sm:inline">
                            {{ __('Silakan masukkan nominal minimal Rp 10.000 atau pilih nominal yang tersedia.') }}
                        </div>
                    `,
                    confirmButtonText: '{{ __('Mengerti, Saya Ubah') }}',
                    confirmButtonColor: '#134F4F',
                    buttonsStyling: true,
                    customClass: {
                        popup: 'rounded-3xl shadow-2xl p-6 sm:p-7',
                        title: 'text-xl font-bold text-gray-900',
                        confirmButton: 'rounded-xl px-6 py-3 font-bold text-sm shadow-sm cursor-pointer'
                    }
                }).then(() => {
                    disp.focus();
                    disp.select();
                });
            } else {
                bukaModalNominalWarning();
            }
        }

        function bukaModalNominalWarning() {
            const modal = document.getElementById('modal-nominal-warning');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }
        }

        function tutupModalNominalWarning() {
            const modal = document.getElementById('modal-nominal-warning');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.style.overflow = '';
            }
            const disp = document.getElementById('nominal-display');
            disp.focus();
            disp.select();
        }

        function showGenericError(title, msg) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: title,
                    text: msg,
                    confirmButtonText: '{{ __('Tutup') }}',
                    confirmButtonColor: '#134F4F',
                    customClass: {
                        popup: 'rounded-3xl shadow-2xl p-6',
                        title: 'text-lg font-bold text-gray-900',
                        confirmButton: 'rounded-xl px-5 py-2.5 font-bold text-sm cursor-pointer'
                    }
                });
            } else {
                alert(msg);
            }
        }

        // Handle Submit Form Donasi via AJAX
        document.getElementById('form-donasi').addEventListener('submit', async function (e) {
            e.preventDefault();

            const nominalInput = document.getElementById('nominal');
            const nominalVal = Number(nominalInput.value);

            if (!nominalVal || nominalVal < 10000) {
                showNominalAlert();
                return;
            }

            const btn = document.getElementById('btn-submit-donasi');
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = `
                <svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
                <span>{{ __('Menyiapkan pembayaran...') }}</span>
            `;

            const formData = new FormData(this);

            try {
                const response = await fetch('{{ route('donasi.store') }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: formData
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    showGenericError('{{ __('Gagal Menyiapkan Pembayaran') }}', data.error || '{{ __('Silakan coba beberapa saat lagi.') }}');
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                    return;
                }

                currentDonasiData = data;
                bukaModalInstruksi(data);

            } catch (err) {
                console.error(err);
                showGenericError('{{ __('Gagal Menyiapkan Pembayaran') }}', '{{ __('Terjadi kendala koneksi. Silakan periksa jaringan dan coba lagi.') }}');
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            }
        });

        // Polling Cek Status Pembayaran Otomatis
        let createPollTimer = null;

        async function cekStatusOtomatis() {
            if (!currentDonasiData || !currentDonasiData.check_status_url) return;

            try {
                const res = await fetch(currentDonasiData.check_status_url, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const result = await res.json();

                if (result.status === 'berhasil') {
                    if (createPollTimer) clearInterval(createPollTimer);
                    window.location.href = result.redirect_url;
                    return;
                }

                if (result.status === 'gagal') {
                    if (createPollTimer) clearInterval(createPollTimer);
                    if (countdownInterval) clearInterval(countdownInterval);
                    const expiredAlert = document.getElementById('create-pay-expired-alert');
                    if (expiredAlert) {
                        expiredAlert.textContent = result.message || '{{ __('Batas waktu pembayaran 24 jam telah berakhir. Status donasi berubah menjadi GAGAL.') }}';
                        expiredAlert.classList.remove('hidden');
                    }
                }
            } catch (err) {
                console.error('Error auto check status:', err);
            }
        }

        // Buka Modal Instruksi Pembayaran
        function bukaModalInstruksi(data) {
            document.getElementById('modal-pay-nominal').textContent = data.jumlah_format;
            document.getElementById('modal-pay-nominal-raw').value = data.jumlah_donasi;
            document.getElementById('modal-pay-metode').textContent = data.metode_pembayaran;
            document.getElementById('modal-pay-orderid').textContent = data.order_id;

            // Reset section
            document.getElementById('section-va').classList.add('hidden');
            document.getElementById('section-mandiri').classList.add('hidden');
            document.getElementById('section-qris').classList.add('hidden');
            const expiredAlert = document.getElementById('create-pay-expired-alert');
            if (expiredAlert) expiredAlert.classList.add('hidden');

            // Virtual Account biasa (BCA, BNI, BRI, Permata, CIMB)
            if (data.va_number && !data.bill_code) {
                document.getElementById('modal-pay-va').textContent = data.va_number;
                document.getElementById('label-bank-va').textContent = 'Nomor Virtual Account ' + (data.bank || '');
                document.getElementById('section-va').classList.remove('hidden');
            }

            // Mandiri E-Channel
            if (data.bill_code) {
                document.getElementById('modal-pay-billcode').textContent = data.bill_code;
                document.getElementById('modal-pay-billkey').textContent = data.va_number;
                document.getElementById('section-mandiri').classList.remove('hidden');
            }

            // QRIS
            if (data.qr_url) {
                document.getElementById('modal-pay-qr-img').src = data.qr_url;
                document.getElementById('section-qris').classList.remove('hidden');
            }

            // Mulai countdown timer batas waktu 24 jam
            startCountdown(data.expires_at);

            // Mulai polling cek status otomatis setiap 3.5 detik
            if (createPollTimer) clearInterval(createPollTimer);
            createPollTimer = setInterval(cekStatusOtomatis, 3500);

            const modal = document.getElementById('modal-instruksi-pembayaran');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function tutupModalInstruksi() {
            if (countdownInterval) clearInterval(countdownInterval);
            if (createPollTimer) clearInterval(createPollTimer);
            const modal = document.getElementById('modal-instruksi-pembayaran');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
            document.body.style.overflow = '';
        }

        // Salin Teks ke Clipboard dengan Feedback Visual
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
    </script>

@endsection
