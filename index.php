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
    </style>
</head>
<body class="antialiased selection:bg-ocean/20 selection:text-ocean-dark">

    <!-- Transparent Navigation -->
    <header id="mainNav" class="fixed top-0 inset-x-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Placeholder Brand Logo -->
            <a href="#" class="flex items-center gap-2.5 group">
                <div class="w-9 h-9 rounded-xl bg-ocean text-white flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                    </svg>
                </div>
                <span class="font-extrabold text-white tracking-widest text-xl sm:text-2xl uppercase drop-shadow-sm">Tango Taxi</span>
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
                <a href="#booking" class="hidden sm:inline-flex items-center px-7 py-2.5 rounded-full bg-white/20 hover:bg-white/30 backdrop-blur-md border border-white/35 text-white text-base font-semibold tracking-wide transition shadow-sm">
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
            <a href="#booking" class="inline-block px-8 py-3.5 rounded-full bg-yellow-400 hover:bg-yellow-300 text-slate-950 font-semibold text-sm sm:text-base transition shadow-lg">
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

    <!-- 1. Curated Tour Packages Showcase -->
    <section id="packages" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-ocean">Curated Experiences</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900 mt-1">Signature Island Packages</h2>
            </div>
            <p class="text-sm text-slate-600 max-w-md">Handcrafted private itineraries with transparent flat rates, air-conditioned vehicles, and English-speaking local chauffeurs.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
            <!-- Package 1 -->
            <article class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-xl transition group flex flex-col">
                <div class="relative h-56 overflow-hidden">
                    <img src="/uploads/wildlife-peacock.jpg" alt="Southern Coast & Wildlife Explorer" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/90 backdrop-blur text-xs font-bold text-slate-800">3 Days / 2 Nights</span>
                </div>
                <div class="p-6 flex-1 flex flex-col">
                    <h3 class="font-bold text-xl text-slate-900 mb-2">Southern Coast: Tangalle to Galle</h3>
                    <p class="text-sm text-slate-600 mb-4">Golden beaches, Mirissa whale watching, stilt fishermen, and a guided sunset walk inside Galle Dutch Fort.</p>
                    <ul class="text-xs text-slate-500 space-y-1.5 mb-6">
                        <li>✓ Private AC Sedan or Van + Fuel</li>
                        <li>✓ Flexible beach &amp; café stops</li>
                    </ul>
                    <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-400 block">Starting from</span>
                            <span class="text-xl font-extrabold text-slate-900">$185</span>
                        </div>
                        <button onclick="selectPackage('Southern Coast: Tangalle to Galle ($185)')" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-ocean text-white text-xs font-semibold transition">
                            Book Package
                        </button>
                    </div>
                </div>
            </article>

            <!-- Package 2 -->
            <article class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-xl transition group flex flex-col">
                <div class="relative h-56 overflow-hidden">
                    <img src="/uploads/sigiriya-sunrise.jpg" alt="Cultural Triangle" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-white/90 backdrop-blur text-xs font-bold text-slate-800">Full Day Trip</span>
                </div>
                <div class="p-6 flex-1 flex flex-col">
                    <h3 class="font-bold text-xl text-slate-900 mb-2">Sigiriya &amp; Kandy Heritage</h3>
                    <p class="text-sm text-slate-600 mb-4">Climb the iconic Lion Rock Fortress, visit Dambulla Cave Temple, and experience Kandy's Sacred Tooth Relic.</p>
                    <ul class="text-xs text-slate-500 space-y-1.5 mb-6">
                        <li>✓ Hotel pickup &amp; drop-off</li>
                        <li>✓ Bottled water &amp; Wi-Fi onboard</li>
                    </ul>
                    <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-400 block">Starting from</span>
                            <span class="text-xl font-extrabold text-slate-900">$120</span>
                        </div>
                        <button onclick="selectPackage('Sigiriya & Kandy Heritage ($120)')" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-ocean text-white text-xs font-semibold transition">
                            Book Package
                        </button>
                    </div>
                </div>
            </article>

            <!-- Package 3 -->
            <article class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-xl transition group flex flex-col">
                <div class="relative h-56 overflow-hidden">
                    <img src="/uploads/yala-leopard.jpg" alt="Yala Safari" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-amberwarm text-white text-xs font-bold">Most Popular</span>
                </div>
                <div class="p-6 flex-1 flex flex-col">
                    <h3 class="font-bold text-xl text-slate-900 mb-2">Yala National Park Leopard Safari</h3>
                    <p class="text-sm text-slate-600 mb-4">Early morning 4x4 safari jeep excursion with an expert wildlife tracker from Tangalle, Ella, or Galle.</p>
                    <ul class="text-xs text-slate-500 space-y-1.5 mb-6">
                        <li>✓ Private 4x4 Safari Jeep</li>
                        <li>✓ Chilled refreshments included</li>
                    </ul>
                    <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-xs text-slate-400 block">Starting from</span>
                            <span class="text-xl font-extrabold text-slate-900">$110</span>
                        </div>
                        <button onclick="selectPackage('Yala National Park Leopard Safari ($110)')" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-ocean text-white text-xs font-semibold transition">
                            Book Package
                        </button>
                    </div>
                </div>
            </article>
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

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
                <div class="p-6 rounded-2xl bg-ivory border border-slate-200 hover:border-ocean transition">
                    <div class="text-3xl mb-3">🚗</div>
                    <h3 class="font-bold text-lg text-slate-900">Comfort AC Sedan</h3>
                    <p class="text-xs text-slate-500 mb-4">Toyota Prius / Axio or similar</p>
                    <div class="flex gap-3 text-xs font-semibold text-slate-700 mb-4">
                        <span class="px-2.5 py-1 bg-white rounded-lg border">👤 Up to 3</span>
                        <span class="px-2.5 py-1 bg-white rounded-lg border">🧳 2 Large Bags</span>
                    </div>
                    <p class="text-xs text-slate-600">Ideal for solo travelers &amp; couples on airport or coastal transfers.</p>
                </div>
                <div class="p-6 rounded-2xl bg-ivory border border-slate-200 hover:border-ocean transition">
                    <div class="text-3xl mb-3">🚐</div>
                    <h3 class="font-bold text-lg text-slate-900">Executive KDH Van</h3>
                    <p class="text-xs text-slate-500 mb-4">Toyota HiAce High-Roof</p>
                    <div class="flex gap-3 text-xs font-semibold text-slate-700 mb-4">
                        <span class="px-2.5 py-1 bg-white rounded-lg border">👤 Up to 8</span>
                        <span class="px-2.5 py-1 bg-white rounded-lg border">🧳 8 Large Bags</span>
                    </div>
                    <p class="text-xs text-slate-600">Spacious legroom, dual AC, and surfboard/stroller space for families.</p>
                </div>
                <div class="p-6 rounded-2xl bg-ivory border border-slate-200 hover:border-ocean transition">
                    <div class="text-3xl mb-3">🚙</div>
                    <h3 class="font-bold text-lg text-slate-900">Premium 4x4 SUV</h3>
                    <p class="text-xs text-slate-500 mb-4">Mitsubishi Montero / Prado</p>
                    <div class="flex gap-3 text-xs font-semibold text-slate-700 mb-4">
                        <span class="px-2.5 py-1 bg-white rounded-lg border">👤 Up to 4</span>
                        <span class="px-2.5 py-1 bg-white rounded-lg border">🧳 4 Large Bags</span>
                    </div>
                    <p class="text-xs text-slate-600">Built for hill-country tea estates, Ella, and scenic highland roads.</p>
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
        <h2 class="font-serif text-3xl font-bold text-slate-900 mb-8">Popular Southern &amp; Island Routes</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <button onclick="prefillRoute('Tangalle', 'Galle')" class="text-left p-5 rounded-2xl bg-white border border-slate-200 hover:border-ocean hover:shadow-md transition group">
                <span class="text-xs font-bold text-ocean uppercase">~1 hr 45 min • Coastal</span>
                <h3 class="font-bold text-lg text-slate-900 mt-1 group-hover:text-ocean transition">Tangalle &rarr; Galle</h3>
                <p class="text-xs text-slate-500 mt-2">Click to pre-fill this route in the booking form.</p>
            </button>
            <button onclick="prefillRoute('Colombo Airport (CMB)', 'Tangalle')" class="text-left p-5 rounded-2xl bg-white border border-slate-200 hover:border-ocean hover:shadow-md transition group">
                <span class="text-xs font-bold text-ocean uppercase">~3 hr • Expressway</span>
                <h3 class="font-bold text-lg text-slate-900 mt-1 group-hover:text-ocean transition">CMB Airport &rarr; Tangalle</h3>
                <p class="text-xs text-slate-500 mt-2">Direct airport arrival pickup with name board.</p>
            </button>
            <button onclick="prefillRoute('Galle', 'Ella')" class="text-left p-5 rounded-2xl bg-white border border-slate-200 hover:border-ocean hover:shadow-md transition group">
                <span class="text-xs font-bold text-ocean uppercase">~3 hr 30 min • Highlands</span>
                <h3 class="font-bold text-lg text-slate-900 mt-1 group-hover:text-ocean transition">Galle &rarr; Ella</h3>
                <p class="text-xs text-slate-500 mt-2">Scenic climb from the southern coast to tea country.</p>
            </button>
            <button onclick="prefillRoute('Mirissa', 'Yala National Park')" class="text-left p-5 rounded-2xl bg-white border border-slate-200 hover:border-ocean hover:shadow-md transition group">
                <span class="text-xs font-bold text-ocean uppercase">~2 hr 15 min • Wildlife</span>
                <h3 class="font-bold text-lg text-slate-900 mt-1 group-hover:text-ocean transition">Mirissa &rarr; Yala</h3>
                <p class="text-xs text-slate-500 mt-2">Seamless transfer to your Yala safari lodge.</p>
            </button>
        </div>
    </section>

    <!-- 5. Traveler Reviews & Trust Section -->
    <section class="bg-slate-900 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Verified Travelers</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold mt-1">Loved by International Guests</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-6 rounded-2xl bg-white/5 border border-white/10">
                    <div class="text-amber-400 text-sm mb-3">★★★★★</div>
                    <p class="text-sm text-slate-300 leading-relaxed mb-4">"Booked a private van from Tangalle to Galle. Our driver arrived 15 minutes early, the AC was ice-cold, and we received WhatsApp confirmation immediately."</p>
                    <div class="text-xs font-bold text-white">Liam &amp; Chloe — United Kingdom</div>
                </div>
                <div class="p-6 rounded-2xl bg-white/5 border border-white/10">
                    <div class="text-amber-400 text-sm mb-3">★★★★★</div>
                    <p class="text-sm text-slate-300 leading-relaxed mb-4">"Super smooth airport pickup at CMB after a long flight. Transparent pricing with zero hidden fees. Easily the best way to travel Sri Lanka."</p>
                    <div class="text-xs font-bold text-white">Marco Rossi — Italy</div>
                </div>
                <div class="p-6 rounded-2xl bg-white/5 border border-white/10">
                    <div class="text-amber-400 text-sm mb-3">★★★★★</div>
                    <p class="text-sm text-slate-300 leading-relaxed mb-4">"We did the 3-day Southern Coast package. Our chauffeur knew the best quiet beaches and local lunch spots away from the crowds."</p>
                    <div class="text-xs font-bold text-white">Hannah &amp; Ben — Australia</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="bg-slate-950 text-slate-400 py-14 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-10">
            <div class="md:col-span-2">
                <div class="flex items-center gap-2.5 text-white font-extrabold text-lg mb-3">
                    <div class="w-8 h-8 rounded-lg bg-ocean flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                    </div>
                    <span>Tango Taxi Sri Lanka</span>
                </div>
                <p class="text-sm text-slate-400 max-w-sm">Modern private transfers, airport pickups, and curated island tours across Sri Lanka.</p>
            </div>
            <div>
                <h4 class="text-white font-semibold text-sm mb-3">Explore</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#packages" class="hover:text-white transition">Tour Packages</a></li>
                    <li><a href="#transfers" class="hover:text-white transition">Private Fleet</a></li>
                    <li><a href="#booking" class="hover:text-white transition">Custom Trip</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold text-sm mb-3">Contact</h4>
                <p class="text-sm">bookings@tangotaxisrilanka.com</p>
                <p class="text-sm mt-1">WhatsApp: +94 77 000 0000</p>
                <div class="flex gap-4 mt-4 text-xs font-semibold text-slate-300">
                    <a href="#" class="hover:text-ocean">Instagram</a>
                    <a href="#" class="hover:text-ocean">TripAdvisor</a>
                    <a href="#" class="hover:text-ocean">WhatsApp</a>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 pt-6 border-t border-slate-800/80 text-xs text-slate-500 flex flex-col sm:flex-row justify-between gap-2">
            <span>&copy; <?= date('Y') ?> Tango Taxi Sri Lanka. All rights reserved.</span>
            <span>Crafted for effortless island travel.</span>
        </div>
    </footer>

    <script>
        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileDrawer = document.getElementById('mobileDrawer');
        mobileMenuBtn.addEventListener('click', () => mobileDrawer.classList.toggle('hidden'));

        // Transparent to dark glass navbar on scroll
        const mainNav = document.getElementById('mainNav');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 40) {
                mainNav.classList.add('bg-slate-950/80', 'backdrop-blur-md', 'shadow-sm');
            } else {
                mainNav.classList.remove('bg-slate-950/80', 'backdrop-blur-md', 'shadow-sm');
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
    </script>
</body>
</html>
