<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Zerago — @yield('title', 'Luxury Cleaning Made Simple')</title>
    <meta name="description"
        content="Premium cleaning services that transform your spaces into spotless, refreshing, and welcoming environments." />

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=DM+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        zblue: {
                            DEFAULT: '#0047AD',
                            dark: '#003A8C'
                        },
                        zyellow: {
                            DEFAULT: ' #fac341 ',

                        },
                        zink: '#0A0A0A',
                        zmute: '#5A6678',
                        zalt: '#F4F7FB',
                        zborder: '#E2E8F0',
                    },
                    fontFamily: {
                        display: ['"Playfair Display"', 'serif'],
                        sans: ['"PT Sans"', 'sans-serif'],
                    },


                    // আপনার tailwind.config এর ভেতরে:
                    animation: {
                        // উপরের সারি বামে যাবে
                        'marquee-left': 'marqueeLeft 40s linear infinite',
                        // নিচের সারি ডানে যাবে
                        'marquee-right': 'marqueeRight 40s linear infinite',
                    },
                    keyframes: {
                        marqueeLeft: {
                            '0%': {
                                transform: 'translateX(0)'
                            },
                            '100%': {
                                transform: 'translateX(-50%)'
                            }, // অর্ধেক গেলেই রিস্টার্ট হবে
                        },
                        marqueeRight: {
                            '0%': {
                                transform: 'translateX(-50%)'
                            }, // অর্ধেক থেকে শুরু হয়ে
                            '100%': {
                                transform: 'translateX(0)'
                            }, // জিরোতে আসবে
                        }
                    }
                },
            },
        };
    </script>


    <style type="text/tailwindcss">
        /* গুগল ফন্ট ইমপোর্ট */
        @import url('https://fonts.googleapis.com/css2?family=PT+Sans:ital,wght@0,400;0,700;1,400;1,700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap');

        @layer base {

            /* প্যারাগ্রাফ এবং বডির সাধারণ টেক্সটের জন্য PT Sans */
            body,
            p,
            span {
                @apply font-sans;
            }

            /* হেডিং, লিংক এবং বাটনের জন্য Playfair Display */
            h1,
            h2,
            h3,
            h4,
            h5,
            h6,
            a,
            button {
                @apply font-display;
            }
        }
    </style>

    @vite(['resources/css/app.css'])
</head>

