@extends('layouts.app')

@section('content')

<style>
    @keyframes heroFloatSlow {
        0%, 100% {
            transform: translate3d(0, 0, 0);
        }
        50% {
            transform: translate3d(0, -8px, 0);
        }
    }

    @keyframes heroFadeUp {
        from {
            opacity: 0;
            transform: translate3d(0, 18px, 0);
        }
        to {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
    }

    @media (prefers-reduced-motion: no-preference) {
        .hero-animate-in {
            animation: heroFadeUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .hero-float-1 {
            animation: heroFadeUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) 0.08s both,
                       heroFloatSlow 6s ease-in-out 0.8s infinite;
        }

        .hero-float-2 {
            animation: heroFadeUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) 0.16s both,
                       heroFloatSlow 6.8s ease-in-out 1.4s infinite;
        }

        .hero-float-3 {
            animation: heroFadeUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) 0.12s both,
                       heroFloatSlow 6.4s ease-in-out 1.1s infinite;
        }

        .hero-float-4 {
            animation: heroFadeUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) 0.2s both,
                       heroFloatSlow 7.2s ease-in-out 1.7s infinite;
        }

        .hero-pillar-card:hover {
            animation-play-state: paused;
        }

        html.js-reveal .scroll-reveal {
            opacity: 0;
            transform: translate3d(0, 22px, 0);
            transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }

        html.js-reveal .scroll-reveal.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
    }
</style>

