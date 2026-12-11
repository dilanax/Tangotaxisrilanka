<?php require_once __DIR__ . '/config/db.php'; ?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tango Taxi Sri Lanka — Curated Island Tours & Private Transfers</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                    },
                    colors: {
                        ivory: '#FAF8F5',
                        ocean: { DEFAULT: '#0D9488', dark: '#0F766E', light: '#CCFBF1' },
                        amberwarm: { DEFAULT: '#D97706', light: '#FEF3C7' },
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #FAF8F5; color: #0F172A; }
        @keyframes kenburns {
            0% { transform: scale(1) translate(0, 0); }
            100% { transform: scale(1.08) translate(-1%, -1%); }
        }
        .ken-burns { animation: kenburns 14s ease-in-out infinite alternate; }
        .glass {
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }
        @keyframes marqueeScroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .marquee-track {
            display: flex;
            width: max-content;
            animation: marqueeScroll 28s linear infinite;
        }
        .marquee-wrap:hover .marquee-track {
            animation-play-state: paused;
        }
        /* CTA Pop-In + Gentle Floating Animation */
        @keyframes ctaPopIn {
            0% { opacity: 0; transform: scale(0.85) translateY(16px); }
            70% { opacity: 1; transform: scale(1.04) translateY(-2px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        @keyframes ctaFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
        .cta-float {
            animation: ctaPopIn 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards, ctaFloat 3.2s ease-in-out 0.65s infinite;
        }
        .cta-float:hover, .cta-float:focus-visible {
            animation-play-state: paused;
        }
        /* Page-Load Logo Fill Animation */
        @keyframes logoFillUp {
            0% { clip-path: inset(100% 0 0 0); opacity: 0.35; }
            100% { clip-path: inset(0 0 0 0); opacity: 1; }
        }
        .logo-fill-anim {
            animation: logoFillUp 1.1s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        @media (prefers-reduced-motion: reduce) {
            .cta-float, .logo-fill-anim { animation: none !important; }
        }
    </style>
</head>
<body class="antialiased selection:bg-ocean/20 selection:text-ocean-dark">

    <!-- Page Reload Fill Preloader -->
    <div id="pageLoader" class="fixed inset-0 z-[100] bg-slate-950/95 backdrop-blur-md flex flex-col items-center justify-center transition-opacity duration-500">
        <div class="relative w-64 sm:w-72">
            <img src="/uploads/logo.png" alt="Loading Tango Taxi" class="w-full h-auto object-contain opacity-20 grayscale">
            <img src="/uploads/logo.png" alt="Tango Taxi Sri Lanka" class="logo-fill-anim absolute inset-0 w-full h-auto object-contain">
        </div>
    </div>

    <!-- Transparent Navigation -->
    <header id="mainNav" class="fixed top-0 inset-x-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="#" class="flex items-center group">
                <img src="/uploads/logo.png" alt="Tango Taxi Sri Lanka" class="h-14 sm:h-16 w-auto object-contain drop-shadow-sm">
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden lg:flex items-center gap-8 text-base sm:text-[17px] font-semibold tracking-wide text-white/95 drop-shadow-sm">
                <a href="#" class="text-white hover:text-yellow-300 transition">Home</a>
                <a href="#why-us" class="hover:text-yellow-300 transition">About Us</a>
                <a href="#packages" class="hover:text-yellow-300 transition">Tours</a>
                <a href="#transfers" class="hover:text-yellow-300 transition">Vehicle Transfers</a>
                <a href="/pages/blog/index.php" class="hover:text-yellow-300 transition">Blog</a>
                <a href="#contact" class="hover:text-yellow-300 transition">Contact Us</a>
            </nav>

            <!-- CTA + Mobile Toggle -->
            <div class="flex items-center gap-3">
                <a href="#booking" class="cta-float hidden sm:inline-flex items-center px-7 py-2.5 rounded-full bg-white/20 hover:bg-white/30 backdrop-blur-md border border-white/35 text-white text-base font-semibold tracking-wide transition shadow-sm">
                    Get A Free Quote
                </a>
                <button id="mobileMenuBtn" aria-label="Open menu" class="lg:hidden p-2 rounded-xl bg-white/15 backdrop-blur-md border border-white/25 text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobileDrawer" class="hidden lg:hidden mx-4 mb-3 bg-slate-900/95 backdrop-blur-md border border-white/15 rounded-2xl p-5 shadow-xl space-y-3 text-white">
            <a href="#" class="block py-2 text-sm font-semibold hover:text-yellow-300">Home</a>
            <a href="#why-us" class="block py-2 text-sm font-semibold hover:text-yellow-300">About Us</a>
            <a href="#packages" class="block py-2 text-sm font-semibold hover:text-yellow-300">Tours</a>
            <a href="#transfers" class="block py-2 text-sm font-semibold hover:text-yellow-300">Vehicle Transfers</a>
            <a href="/pages/blog/index.php" class="block py-2 text-sm font-semibold hover:text-yellow-300">Blog</a>
            <a href="#contact" class="block py-2 text-sm font-semibold hover:text-yellow-300">Contact Us</a>
            <a href="#booking" class="block w-full text-center py-2.5 rounded-full bg-yellow-400 text-slate-950 text-sm font-semibold">Get A Free Quote</a>
        </div>
    </header>

    <!-- Hero Section (Full-Bleed HD Video) -->
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-slate-950">
        <!-- Full-Bleed Video Background -->
        <div class="absolute inset-0 z-0">
            <video autoplay muted loop playsinline preload="auto" class="w-full h-full object-cover opacity-100">
                <source src="https://visitsrilankatours.com/wp-content/uploads/2025/10/Home-Banner.webm" type="video/webm">
            </video>
            <div class="absolute inset-0 bg-slate-950/35"></div>
        </div>

        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white pt-16">
            <p class="text-sm sm:text-base font-medium tracking-wide text-white/90 mb-3">
                From Ancient Wonders to Golden Beaches
            </p>
            <h1 class="font-serif text-4xl sm:text-6xl lg:text-7xl font-bold leading-tight mb-4">
                Start Your Journey Today
            </h1>
            <p class="text-base sm:text-lg text-white/90 max-w-2xl mx-auto mb-8">
                Tailor-made holidays, private tours, and authentic experiences across Sri Lanka.
            </p>
            <a href="#booking" class="cta-float inline-block px-8 py-3.5 rounded-full bg-yellow-400 hover:bg-yellow-300 text-slate-950 font-semibold text-sm sm:text-base transition shadow-lg">
                Plan My Trip
            </a>
        </div>
    </section>

    <!-- Our Story Section -->
    <section id="our-story" class="bg-white py-20 border-b border-slate-200/70">
        <div class="w-full px-4 sm:px-8 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
            <!-- 4-Image Collage (2x2) -->
            <div class="lg:col-span-6 grid grid-cols-2 gap-4">
                <div class="grid grid-rows-2 gap-4 h-[480px] lg:h-[580px]">
                    <div class="rounded-2xl overflow-hidden shadow-md">
                        <img src="/uploads/waterfall.jpg" alt="Sri Lanka Waterfall Adventure" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                    </div>
                    <div class="rounded-2xl overflow-hidden shadow-md">
                        <img src="/uploads/ella-train.jpg" alt="Scenic Hill Country Train Sri Lanka" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                    </div>
                </div>
                <div class="grid grid-rows-2 gap-4 h-[480px] lg:h-[580px]">
                    <div class="rounded-2xl overflow-hidden shadow-md">
                        <img src="/uploads/sigiriya-aerial.jpg" alt="Sigiriya Rock Fortress Aerial View" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                    </div>
                    <div class="rounded-2xl overflow-hidden shadow-md">
                        <img src="/uploads/elephant-safari.jpg" alt="Sri Lanka Elephant Safari" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                    </div>
                </div>
            </div>

            <!-- Story Content -->
            <div class="lg:col-span-6">
                <span class="text-xs font-semibold uppercase tracking-widest text-slate-500">Our Story</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900 mt-1 mb-5">Tango Taxi Sri Lanka</h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-8">
                    We believe in creating Sri Lanka journeys that go beyond ordinary sightseeing — crafting seamless private transfers and tailor-made island holidays that reflect your pace, whether it's coastal relaxation in Tangalle and Galle, ancient heritage, or wildlife safaris.
                </p>

                <div class="space-y-5">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-stone-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-slate-900 text-base">Crafting journeys that reflect your passions</h3>
                            <p class="text-sm text-slate-500 mt-0.5">Whether it's culture, wildlife, adventure, or pure coastal relaxation.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-stone-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-slate-900 text-base">With a dedicated local team</h3>
                            <p class="text-sm text-slate-500 mt-0.5">Vetted chauffeurs, certified expertise, and 24/7 support across Sri Lanka.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-stone-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-slate-900 text-base">Transparent, all-inclusive pricing</h3>
                            <p class="text-sm text-slate-500 mt-0.5">No hidden highway tolls or surprise fees — just comfortable, reliable rides.</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Trust Stats -->
                <div class="mt-8 pt-6 border-t border-slate-200 grid grid-cols-3 gap-4">
                    <div>
                        <div class="text-2xl font-extrabold text-slate-900">10+</div>
                        <div class="text-xs text-slate-500">Years Experience</div>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-slate-900">5,000+</div>
                        <div class="text-xs text-slate-500">Happy Travelers</div>
                    </div>
                    <div>
                        <div class="text-2xl font-extrabold text-slate-900">24/7</div>
                        <div class="text-xs text-slate-500">WhatsApp Support</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section (Heritage & Trust Block) -->
    <section id="why-choose-us" class="bg-white py-20 border-b border-slate-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12 reveal-on-scroll opacity-0 translate-y-6 transition-all duration-700">
                <p class="text-sm text-slate-600 mb-1">Founded in 2013</p>
                <h2 class="font-serif text-4xl sm:text-5xl font-bold text-slate-900">Why Choose Us?</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
                <div class="reveal-on-scroll opacity-0 translate-y-6 transition-all duration-700 bg-white p-8 rounded-2xl border border-slate-100 shadow-[0_4px_24px_rgba(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.08)] hover:-translate-y-1 text-center">
                    <div class="w-12 h-12 mx-auto mb-4 text-slate-900 flex items-center justify-center">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-2">12+ Years of Experience</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Delivering memorable journeys with trusted expertise built over a decade in Sri Lankan tourism.</p>
                </div>

                <div class="reveal-on-scroll opacity-0 translate-y-6 transition-all duration-700 bg-white p-8 rounded-2xl border border-slate-100 shadow-[0_4px_24px_rgba(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.08)] hover:-translate-y-1 text-center">
                    <div class="w-12 h-12 mx-auto mb-4 text-slate-900 flex items-center justify-center">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-2">Licensed &amp; Recognised</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Officially registered tourist vehicles and vetted chauffeurs for your complete peace of mind.</p>
                </div>

                <div class="reveal-on-scroll opacity-0 translate-y-6 transition-all duration-700 bg-white p-8 rounded-2xl border border-slate-100 shadow-[0_4px_24px_rgba(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.08)] hover:-translate-y-1 text-center">
                    <div class="w-12 h-12 mx-auto mb-4 text-slate-900 flex items-center justify-center">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                    </div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-2">Customized Tours</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Tailor-made itineraries and point-to-point transfers like Tangalle to Galle crafted to your style.</p>
                </div>

                <div class="reveal-on-scroll opacity-0 translate-y-6 transition-all duration-700 bg-white p-8 rounded-2xl border border-slate-100 shadow-[0_4px_24px_rgba(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.08)] hover:-translate-y-1 text-center">
                    <div class="w-12 h-12 mx-auto mb-4 text-slate-900 flex items-center justify-center">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-2">English-Speaking Guides</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Friendly chauffeurs who make your journey smooth, safe, and easy to follow.</p>
                </div>

                <div class="reveal-on-scroll opacity-0 translate-y-6 transition-all duration-700 bg-white p-8 rounded-2xl border border-slate-100 shadow-[0_4px_24px_rgba(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.08)] hover:-translate-y-1 text-center">
                    <div class="w-12 h-12 mx-auto mb-4 text-slate-900 flex items-center justify-center">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-2">24/7 Assistance</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Round-the-clock WhatsApp &amp; email support to keep your trip worry-free, wherever you are.</p>
                </div>

                <div class="reveal-on-scroll opacity-0 translate-y-6 transition-all duration-700 bg-white p-8 rounded-2xl border border-slate-100 shadow-[0_4px_24px_rgba(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgba(0,0,0,0.08)] hover:-translate-y-1 text-center">
                    <div class="w-12 h-12 mx-auto mb-4 text-slate-900 flex items-center justify-center">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-2">Professional Yet Personal</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">A perfect blend of professionalism and personalized service to make you feel at home.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Featured Tour Packages Showcase -->
    <section id="packages" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 reveal-on-scroll opacity-0 translate-y-6 transition-all duration-700">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-ocean">Curated Experiences</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900 mt-1">Featured Tour Packages</h2>
            </div>
            <p class="text-sm text-slate-600 max-w-md">Handcrafted private itineraries with transparent flat rates, air-conditioned vehicles, and English-speaking local chauffeurs.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Package 1 -->
            <article class="pkg-card reveal-on-scroll opacity-0 translate-y-6 transition-all duration-500 bg-sky-50/70 rounded-2xl border border-slate-200/90 overflow-hidden shadow-sm hover:shadow-xl hover:border-ocean/50 flex flex-col group">
                <div class="relative h-52 overflow-hidden">
                    <img src="/uploads/kandy-temple.jpg" alt="Classic Mini Tour" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-white/90 backdrop-blur text-[11px] font-bold text-slate-800">3 Days • Culture</span>
                </div>
                <div class="p-5 flex-1 flex flex-col text-center">
                    <h3 class="font-bold text-lg text-slate-900 mb-2">Classic Mini Tour</h3>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">Colombo, Kandy, Dambulla, Sigiriya &amp; Anuradhapura with private AC transport.</p>
                    <div class="mt-auto pt-3">
                        <button onclick="selectPackage('Classic Mini Tour ($185)')" class="px-6 py-2 rounded-full border border-slate-300 bg-white hover:bg-slate-900 hover:text-white hover:border-slate-900 text-slate-900 text-xs font-semibold transition">
                            Book Now
                        </button>
                    </div>
                </div>
            </article>

            <!-- Package 2 -->
            <article class="pkg-card reveal-on-scroll opacity-0 translate-y-6 transition-all duration-500 bg-sky-50/70 rounded-2xl border border-slate-200/90 overflow-hidden shadow-sm hover:shadow-xl hover:border-ocean/50 flex flex-col group">
                <div class="relative h-52 overflow-hidden">
                    <img src="/uploads/sigiriya-aerial.jpg" alt="Best of Sri Lanka" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-white/90 backdrop-blur text-[11px] font-bold text-slate-800">7 Days • Heritage</span>
                </div>
                <div class="p-5 flex-1 flex flex-col text-center">
                    <h3 class="font-bold text-lg text-slate-900 mb-2">Best of Sri Lanka</h3>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">A week of heritage, wildlife, tea country, and cultural highlights discovery journey.</p>
                    <div class="mt-auto pt-3">
                        <button onclick="selectPackage('Best of Sri Lanka ($490)')" class="px-6 py-2 rounded-full border border-slate-300 bg-white hover:bg-slate-900 hover:text-white hover:border-slate-900 text-slate-900 text-xs font-semibold transition">
                            Book Now
                        </button>
                    </div>
                </div>
            </article>

            <!-- Package 3 -->
            <article class="pkg-card reveal-on-scroll opacity-0 translate-y-6 transition-all duration-500 bg-sky-50/70 rounded-2xl border border-slate-200/90 overflow-hidden shadow-sm hover:shadow-xl hover:border-ocean/50 flex flex-col group">
                <div class="relative h-52 overflow-hidden">
                    <img src="/uploads/yala-leopard.jpg" alt="Scenic Sri Lanka" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-amberwarm text-white text-[11px] font-bold">5 Days • Safari</span>
                </div>
                <div class="p-5 flex-1 flex flex-col text-center">
                    <h3 class="font-bold text-lg text-slate-900 mb-2">Scenic Sri Lanka</h3>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">From Sigiriya rock fortress to Yala National Park and breathtaking hill country.</p>
                    <div class="mt-auto pt-3">
                        <button onclick="selectPackage('Scenic Sri Lanka ($340)')" class="px-6 py-2 rounded-full border border-slate-300 bg-white hover:bg-slate-900 hover:text-white hover:border-slate-900 text-slate-900 text-xs font-semibold transition">
                            Book Now
                        </button>
                    </div>
                </div>
            </article>

            <!-- Package 4 -->
            <article class="pkg-card reveal-on-scroll opacity-0 translate-y-6 transition-all duration-500 bg-sky-50/70 rounded-2xl border border-slate-200/90 overflow-hidden shadow-sm hover:shadow-xl hover:border-ocean/50 flex flex-col group">
                <div class="relative h-52 overflow-hidden">
                    <img src="/uploads/wildlife-peacock.jpg" alt="Ultimate Sri Lanka" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-white/90 backdrop-blur text-[11px] font-bold text-slate-800">10 Days • Island</span>
                </div>
                <div class="p-5 flex-1 flex flex-col text-center">
                    <h3 class="font-bold text-lg text-slate-900 mb-2">Ultimate Sri Lanka</h3>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">The complete island adventure — temples, safaris, Tangalle &amp; Galle beaches, and more.</p>
                    <div class="mt-auto pt-3">
                        <button onclick="selectPackage('Ultimate Sri Lanka ($680)')" class="px-6 py-2 rounded-full border border-slate-300 bg-white hover:bg-slate-900 hover:text-white hover:border-slate-900 text-slate-900 text-xs font-semibold transition">
                            Book Now
                        </button>
                    </div>
                </div>
            </article>
        </div>
    </section>

    <!-- 3. Full-Width Destination Video Showcase -->
    <section id="videos" class="relative w-full min-h-screen flex flex-col justify-between overflow-hidden">
        <!-- Preloaded Seamless Crossfade Videos -->
        <div class="absolute inset-0 z-0">
            <video autoplay muted loop playsinline preload="auto" class="dest-video absolute inset-0 w-full h-full object-cover transition-opacity duration-700 opacity-100" data-idx="0">
                <source src="https://visitsrilankatours.com/wp-content/uploads/2025/10/Pinnawala1.mp4" type="video/mp4">
            </video>
            <video autoplay muted loop playsinline preload="auto" class="dest-video absolute inset-0 w-full h-full object-cover transition-opacity duration-700 opacity-0 pointer-events-none" data-idx="1">
                <source src="https://visitsrilankatours.com/wp-content/uploads/2025/10/Galle1.mp4" type="video/mp4">
            </video>
            <video autoplay muted loop playsinline preload="auto" class="dest-video absolute inset-0 w-full h-full object-cover transition-opacity duration-700 opacity-0 pointer-events-none" data-idx="2">
                <source src="https://visitsrilankatours.com/wp-content/uploads/2025/10/Sigiriya1.mp4" type="video/mp4">
            </video>
            <video autoplay muted loop playsinline preload="auto" class="dest-video absolute inset-0 w-full h-full object-cover transition-opacity duration-700 opacity-0 pointer-events-none" data-idx="3">
                <source src="https://visitsrilankatours.com/wp-content/uploads/2025/10/Home-Banner.webm" type="video/webm">
            </video>
        </div>

        <!-- Clean Top Title -->
        <div class="relative z-10 max-w-[1440px] w-full mx-auto px-4 sm:px-6 lg:px-8 pt-12 text-white">
            <span class="text-xs font-bold uppercase tracking-widest text-yellow-300 drop-shadow-[0_2px_6px_rgba(0,0,0,0.6)]">Sri Lanka in Motion</span>
            <h2 class="font-serif text-3xl sm:text-5xl font-semibold mt-1 drop-shadow-[0_3px_10px_rgba(0,0,0,0.6)]">Discover Our Destinations</h2>
        </div>

        <!-- Clean Bottom Destination Switcher -->
        <div class="relative z-10 max-w-[1440px] w-full mx-auto px-4 sm:px-6 lg:px-8 pb-10 flex flex-wrap items-center gap-2.5">
            <button type="button" onclick="setDestVideo(0)" class="dest-pill px-4 py-2 rounded-full bg-white text-slate-900 text-xs font-bold shadow-md transition">Pinnawala Elephants</button>
            <button type="button" onclick="setDestVideo(1)" class="dest-pill px-4 py-2 rounded-full bg-white/25 hover:bg-white/40 backdrop-blur-md text-white text-xs font-semibold border border-white/40 transition">Galle Fort &amp; Coast</button>
            <button type="button" onclick="setDestVideo(2)" class="dest-pill px-4 py-2 rounded-full bg-white/25 hover:bg-white/40 backdrop-blur-md text-white text-xs font-semibold border border-white/40 transition">Sigiriya Lion Rock</button>
            <button type="button" onclick="setDestVideo(3)" class="dest-pill px-4 py-2 rounded-full bg-white/25 hover:bg-white/40 backdrop-blur-md text-white text-xs font-semibold border border-white/40 transition">Ella &amp; Tea Country</button>
        </div>
    </section>

    <!-- Our Trusted Hotel Partners -->
    <section id="hotel-partners" class="bg-white py-16 border-b border-slate-200/70 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mb-10">
            <span class="text-xs font-bold uppercase tracking-widest text-ocean">Island-Wide Hospitality</span>
            <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mt-1">Our Trusted Hotel Partners</h2>
        </div>

        <div class="marquee-wrap overflow-hidden">
            <div class="marquee-track gap-12 px-6 items-center">
                <?php
                $partners = [
                    ['name' => 'AMAGI HOTELS', 'sub' => 'Negombo • Trincomalee', 'color' => 'text-amber-600'],
                    ['name' => 'AMAYA RESORTS', 'sub' => 'Kandy • Pasikudah • Dambulla', 'color' => 'text-amber-500'],
                    ['name' => 'CINNAMON', 'sub' => 'HOTELS & RESORTS', 'color' => 'text-purple-700'],
                    ['name' => 'EKHO', 'sub' => 'HOTELS & RESORTS', 'color' => 'text-indigo-700'],
                    ['name' => 'JETWING', 'sub' => 'Yala • Galle • Negombo', 'color' => 'text-teal-700'],
                    ['name' => 'HERITANCE', 'sub' => 'Kandalama • Ahungalla', 'color' => 'text-emerald-700'],
                ];
                for ($loop = 0; $loop < 2; $loop++):
                    foreach ($partners as $pt): ?>
                        <div class="w-48 shrink-0 flex flex-col items-center justify-center text-center py-2 opacity-85 hover:opacity-100 transition">
                            <svg class="w-9 h-9 mb-2 <?= $pt['color'] ?>" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-4h6v4M9 10h.01M15 10h.01M9 14h.01M15 14h.01"/>
                            </svg>
                            <div class="font-bold text-sm tracking-widest text-slate-800 uppercase"><?= e($pt['name']) ?></div>
                            <div class="text-[10px] tracking-wider text-slate-400 uppercase mt-0.5"><?= e($pt['sub']) ?></div>
                        </div>
                    <?php endforeach;
                endfor; ?>
            </div>
        </div>
    </section>

    <!-- Latest Traveler Feedback + More Reviews -->
    <section id="latest-feedback" class="bg-ivory py-16 border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-xs font-bold uppercase tracking-widest text-ocean">Verified Guests</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mt-1">Latest Traveler Feedback</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-3">
                        <span class="text-amber-500 font-bold">★★★★★ 5.0</span>
                        <span>Tangalle → Galle</span>
                    </div>
                    <p class="text-sm text-slate-700 leading-relaxed mb-4">"Our Toyota Noah was spotless and our chauffeur knew every quiet beach stop along the south coast. Instant WhatsApp confirmation!"</p>
                    <div class="text-xs font-bold text-slate-900">Emma &amp; Oliver — United Kingdom</div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-3">
                        <span class="text-amber-500 font-bold">★★★★★ 5.0</span>
                        <span>CMB Airport → Ella</span>
                    </div>
                    <p class="text-sm text-slate-700 leading-relaxed mb-4">"Smooth pickup at Colombo Airport after midnight. Comfortable Premio sedan, safe driving up to Ella, and zero hidden tolls."</p>
                    <div class="text-xs font-bold text-slate-900">Lukas Weber — Germany</div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-3">
                        <span class="text-amber-500 font-bold">★★★★★ 5.0</span>
                        <span>7-Day Island Tour</span>
                    </div>
                    <p class="text-sm text-slate-700 leading-relaxed mb-4">"Traveling as a family of 7 in the HiAce High-Roof was effortless. Plenty of luggage space and a wonderful local guide."</p>
                    <div class="text-xs font-bold text-slate-900">Claire Martin — France</div>
                </div>
            </div>

            <!-- Expandable More Reviews -->
            <div id="moreReviewsGrid" class="hidden grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-3">
                        <span class="text-amber-500 font-bold">★★★★★ 5.0</span>
                        <span>Mirissa → Yala</span>
                    </div>
                    <p class="text-sm text-slate-700 leading-relaxed mb-4">"Punctual 5:00 AM pickup for our Yala safari transfer. Highly recommend Tango Taxi for reliable early-morning rides."</p>
                    <div class="text-xs font-bold text-slate-900">Noah &amp; Mia — Australia</div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-3">
                        <span class="text-amber-500 font-bold">★★★★★ 5.0</span>
                        <span>Sigiriya → Kandy</span>
                    </div>
                    <p class="text-sm text-slate-700 leading-relaxed mb-4">"Great communication from booking to drop-off. Our driver spoke great English and showed us hidden viewpoints."</p>
                    <div class="text-xs font-bold text-slate-900">Sofia Rossi — Italy</div>
                </div>
            </div>

            <div class="text-center mt-8">
                <button type="button" id="moreReviewsBtn" onclick="toggleMoreReviews()" class="px-7 py-2.5 rounded-full bg-stone-600 hover:bg-slate-900 text-white text-sm font-semibold transition shadow-sm">
                    More Traveler Reviews
                </button>
            </div>
        </div>
    </section>

    <!-- 2. Private Vehicle Fleet & Interactive Booking / Confirmation Flow -->
    <section id="transfers" class="bg-white border-y border-slate-200/80 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-ocean">Private Fleet</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900 mt-1 mb-3">Modern Vehicles, Zero Surprises</h2>
                <p class="text-sm text-slate-600">Every vehicle is air-conditioned, sanitized, and driven by a vetted, English-speaking chauffeur.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
                <!-- Vehicle 1: Toyota Premio -->
                <div class="rounded-2xl bg-ivory border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg hover:border-ocean/50 transition flex flex-col group">
                    <div class="relative h-48 bg-white overflow-hidden flex items-center justify-center p-3 border-b border-slate-100">
                        <img src="/uploads/fleet-premio.png" alt="Toyota Premio" class="w-full h-full object-contain group-hover:scale-105 transition duration-500">
                        <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-slate-100 text-[10px] font-bold text-slate-700">1–3 Guests</span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <h3 class="font-bold text-lg text-slate-900">Toyota Premio</h3>
                        <p class="text-xs font-medium text-ocean mb-2">Executive Comfort Sedan</p>
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">Smooth, quiet ride ideal for couples and solo travelers on airport pickups and coastal transfers.</p>
                        <div class="flex flex-wrap gap-1.5 text-[11px] font-medium text-slate-700 mb-5">
                            <span class="px-2 py-0.5 bg-white rounded-md border border-slate-200">❄️ Dual AC</span>
                            <span class="px-2 py-0.5 bg-white rounded-md border border-slate-200">📶 Wi-Fi</span>
                            <span class="px-2 py-0.5 bg-white rounded-md border border-slate-200">🧳 2 Bags</span>
                        </div>
                        <button type="button" onclick="selectPackage('Toyota Premio Sedan Transfer')" class="mt-auto w-full py-2.5 rounded-xl bg-white hover:bg-slate-900 hover:text-white border border-slate-300 text-slate-900 text-xs font-bold transition">
                            Select Premio
                        </button>
                    </div>
                </div>

                <!-- Vehicle 2: Toyota Noah -->
                <div class="rounded-2xl bg-ivory border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg hover:border-ocean/50 transition flex flex-col group">
                    <div class="relative h-48 bg-white overflow-hidden flex items-center justify-center p-3 border-b border-slate-100">
                        <img src="/uploads/fleet-noah.png" alt="Toyota Noah" class="w-full h-full object-contain group-hover:scale-105 transition duration-500">
                        <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-ocean/10 text-[10px] font-bold text-ocean-dark">4–6 Guests</span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <h3 class="font-bold text-lg text-slate-900">Toyota Noah</h3>
                        <p class="text-xs font-medium text-ocean mb-2">Luxury Family MPV</p>
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">Modern sliding-door MPV with plush captain seats, ideal for families exploring the island.</p>
                        <div class="flex flex-wrap gap-1.5 text-[11px] font-medium text-slate-700 mb-5">
                            <span class="px-2 py-0.5 bg-white rounded-md border border-slate-200">❄️ Climate AC</span>
                            <span class="px-2 py-0.5 bg-white rounded-md border border-slate-200">🔌 USB Ports</span>
                            <span class="px-2 py-0.5 bg-white rounded-md border border-slate-200">🧳 5 Bags</span>
                        </div>
                        <button type="button" onclick="selectPackage('Toyota Noah MPV Transfer')" class="mt-auto w-full py-2.5 rounded-xl bg-white hover:bg-slate-900 hover:text-white border border-slate-300 text-slate-900 text-xs font-bold transition">
                            Select Noah
                        </button>
                    </div>
                </div>

                <!-- Vehicle 3: Toyota HiAce KDH -->
                <div class="rounded-2xl bg-ivory border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg hover:border-ocean/50 transition flex flex-col group">
                    <div class="relative h-48 bg-white overflow-hidden flex items-center justify-center p-3 border-b border-slate-100">
                        <img src="/uploads/fleet-kdh.png" alt="Toyota HiAce KDH Van" class="w-full h-full object-contain group-hover:scale-105 transition duration-500">
                        <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-amberwarm text-white text-[10px] font-bold">6–8 Guests</span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <h3 class="font-bold text-lg text-slate-900">Toyota HiAce KDH</h3>
                        <p class="text-xs font-medium text-ocean mb-2">Touring Van</p>
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">Spacious legroom, reclining seats, and generous luggage space for small groups and surfers.</p>
                        <div class="flex flex-wrap gap-1.5 text-[11px] font-medium text-slate-700 mb-5">
                            <span class="px-2 py-0.5 bg-white rounded-md border border-slate-200">❄️ Dual-Zone AC</span>
                            <span class="px-2 py-0.5 bg-white rounded-md border border-slate-200">📶 Wi-Fi</span>
                            <span class="px-2 py-0.5 bg-white rounded-md border border-slate-200">🧳 8 Bags</span>
                        </div>
                        <button type="button" onclick="selectPackage('Toyota HiAce KDH Van Transfer')" class="mt-auto w-full py-2.5 rounded-xl bg-white hover:bg-slate-900 hover:text-white border border-slate-300 text-slate-900 text-xs font-bold transition">
                            Select KDH Van
                        </button>
                    </div>
                </div>

                <!-- Vehicle 4: Toyota HiAce High-Roof -->
                <div class="rounded-2xl bg-ivory border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg hover:border-ocean/50 transition flex flex-col group">
                    <div class="relative h-48 bg-white overflow-hidden flex items-center justify-center border-b border-slate-100">
                        <img src="/uploads/fleet-highroof.jpg" alt="Toyota HiAce High-Roof" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-slate-900 text-white text-[10px] font-bold">9–14 Guests</span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <h3 class="font-bold text-lg text-slate-900">HiAce High-Roof</h3>
                        <p class="text-xs font-medium text-ocean mb-2">Grand Touring Coach</p>
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">Extra-tall cabin headroom and panoramic windows built for larger groups and multi-day island tours.</p>
                        <div class="flex flex-wrap gap-1.5 text-[11px] font-medium text-slate-700 mb-5">
                            <span class="px-2 py-0.5 bg-white rounded-md border border-slate-200">❄️ Overhead AC</span>
                            <span class="px-2 py-0.5 bg-white rounded-md border border-slate-200">💺 Reclining</span>
                            <span class="px-2 py-0.5 bg-white rounded-md border border-slate-200">🧳 12+ Bags</span>
                        </div>
                        <button type="button" onclick="selectPackage('Toyota HiAce High-Roof Transfer')" class="mt-auto w-full py-2.5 rounded-xl bg-white hover:bg-slate-900 hover:text-white border border-slate-300 text-slate-900 text-xs font-bold transition">
                            Select High-Roof
                        </button>
                    </div>
                </div>
            </div>

            <!-- Interactive Booking & Confirmation Flow -->
            <div id="booking" class="max-w-4xl mx-auto bg-ivory rounded-3xl border border-slate-200 p-6 sm:p-10 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div>
                        <h3 class="font-serif text-2xl sm:text-3xl font-bold text-slate-900">Book Your Ride or Custom Trip</h3>
                        <p class="text-sm text-slate-600">Instant route request with automated WhatsApp &amp; email confirmation.</p>
                    </div>
                    <div class="inline-flex rounded-xl bg-white p-1 border border-slate-200 text-xs font-semibold">
                        <button type="button" id="tabCustom" class="px-3 py-1.5 rounded-lg bg-ocean text-white transition">Custom Route</button>
                        <button type="button" id="tabPackage" class="px-3 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition">Selected Package</button>
                    </div>
                </div>

                <form id="bookingForm" class="space-y-4">
                    <div id="packageField" class="hidden">
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Selected Tour Package</label>
                        <input type="text" id="selectedPackageInput" readonly class="w-full px-4 py-2.5 rounded-xl bg-ocean-light/40 border border-ocean/30 text-sm font-semibold text-ocean-dark">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Pickup Location</label>
                            <input type="text" id="bookPickup" value="Tangalle" required class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-ocean">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Drop-off Location</label>
                            <input type="text" id="bookDropoff" value="Galle" required class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-ocean">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Full Name</label>
                            <input type="text" id="bookName" required placeholder="e.g., Sarah Jenkins" class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-ocean">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Email Address</label>
                            <input type="email" id="bookEmail" required placeholder="sarah@example.com" class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-ocean">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-600 mb-1">WhatsApp / Phone</label>
                            <input type="text" id="bookPhone" required placeholder="+44 7700 900077" class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-ocean">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Trip Notes / Flight Number (Optional)</label>
                        <textarea id="bookNotes" rows="2" placeholder="Child seat needed, surfboards, or scenic stopovers..." class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-ocean"></textarea>
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-xl bg-slate-900 hover:bg-ocean text-white font-bold text-sm transition shadow-md">
                        Confirm Booking Request
                    </button>
                </form>

                <!-- Booking Confirmation State Preview -->
                <div id="confirmationState" class="hidden mt-6 p-6 rounded-2xl bg-white border-2 border-ocean/40 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span class="text-sm font-bold text-slate-900">Status: Booking Confirmed</span>
                        </div>
                        <span id="confirmRef" class="px-3 py-1 rounded-full bg-ocean-light text-ocean-dark text-xs font-bold"></span>
                    </div>
                    <p id="confirmMessage" class="text-sm text-slate-700 leading-relaxed mb-4"></p>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600">
                        <strong>Automated Confirmation Sent:</strong> A copy of your itinerary &amp; driver assignment has been dispatched to your email and WhatsApp.
                    </div>
                    <button type="button" onclick="resetBookingForm()" class="mt-4 text-xs font-semibold text-ocean hover:underline">
                        + Make another booking
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Why Travel With Us -->
    <section id="why-us" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-ocean">The Tango Standard</span>
                <h2 class="font-serif text-3xl font-bold text-slate-900 mt-1 mb-3">Built for Peace of Mind</h2>
                <p class="text-sm text-slate-600">No haggling, no hidden highway tolls, and instant communication from touchdown to departure.</p>
            </div>
            <div class="p-6 rounded-2xl bg-white border border-slate-200/80">
                <div class="w-10 h-10 rounded-xl bg-ocean-light text-ocean-dark flex items-center justify-center font-bold mb-4">01</div>
                <h3 class="font-bold text-slate-900 mb-2">Transparent Flat Rates</h3>
                <p class="text-sm text-slate-600">All-inclusive quotes covering fuel, expressway tolls, and driver accommodation.</p>
            </div>
            <div class="p-6 rounded-2xl bg-white border border-slate-200/80">
                <div class="w-10 h-10 rounded-xl bg-amberwarm-light text-amberwarm flex items-center justify-center font-bold mb-4">02</div>
                <h3 class="font-bold text-slate-900 mb-2">Vetted Local Chauffeurs</h3>
                <p class="text-sm text-slate-600">Licensed, English-speaking drivers who know the safest routes and hidden coastal gems.</p>
            </div>
            <div class="p-6 rounded-2xl bg-white border border-slate-200/80">
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-800 flex items-center justify-center font-bold mb-4">03</div>
                <h3 class="font-bold text-slate-900 mb-2">Instant WhatsApp Updates</h3>
                <p class="text-sm text-slate-600">Receive live driver details, vehicle plate numbers, and pickup confirmations in seconds.</p>
            </div>
        </div>
    </section>

    <!-- 4. Popular Routes & Destinations Preview -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        <h2 class="text-3xl font-bold text-slate-900 mb-8">Popular Southern &amp; Island Routes</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <button onclick="prefillRoute('Tangalle', 'Galle')" class="text-left overflow-hidden rounded-2xl bg-white border border-slate-200 hover:border-ocean hover:shadow-md transition group flex items-stretch">
                <img src="/uploads/route-galle.jpg" alt="Tangalle to Galle" class="w-28 min-h-[108px] object-cover shrink-0">
                <div class="p-4 flex flex-col justify-center">
                    <span class="text-[11px] font-bold text-ocean uppercase">~1 hr 45 min • Coastal</span>
                    <h3 class="font-bold text-base text-slate-900 mt-0.5 group-hover:text-ocean transition">Tangalle &rarr; Galle</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Click to pre-fill route</p>
                </div>
            </button>
            <button onclick="prefillRoute('Colombo Airport (CMB)', 'Tangalle')" class="text-left overflow-hidden rounded-2xl bg-white border border-slate-200 hover:border-ocean hover:shadow-md transition group flex items-stretch">
                <img src="/uploads/route-airport.jpg" alt="CMB Airport to Tangalle" class="w-28 min-h-[108px] object-cover shrink-0">
                <div class="p-4 flex flex-col justify-center">
                    <span class="text-[11px] font-bold text-ocean uppercase">~3 hr • Expressway</span>
                    <h3 class="font-bold text-base text-slate-900 mt-0.5 group-hover:text-ocean transition">CMB Airport &rarr; Tangalle</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Direct airport pickup</p>
                </div>
            </button>
            <button onclick="prefillRoute('Galle', 'Ella')" class="text-left overflow-hidden rounded-2xl bg-white border border-slate-200 hover:border-ocean hover:shadow-md transition group flex items-stretch">
                <img src="/uploads/route-ella.jpg" alt="Galle to Ella" class="w-28 min-h-[108px] object-cover shrink-0">
                <div class="p-4 flex flex-col justify-center">
                    <span class="text-[11px] font-bold text-ocean uppercase">~3 hr 30 min • Highlands</span>
                    <h3 class="font-bold text-base text-slate-900 mt-0.5 group-hover:text-ocean transition">Galle &rarr; Ella</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Coast to tea country</p>
                </div>
            </button>
            <button onclick="prefillRoute('Mirissa', 'Yala National Park')" class="text-left overflow-hidden rounded-2xl bg-white border border-slate-200 hover:border-ocean hover:shadow-md transition group flex items-stretch">
                <img src="/uploads/route-mirissa.jpg" alt="Mirissa to Yala" class="w-28 min-h-[108px] object-cover shrink-0">
                <div class="p-4 flex flex-col justify-center">
                    <span class="text-[11px] font-bold text-ocean uppercase">~2 hr 15 min • Wildlife</span>
                    <h3 class="font-bold text-base text-slate-900 mt-0.5 group-hover:text-ocean transition">Mirissa &rarr; Yala</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Safari lodge transfer</p>
                </div>
            </button>
        </div>
    </section>

    <!-- 5. Traveler Feedback ("Wish You Were Here" Postcard Slider) -->
    <section class="relative py-24 overflow-hidden text-white">
        <div class="absolute inset-0 z-0">
            <img src="/uploads/sigiriya-sunrise.jpg" alt="Sri Lanka Coastline" class="w-full h-full object-cover blur-[2px] scale-105">
            <div class="absolute inset-0 bg-slate-950/65"></div>
        </div>

        <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-amber-300">✈ Traveler Postcards</span>
            <h2 class="font-serif text-3xl sm:text-5xl font-bold mt-2 mb-2">Wish You Were Here</h2>
            <p class="text-sm text-slate-200 mb-10">Unedited notes from the road — straight from our international travelers.</p>

            <div class="relative flex items-center justify-center gap-4">
                <button id="pcPrev" aria-label="Previous postcard" class="w-10 h-10 rounded-full border border-white/30 bg-white/10 hover:bg-white/25 backdrop-blur flex items-center justify-center transition shrink-0">&larr;</button>

                <!-- Postcard Frame -->
                <div class="w-full max-w-xl p-2 rounded-xl shadow-2xl" style="background: repeating-linear-gradient(135deg, #dc2626 0 10px, #ffffff 10px 20px, #2563eb 20px 30px, #ffffff 30px 40px);">
                    <div class="bg-[#FCFBF7] text-slate-800 rounded-lg p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-12 gap-6 text-left min-h-[250px] items-center">
                        <div class="sm:col-span-7 sm:border-r border-slate-200 sm:pr-6">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Post Card • Sri Lanka</span>
                            <h3 id="pcTitle" class="font-serif text-xl font-bold text-slate-900 mt-1 mb-2">Had a Great Holiday!</h3>
                            <p id="pcBody" class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-4">
                                "Booked a private van from Tangalle to Galle. Our driver arrived 15 minutes early, the AC was ice-cold, and we received WhatsApp confirmation immediately."
                            </p>
                            <div id="pcAuthor" class="font-serif italic text-base font-semibold text-rose-600">Liam &amp; Chloe — UK</div>
                        </div>
                        <div class="sm:col-span-5 flex flex-col items-end justify-between h-full">
                            <div class="flex items-center gap-2">
                                <div class="w-12 h-12 rounded-full border-2 border-dashed border-rose-400/70 flex items-center justify-center text-[9px] font-bold uppercase text-rose-500 rotate-[-12deg]">
                                    Tango<br>Verified
                                </div>
                                <div class="w-14 h-16 rounded border-2 border-emerald-600/40 bg-emerald-50 flex flex-col items-center justify-center text-emerald-700 text-[10px] font-bold">
                                    <span class="text-lg">🌴</span>
                                    <span>SL</span>
                                </div>
                            </div>
                            <div class="w-full space-y-2.5 mt-6">
                                <div class="border-b border-slate-300/80 pb-1 text-[11px] text-slate-400">To: Future Travelers</div>
                                <div id="pcRoute" class="border-b border-slate-300/80 pb-1 text-xs font-medium text-slate-600">Route: Tangalle → Galle</div>
                                <div class="text-amber-500 text-xs">★★★★★ 5.0 / 5.0</div>
                            </div>
                        </div>
                    </div>
                </div>

                <button id="pcNext" aria-label="Next postcard" class="w-10 h-10 rounded-full border border-white/30 bg-white/10 hover:bg-white/25 backdrop-blur flex items-center justify-center transition shrink-0">&rarr;</button>
            </div>

            <div id="pcDots" class="flex justify-center gap-2 mt-6"></div>
        </div>
    </section>

    <!-- Footer (Modern 4-Column Light Mode) -->
    <footer id="contact" class="bg-white text-slate-600 pt-16 pb-8 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            <!-- Column 1: Quick Links -->
            <div>
                <h4 class="text-slate-900 font-bold text-base mb-4">Quick Links</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="#" class="hover:text-ocean transition">Home</a></li>
                    <li><a href="#our-story" class="hover:text-ocean transition">About Us</a></li>
                    <li><a href="#packages" class="hover:text-ocean transition">Tour Packages</a></li>
                    <li><a href="#transfers" class="hover:text-ocean transition">Private Fleet</a></li>
                    <li><a href="/pages/blog/index.php" class="hover:text-ocean transition">Travel Blog</a></li>
                    <li><a href="#booking" class="hover:text-ocean transition">Book a Ride</a></li>
                </ul>
            </div>

            <!-- Column 2: Tours & Transfers -->
            <div>
                <h4 class="text-slate-900 font-bold text-base mb-4">Tours &amp; Transfers</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="#packages" class="hover:text-ocean transition">Classic Mini Tour</a></li>
                    <li><a href="#packages" class="hover:text-ocean transition">Best of Sri Lanka</a></li>
                    <li><a href="#packages" class="hover:text-ocean transition">Scenic Sri Lanka</a></li>
                    <li><a href="#booking" class="hover:text-ocean transition">Tangalle &rarr; Galle Transfer</a></li>
                    <li><a href="#booking" class="hover:text-ocean transition">CMB Airport Pickups</a></li>
                </ul>
            </div>

            <!-- Column 3: Get In Touch -->
            <div>
                <h4 class="text-slate-900 font-bold text-base mb-4">Get In Touch</h4>
                <div class="space-y-2.5 text-sm">
                    <p><span class="font-semibold text-slate-800">Call Us:</span> +94 77 000 0000</p>
                    <p><span class="font-semibold text-slate-800">WhatsApp:</span> +94 77 000 0000</p>
                    <p><a href="mailto:bookings@tangotaxisrilanka.com" class="text-ocean hover:underline">bookings@tangotaxisrilanka.com</a></p>
                    <p class="text-xs text-slate-500 pt-1 leading-relaxed">
                        Tangalle &amp; Galle Southern Coast,<br>
                        Sri Lanka — 24/7 Islandwide Service
                    </p>
                </div>
            </div>

            <!-- Column 4: Brand Logo & Social Icons -->
            <div class="flex flex-col items-start lg:items-end justify-between">
                <div class="mb-5">
                    <img src="/uploads/logo.png" alt="Tango Taxi Sri Lanka" class="h-16 w-auto object-contain">
                </div>
                <div class="flex items-center gap-2.5">
                    <a href="#" aria-label="WhatsApp" class="w-9 h-9 rounded-full bg-slate-100 hover:bg-ocean hover:text-white text-slate-700 flex items-center justify-center transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.79 14.12c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.17-4.93-4.36-.14-.19-1.18-1.57-1.18-3s.75-2.13 1.01-2.42c.27-.29.58-.36.77-.36h.56c.18 0 .42-.07.66.5.24.58.82 2 .89 2.15.07.15.12.32.02.51-.1.19-.15.31-.29.48-.15.17-.31.38-.44.51-.14.14-.29.3-.13.58.17.29.74 1.22 1.59 1.98 1.09.97 2.01 1.27 2.3 1.42.29.14.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.38-.24.65-.14.27.1 1.71.81 2 .95.29.15.48.22.55.34.07.12.07.7-.17 1.38z"/></svg>
                    </a>
                    <a href="#" aria-label="Facebook" class="w-9 h-9 rounded-full bg-slate-100 hover:bg-ocean hover:text-white text-slate-700 flex items-center justify-center transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                    </a>
                    <a href="#" aria-label="Instagram" class="w-9 h-9 rounded-full bg-slate-100 hover:bg-ocean hover:text-white text-slate-700 flex items-center justify-center transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 pt-6 border-t border-slate-200 text-center text-xs text-slate-500">
            &copy; <?= date('Y') ?> Tango Taxi Sri Lanka. All rights reserved. | Developed by <span class="font-semibold text-slate-800">KodeFlow</span>
        </div>
    </footer>

    <script>
        // Page Reload Fill Preloader Fade-Out
        function hidePageLoader() {
            const loader = document.getElementById('pageLoader');
            if (!loader) return;
            loader.classList.add('opacity-0', 'pointer-events-none');
            setTimeout(() => loader.remove(), 500);
        }
        window.addEventListener('load', () => setTimeout(hidePageLoader, 1200));
        setTimeout(hidePageLoader, 2000); // Safety fallback

        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileDrawer = document.getElementById('mobileDrawer');
        mobileMenuBtn.addEventListener('click', () => mobileDrawer.classList.toggle('hidden'));

        // Hide navbar when user scrolls down, show at top
        const mainNav = document.getElementById('mainNav');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 80) {
                mainNav.classList.add('-translate-y-full', 'opacity-0', 'pointer-events-none');
            } else {
                mainNav.classList.remove('-translate-y-full', 'opacity-0', 'pointer-events-none');
            }
        });

        function prefillRoute(pickup, dropoff) {
            document.getElementById('bookPickup').value = pickup;
            document.getElementById('bookDropoff').value = dropoff;
            document.getElementById('packageField').classList.add('hidden');
            document.getElementById('booking').scrollIntoView({ behavior: 'smooth' });
        }

        function selectPackage(pkgName) {
            document.getElementById('selectedPackageInput').value = pkgName;
            document.getElementById('packageField').classList.remove('hidden');
            document.getElementById('tabPackage').className = 'px-3 py-1.5 rounded-lg bg-ocean text-white transition';
            document.getElementById('tabCustom').className = 'px-3 py-1.5 rounded-lg text-slate-600 hover:text-slate-900 transition';
            document.getElementById('booking').scrollIntoView({ behavior: 'smooth' });
        }

        // Booking Confirmation State
        document.getElementById('bookingForm').addEventListener('submit', (e) => {
            e.preventDefault();
            const name = document.getElementById('bookName').value;
            const pickup = document.getElementById('bookPickup').value;
            const dropoff = document.getElementById('bookDropoff').value;
            const ref = 'TT-' + Math.random().toString(36).substring(2, 8).toUpperCase();

            document.getElementById('confirmRef').textContent = 'Ref #' + ref;
            document.getElementById('confirmMessage').textContent =
                `Thank you, ${name}! Your private transfer from ${pickup} to ${dropoff} is confirmed. Our local dispatch team is assigning your chauffeur now.`;
            document.getElementById('bookingForm').classList.add('hidden');
            document.getElementById('confirmationState').classList.remove('hidden');
        });

        function resetBookingForm() {
            document.getElementById('bookingForm').reset();
            document.getElementById('bookingForm').classList.remove('hidden');
            document.getElementById('confirmationState').classList.add('hidden');
        }

        // Smooth Scroll Reveal
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.remove('opacity-0', 'translate-y-6');
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        document.querySelectorAll('.reveal-on-scroll').forEach((el) => revealObserver.observe(el));

        // Subtle 3D Tilt Micro-interaction on Package Cards
        document.querySelectorAll('.pkg-card').forEach((card) => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                card.style.transform = `perspective(900px) rotateX(${(-y * 4).toFixed(2)}deg) rotateY(${(x * 4).toFixed(2)}deg) translateY(-4px)`;
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
            });
        });

        // Seamless Preloaded Destination Video Switcher + Auto-Cycle
        const destVideos = document.querySelectorAll('.dest-video');
        const destPills = document.querySelectorAll('.dest-pill');
        let destIdx = 0;
        let destTimer = null;

        function setDestVideo(idx) {
            destIdx = (idx + destVideos.length) % destVideos.length;
            destVideos.forEach((v, i) => {
                if (i === destIdx) {
                    v.classList.remove('opacity-0', 'pointer-events-none');
                    v.classList.add('opacity-100');
                    v.play().catch(() => {});
                } else {
                    v.classList.remove('opacity-100');
                    v.classList.add('opacity-0', 'pointer-events-none');
                }
            });
            destPills.forEach((p, i) => {
                p.className = i === destIdx
                    ? 'dest-pill px-4 py-2 rounded-full bg-white text-slate-900 text-xs font-bold shadow-md transition'
                    : 'dest-pill px-4 py-2 rounded-full bg-white/25 hover:bg-white/40 backdrop-blur-md text-white text-xs font-semibold border border-white/40 transition';
            });
            clearInterval(destTimer);
            destTimer = setInterval(() => setDestVideo(destIdx + 1), 8000);

        // Toggle More Traveler Reviews
        function toggleMoreReviews() {
            const grid = document.getElementById('moreReviewsGrid');
            const btn = document.getElementById('moreReviewsBtn');
            const isHidden = grid.classList.toggle('hidden');
            btn.textContent = isHidden ? 'More Traveler Reviews' : 'Show Fewer Reviews';
        }
        }
        destTimer = setInterval(() => setDestVideo(destIdx + 1), 8000);

        // Toggle More Traveler Reviews
        function toggleMoreReviews() {
            const grid = document.getElementById('moreReviewsGrid');
            const btn = document.getElementById('moreReviewsBtn');
            const isHidden = grid.classList.toggle('hidden');
            btn.textContent = isHidden ? 'More Traveler Reviews' : 'Show Fewer Reviews';
        }

        // Postcard Feedback Slider
        const postcards = [
            {
                title: 'Had a Great Holiday!',
                body: '"Booked a private van from Tangalle to Galle. Our driver arrived 15 minutes early, the AC was ice-cold, and we received WhatsApp confirmation immediately."',
                author: 'Liam & Chloe — UK',
                route: 'Route: Tangalle → Galle'
            },
            {
                title: 'Seamless Airport Pickup',
                body: '"Super smooth pickup at CMB after a long flight. Transparent flat pricing with zero hidden highway fees. Easily the best way to travel Sri Lanka."',
                author: 'Marco Rossi — Italy',
                route: 'Route: CMB Airport → Tangalle'
            },
            {
                title: 'Unforgettable Safari & Coast',
                body: '"We did the 5-day Scenic Sri Lanka tour. Our chauffeur knew the best quiet beaches, tea viewpoints, and local lunch spots away from the crowds."',
                author: 'Hannah & Ben — Australia',
                route: 'Route: Sigiriya → Yala → Galle'
            }
        ];
        let pcIdx = 0;
        const pcDots = document.getElementById('pcDots');
        function renderPostcard(idx) {
            pcIdx = (idx + postcards.length) % postcards.length;
            const p = postcards[pcIdx];
            document.getElementById('pcTitle').textContent = p.title;
            document.getElementById('pcBody').textContent = p.body;
            document.getElementById('pcAuthor').textContent = p.author;
            document.getElementById('pcRoute').textContent = p.route;
            pcDots.innerHTML = postcards.map((_, i) =>
                `<button onclick="renderPostcard(${i})" class="h-1.5 rounded-full transition-all ${i === pcIdx ? 'w-6 bg-white' : 'w-2 bg-white/40'}"></button>`
            ).join('');
        }
        document.getElementById('pcNext').addEventListener('click', () => renderPostcard(pcIdx + 1));
        document.getElementById('pcPrev').addEventListener('click', () => renderPostcard(pcIdx - 1));
        renderPostcard(0);
        setInterval(() => renderPostcard(pcIdx + 1), 6500);
    </script>
</body>
</html>
