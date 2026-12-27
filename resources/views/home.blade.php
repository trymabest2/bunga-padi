<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#F7FAFE">
    <meta name="description" content="Sanggar Rias Bunga Padi — Arum Safitri Make Up Artist Wonosobo. Rias pengantin, wisuda, yearbook, busana dan dekorasi sejak 2015.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sanggar Rias Bunga Padi — Arum Safitri, Wonosobo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Great+Vibes&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink: '#2E4C6A',
                        blue: '#5C82A6',
                        sage: '#98A89B',
                        paper: '#F7FAFE',
                        mist: '#E8EFF5'
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        serif: ['Cormorant Garamond', 'serif'],
                        script: ['Great Vibes', 'cursive']
                    }
                }
            }
        };
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root { color-scheme: light; scroll-behavior: smooth; }
        body { background: #F7FAFE; overflow-x: hidden; }
        [x-cloak] { display: none !important; }
        .floral-wash {
            background:
                radial-gradient(ellipse at 10% 12%, rgba(152,168,155,.13), transparent 34%),
                radial-gradient(ellipse at 90% 25%, rgba(92,130,166,.11), transparent 33%),
                #F7FAFE;
        }
        .photo-fallback {
            background: linear-gradient(145deg, #dce7ef, #eef2ed 54%, #cbd9e1);
        }
        .image-cover { object-fit: cover; }
        .thin-scrollbar::-webkit-scrollbar { display: none; }
        .thin-scrollbar { scrollbar-width: none; }
        .faq-chat-scroll { scrollbar-width: thin; scrollbar-color: #98A89B transparent; }
        .faq-chat-scroll::-webkit-scrollbar { width: 5px; }
        .faq-chat-scroll::-webkit-scrollbar-thumb { background: #98A89B; border-radius: 999px; }
        html { scroll-padding-top: 6rem; }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body class="font-sans text-ink antialiased" x-data="studioPage" @keydown.escape.window="activePackage = null">
    @php
        $whatsapp = 'https://wa.me/6281246238990';
        $bookingMessage = 'https://wa.me/6281246238990?text=Halo%20Sanggar%20Rias%20Bunga%20Padi%2C%20saya%20ingin%20tanya%20jadwal%20dan%20pricelist';
        $instagram = 'https://www.instagram.com/arum_safitribp/';
        $tiktok = 'https://www.tiktok.com/@arum_bp';
        $facebook = 'https://www.facebook.com/share/1DC2aE3hCo/';
    @endphp

    <header class="sticky top-0 z-40 border-b border-sage/30 bg-paper/90 backdrop-blur-xl">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-3 sm:px-8" aria-label="Navigasi utama">
            <a href="{{ route('home') }}#home" class="font-script text-4xl leading-none text-ink sm:text-[2.7rem]" aria-label="Bunga Padi, ke beranda">Bunga Padi</a>
            <div class="hidden items-center gap-8 text-[11px] font-semibold tracking-[.18em] text-ink/75 md:flex">
                <a class="transition hover:text-blue" href="{{ route('home') }}#home">HOME</a>
                <a class="transition hover:text-blue" href="{{ route('home') }}#about">ABOUT</a>
                <a class="transition hover:text-blue" href="{{ route('services') }}">SERVICES</a>
                <a class="transition hover:text-blue" href="{{ route('home') }}#contact">CONTACT</a>
            </div>
            <a href="{{ $bookingMessage }}" target="_blank" rel="noopener noreferrer" class="hidden rounded-full bg-ink px-6 py-3 text-[10px] font-bold tracking-[.18em] text-white transition hover:bg-blue md:inline-flex">BOOK NOW</a>
            <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-sage/50 text-ink md:hidden" @click="mobileMenu = !mobileMenu" :aria-expanded="mobileMenu.toString()" aria-label="Buka menu navigasi">
                <svg x-show="!mobileMenu" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="1.6" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg x-cloak x-show="mobileMenu" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="1.6" d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </nav>
        <div x-cloak x-show="mobileMenu" x-transition class="border-t border-sage/25 bg-paper px-5 pb-5 pt-2 md:hidden">
            <div class="flex flex-col gap-1 text-xs font-semibold tracking-[.16em]">
                <a @click="mobileMenu = false" class="rounded-lg px-3 py-3 hover:bg-mist" href="{{ route('home') }}#home">HOME</a>
                <a @click="mobileMenu = false" class="rounded-lg px-3 py-3 hover:bg-mist" href="{{ route('home') }}#about">ABOUT</a>
                <a @click="mobileMenu = false" class="rounded-lg px-3 py-3 hover:bg-mist" href="{{ route('services') }}">SERVICES</a>
                <a @click="mobileMenu = false" class="rounded-lg px-3 py-3 hover:bg-mist" href="{{ route('home') }}#contact">CONTACT</a>
                <a class="mt-2 rounded-full bg-ink px-5 py-3 text-center text-white" href="{{ $bookingMessage }}" target="_blank" rel="noopener noreferrer">BOOK NOW</a>
            </div>
        </div>
    </header>

    <main>
        @if (!request()->routeIs('services'))
        <section id="home" class="floral-wash overflow-hidden">
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 pb-14 pt-16 sm:px-8 sm:pb-20 sm:pt-24 lg:grid-cols-[1.05fr_.95fr] lg:gap-16 lg:pb-24 lg:pt-28">
                <div data-aos="fade-up" data-aos-duration="900">
                    <p class="mb-5 text-[10px] font-bold uppercase tracking-[.22em] text-blue sm:text-xs">Sanggar Rias Bunga Padi <span class="mx-1 text-sage">·</span> Sejak 2015 <span class="mx-1 text-sage">·</span> Wonosobo</p>
                    <h1 class="max-w-3xl font-serif text-5xl font-medium leading-[.99] text-ink sm:text-6xl lg:text-[5.2rem]">Wujudkan Hari Istimewamu Penuh Makna <span class="italic text-blue">&amp; Keanggunan</span> Bunga Padi</h1>
                    <p class="mt-6 max-w-xl text-sm leading-7 text-ink/70 sm:text-base sm:leading-8">Sentuhan rias pengantin, wisuda, yearbook, rias di rumah, busana/attire, hingga dekorasi acara karya Arum Safitri di Simbarejo, Selomerto, Wonosobo.</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('services') }}" class="rounded-full bg-ink px-6 py-3.5 text-xs font-semibold tracking-wide text-white transition hover:bg-blue">Lihat Pricelist &amp; Galeri <span class="ml-2">↗</span></a>
                        <a href="#contact" class="rounded-full border border-sage px-6 py-3.5 text-xs font-semibold tracking-wide text-ink transition hover:bg-white">Hubungi &amp; Sosmed</a>
                    </div>
                    <div class="mt-10 flex items-center gap-3 text-xs text-ink/60">
                        <span class="h-px w-10 bg-sage"></span>
                        <span>Keindahan yang terasa personal, di setiap momen.</span>
                    </div>
                </div>
                <div class="relative mx-auto w-full max-w-[540px]" data-aos="fade-left" data-aos-duration="1000">
                    <div class="absolute -right-4 -top-5 h-32 w-32 rounded-full bg-sage/15 blur-2xl"></div>
                    <div class="grid grid-cols-12 items-center gap-3 sm:gap-4">
                        <div class="col-span-7 overflow-hidden rounded-t-[9rem] rounded-b-2xl border border-white/80 bg-white p-2 shadow-xl shadow-ink/10">
                            <img class="image-cover h-[340px] w-full rounded-t-[8rem] rounded-b-xl sm:h-[430px]" src="{{ asset('images/home/home-couple.png') }}" alt="Pasangan pengantin duduk bersama di taman" fetchpriority="high">
                        </div>
                        <div class="col-span-5 space-y-3 sm:space-y-4">
                            <div class="overflow-hidden rounded-[6rem] rounded-b-xl border border-white/80 bg-white p-2 shadow-lg shadow-ink/10">
                                <img class="image-cover h-44 w-full rounded-[5rem] rounded-b-lg sm:h-56" src="{{ asset('images/home/bride-portrait.png') }}" alt="Potret pengantin dengan rias dan busana adat" loading="eager">
                            </div>
                            <div class="overflow-hidden rounded-2xl border border-white/80 bg-white p-2 shadow-lg shadow-ink/10">
                                <img class="image-cover h-36 w-full rounded-xl sm:h-44" src="{{ asset('images/home/couple-hands.png') }}" alt="Pasangan pengantin bergandengan tangan" loading="eager">
                            </div>
                        </div>
                    </div>
                    <div class="absolute -bottom-5 left-2 rounded-full border border-sage/30 bg-paper/95 px-5 py-3 shadow-lg shadow-ink/5 sm:left-8">
                        <p class="font-serif text-xl italic text-ink">Beauty, with a personal touch</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="border-y border-sage/25 bg-white/70">
            <div class="mx-auto grid max-w-7xl gap-10 px-5 py-14 sm:px-8 md:grid-cols-[1.05fr_.95fr] md:items-center md:py-16">
                <div data-aos="fade-up">
                    <p class="text-[10px] font-bold uppercase tracking-[.22em] text-blue">Temukan kami</p>
                    <h2 class="mt-2 font-serif text-4xl text-ink sm:text-5xl">Find Sanggar Rias Bunga Padi</h2>
                    <p class="mt-4 flex items-start gap-3 text-sm leading-7 text-ink/70">
                        <svg class="mt-1 h-5 w-5 shrink-0 text-blue" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21s7-5.2 7-12a7 7 0 1 0-14 0c0 6.8 7 12 7 12Z"/><circle cx="12" cy="9" r="2.2" stroke-width="1.5"/></svg>
                        Jl. Pertigaan Kemiri, Simbarejo, Selomerto, Wonosobo
                    </p>
                </div>
                <div class="flex flex-wrap gap-3 md:justify-end" data-aos="fade-up" data-aos-delay="100">
                    <a href="{{ $instagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram Arum Safitri" class="social-light"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-5 w-5"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="18" cy="6" r="1" fill="currentColor" stroke="none"/></svg><span>Instagram</span></a>
                    <a href="{{ $tiktok }}" target="_blank" rel="noopener noreferrer" aria-label="TikTok Arum Safitri" class="social-light"><svg viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5"><path d="M19.6 7.2a6.8 6.8 0 0 1-4.1-1.4v8.1a5.7 5.7 0 1 1-5-5.7v3.2a2.5 2.5 0 1 0 1.8 2.4V2.5h3.2c.2 2.2 1.9 4.1 4.1 4.4v.3Z"/></svg><span>TikTok</span></a>
                    <a href="https://www.facebook.com/search/top?q=Arum%20Safitri%20Bunga%20Padi" target="_blank" rel="noopener noreferrer" aria-label="Facebook Arum Safitri Bunga Padi" class="social-light"><svg viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5"><path d="M13.5 21v-8h2.7l.4-3.1h-3.1v-2c0-.9.3-1.5 1.6-1.5h1.7V3.6c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.1H7.3V13h2.8v8h3.4Z"/></svg><span>Facebook</span></a>
                </div>
                <div class="text-center md:col-span-2" data-aos="fade-up">
                    <a href="{{ route('services') }}" class="inline-flex items-center gap-2 rounded-full bg-ink px-7 py-4 text-xs font-semibold tracking-wide text-white transition hover:bg-blue">Jelajahi Layanan &amp; Pricelist <span aria-hidden="true">↗</span></a>
                    <p class="mt-3 text-xs text-ink/60">Galeri layanan, detail paket wedding, dan pricelist ada di halaman Services.</p>
                </div>
            </div>
        </section>
        @endif

        @if (request()->routeIs('services'))
        <section id="services" class="floral-wash scroll-mt-20 py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <div class="mx-auto max-w-2xl text-center" data-aos="fade-up">
                    <p class="text-[10px] font-bold uppercase tracking-[.24em] text-blue">The Bunga Padi experience</p>
                    <h2 class="mt-3 font-serif text-5xl font-medium text-ink sm:text-6xl">Services &amp; Pricing Guide</h2>
                    <p class="mx-auto mt-4 max-w-xl text-sm leading-7 text-ink/70">Setiap cerita punya caranya sendiri untuk bersinar. Temukan layanan dan inspirasi karya Bunga Padi, lalu konsultasikan detail yang paling sesuai dengan harimu.</p>
                </div>

                <div class="mt-10 flex w-full justify-start overflow-x-auto pb-2 thin-scrollbar sm:justify-center" role="tablist" aria-label="Kategori layanan">
                    <div class="inline-flex min-w-max gap-2 rounded-full border border-sage/35 bg-white/80 p-1.5 shadow-sm">
                        <template x-for="tab in tabs" :key="tab">
                            <button type="button" role="tab" @click="activeTab = tab" :aria-selected="activeTab === tab" :class="activeTab === tab ? 'bg-ink text-white shadow-md' : 'text-ink/65 hover:bg-mist'" class="rounded-full px-4 py-2.5 text-[11px] font-semibold transition sm:px-5" x-text="tab"></button>
                        </template>
                    </div>
                </div>

                <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5" role="tabpanel">
                    <template x-for="(item, index) in galleries[activeTab]" :key="activeTab + item.title">
                        <article class="group overflow-hidden rounded-2xl border border-sage/25 bg-white p-2 shadow-sm transition duration-500 hover:-translate-y-1 hover:shadow-xl hover:shadow-ink/10" data-aos="fade-up" :data-aos-delay="index * 70">
                            <div class="relative overflow-hidden rounded-xl photo-fallback">
                                <img :src="item.image" :alt="item.title + ' — karya Sanggar Rias Bunga Padi'" :class="item.fit === 'contain' ? ['aspect-[4/5] object-contain bg-paper', item.rounded ? 'rounded-2xl' : ''] : (item.fit === 'landscape' ? 'aspect-[3/2] rounded-xl bg-paper object-contain' : 'h-56 image-cover group-hover:scale-105')" class="w-full transition duration-700" loading="lazy">
                                <span class="absolute bottom-3 left-3 rounded-full bg-white/90 px-3 py-1.5 text-[9px] font-bold uppercase tracking-[.15em] text-ink" x-text="item.label"></span>
                            </div>
                            <h3 class="px-2 pb-2 pt-3 font-serif text-2xl text-ink" x-text="item.title"></h3>
                        </article>
                    </template>
                </div>

                <aside x-cloak x-show="activeTab === 'Attire'" x-transition class="mt-6 flex flex-col gap-5 rounded-2xl border border-sage/35 bg-white/80 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                    <div>
                        <p class="font-serif text-2xl text-ink">Masih banyak pilihan kebaya &amp; attire lainnya.</p>
                        <p class="mt-2 max-w-2xl text-xs leading-6 text-ink/70">Hubungi kami untuk melihat koleksi lebih lengkap dan menanyakan ketersediaan. Kamu juga bisa berkunjung ke galeri Bunga Padi; silakan buat janji terlebih dahulu agar kami dapat menyambutmu dengan nyaman.</p>
                    </div>
                    <div class="flex shrink-0 flex-wrap gap-2">
                        <a href="https://wa.me/6281246238990?text=Halo%20Bunga%20Padi%2C%20saya%20ingin%20melihat%20koleksi%20attire%20dan%20kebaya%20lainnya." target="_blank" rel="noopener noreferrer" class="rounded-full bg-ink px-5 py-3 text-[11px] font-semibold text-white transition hover:bg-blue">Tanya via WhatsApp ↗</a>
                        <a href="https://maps.google.com/?q=Jl.+Pertigaan+Kemiri,+Simbarejo,+Selomerto,+Wonosobo" target="_blank" rel="noopener noreferrer" class="rounded-full border border-sage px-5 py-3 text-[11px] font-semibold text-ink transition hover:bg-mist">Lokasi Galeri ↗</a>
                    </div>
                </aside>

                <aside x-cloak x-show="activeTab === 'Dekorasi'" x-transition class="mt-6 flex flex-col gap-5 rounded-2xl border border-sage/35 bg-white/80 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                    <div>
                        <p class="font-serif text-2xl text-ink">Ingin melihat pilihan dekorasi lainnya?</p>
                        <p class="mt-2 max-w-2xl text-xs leading-6 text-ink/70">Hubungi kami untuk konsultasi dekorasi sesuai tema dan kebutuhan acara. Kamu juga bisa berkunjung ke galeri Bunga Padi dengan membuat janji terlebih dahulu.</p>
                    </div>
                    <div class="flex shrink-0 flex-wrap gap-2">
                        <a href="https://wa.me/6281246238990?text=Halo%20Bunga%20Padi%2C%20saya%20ingin%20tanya%20pilihan%20dekorasi%20lainnya." target="_blank" rel="noopener noreferrer" class="rounded-full bg-ink px-5 py-3 text-[11px] font-semibold text-white transition hover:bg-blue">Tanya Dekorasi via WhatsApp ↗</a>
                        <a href="https://maps.google.com/?q=Jl.+Pertigaan+Kemiri,+Simbarejo,+Selomerto,+Wonosobo" target="_blank" rel="noopener noreferrer" class="rounded-full border border-sage px-5 py-3 text-[11px] font-semibold text-ink transition hover:bg-mist">Lokasi Galeri ↗</a>
                    </div>
                </aside>

                <div class="mt-20 text-center" data-aos="fade-up">
                    <p class="text-[10px] font-bold uppercase tracking-[.22em] text-blue">Pilihan untuk hari istimewa</p>
                    <h3 class="mt-3 font-serif text-4xl text-ink sm:text-5xl">Wedding Package</h3>
                    <p class="mx-auto mt-3 max-w-2xl text-sm leading-7 text-ink/70">Dari persiapan rias hingga detail perayaan, paket kami dirancang untuk membuat perjalanan menuju hari bahagia terasa lebih tenang. Seluruh paket dapat dikonsultasikan sesuai kebutuhan dan tanggal acara.</p>
                </div>

                <div class="mt-10 grid overflow-hidden rounded-3xl border border-sage/40 bg-white/85 shadow-xl shadow-ink/5 sm:grid-cols-2 lg:grid-cols-4">
                    <template x-for="(pkg, index) in packages" :key="pkg.name">
                        <article class="relative flex flex-col p-6 sm:p-7" :class="index > 0 ? 'border-t border-sage/35 sm:border-l sm:border-t-0' : ''" data-aos="fade-up" :data-aos-delay="index * 90">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-[9px] font-bold uppercase tracking-[.2em] text-blue" x-text="pkg.tag"></p>
                                <span x-show="pkg.featured" class="rounded-full bg-mist px-2.5 py-1 text-[9px] font-bold uppercase tracking-wide text-ink">Favorit</span>
                            </div>
                            <h4 class="mt-4 font-serif text-3xl text-ink" x-text="pkg.name"></h4>
                            <p class="mt-2 font-serif text-3xl font-semibold text-blue" x-text="pkg.price"></p>
                            <p class="mt-3 min-h-[3rem] text-xs leading-6 text-ink/65" x-text="pkg.summary"></p>
                            <div class="my-5 h-px bg-sage/35"></div>
                            <ul class="flex-1 space-y-3 text-xs leading-5 text-ink/75">
                                <template x-for="highlight in pkg.highlights" :key="highlight">
                                    <li class="flex gap-2"><span class="mt-1 text-sage">✦</span><span x-text="highlight"></span></li>
                                </template>
                            </ul>
                            <button type="button" @click="activePackage = pkg" class="mt-7 inline-flex w-full items-center justify-center gap-2 rounded-full border border-ink px-4 py-3 text-xs font-semibold text-ink transition hover:bg-ink hover:text-white">Lihat Detail <span aria-hidden="true">↗</span></button>
                        </article>
                    </template>
                </div>
                <p class="mt-5 border-t border-sage/40 pt-4 text-[10px] leading-6 text-ink/60 sm:text-xs">NB: • Bisa disesuaikan kebutuhan • Paes/Hair Do ada charge tambahan • Keep tanggal = DP • Genset belum termasuk (Tenda)</p>

                <div class="mt-20" data-aos="fade-up">
                    <div class="mb-7 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[.22em] text-blue">Ruang yang dirangkai dengan detail</p>
                            <h3 class="mt-2 font-serif text-4xl text-ink sm:text-5xl">Galeri Dekorasi Lainnya</h3>
                        </div>
                        <p class="max-w-sm text-xs leading-6 text-ink/65">Pilihan dekor pelaminan dengan karakter floral, Jawa klasik, dan sentuhan rustic yang hangat.</p>
                    </div>
                    <div class="grid gap-4 md:grid-cols-3">
                        <template x-for="(decoration, index) in decorations" :key="decoration.title">
                            <article class="group overflow-hidden rounded-2xl border border-sage/25 bg-white p-2 shadow-sm">
                                <img :src="decoration.image" :alt="decoration.title + ' — dekorasi Bunga Padi'" :class="index > 0 ? 'rounded-2xl' : 'rounded-xl'" class="aspect-[3/2] w-full bg-paper object-contain" loading="lazy">
                                <h4 class="px-2 pb-2 pt-3 font-serif text-2xl" x-text="decoration.title"></h4>
                            </article>
                        </template>
                    </div>
                </div>
                <div class="mt-12 text-center" data-aos="fade-up">
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-ink px-7 py-4 text-xs font-semibold tracking-wide text-white transition hover:bg-blue">Book / Tanya Jadwal Sekarang <span aria-hidden="true">↗</span></a>
                </div>
            </div>
        </section>
        @endif

        @if (!request()->routeIs('services'))
        <section id="about" class="scroll-mt-20 bg-white/75 py-20 sm:py-28">
            <div class="mx-auto max-w-7xl space-y-24 px-5 sm:px-8">
                <div class="grid items-center gap-10 lg:grid-cols-[1.1fr_.9fr] lg:gap-20">
                    <div data-aos="fade-up">
                        <p class="text-[10px] font-bold uppercase tracking-[.23em] text-blue">A LITTLE ABOUT US</p>
                        <h2 class="mt-4 max-w-2xl font-serif text-5xl font-medium leading-[1.04] text-ink sm:text-6xl">Bunga Padi — Merangkai Keindahan di Setiap Momen Istimewa.</h2>
                        <p class="mt-6 text-sm leading-7 text-ink/70">Berawal dari kecintaan pada seni merias dan keindahan di setiap detail, Bunga Padi hadir di Wonosobo sejak 2015 untuk menemani berbagai momen berharga dalam kehidupan.</p>
                        <p class="mt-4 text-sm leading-7 text-ink/70">Bagi kami, setiap orang memiliki pesonanya sendiri. Karena itu, setiap riasan dirancang dengan perhatian, sentuhan personal, dan pemahaman akan karakter masing-masing individu. Bukan sekadar mempercantik penampilan, tetapi menghadirkan rasa percaya diri untuk menikmati setiap momen dengan istimewa.</p>
                        <p class="mt-4 text-sm leading-7 text-ink/70">Dari rias pengantin, rias wisuda, hingga kebutuhan makeup untuk berbagai acara, Bunga Padi percaya bahwa keindahan tidak harus berlebihan. Cukup dengan sentuhan yang tepat, setiap penampilan dapat memiliki cerita dan pesonanya sendiri.</p>
                        <a href="{{ $bookingMessage }}" target="_blank" rel="noopener noreferrer" class="mt-7 inline-flex rounded-full border border-ink px-6 py-3 text-xs font-semibold text-ink transition hover:bg-ink hover:text-white">Cerita rencana acaramu <span class="ml-2">↗</span></a>
                    </div>
                    <div class="relative mx-auto w-full max-w-md" data-aos="fade-left">
                        <div class="absolute -inset-4 rotate-3 rounded-[48%_48%_1rem_1rem] border border-sage/50"></div>
                        <div class="relative overflow-hidden rounded-[48%_48%_1rem_1rem] border-8 border-paper bg-mist shadow-2xl shadow-ink/10">
                            <img src="{{ asset('images/home/attire-by-bunga-padi.png') }}" alt="Pengantin bersama koleksi attire Bunga Padi" class="image-cover h-[450px] w-full sm:h-[550px]" loading="lazy">
                        </div>
                        <span class="absolute -bottom-6 -left-2 rounded-full bg-paper px-5 py-3 font-script text-3xl text-ink shadow-lg">Attire by Bunga Padi</span>
                    </div>
                </div>

                <div class="grid items-center gap-10 lg:grid-cols-2 lg:gap-20">
                    <div class="order-2 overflow-hidden rounded-[1.5rem_7rem_1.5rem_1.5rem] border-8 border-paper shadow-xl shadow-ink/10 lg:order-1" data-aos="fade-right">
                        <img src="{{ asset('images/home/studio-front.png') }}" alt="Tampak depan galeri Sanggar Rias Bunga Padi di Wonosobo" class="image-cover h-[320px] w-full sm:h-[440px]" loading="lazy">
                    </div>
                    <div class="order-1 lg:order-2" data-aos="fade-up">
                        <p class="text-[10px] font-bold uppercase tracking-[.23em] text-blue">Singgah dan sapa kami</p>
                        <h3 class="mt-3 font-serif text-4xl text-ink sm:text-5xl">Dekat, hangat, dan mudah dijangkau.</h3>
                        <p class="mt-5 max-w-lg text-sm leading-7 text-ink/70">Sanggar Rias Bunga Padi berada di Jl. Pertigaan Kemiri, Simbarejo, Selomerto, Wonosobo. Kami senang menyambut konsultasi dan kunjungan—silakan atur waktu terlebih dahulu agar dapat kami layani dengan nyaman.</p>
                        <a href="https://maps.google.com/?q=Jl.+Pertigaan+Kemiri,+Simbarejo,+Selomerto,+Wonosobo" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex items-center gap-2 text-xs font-semibold text-blue hover:text-ink">Lihat petunjuk lokasi <span>↗</span></a>
                    </div>
                </div>

                <div class="border-y border-sage/50" data-aos="fade-up">
                    <div class="grid md:grid-cols-2">
                        <div class="studio-row"><span class="studio-label">ALAMAT</span><span>Jl. Pertigaan Kemiri, Simbarejo, Selomerto, Wonosobo</span></div>
                        <div class="studio-row"><span class="studio-label">WHATSAPP</span><a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer">0812-4623-8990 <span>↗</span></a></div>
                        <div class="studio-row"><span class="studio-label">INSTAGRAM</span><span class="flex flex-col gap-1.5"><a href="https://www.instagram.com/arum_safitribp?jplx=MXV1YWx0eHpmcGl2eQ==" target="_blank" rel="noopener noreferrer">@arum_safitribp <span>↗</span></a><a href="https://www.instagram.com/bungapadi_dekorasi?fqnt=MWlpOHZiZnZmN3E5bg==" target="_blank" rel="noopener noreferrer">@bungapadi_dekorasi <span>↗</span></a><a href="https://www.instagram.com/attirebybungapadi?bqrl=MTIybWtjb2hiemtwaw==" target="_blank" rel="noopener noreferrer">@attirebybungapadi <span>↗</span></a></span></div>
                        <div class="studio-row"><span class="studio-label">TIKTOK</span><a href="https://www.tiktok.com/@arum_bp?_r=1&amp;_t=ZS-9CIOMkzq00Y" target="_blank" rel="noopener noreferrer">@arum_bp <span>↗</span></a></div>
                        <div class="studio-row"><span class="studio-label">FACEBOOK</span><a href="{{ $facebook }}" target="_blank" rel="noopener noreferrer">Arum Safitri <span>↗</span></a></div>
                        <div class="studio-row"><span class="studio-label">CATATAN</span><span>Jadwal rias &amp; kunjungan mengikuti perjanjian / DP booking</span></div>
                    </div>
                </div>
            </div>
        </section>
        @endif
    </main>

    <footer id="contact" class="scroll-mt-20 bg-ink text-white">
        <div class="mx-auto max-w-7xl px-5 py-16 sm:px-8 sm:py-20">
            <div class="grid gap-10 md:grid-cols-[1.2fr_.8fr] md:items-end">
                <div data-aos="fade-up">
                    <p class="text-[10px] font-bold uppercase tracking-[.24em] text-white/65">Mari rencanakan momenmu</p>
                    <h2 class="mt-3 max-w-2xl font-serif text-5xl leading-[1.02] sm:text-6xl">Awali cerita indahmu bersama Bunga Padi.</h2>
                    <p class="mt-5 max-w-xl text-sm leading-7 text-white/75">Punya tanggal atau konsep di kepala? Konsultasi langsung melalui WhatsApp atau temukan kami di media sosial. Kami siap membantu menjawab pertanyaan tentang layanan, ketersediaan jadwal, dan pricelist.</p>
                </div>
                <div class="flex flex-wrap gap-3 md:justify-end" data-aos="fade-up" data-aos-delay="100">
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="social-dark" aria-label="Hubungi WhatsApp 0812-4623-8990">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M20 11.5a8 8 0 0 1-11.8 7L4 20l1.5-4A8 8 0 1 1 20 11.5Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 9.2c.5 2 2 3.5 4 4l1-1 2 1c-.2 1-1 1.5-2 1.5-3.2-.3-5.4-2.5-5.7-5.7 0-1 .5-1.8 1.5-2l1 2-1 1.2Z"/></svg><span>WhatsApp</span>
                    </a>
                    <a href="{{ $instagram }}" target="_blank" rel="noopener noreferrer" class="social-dark" aria-label="Instagram Arum Safitri">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="h-5 w-5"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="18" cy="6" r="1" fill="currentColor" stroke="none"/></svg><span>Instagram</span>
                    </a>
                    <a href="{{ $tiktok }}" target="_blank" rel="noopener noreferrer" class="social-dark" aria-label="TikTok Arum Safitri">
                        <svg viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5"><path d="M19.6 7.2a6.8 6.8 0 0 1-4.1-1.4v8.1a5.7 5.7 0 1 1-5-5.7v3.2a2.5 2.5 0 1 0 1.8 2.4V2.5h3.2c.2 2.2 1.9 4.1 4.1 4.4v.3Z"/></svg><span>TikTok</span>
                    </a>
                    <a href="{{ $facebook }}" target="_blank" rel="noopener noreferrer" class="social-dark" aria-label="Facebook Arum Safitri">
                        <svg viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5"><path d="M13.5 21v-8h2.7l.4-3.1h-3.1v-2c0-.9.3-1.5 1.6-1.5h1.7V3.6c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.1H7.3V13h2.8v8h3.4Z"/></svg><span>Facebook</span>
                    </a>
                </div>
            </div>
            <div class="mt-14 flex flex-col justify-between gap-4 border-t border-white/20 pt-6 text-[10px] tracking-wide text-white/55 sm:flex-row sm:items-center">
                <span class="font-script text-3xl text-white/90">Bunga Padi</span>
                <span>© {{ date('Y') }} Sanggar Rias Bunga Padi · Arum Safitri, Wonosobo</span>
            </div>
        </div>
    </footer>

    <div x-cloak x-show="activePackage" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-ink/60 p-4 backdrop-blur-sm" @click.self="activePackage = null" role="dialog" aria-modal="true" :aria-label="activePackage ? activePackage.name + ' detail' : 'Detail paket'">
        <div x-show="activePackage" x-transition class="relative max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-3xl bg-paper p-6 shadow-2xl sm:p-9" @click.stop>
            <button type="button" @click="activePackage = null" class="absolute right-4 top-4 flex h-10 w-10 items-center justify-center rounded-full border border-sage/40 text-xl text-ink transition hover:bg-mist" aria-label="Tutup detail">×</button>
            <p class="text-[10px] font-bold uppercase tracking-[.2em] text-blue" x-text="activePackage ? activePackage.tag : ''"></p>
            <h2 class="mt-2 pr-10 font-serif text-4xl text-ink sm:text-5xl" x-text="activePackage ? activePackage.name : ''"></h2>
            <p class="mt-2 font-serif text-3xl font-semibold text-blue" x-text="activePackage ? activePackage.price : ''"></p>
            <div class="mt-6 space-y-5">
                <template x-for="section in (activePackage ? activePackage.details : [])" :key="section.title">
                    <div>
                        <h3 class="mb-2 border-b border-sage/35 pb-2 text-[10px] font-bold uppercase tracking-[.18em] text-ink" x-text="section.title"></h3>
                        <ul class="grid gap-x-6 gap-y-2 sm:grid-cols-2">
                            <template x-for="item in section.items" :key="item">
                                <li class="flex gap-2 text-xs leading-5 text-ink/75"><span class="text-sage">✦</span><span x-text="item"></span></li>
                            </template>
                        </ul>
                    </div>
                </template>
            </div>
            <a :href="activePackage ? 'https://wa.me/6281246238990?text=' + encodeURIComponent('Halo Sanggar Rias Bunga Padi, saya tertarik dengan ' + activePackage.name + ' (' + activePackage.price + '). Boleh tanya ketersediaan jadwal?') : '#contact'" target="_blank" rel="noopener noreferrer" class="mt-8 inline-flex w-full items-center justify-center gap-2 rounded-full bg-ink px-6 py-4 text-xs font-semibold text-white transition hover:bg-blue">Book Paket Ini via WA <span>↗</span></a>
        </div>
    </div>

    <style>
        .social-light { display:inline-flex; align-items:center; gap:.55rem; border:1px solid rgba(152,168,155,.45); border-radius:9999px; padding:.75rem 1rem; color:#2E4C6A; font-size:.72rem; font-weight:600; transition:all .2s; }
        .social-light:hover { background:#2E4C6A; color:white; }
        .social-dark { display:inline-flex; align-items:center; gap:.55rem; border:1px solid rgba(255,255,255,.35); border-radius:9999px; padding:.8rem 1rem; color:white; font-size:.72rem; font-weight:600; transition:all .2s; }
        .social-dark:hover { background:white; color:#2E4C6A; }
        .studio-row { display:grid; grid-template-columns:110px 1fr; gap:1rem; border-bottom:1px solid rgba(152,168,155,.38); padding:1.15rem .5rem; font-size:.75rem; line-height:1.7; color:rgba(46,76,106,.78); }
        .studio-label { color:#2E4C6A; font-size:.62rem; font-weight:700; letter-spacing:.16em; }
        .studio-row a { color:#2E4C6A; font-weight:600; transition:color .2s; }
        .studio-row a:hover { color:#5C82A6; }
        .studio-row a span { color:#5C82A6; }
        @media (max-width: 640px) { .studio-row { grid-template-columns:85px 1fr; gap:.75rem; font-size:.7rem; } }
    </style>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('studioPage', () => ({
                mobileMenu: false,
                activeTab: 'Wedding Package',
                activePackage: null,
                tabs: ['Wedding Package', 'Make Up Wisuda & Yearbook', 'Attire', 'Dekorasi', 'Custom'],
                galleries: {
                    'Wedding Package': [
                        { title: 'Akad & Sunda', label: 'Bridal look', image: '/images/gallery/bridal-look.png' },
                        { title: 'Resepsi', label: 'Wedding day', image: '/images/gallery/wedding-day.png' },
                        { title: 'Make Up Wisuda', label: 'Graduation', image: '/images/gallery/wisuda.png' },
                        { title: 'Dekorasi', label: 'Celebration', image: '/images/gallery/dekorasi.png' },
                        { title: 'Attire', label: 'Wardrobe', image: '/images/gallery/attire.png' }
                    ],
                    'Make Up Wisuda & Yearbook': [
                        { title: 'Wisuda Natural', label: 'Graduation', image: '/images/gallery/wisuda-makeup.png', fit: 'contain', rounded: true },
                        { title: 'Yearbook Look', label: 'Yearbook', image: '/images/gallery/yearbook.png', fit: 'contain', rounded: true },
                        { title: 'Modelling', label: 'Modelling', image: '/images/gallery/modelling.png', fit: 'contain' }
                    ],
                    'Attire': [
                        { title: 'Attire Akad Putih', label: 'Attire akad', image: '/images/gallery/attire-akad-putih.png', fit: 'contain' },
                        { title: 'Kebaya Sage', label: 'Kebaya', image: '/images/gallery/kebaya-sage.png', fit: 'contain' },
                        { title: 'Beskap & Kebaya Maroon', label: 'Koleksi attire', image: '/images/gallery/beskap-kebaya-maroon.png', fit: 'contain' }
                    ],
                    'Dekorasi': [
                        { title: 'Pelaminan Floral Modern', label: 'Dekorasi pelaminan', image: '/images/gallery/dekorasi-floral-modern.png', fit: 'landscape' },
                        { title: 'Pelaminan Serba Putih', label: 'Dekorasi pelaminan', image: '/images/gallery/dekorasi-serba-putih.png', fit: 'landscape' },
                        { title: 'Pelaminan Gebyok Floral', label: 'Dekorasi pelaminan', image: '/images/gallery/dekorasi-gebyok-floral.png', fit: 'landscape' }
                    ],
                    'Custom': [
                        { title: 'Rias di Rumah', label: 'At home', image: 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=700&q=80' },
                        { title: 'Momen Personal', label: 'Custom', image: 'https://images.unsplash.com/photo-1529636798458-92182e662485?auto=format&fit=crop&w=700&q=80' },
                        { title: 'Dekor Sesuai Cerita', label: 'Made for you', image: 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=700&q=80' }
                    ]
                },
                decorations: [
                    { title: 'Pelaminan Putih Floral', image: '/images/gallery/pelaminan-putih.png' },
                    { title: 'Pelaminan Jawa Klasik', image: '/images/gallery/pelaminan-jawa.png' },
                    { title: 'Pelaminan Rustic Elegan', image: '/images/gallery/pelaminan-rustic.png' }
                ],
                packages: @json(config('wedding_faq.packages'))
            }));
        });
    </script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            AOS.init({ duration: 750, once: true, offset: 70, easing: 'ease-out-cubic' });
        });
    </script>
    <div x-data="weddingFaqAssistant" class="fixed bottom-5 right-5 z-50 sm:bottom-7 sm:right-7">
        <section
            x-cloak
            x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="translate-y-3 opacity-0"
            x-transition:enter-end="translate-y-0 opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="translate-y-0 opacity-100"
            x-transition:leave-end="translate-y-3 opacity-0"
            class="mb-3 flex h-[min(70vh,540px)] w-[calc(100vw-2.5rem)] max-w-[390px] flex-col overflow-hidden rounded-[1.5rem] border border-sage/40 bg-paper shadow-[0_24px_70px_rgba(46,76,106,.22)]"
            role="dialog"
            aria-label="Asisten FAQ Bunga Padi"
        >
            <header class="flex items-center justify-between bg-ink px-5 py-4 text-white">
                <div>
                    <p class="font-serif text-xl leading-none">Bunga Padi</p>
                    <p class="mt-1 text-[10px] tracking-[.18em] text-white/75">AI WEDDING ASSISTANT</p>
                </div>
                <button type="button" @click="open = false" class="rounded-full p-2 text-white/80 transition hover:bg-white/10 hover:text-white" aria-label="Tutup chat">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
                </button>
            </header>
            <div x-ref="chatMessages" class="faq-chat-scroll flex-1 space-y-3 overflow-y-auto bg-white/70 p-4">
                <template x-for="(entry, index) in messages" :key="index">
                    <div class="flex" :class="entry.role === 'user' ? 'justify-end' : 'justify-start'">
                        <p class="max-w-[88%] whitespace-pre-line rounded-2xl px-3.5 py-2.5 text-sm leading-relaxed"
                            :class="entry.role === 'user' ? 'rounded-br-md bg-ink text-white' : 'rounded-bl-md border border-sage/25 bg-paper text-ink'"
                            x-text="entry.text"></p>
                    </div>
                </template>
                <div x-show="loading" class="flex justify-start" aria-live="polite">
                    <div class="flex items-center gap-2 rounded-2xl rounded-bl-md border border-sage/25 bg-paper px-4 py-3 text-xs text-ink/70">
                        <span class="flex gap-1" aria-hidden="true"><i class="h-1.5 w-1.5 animate-bounce rounded-full bg-blue"></i><i class="h-1.5 w-1.5 animate-bounce rounded-full bg-blue [animation-delay:120ms]"></i><i class="h-1.5 w-1.5 animate-bounce rounded-full bg-blue [animation-delay:240ms]"></i></span>
                        Sedang menyiapkan jawaban...
                    </div>
                </div>
            </div>
            <div class="border-t border-sage/25 bg-paper p-3">
                <div x-show="messages.length === 1" class="mb-3 flex flex-wrap gap-1.5">
                    <template x-for="(question, index) in suggestions" :key="index">
                        <button type="button" @click="send(question)" class="rounded-full border border-sage/50 px-2.5 py-1.5 text-[10px] leading-tight text-ink/80 transition hover:border-blue hover:bg-mist" x-text="question"></button>
                    </template>
                </div>
                <form @submit.prevent="submit" class="flex items-end gap-2">
                    <label class="sr-only" for="wedding-faq-message">Tulis pertanyaan</label>
                    <textarea id="wedding-faq-message" x-model="draft" @keydown.enter.prevent="submit" rows="1" maxlength="1000" placeholder="Tulis pertanyaanmu..." class="max-h-24 min-h-11 flex-1 resize-none rounded-2xl border border-sage/35 bg-white px-4 py-3 text-sm text-ink outline-none placeholder:text-ink/40 focus:border-blue focus:ring-2 focus:ring-blue/10"></textarea>
                    <button type="submit" :disabled="loading || !draft.trim()" class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-ink text-white transition hover:bg-blue disabled:cursor-not-allowed disabled:opacity-45" aria-label="Kirim pertanyaan">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m4 4 16 8-16 8 3-8-3-8Z"/><path d="M7 12h13"/></svg>
                    </button>
                </form>
                <p class="mt-2 text-center text-[9px] text-ink/45">Jawaban AI dapat keliru. Konfirmasi detail dan jadwal melalui WhatsApp.</p>
                <a href="https://wa.me/6281246238990" target="_blank" rel="noopener noreferrer" class="mt-1 block text-center text-[10px] font-semibold text-blue underline underline-offset-2 transition hover:text-ink">Hubungi admin via WhatsApp</a>
            </div>
        </section>
        <button type="button" @click="open = !open" class="flex items-center gap-2 rounded-full bg-ink px-5 py-3.5 text-sm font-semibold text-white shadow-[0_12px_35px_rgba(46,76,106,.3)] transition hover:-translate-y-0.5 hover:bg-blue focus:outline-none focus:ring-4 focus:ring-blue/25" :aria-expanded="open.toString()" aria-label="Buka Tanya AI">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M12 3.5a8.5 8.5 0 0 0-7.3 12.86L4 20l3.8-.7A8.5 8.5 0 1 0 12 3.5Z"/><path d="M8.5 12h.01M12 12h.01M15.5 12h.01"/></svg>
            Tanya AI
        </button>
    </div>
    <script>
        document.addEventListener('alpine:init', function () {
            Alpine.data('weddingFaqAssistant', function () {
                return {
                    open: false,
                    loading: false,
                    draft: '',
                    messages: [{ role: 'assistant', text: 'Halo! Saya siap membantu menjawab pertanyaan tentang layanan dan paket Bunga Padi. Ada yang ingin ditanyakan?' }],
                    suggestions: ['Apa saja isi Diamond Package?', 'Apakah tersedia make up wisuda?', 'Bagaimana cara booking?'],
                    async send(question) {
                        if (this.loading || !question.trim()) return;

                        const history = this.messages.slice(1).slice(-8).map(function (entry) {
                            return { role: entry.role, text: entry.text };
                        });
                        this.messages.push({ role: 'user', text: question.trim() });
                        this.loading = true;
                        this.$nextTick(() => this.$refs.chatMessages.scrollTop = this.$refs.chatMessages.scrollHeight);

                        try {
                            const response = await fetch(@json(route('wedding-faq')), {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                },
                                body: JSON.stringify({ message: question.trim(), history: history })
                            });
                            const data = await response.json();

                            if (!response.ok) throw new Error(data.message || 'Maaf, jawaban belum tersedia. Silakan hubungi admin melalui WhatsApp.');
                            this.messages.push({ role: 'assistant', text: data.answer });
                        } catch (error) {
                            this.messages.push({ role: 'assistant', text: error.message || 'Koneksi sedang bermasalah. Silakan coba lagi.' });
                        } finally {
                            this.loading = false;
                            this.$nextTick(() => this.$refs.chatMessages.scrollTop = this.$refs.chatMessages.scrollHeight);
                        }
                    },
                    submit() {
                        const question = this.draft.trim();
                        if (!question || this.loading) return;
                        this.draft = '';
                        this.send(question);
                    }
                };
            });
        });
    </script>
</body>
</html>