<body class="bg-white text-zink">

    <div class="w-full bg-white text-zink text-xs relative z-30" data-testid="top-utility-bar">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 pb-8 lg:pb-12 flex items-center justify-center lg:justify-between gap-4">
            <a href="/">
                <img src="{{ asset('img/black-logo.png') }}" alt="Special Offer"
                    class="h-14 object-cover rounded-lg hidden md:block">
            </a>
            <div class="flex items-center gap-x-8 gap-y-2 justify-center lg:justify-end w-full lg:w-auto">
                <a href="mailto:contact@zerago.com" data-testid="topbar-email"
                    class="hidden lg:flex items-center gap-3 hover:text-zblue transition-colors group">
                    <div
                        class="h-9 w-9 rounded-full border border-zborder flex items-center justify-center text-zblue group-hover:bg-zalt transition-colors">
                        <i data-lucide="mail" class="h-4 w-4"></i>
                    </div>
                    <div class="flex flex-col text-left">
                        <span class="text-[11px] text-zmute leading-none">contact@zerago.com</span>
                        <span class="text-xs font-bold text-zink mt-0.5">Mail to Us</span>
                    </div>
                </a>

                <div class="hidden lg:flex items-center gap-3">
                    <div class="h-9 w-9 rounded-full border border-zborder flex items-center justify-center text-zblue">
                        <i data-lucide="clock" class="h-4 w-4"></i>
                    </div>
                    <div class="flex flex-col text-left">
                        <span class="text-[11px] text-zmute leading-none">8:00AM - 9:00PM</span>
                        <span class="text-xs font-bold text-zink mt-0.5">SAT - FRI</span>
                    </div>
                </div>

                <a href="tel:+11234567890" data-testid="topbar-phone"
                    class="flex items-center gap-2 lg:gap-3 hover:text-zblue transition-colors group">
                    <div
                        class="h-8 w-8 lg:h-9 lg:w-9 rounded-full border border-zborder flex items-center justify-center text-zblue group-hover:bg-zalt transition-colors">
                        <i data-lucide="phone" class="h-3.5 w-3.5 lg:h-4 lg:w-4"></i>
                    </div>
                    <div class="flex flex-col text-left text-center lg:text-left">
                        <span class="hidden lg:block text-[11px] text-zmute leading-none">Call Anytime</span>
                        <span class="text-sm lg:text-xs font-bold text-zink lg:mt-0.5">
                            07414 132160</span>
                    </div>
                </a>
            </div>

        </div>
    </div>

    <header class="sticky top-2 z-50 w-full px-4 sm:px-6 lg:px-8 -mt-6 -mb-8 lg:-mt-8 lg:-mb-12 pointer-events-none"
        data-testid="main-nav">

        <div
            class="max-w-7xl mx-auto bg-white/95 backdrop-blur-md rounded-none border border-zborder shadow-lg px-4 lg:px-8 h-16 lg:h-20 flex items-center justify-between pointer-events-auto transition-all">

            <a href="#home" class="flex lg:hidden items-center gap-2 select-none">
                <img src="{{ asset('img/black-logo.png') }}" alt="Zerago Logo" class="h-10 object-cover rounded-lg">
            </a>

            <nav class="hidden lg:flex items-center gap-9">
                <a href="/" data-testid="nav-link-home"
                    class="text-sm font-semibold text-zblue transition-colors">Home</a>
                <a href="/about" data-testid="nav-link-about"
                    class="text-sm font-semibold text-zink hover:text-zblue transition-colors">About</a>
                <div class="relative group">
                    <a href="/service" data-testid="nav-link-services"
                        class="text-sm font-bold text-zink hover:text-zblue transition-colors flex items-center gap-1.5 py-2">
                        Services
                        <i data-lucide="chevron-down"
                            class="h-3.5 w-3.5 text-zmute group-hover:rotate-180 transition-transform duration-300"></i>
                    </a>

                    <div
                        class="absolute top-full left-0 w-[300px] pt-4 opacity-0 invisible translate-y-3 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-300 z-50">
                        <div
                            class="bg-white border-2 border-zborder rounded-none shadow-[0_20px_50px_-10px_rgba(0,71,173,0.1)] p-2 flex flex-col gap-1 relative overflow-hidden">

                            <a href="/service"
                                class="flex items-center gap-3 px-3 py-3 rounded-none hover:bg-zalt text-zink hover:text-zblue transition-all duration-200 group/item">
                                <span
                                    class="h-9 w-9 rounded-none bg-zalt  border border-zborder group-hover/item:border-zblue group-hover/item:bg-white grid place-items-center transition-colors flex-shrink-0 shadow-sm">
                                    <i data-lucide="home" class="h-4 w-4 text-zblue"></i>
                                </span>
                                <span class="text-sm font-display font-extrabold tracking-wide">Residential Regular Cleaning</span>
                            </a>

                            <a href="/service/commercial"
                                class="flex items-center gap-3 px-3 py-3 rounded-none hover:bg-zalt text-zink hover:text-zblue transition-all duration-200 group/item">
                                <span
                                    class="h-9 w-9 rounded-none bg-zalt border border-zborder group-hover/item:border-zblue group-hover/item:bg-white grid place-items-center transition-colors flex-shrink-0 shadow-sm">
                                    <i data-lucide="building-2" class="h-4 w-4 text-zblue"></i>
                                </span>
                                <span class="text-sm font-displayfont-extrabold tracking-wide">Commercial Cleaning</span>
                            </a>

                            <a href="/service/after-builder"
                                class="flex items-center gap-3 px-3 py-3 rounded-none hover:bg-zalt text-zink hover:text-zblue transition-all duration-200 group/item">
                                <span
                                    class="h-9 w-9 rounded-none bg-zalt border border-zborder group-hover/item:border-zblue group-hover/item:bg-white grid place-items-center transition-colors flex-shrink-0 shadow-sm">
                                    <i data-lucide="hammer" class="h-4 w-4 text-zblue"></i>
                                </span>
                                <span class="text-sm font-display font-extrabold tracking-wide">After Builder Cleaning</span>
                            </a>

                            <a href="/service/end-of-tenancy"
                                class="flex items-center gap-3 px-3 py-3 rounded-none hover:bg-zalt text-zink hover:text-zblue transition-all duration-200 group/item">
                                <span
                                    class="h-9 w-9 rounded-none bg-zalt border border-zborder group-hover/item:border-zblue group-hover/item:bg-white grid place-items-center transition-colors flex-shrink-0 shadow-sm">
                                    <i data-lucide="key" class="h-4 w-4 text-zblue"></i>
                                </span>
                                <span class="text-sm font-display font-extrabold tracking-wide leading-tight">End-of-Tenancy & Deep
                                    Cleaning</span>
                            </a>

                        </div>
                    </div>
                </div>
                <a href="/offices" data-testid="nav-link-portfolio"
                    class="text-sm font-semibold text-zink hover:text-zblue transition-colors">Locations</a>
                <a href="/faq" data-testid="nav-link-pages"
                    class="text-sm font-semibold text-zink hover:text-zblue transition-colors flex items-center gap-1">FAQ</a>
                <a href="/blog" data-testid="nav-link-pages"
                    class="text-sm font-semibold text-zink hover:text-zblue transition-colors flex items-center gap-1">Blog</a>
                <a href="/contact" data-testid="nav-link-contact"
                    class="text-sm font-semibold text-zink hover:text-zblue transition-colors">Contact</a>
            </nav>

            <div class="flex items-center gap-4">
                <a href="/quote" data-testid="nav-book-now-btn"
                    class="hidden sm:inline-flex items-center justify-center  bg-zyellow hover:bg-zyellow-dark text-zink font-bold tracking-wide px-7 py-3 text-sm uppercase transition-all duration-300 border border-zyellow shadow-sm">
                    Request A Quote
                </a>

                <button id="menuToggle" aria-label="Toggle Menu"
                    class="lg:hidden p-2 text-zink hover:text-zblue focus:outline-none flex items-center justify-center">
                    <i data-lucide="menu" id="iconMenu" class="h-6 w-6 block"></i>
                    <i data-lucide="x" id="iconClose" class="h-6 w-6 hidden"></i>
                </button>
            </div>
        </div>

        <div id="mobileMenu"
            class="hidden lg:hidden mt-2 mx-auto max-w-7xl bg-white rounded-2xl border border-zborder shadow-xl p-6 absolute left-4 right-4 z-50 pointer-events-auto">
            <nav class="flex flex-col gap-4">
                <a href="/" class="text-base font-semibold text-zblue py-2 border-b border-zalt">Home</a>
                <a href="/about"
                    class="text-base font-semibold text-zink hover:text-zblue py-2 border-b border-zalt">About</a>
                <a href="/services"
                    class="text-base font-semibold text-zink hover:text-zblue py-2 border-b border-zalt flex justify-between items-center">Services
                    <span>+</span></a>
                <a href="/offices"
                    class="text-base font-semibold text-zink hover:text-zblue py-2 border-b border-zalt">Locations</a>
                <a href="/faq"
                    class="text-base font-semibold text-zink hover:text-zblue py-2 border-b border-zalt">FAQ</a>
                <a href="/blog"
                    class="text-base font-semibold text-zink hover:text-zblue py-2 border-b border-zalt">Blog</a>
                <a href="/contact" class="text-base font-semibold text-zink hover:text-zblue py-2">Contact</a>
                <a href="/quote"
                    class="mt-4 w-full inline-flex items-center justify-center  bg-zyellow hover:bg-zyellow-dark text-zink font-bold tracking-wide py-4 text-sm uppercase text-center shadow-md transition-colors border border-zyellow">
                    Book Now
                </a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer id="contact" class="bg-zink text-white pt-16 pb-8" data-testid="footer">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid sm:grid-cols-2 lg:grid-cols-4 gap-10">

            <div class="lg:col-span-1">
                <img src="{{ asset('img/logo.png') }}" alt="Zerago Logo" class="h-14 object-cover rounded-lg mb-4">
                <p class="text-sm text-white/70 mt-5 leading-relaxed">
                    We are your trusted cleaning company, committed to consistently delivering exceptional cleaning
                    services.
                </p>
                <div class="mt-6 flex gap-3">
                    <a href="#" aria-label="Instagram"
                        class="h-10 w-10 grid place-items-center rounded-full border border-white/20 hover:bg-zyellow hover:text-zink transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                    </a>
                    <a href="#" aria-label="Facebook"
                        class="h-10 w-10 grid place-items-center rounded-full border border-white/20 hover:bg-zyellow hover:text-zink transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <div>
                <p class="font-display font-bold text-sm uppercase tracking-wider mb-5">Quick Links</p>
                <ul class="space-y-3 text-sm text-white/70">
                    <li><a href="#" class="hover:text-zyellow transition-colors">Home</a></li>
                    <li><a href="#about" class="hover:text-zyellow transition-colors">About us</a></li>
                    <li><a href="#faq" class="hover:text-zyellow transition-colors">FAQs</a></li>
                    <li><a href="#blog" class="hover:text-zyellow transition-colors">Blog</a></li>
                    <li><a href="#contact" class="hover:text-zyellow transition-colors">Contact us</a></li>
                </ul>
            </div>

            <div>
                <p class="font-display font-bold text-sm uppercase tracking-wider mb-5">Our Services</p>
                <ul class="space-y-3 text-sm text-white/70">
                    <li><a href="#" class="hover:text-zyellow transition-colors">Residential Regular
                            Cleaning</a></li>
                    <li><a href="#" class="hover:text-zyellow transition-colors">Commercial Cleaning</a></li>
                    <li><a href="#" class="hover:text-zyellow transition-colors">After Builder Cleaning</a></li>
                    <li><a href="#" class="hover:text-zyellow transition-colors">End-Of-Tenancy & Deep
                            Cleaning</a></li>
                </ul>
            </div>

            <div>
                <p class="font-display font-bold text-sm uppercase tracking-wider mb-5">Locations We Service</p>
                <ul class="space-y-3 text-sm text-white/70">
                    <li><span class="hover:text-zyellow transition-colors cursor-default">Colchester</span></li>
                    <li><span class="hover:text-zyellow transition-colors cursor-default">Chelmsford</span></li>
                    <li><span class="hover:text-zyellow transition-colors cursor-default">Ipswich</span></li>
                    <li><span class="hover:text-zyellow transition-colors cursor-default">Harwich</span></li>
                    <li><span class="hover:text-zyellow transition-colors cursor-default">Clacton-on-Sea</span></li>
                    <li><span class="hover:text-zyellow transition-colors cursor-default">Braintree</span></li>
                    <li><span class="hover:text-zyellow transition-colors cursor-default">London</span></li>
                    <li><span class="hover:text-zyellow transition-colors cursor-default">All Cities in Essex</span>
                    </li>
                </ul>
            </div>
        </div>

        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-14 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-white/60">
            <p>© <span id="year"></span> Zerago. All rights reserved.</p>
            <div class="flex gap-6">
                <a href="#" class="hover:text-zyellow transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-zyellow transition-colors">Terms of Service</a>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

    <script>
        // Lucide আইকন রেন্ডার করা
        if (window.lucide && lucide.createIcons) {
            lucide.createIcons();
        }

        // অটো কপিরাইট ইয়ার
        const yearEl = document.getElementById('year');
        if (yearEl) yearEl.textContent = new Date().getFullYear();
    </script>

    @vite(['resources/js/app.js'])



</body>

</html>