<main class="bg-[#f1f1f1] overflow-x-clip">


    {{-- ================= HERO ================= --}}

    <section id="tentang-hero" class="relative flex min-h-[calc(100vh-64px)] items-center overflow-hidden bg-gradient-to-b from-[#eef4f3] via-[#f4f7f6] to-[#f1f1f1] px-4 py-12 lg:px-10">

        {{-- DEKORASI LATAR: AMBIENT GLOW & PETA INDONESIA SAMAR --}}
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div id="hero-orb-teal"
                 class="absolute -top-24 left-1/2 h-[420px] w-[420px] -translate-x-1/2 rounded-full bg-[#105b59]/10 blur-3xl transition-transform duration-300 ease-out"></div>
            <div id="hero-orb-gold"
                 class="absolute bottom-4 left-1/2 h-[260px] w-[520px] -translate-x-1/2 rounded-full bg-[#fbbd32]/15 blur-3xl transition-transform duration-300 ease-out"></div>
            <img src="{{ asset('images/home/indonesia-map.png') }}"
                 alt=""
                 class="absolute left-1/2 top-1/2 w-[780px] max-w-none -translate-x-1/2 -translate-y-1/2 opacity-[0.07] select-none">
        </div>

        <div class="relative z-10 mx-auto grid w-full max-w-[1320px] items-center gap-8 lg:grid-cols-12 lg:gap-7">

            {{-- SISI KIRI HERO (2 KARTU INTERAKTIF) --}}
            <div class="order-2 grid grid-cols-2 gap-3 sm:gap-4 lg:order-1 lg:col-span-3 lg:grid-cols-1 lg:gap-5">

                <button type="button"
                        data-pillar="0"
                        class="hero-pillar-card hero-float-1 group cursor-pointer rounded-2xl border border-white/80 bg-white/80 p-4 text-left shadow-lg shadow-[#105b59]/5 backdrop-blur-md transition duration-300 hover:-translate-y-1 hover:border-[#105b59]/30 hover:bg-white hover:shadow-xl hover:shadow-[#105b59]/10 focus:outline-none">
                    <div class="flex items-center justify-between gap-2">
                        <div class="pillar-icon flex h-9 w-9 items-center justify-center rounded-xl bg-[#D8F0EC] text-[#105b59] transition-colors duration-300 group-hover:bg-[#105b59] group-hover:text-white">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                        <span class="rounded-full bg-[#fbbd32]/25 px-2.5 py-0.5 text-[11px] font-bold text-[#105b59]">01</span>
                    </div>
                    <h3 class="mt-3 text-xs font-bold text-gray-800 sm:text-sm">
                        {{ __('Kampanye Terverifikasi') }}
                    </h3>
                    <p class="mt-1 text-[11px] leading-relaxed text-gray-500 sm:text-xs">
                        {{ __('Diperiksa admin sebelum tayang ke publik.') }}
                    </p>
                </button>

                <button type="button"
                        data-pillar="1"
                        class="hero-pillar-card hero-float-2 group cursor-pointer rounded-2xl border border-white/80 bg-white/80 p-4 text-left shadow-lg shadow-[#105b59]/5 backdrop-blur-md transition duration-300 hover:-translate-y-1 hover:border-[#105b59]/30 hover:bg-white hover:shadow-xl hover:shadow-[#105b59]/10 focus:outline-none lg:ml-6">
                    <div class="flex items-center justify-between gap-2">
                        <div class="pillar-icon flex h-9 w-9 items-center justify-center rounded-xl bg-[#D8F0EC] text-[#105b59] transition-colors duration-300 group-hover:bg-[#105b59] group-hover:text-white">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                            </svg>
                        </div>
                        <span class="rounded-full bg-[#fbbd32]/25 px-2.5 py-0.5 text-[11px] font-bold text-[#105b59]">02</span>
                    </div>
                    <h3 class="mt-3 text-xs font-bold text-gray-800 sm:text-sm">
                        {{ __('Pembayaran Otomatis') }}
                    </h3>
                    <p class="mt-1 text-[11px] leading-relaxed text-gray-500 sm:text-xs">
                        {{ __('VA & QRIS terkonfirmasi otomatis oleh sistem.') }}
                    </p>
                </button>

            </div>

            {{-- TENGAH: HERO UTAMA --}}
            <div class="hero-animate-in order-1 mx-auto max-w-[620px] text-center lg:order-2 lg:col-span-6">

                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#fbbd32] px-4 py-1 text-[11px] font-bold tracking-wider text-[#105b59] shadow-sm">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#105b59] animate-pulse"></span>
                    {{ __('MISI KEMANUSIAAN') }}
                </span>

                <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-[#105b59] sm:text-4xl lg:text-[42px]">
                    {{ __('Tentang BeriPeduli') }}
                </h1>

                <p class="mx-auto mt-3 max-w-[540px] text-sm leading-relaxed text-gray-600 sm:text-[15px]">
                    {{ __('Kami hadir untuk menjembatani kepedulian Anda dengan mereka yang membutuhkan, mulai dari bantuan medis, pendidikan, hingga kesejahteraan sosial. Melalui platform yang transparan, cepat, dan terpercaya, setiap bantuan Anda menjadi pilar kebangkitan bagi sesama.') }}
                </p>

                <div class="mt-6">
                    <a href="#visi-misi" id="learn-more-button"
                        class="inline-flex items-center gap-2 rounded-full
                        bg-[#105b59] px-7 py-3 text-sm font-semibold text-white shadow-md shadow-[#105b59]/20
                        transition duration-300 hover:-translate-y-0.5 hover:bg-[#0c4a3d] hover:shadow-lg active:scale-95">
                        {{ __('Pelajari Lebih Lanjut') }}

                        <svg class="h-3.5 w-3.5 animate-bounce" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5L12 21m0 0l-7.5-7.5M12 21V3" />
                        </svg>
                    </a>
                </div>

            </div>

            {{-- SISI KANAN HERO (2 KARTU INTERAKTIF) --}}
            <div class="order-3 grid grid-cols-2 gap-3 sm:gap-4 lg:col-span-3 lg:grid-cols-1 lg:gap-5">

                <button type="button"
                        data-pillar="2"
                        class="hero-pillar-card hero-float-3 group cursor-pointer rounded-2xl border border-white/80 bg-white/80 p-4 text-left shadow-lg shadow-[#105b59]/5 backdrop-blur-md transition duration-300 hover:-translate-y-1 hover:border-[#105b59]/30 hover:bg-white hover:shadow-xl hover:shadow-[#105b59]/10 focus:outline-none lg:mr-6">
                    <div class="flex items-center justify-between gap-2">
                        <div class="pillar-icon flex h-9 w-9 items-center justify-center rounded-xl bg-[#D8F0EC] text-[#105b59] transition-colors duration-300 group-hover:bg-[#105b59] group-hover:text-white">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                            </svg>
                        </div>
                        <span class="rounded-full bg-[#fbbd32]/25 px-2.5 py-0.5 text-[11px] font-bold text-[#105b59]">03</span>
                    </div>
                    <h3 class="mt-3 text-xs font-bold text-gray-800 sm:text-sm">
                        {{ __('Penarikan Aman') }}
                    </h3>
                    <p class="mt-1 text-[11px] leading-relaxed text-gray-500 sm:text-xs">
                        {{ __('Dana dicairkan ke rekening resmi terverifikasi.') }}
                    </p>
                </button>

                <button type="button"
                        data-pillar="3"
                        class="hero-pillar-card hero-float-4 group cursor-pointer rounded-2xl border border-white/80 bg-white/80 p-4 text-left shadow-lg shadow-[#105b59]/5 backdrop-blur-md transition duration-300 hover:-translate-y-1 hover:border-[#105b59]/30 hover:bg-white hover:shadow-xl hover:shadow-[#105b59]/10 focus:outline-none">
                    <div class="flex items-center justify-between gap-2">
                        <div class="pillar-icon flex h-9 w-9 items-center justify-center rounded-xl bg-[#D8F0EC] text-[#105b59] transition-colors duration-300 group-hover:bg-[#105b59] group-hover:text-white">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                            </svg>
                        </div>
                        <span class="rounded-full bg-[#fbbd32]/25 px-2.5 py-0.5 text-[11px] font-bold text-[#105b59]">04</span>
                    </div>
                    <h3 class="mt-3 text-xs font-bold text-gray-800 sm:text-sm">
                        {{ __('Bukti Transparan') }}
                    </h3>
                    <p class="mt-1 text-[11px] leading-relaxed text-gray-500 sm:text-xs">
                        {{ __('Dilengkapi struk donasi & dokumentasi penyaluran.') }}
                    </p>
                </button>

            </div>

        </div>

    </section>




    {{-- ================= VISI & MISI ================= --}}

    <section id="visi-misi" class="scroll-mt-16 bg-white py-10 lg:py-14">

        <div class="mx-auto max-w-[1320px] px-4 lg:px-10">

            <div class="grid gap-5 md:grid-cols-2">

                {{-- VISI --}}
                <article class="scroll-reveal flex flex-col justify-between rounded-2xl bg-[#105b59] p-6 text-white shadow-md transition hover:shadow-lg">

                    <div>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-[#fbbd32]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>

                        <h3 class="mt-4 text-lg font-bold">
                            {{ __('Visi Kami') }}
                        </h3>

                        <p class="mt-2 text-sm leading-relaxed text-white/90">
                            {{ __('Menjadi platform kemanusiaan digital terdepan di Indonesia yang memastikan setiap individu yang membutuhkan mendapatkan uluran tangan, membangun masyarakat yang peduli, tangguh, dan saling berempati.') }}
                        </p>
                    </div>

                </article>

                {{-- MISI --}}
                <article class="scroll-reveal flex flex-col justify-between rounded-2xl bg-[#105b59] p-6 text-white shadow-md transition hover:shadow-lg" style="transition-delay: 80ms;">

                    <div>
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-[#fbbd32]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0l2.77-.693a9 9 0 016.208.682l.108.054a9 9 0 006.086.71l3.114-.732a48.524 48.524 0 01-.005-10.499l-3.11.732a9 9 0 01-6.085-.711l-.108-.054a9 9 0 00-6.208-.682L3 4.5M3 15V4.5" />
                            </svg>
                        </div>

                        <h3 class="mt-4 text-lg font-bold">
                            {{ __('Misi Kami') }}
                        </h3>

                        <ul class="mt-2 flex flex-col gap-2.5 text-sm leading-relaxed text-white/90">

                            <li class="flex gap-2.5">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#fbbd32]" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                <span>{{ __('Menyediakan akses donasi yang cepat, aman, dan 100% transparan.') }}</span>
                            </li>

                            <li class="flex gap-2.5">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#fbbd32]" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                <span>{{ __('Berkolaborasi dengan lembaga kemanusiaan terpercaya untuk distribusi bantuan yang efektif.') }}</span>
                            </li>

                            <li class="flex gap-2.5">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#fbbd32]" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                <span>{{ __('Meningkatkan kesadaran masyarakat akan pentingnya gotong royong dalam berbagai aksi kemanusiaan dan sosial.') }}</span>
                            </li>

                        </ul>
                    </div>

                </article>

            </div>

        </div>

    </section>




    {{-- ================= NILAI INTI ================= --}}

    <section class="bg-[#f1f1f1] py-8 lg:py-10">

        <div class="mx-auto max-w-[1320px] px-4 text-center lg:px-10">

            <h2 class="text-lg lg:text-xl font-bold text-gray-800">
                {{ __('Nilai Inti Kami') }}
            </h2>

            <p class="mx-auto mt-1 max-w-md text-xs sm:text-sm text-gray-500">
                {{ __('Prinsip yang membimbing setiap langkah kami dalam menyampaikan amanah Anda.') }}
            </p>

            <div class="mt-6 grid gap-4 md:grid-cols-3">

                {{-- TRANSPARANSI --}}
                <article class="scroll-reveal rounded-xl bg-white p-4 sm:p-5 shadow-xs border border-gray-100 transition hover:-translate-y-0.5 hover:shadow-md">

                    <div class="mx-auto flex h-9 w-9 items-center justify-center rounded-lg bg-[#105b59]/10 text-[#105b59]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>

                    <h3 class="mt-3 text-sm font-semibold text-gray-800">
                        {{ __('Transparansi') }}
                    </h3>

                    <p class="mt-1 text-xs leading-relaxed text-gray-500">
                        {{ __('Laporan donasi dan penyaluran dana yang dapat diakses secara real-time oleh publik.') }}
                    </p>

                </article>

                {{-- KECEPATAN --}}
                <article class="scroll-reveal rounded-xl bg-white p-4 sm:p-5 shadow-xs border border-gray-100 transition hover:-translate-y-0.5 hover:shadow-md" style="transition-delay: 80ms;">

                    <div class="mx-auto flex h-9 w-9 items-center justify-center rounded-lg bg-[#105b59]/10 text-[#105b59]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                        </svg>
                    </div>

                    <h3 class="mt-3 text-sm font-semibold text-gray-800">
                        {{ __('Kecepatan') }}
                    </h3>

                    <p class="mt-1 text-xs leading-relaxed text-gray-500">
                        {{ __('Respon cepat dalam mengumpulkan dan mendistribusikan bantuan kepada mereka yang membutuhkan sesegera mungkin.') }}
                    </p>

                </article>

                {{-- KEPEDULIAN --}}
                <article class="scroll-reveal rounded-xl bg-white p-4 sm:p-5 shadow-xs border border-gray-100 transition hover:-translate-y-0.5 hover:shadow-md" style="transition-delay: 160ms;">

                    <div class="mx-auto flex h-9 w-9 items-center justify-center rounded-lg bg-[#105b59]/10 text-[#105b59]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                        </svg>
                    </div>

                    <h3 class="mt-3 text-sm font-semibold text-gray-800">
                        {{ __('Kepedulian') }}
                    </h3>

                    <p class="mt-1 text-xs leading-relaxed text-gray-500">
                        {{ __('Menempatkan empati dan kemanusiaan di atas segalanya dalam setiap interaksi.') }}
                    </p>

                </article>

            </div>

        </div>

    </section>




    {{-- ================= CTA ================= --}}

    <section class="bg-[#f1f1f1] pb-10 lg:pb-12">

        <div class="mx-auto max-w-[1320px] px-4 lg:px-10">

            <div class="scroll-reveal rounded-xl bg-white px-5 py-7 text-center shadow-xs border border-gray-100 lg:px-8 lg:py-8">

                <h2 class="text-base sm:text-lg font-bold text-gray-800">
                    {{ __('Mari Menjadi Bagian dari Solusi') }}
                </h2>

                <p class="mx-auto mt-1.5 max-w-lg text-xs leading-relaxed text-gray-500">
                    {{ __('Kebaikan kecil Anda dapat menjadi harapan besar bagi mereka. Bergabunglah bersama ribuan donatur lainnya atau mulai galang dana untuk daerah yang membutuhkan.') }}
                </p>

                <div class="mt-5 flex flex-col items-center justify-center gap-2.5 sm:flex-row">

                    <a href="{{ route('kampanye.index') }}"
                        class="inline-flex items-center rounded-lg
                        bg-[#105b59] px-4 py-2 text-xs font-semibold text-white shadow-xs
                        transition hover:bg-[#0c4a3d]">
                        {{ __('Donasi Sekarang') }}
                    </a>

                    <a href="{{ route('kampanye.create') }}"
                        class="inline-flex items-center rounded-lg
                        border border-[#105b59] bg-white px-4 py-2 text-xs font-semibold text-[#105b59]
                        transition hover:bg-gray-50">
                        {{ __('Mulai Galang Dana') }}
                    </a>

                </div>

            </div>

        </div>

    </section>



</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // 1. Parallax Halus pada Ornamen Latar Hero Saat Mouse Bergerak
        const heroSection = document.getElementById('tentang-hero');
        const orbTeal = document.getElementById('hero-orb-teal');
        const orbGold = document.getElementById('hero-orb-gold');

        if (heroSection && orbTeal && orbGold && !prefersReducedMotion) {
            let parallaxFrame = null;
            heroSection.addEventListener('mousemove', function (e) {
                if (parallaxFrame) return;
                parallaxFrame = requestAnimationFrame(() => {
                    const rect = heroSection.getBoundingClientRect();
                    const x = (e.clientX - rect.left) / rect.width - 0.5;
                    const y = (e.clientY - rect.top) / rect.height - 0.5;

                    orbTeal.style.transform = `translate3d(calc(-50% + ${x * 28}px), ${y * 20}px, 0)`;
                    orbGold.style.transform = `translate3d(calc(-50% - ${x * 22}px), ${-y * 16}px, 0)`;
                    parallaxFrame = null;
                });
            });
        }

        // 2. Animasi Scroll Reveal pada Section Visi & Misi, Nilai Inti, dan CTA
        const revealEls = document.querySelectorAll('.scroll-reveal');
        if (revealEls.length > 0 && 'IntersectionObserver' in window && !prefersReducedMotion) {
            document.documentElement.classList.add('js-reveal');
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.14 });

            revealEls.forEach((el) => observer.observe(el));
        }

        // 3. Smooth Scroll Tombol "Pelajari Lebih Lanjut"
        const button = document.getElementById('learn-more-button');
        const target = document.getElementById('visi-misi');

        if (button && target) {
            button.addEventListener('click', function (event) {
                event.preventDefault();

                const navbar = document.querySelector('nav');
                const navHeight = navbar ? navbar.offsetHeight : 60;
                const startY = window.scrollY;
                const targetY = target.getBoundingClientRect().top + window.scrollY - navHeight;
                const distance = targetY - startY;
                const duration = 800;
                const startTime = performance.now();

                function easeInOutCubic(t) {
                    return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
                }

                function step(now) {
                    const progress = Math.min((now - startTime) / duration, 1);
                    window.scrollTo({
                        top: startY + distance * easeInOutCubic(progress),
                        behavior: 'instant',
                    });

                    if (progress < 1) {
                        requestAnimationFrame(step);
                    }
                }

                requestAnimationFrame(step);
            });
        }
    });
</script>

@endsection