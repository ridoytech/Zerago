@extends('layouts.app')

@section('title', 'Luxury Cleaning Made Simple')

@section('content')
    <!-- HERO -->
    <section id="home" class="relative bg-white min-h-[550px] lg:min-h-[800px] flex items-center mb-40 sm:mb-20 lg:mb-0"
        data-testid="hero-section">

        <div class="absolute inset-0 w-full h-full overflow-hidden">
            <img src="img/hero.png" alt="Luxury Home Cleaning Service" class="w-full h-full object-cover" />
            <div class="absolute inset-0 bg-white/10 lg:bg-white/20"></div>
        </div>

        <div
            class="absolute inset-y-0 -left-[20%] lg:-left-[400px] w-[130%] lg:w-[85%] bg-gradient-to-r from-zblue via-zblue/90 lg:via-zblue/80 to-transparent z-10 pointer-events-none">
        </div>

        <div class="relative z-20 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-28 pb-20 lg:pt-40 lg:pb-44">
            <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-center">

                <div class="text-white">
                    <div
                        class="inline-block bg-zyellow text-zink text-[10px] lg:text-[11px] font-bold tracking-widest uppercase px-3 py-1 rounded-none shadow-sm">
                        Premium Cleaning · Since 2014
                    </div>

                    <h1
                        class="font-display text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-[1.1] mt-4 lg:mt-6">
                        Luxury Cleaning<br />
                        <span class="text-zyellow font-display">Made Simple.</span>
                    </h1>

                    <p class="mt-4 lg:mt-6 text-sm lg:text-lg text-white/90 max-w-xl leading-relaxed">
                        Premium cleaning services that transform your spaces into spotless, refreshing, and welcoming
                        environments — because every detail matters.
                    </p>

                    <div class="mt-6 lg:mt-8 flex flex-col sm:flex-row items-start sm:items-center gap-3 lg:gap-4">
                        <a href="#book" data-testid="hero-get-started-btn"
                            class="inline-flex w-full sm:w-auto justify-center items-center gap-2 rounded-none bg-zyellow hover:bg-zyellow-dark text-zink font-bold tracking-wide px-7 py-3 lg:py-3.5 text-sm uppercase transition-all border border-zyellow shadow-md">
                            Get Started <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </a>
                        <a href="tel:+11234567890" data-testid="hero-phone-btn"
                            class="inline-flex w-full sm:w-auto justify-center items-center gap-2 rounded-none bg-white/10 text-white font-semibold tracking-wide px-6 py-3 lg:py-3.5 text-sm uppercase border border-white/20 hover:border-white hover:bg-white/20 transition-colors backdrop-blur-sm">
                            <i data-lucide="phone" class="h-4 w-4 text-zyellow"></i> 07414 132160
                        </a>
                    </div>

                    <div class="mt-8 lg:mt-12 flex items-center gap-3 lg:gap-4 bg-white/10 backdrop-blur-md border border-white/10 rounded-none p-3 lg:p-4 max-w-md"
                        data-testid="hero-video-card">
                        <div
                            class="relative h-16 w-24 lg:h-20 lg:w-28 rounded-none overflow-hidden flex-shrink-0 border border-white/10">
                            <img src="https://images.pexels.com/photos/4239031/pexels-photo-4239031.jpeg?auto=compress&cs=tinysrgb&w=400"
                                alt="Cleaning preview" class="absolute inset-0 h-full w-full object-cover" />
                            <button data-testid="hero-video-play-btn" aria-label="Play video"
                                class="absolute inset-0 grid place-items-center bg-zblue/20 hover:bg-zblue/40 transition-colors">
                                <span
                                    class="h-8 w-8 lg:h-9 lg:w-9 rounded-none bg-zyellow grid place-items-center shadow-lg">
                                    <i data-lucide="play" class="h-3.5 w-3.5 lg:h-4 lg:w-4 text-white ml-0.5"></i>
                                </span>
                            </button>
                        </div>
                        <div>
                            <p class="font-display text-sm lg:text-base font-bold text-white">Professional & Premium</p>
                            <p class="text-xs lg:text-sm text-white/80 leading-relaxed mt-0.5 lg:mt-1">Exceptional cleaning.
                                Professional standards.</p>
                        </div>
                    </div>
                </div>

                <div class="hidden lg:block"></div>
            </div>
        </div>

        <div
            class="absolute left-0 right-0 -bottom-80 sm:-bottom-24 lg:bottom-0 lg:translate-y-1/2 z-30 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <form id="book" data-testid="estimate-form" onsubmit="event.preventDefault();"
                    class="bg-white border-2 border-zborder rounded-none p-5 lg:p-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_1fr_auto] gap-4 items-end shadow-[0_25px_60px_-15px_rgba(0,71,173,0.15)] relative">

                    <div class="col-span-1 sm:col-span-2 lg:col-span-4 -mb-1 lg:-mb-2">
                        <h3 class="font-display text-xl lg:text-3xl font-bold text-zink">Get your free estimate today!</h3>
                    </div>

                    <label class="flex flex-col gap-1.5 lg:gap-2">
                        <span class="text-[10px] lg:text-xs font-semibold uppercase tracking-wider text-zmute">Your
                            Name</span>
                        <input data-testid="estimate-name-input" type="text" placeholder="John Carter"
                            class="bg-zalt border border-zborder rounded-none lg:rounded-none px-4 lg:px-5 py-3 lg:py-3.5 text-sm focus:outline-none focus:ring-0 focus:border-zblue transition-colors text-white w-full" />
                    </label>

                    <label class="flex flex-col gap-1.5 lg:gap-2">
                        <span class="text-[10px] lg:text-xs font-semibold uppercase tracking-wider text-zmute">Email</span>
                        <input data-testid="estimate-email-input" type="email" placeholder="you@email.com"
                            class="bg-zalt border border-zborder rounded-none lg:rounded-none px-4 lg:px-5 py-3 lg:py-3.5 text-sm focus:outline-none focus:ring-0 focus:border-zblue transition-colors text-white w-full" />
                    </label>

                    <label class="flex flex-col gap-1.5 lg:gap-2 sm:col-span-2 lg:col-span-1">
                        <span class="text-[10px] lg:text-xs font-semibold uppercase tracking-wider text-zmute">Service
                            Type</span>
                        <select data-testid="estimate-service-select"
                            class="bg-zalt border border-zborder rounded-none lg:rounded-none px-4 lg:px-5 py-3 lg:py-3.5 text-sm focus:outline-none focus:ring-0 focus:border-zblue transition-colors appearance-none text-zink w-full">
                            <option value="">Select a service</option>
                            <option>Residential Cleaning</option>
                            <option>Commercial Cleaning</option>
                            <option>Deep Cleaning</option>
                            <option>Office Cleaning</option>
                            <option>Move In / Out</option>
                        </select>
                    </label>

                    <button type="submit" data-testid="estimate-submit-btn"
                        class="inline-flex w-full sm:col-span-2 lg:col-span-1 items-center justify-center gap-2 rounded-none lg:rounded-none bg-zyellow hover:bg-zyellow-dark text-zink font-bold tracking-wide px-8 text-sm uppercase transition-colors border border-zyellow h-[46px] lg:h-[52px] whitespace-nowrap shadow-md mt-2 lg:mt-0 focus:outline-none focus:ring-0">
                        Book Appointment
                    </button>

                </form>
            </div>
        </div>

    </section>

    <!-- RATINGS STRIP -->
    <section class="bg-zalt pt-48 sm:pt-36 lg:pt-32 pb-12" data-testid="ratings-strip">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div
                class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4 lg:gap-6 bg-transparent lg:bg-white lg:border-2 lg:border-zborder lg:rounded-lg lg:px-6 lg:py-6 lg:shadow-[0_10px_30px_-5px_rgba(0,0,0,0.05)]">

                <div
                    class="bg-white border-2 border-zborder lg:border-0 rounded-none lg:rounded-none p-5 lg:p-0 flex items-center gap-4 shadow-sm lg:shadow-none w-full lg:w-auto">
                    <div class="flex gap-0.5">
                        <i data-lucide="star" class="h-5 w-5 fill-zyellow text-zyellow"></i>
                        <i data-lucide="star" class="h-5 w-5 fill-zyellow text-zyellow"></i>
                        <i data-lucide="star" class="h-5 w-5 fill-zyellow text-zyellow"></i>
                        <i data-lucide="star" class="h-5 w-5 fill-zyellow text-zyellow"></i>
                        <i data-lucide="star" class="h-5 w-5 fill-zyellow text-zyellow"></i>
                    </div>
                    <div>
                        <p class="font-display font-bold text-sm text-zink">Over 9,000 five-star</p>
                        <p class="text-xs text-zmute">customer ratings!</p>
                    </div>
                </div>

                <div class="hidden lg:block h-10 w-px bg-zborder"></div>

                <div class="grid grid-cols-2 lg:flex lg:flex-row items-center gap-4 lg:gap-6 w-full lg:w-auto">

                    <div class="bg-white border-2 border-zborder lg:border-0 rounded-2xl lg:rounded-none p-4 lg:p-0 flex flex-col sm:flex-row items-center sm:items-center justify-center sm:justify-start text-center sm:text-left gap-3 shadow-sm lg:shadow-none h-full"
                        data-testid="feature-eco-friendly">
                        <span
                            class="h-10 w-10 rounded-full border-2 border-zborder lg:border grid place-items-center flex-shrink-0 bg-zalt lg:bg-transparent">
                            <i data-lucide="sparkles" class="h-4 w-4 text-zblue"></i>
                        </span>
                        <span class="text-xs sm:text-sm font-bold lg:font-semibold text-zink">Eco-Friendly</span>
                    </div>

                    <div class="bg-white border-2 border-zborder lg:border-0 rounded-2xl lg:rounded-none p-4 lg:p-0 flex flex-col sm:flex-row items-center sm:items-center justify-center sm:justify-start text-center sm:text-left gap-3 shadow-sm lg:shadow-none h-full"
                        data-testid="feature-insured">
                        <span
                            class="h-10 w-10 rounded-full border-2 border-zborder lg:border grid place-items-center flex-shrink-0 bg-zalt lg:bg-transparent">
                            <i data-lucide="shield-check" class="h-4 w-4 text-zblue"></i>
                        </span>
                        <span class="text-xs sm:text-sm font-bold lg:font-semibold text-zink">Insured & Bonded</span>
                    </div>

                    <div class="bg-white border-2 border-zborder lg:border-0 rounded-2xl lg:rounded-none p-4 lg:p-0 flex flex-col sm:flex-row items-center sm:items-center justify-center sm:justify-start text-center sm:text-left gap-3 shadow-sm lg:shadow-none h-full"
                        data-testid="feature-top-rated">
                        <span
                            class="h-10 w-10 rounded-full border-2 border-zborder lg:border grid place-items-center flex-shrink-0 bg-zalt lg:bg-transparent">
                            <i data-lucide="award" class="h-4 w-4 text-zblue"></i>
                        </span>
                        <span class="text-xs sm:text-sm font-bold lg:font-semibold text-zink">Top Rated Pros</span>
                    </div>

                    <div class="bg-white border-2 border-zborder lg:border-0 rounded-2xl lg:rounded-none p-4 lg:p-0 flex flex-col sm:flex-row items-center sm:items-center justify-center sm:justify-start text-center sm:text-left gap-3 shadow-sm lg:shadow-none h-full"
                        data-testid="feature-non-toxic">
                        <span
                            class="h-10 w-10 rounded-full border-2 border-zborder lg:border grid place-items-center flex-shrink-0 bg-zalt lg:bg-transparent">
                            <i data-lucide="leaf" class="h-4 w-4 text-zblue"></i>
                        </span>
                        <span class="text-xs sm:text-sm font-bold lg:font-semibold text-zink">Non-Toxic Pros</span>
                    </div>

                </div>

                <div class="hidden lg:block h-10 w-px bg-zborder"></div>

                <div
                    class="bg-white border-2 border-zborder lg:border-0 rounded-2xl lg:rounded-none p-5 lg:p-0 flex items-center gap-4 shadow-sm lg:shadow-none w-full lg:w-auto">
                    <span class="h-10 w-10 rounded-full bg-zblue grid place-items-center flex-shrink-0 shadow-sm">
                        <i data-lucide="award" class="h-4 w-4 text-white"></i>
                    </span>
                    <div>
                        <p class="font-display font-bold text-sm text-zink">Perfect clean,</p>
                        <p class="text-xs text-zmute">or 3× your money back!</p>
                    </div>
                </div>

            </div>
        </div>
    </section>



    <!-- ABOUT -->
    <section id="about" class="py-20 lg:py-28 bg-zalt" data-testid="about-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-14 items-center">
            <div class="relative">
                <div class="relative rounded-none overflow-hidden border border-zborder aspect-[4/5]">
                    <img src="https://images.unsplash.com/photo-1758273238738-9410f7e9d53c?crop=entropy&cs=srgb&fm=jpg&ixid=M3w3NTY2NjZ8MHwxfHNlYXJjaHwyfHxwcm9mZXNzaW9uYWwlMjBob3VzZSUyMGNsZWFuZXIlMjBzbWlsaW5nfGVufDB8fHx8MTc3OTI2NTgyNXww&ixlib=rb-4.1.0&q=85"
                        alt="About Zerago" class="absolute inset-0 h-full w-full object-cover" />
                </div>
                <div
                    class="absolute -bottom-6 -right-6 hidden lg:block bg-zblue text-white rounded-none px-7 py-6 max-w-[220px]">
                    <p class="font-display text-4xl font-extrabold leading-none">10<span class="text-zyellow">+</span></p>
                    <p class="text-sm opacity-85 mt-2">Years of premium cleaning excellence</p>
                </div>
            </div>
            <div>
                <div class="zerago-eyebrow">About Zerago</div>
                <h2 class="font-display text-3xl text-zyellow lg:text-5xl font-bold tracking-tight mt-3 leading-tight">
                    Luxury Cleaning, <span class="text-zblue font-display">Effortless Shine.</span>
                </h2>
                <p class="text-zmute mt-5 leading-relaxed">
                    At Zerago, we believe a spotless space is the foundation of a calm mind. Our certified specialists
                    combine eco-friendly products with meticulous attention to detail, delivering consistently outstanding
                    results in homes and offices across the city.
                </p>

                <ul class="mt-8 grid sm:grid-cols-2 gap-4">
                    <li class="flex items-start gap-3">
                        <span class="h-6 w-6 rounded-full bg-zyellow grid place-items-center flex-shrink-0 mt-0.5"><i
                                data-lucide="check" class="h-3.5 w-3.5 text-white"></i></span>
                        <span class="text-sm font-medium">Vetted & background-checked staff</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="h-6 w-6 rounded-full bg-zyellow grid place-items-center flex-shrink-0 mt-0.5"><i
                                data-lucide="check" class="h-3.5 w-3.5 text-white"></i></span>
                        <span class="text-sm font-medium">Eco-friendly cleaning products</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="h-6 w-6 rounded-full bg-zyellow grid place-items-center flex-shrink-0 mt-0.5"><i
                                data-lucide="check" class="h-3.5 w-3.5 text-white"></i></span>
                        <span class="text-sm font-medium">Flexible scheduling 7 days a week</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="h-6 w-6 rounded-full bg-zyellow grid place-items-center flex-shrink-0 mt-0.5"><i
                                data-lucide="check" class="h-3.5 w-3.5 text-white"></i></span>
                        <span class="text-sm font-medium">Satisfaction guarantee on every visit</span>
                    </li>
                </ul>

                <div class="mt-9 flex flex-wrap items-center gap-4">
                    <a href="#services" data-testid="about-learn-more-btn"
                        class="inline-flex items-center gap-2 rounded-none bg-zyellow hover:bg-zyellow-dark text-zink font-semibold tracking-wide px-7 py-3.5 text-sm uppercase transition-colors border border-zyellow">
                        Learn More <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                    <div class="flex items-center gap-3">
                        <div class="flex -space-x-2">
                            <img src="https://i.pravatar.cc/40?img=12" alt="customer"
                                class="h-9 w-9 rounded-full border-2 border-white object-cover" />
                            <img src="https://i.pravatar.cc/40?img=32" alt="customer"
                                class="h-9 w-9 rounded-full border-2 border-white object-cover" />
                            <img src="https://i.pravatar.cc/40?img=47" alt="customer"
                                class="h-9 w-9 rounded-full border-2 border-white object-cover" />
                        </div>
                        <div class="text-sm">
                            <p class="font-semibold">9,000+ happy clients</p>
                            <p class="text-xs text-zmute">Rated 4.9 / 5 on average</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section id="services" class="py-20 lg:py-28 bg-white" data-testid="services-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-14 text-center lg:text-left">
                <div>
                    <div
                        class="inline-block bg-gradient-to-r from-zblue to-zblue-dark text-zblue text-[11px] font-bold tracking-widest uppercase px-5 py-2 rounded-full shadow-sm border border-zblue/10">
                        Our Services
                    </div>
                    <h2 class="font-display text-zyellow text-3xl lg:text-5xl font-black tracking-tight text-zink mt-4">
                        Cleaning solutions for <span class="text-zblue font-display">every space.</span>
                    </h2>
                </div>
                <p class="text-zmute max-w-md leading-relaxed font-medium mx-auto lg:mx-0">
                    From regular maintenance to specialty deep cleans, we offer a complete range of services for homes and
                    businesses.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">

                <div data-testid="service-card-0"
                    class="group border-2 border-zborder rounded-none p-6 lg:p-8 bg-white cursor-pointer shadow-[0_15px_40px_-15px_rgba(0,71,173,0.05)] hover:shadow-[0_20px_50px_-10px_rgba(0,71,173,0.12)] hover:border-zblue/30 transition-all duration-300">
                    <span
                        class="inline-grid place-items-center h-14 w-14 rounded-none bg-zyellow group-hover:bg-zblue text-white group-hover:text-white transition-colors duration-300 shadow-sm">
                        <i data-lucide="home" class="h-6 w-6"></i>
                    </span>
                    <h3
                        class="font-display text-xl font-extrabold text-zink mt-6 group-hover:text-zblue transition-colors">
                        Residential Cleaning</h3>
                    <p class="text-sm text-zmute mt-3 leading-relaxed font-medium">Weekly, bi-weekly, or monthly visits
                        tailored to your home.</p>
                    <div class="mt-6 flex items-center gap-2 text-sm font-bold text-zblue group-hover:text-zblue-dark">
                        Learn more <i data-lucide="arrow-right"
                            class="h-4 w-full max-w-[16px] transition-transform duration-300 group-hover:translate-x-1.5"></i>
                    </div>
                </div>

                <div data-testid="service-card-1"
                    class="group border-2 border-zborder rounded-none p-6 lg:p-8 bg-white cursor-pointer shadow-[0_15px_40px_-15px_rgba(0,71,173,0.05)] hover:shadow-[0_20px_50px_-10px_rgba(0,71,173,0.12)] hover:border-zblue/30 transition-all duration-300">
                    <span
                        class="inline-grid place-items-center h-14 w-14 rounded-none bg-zyellow group-hover:bg-zblue text-white group-hover:text-white transition-colors duration-300 shadow-sm">
                        <i data-lucide="building-2" class="h-6 w-6"></i>
                    </span>
                    <h3
                        class="font-display text-xl font-extrabold text-zink mt-6 group-hover:text-zblue transition-colors">
                        Commercial Cleaning</h3>
                    <p class="text-sm text-zmute mt-3 leading-relaxed font-medium">Spotless retail, healthcare, and
                        hospitality environments.</p>
                    <div class="mt-6 flex items-center gap-2 text-sm font-bold text-zblue group-hover:text-zblue-dark">
                        Learn more <i data-lucide="arrow-right"
                            class="h-4 w-full max-w-[16px] transition-transform duration-300 group-hover:translate-x-1.5"></i>
                    </div>
                </div>

                <div data-testid="service-card-2"
                    class="group border-2 border-zborder rounded-none p-6 lg:p-8 bg-white cursor-pointer shadow-[0_15px_40px_-15px_rgba(0,71,173,0.05)] hover:shadow-[0_20px_50px_-10px_rgba(0,71,173,0.12)] hover:border-zblue/30 transition-all duration-300">
                    <span
                        class="inline-grid place-items-center h-14 w-14 rounded-none bg-zyellow group-hover:bg-zblue text-white group-hover:text-white transition-colors duration-300 shadow-sm">
                        <i data-lucide="droplets" class="h-6 w-6"></i>
                    </span>
                    <h3
                        class="font-display text-xl font-extrabold text-zink mt-6 group-hover:text-zblue transition-colors">
                        Deep Cleaning</h3>
                    <p class="text-sm text-zmute mt-3 leading-relaxed font-medium">Top-to-bottom intensive cleaning for a
                        complete refresh.</p>
                    <div class="mt-6 flex items-center gap-2 text-sm font-bold text-zblue group-hover:text-zblue-dark">
                        Learn more <i data-lucide="arrow-right"
                            class="h-4 w-full max-w-[16px] transition-transform duration-300 group-hover:translate-x-1.5"></i>
                    </div>
                </div>

                <div data-testid="service-card-3"
                    class="group border-2 border-zborder rounded-none p-6 lg:p-8 bg-white cursor-pointer shadow-[0_15px_40px_-15px_rgba(0,71,173,0.05)] hover:shadow-[0_20px_50px_-10px_rgba(0,71,173,0.12)] hover:border-zblue/30 transition-all duration-300">
                    <span
                        class="inline-grid place-items-center h-14 w-14 rounded-none bg-zyellow group-hover:bg-zblue text-white group-hover:text-white transition-colors duration-300 shadow-sm">
                        <i data-lucide="briefcase" class="h-6 w-6"></i>
                    </span>
                    <h3
                        class="font-display text-xl font-extrabold text-zink mt-6 group-hover:text-zblue transition-colors">
                        Office Cleaning</h3>
                    <p class="text-sm text-zmute mt-3 leading-relaxed font-medium">Productive workspaces with daily and
                        after-hours service.</p>
                    <div class="mt-6 flex items-center gap-2 text-sm font-bold text-zblue group-hover:text-zblue-dark">
                        Learn more <i data-lucide="arrow-right"
                            class="h-4 w-full max-w-[16px] transition-transform duration-300 group-hover:translate-x-1.5"></i>
                    </div>
                </div>

                <div data-testid="service-card-4"
                    class="group border-2 border-zborder rounded-none p-6 lg:p-8 bg-white cursor-pointer shadow-[0_15px_40px_-15px_rgba(0,71,173,0.05)] hover:shadow-[0_20px_50px_-10px_rgba(0,71,173,0.12)] hover:border-zblue/30 transition-all duration-300">
                    <span
                        class="inline-grid place-items-center h-14 w-14 rounded-none bg-zyellow group-hover:bg-zblue text-white group-hover:text-white transition-colors duration-300 shadow-sm">
                        <i data-lucide="wind" class="h-6 w-6"></i>
                    </span>
                    <h3
                        class="font-display text-xl font-extrabold text-zink mt-6 group-hover:text-zblue transition-colors">
                        Move In / Out</h3>
                    <p class="text-sm text-zmute mt-3 leading-relaxed font-medium">Detailed cleaning for transitions,
                        sales, and rentals.</p>
                    <div class="mt-6 flex items-center gap-2 text-sm font-bold text-zblue group-hover:text-zblue-dark">
                        Learn more <i data-lucide="arrow-right"
                            class="h-4 w-full max-w-[16px] transition-transform duration-300 group-hover:translate-x-1.5"></i>
                    </div>
                </div>

                <div data-testid="service-card-5"
                    class="group border-2 border-zborder rounded-none p-6 lg:p-8 bg-white cursor-pointer shadow-[0_15px_40px_-15px_rgba(0,71,173,0.05)] hover:shadow-[0_20px_50px_-10px_rgba(0,71,173,0.12)] hover:border-zblue/30 transition-all duration-300">
                    <span
                        class="inline-grid place-items-center h-14 w-14 rounded-none bg-zyellow group-hover:bg-zblue text-white group-hover:text-white transition-colors duration-300 shadow-sm">
                        <i data-lucide="sparkles" class="h-6 w-6"></i>
                    </span>
                    <h3
                        class="font-display text-xl font-extrabold text-zink mt-6 group-hover:text-zblue transition-colors">
                        Post-Construction</h3>
                    <p class="text-sm text-zmute mt-3 leading-relaxed font-medium">Dust, debris, and finish-ready cleaning
                        after renovations.</p>
                    <div class="mt-6 flex items-center gap-2 text-sm font-bold text-zblue group-hover:text-zblue-dark">
                        Learn more <i data-lucide="arrow-right"
                            class="h-4 w-full max-w-[16px] transition-transform duration-300 group-hover:translate-x-1.5"></i>
                    </div>
                </div>

            </div>
        </div>
    </section>



    <!-- TESTIMONIALS -->
    <section id="testimonials" class="py-20 lg:py-28 bg-zalt border-y-2 border-zborder overflow-hidden"
        data-testid="testimonials-section">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mb-16">
            <div
                class="inline-block bg-gradient-to-r from-zblue to-zblue-dark text-zblue text-[11px] font-bold tracking-widest uppercase px-5 py-2 rounded-lg shadow-sm border border-zblue/10">
                Testimonials
            </div>
            <h2 class="font-display text-zyellow text-3xl lg:text-5xl font-black tracking-tight text-zink mt-4">
                What our clients <span class="text-zblue font-display">say about us</span>
            </h2>
            <p class="text-zmute max-w-2xl mx-auto text-base lg:text-lg leading-relaxed font-medium mt-4">
                Don't just take our word for it. Here is how we have helped homeowners and businesses maintain pristine,
                healthy, and welcoming spaces.
            </p>
        </div>

        <div class="flex flex-col gap-6 w-full relative">

            <div
                class="flex max-w-full overflow-hidden [mask-image:linear-gradient(to_right,transparent,transparent_5%,#000_10%,#000_90%,transparent_95%,transparent)]">

                <div class="flex w-max gap-6 animate-marquee-left py-2 hover:[animation-play-state:paused]">

                    <div class="w-[350px] bg-white border-2 border-zborder rounded-xl p-6 lg:p-8 shadow-sm shrink-0">
                        <i data-lucide="quote" class="h-6 w-6 text-zyellow fill-zyellow/10"></i>
                        <p class="mt-4 leading-relaxed text-sm text-zink font-medium">"Zerago transformed my apartment. The
                            team was punctual, professional, and left every surface gleaming."</p>
                        <div class="mt-6 flex items-center gap-3">
                            <img src="https://i.pravatar.cc/80?img=47" alt="Amelia R."
                                class="h-10 w-10 rounded-lg object-cover border-2 border-zborder" />
                            <div class="text-left">
                                <p class="font-display font-bold text-sm text-zink">Amelia R.</p>
                                <p class="text-xs text-zmute">Homeowner</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-[350px] bg-white border-2 border-zborder rounded-xl p-6 lg:p-8 shadow-sm shrink-0">
                        <i data-lucide="quote" class="h-6 w-6 text-zyellow fill-zyellow/10"></i>
                        <p class="mt-4 leading-relaxed text-sm text-zink font-medium">"We switched our office cleaning to
                            Zerago six months ago and the difference is night and day. Reliable and friendly."</p>
                        <div class="mt-6 flex items-center gap-3">
                            <img src="https://i.pravatar.cc/80?img=12" alt="Daniel K."
                                class="h-10 w-10 rounded-lg object-cover border-2 border-zborder" />
                            <div class="text-left">
                                <p class="font-display font-bold text-sm text-zink">Daniel K.</p>
                                <p class="text-xs text-zmute">Office Manager</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-[350px] bg-white border-2 border-zborder rounded-xl p-6 lg:p-8 shadow-sm shrink-0">
                        <i data-lucide="quote" class="h-6 w-6 text-zyellow fill-zyellow/10"></i>
                        <p class="mt-4 leading-relaxed text-sm text-zink font-medium">"Their attention to detail is
                            unmatched. From storefront windows to back office, everything sparkles."</p>
                        <div class="mt-6 flex items-center gap-3">
                            <img src="https://i.pravatar.cc/80?img=32" alt="Priya S."
                                class="h-10 w-10 rounded-lg object-cover border-2 border-zborder" />
                            <div class="text-left">
                                <p class="font-display font-bold text-sm text-zink">Priya S.</p>
                                <p class="text-xs text-zmute">Boutique Owner</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-[350px] bg-white border-2 border-zborder rounded-xl p-6 lg:p-8 shadow-sm shrink-0">
                        <i data-lucide="quote" class="h-6 w-6 text-zyellow fill-zyellow/10"></i>
                        <p class="mt-4 leading-relaxed text-sm text-zink font-medium">"Highly professional team. They
                            handled our post-renovation cleanup flawlessly. Very impressed!"</p>
                        <div class="mt-6 flex items-center gap-3">
                            <img src="https://i.pravatar.cc/80?img=50" alt="John D."
                                class="h-10 w-10 rounded-lg object-cover border-2 border-zborder" />
                            <div class="text-left">
                                <p class="font-display font-bold text-sm text-zink">John D.</p>
                                <p class="text-xs text-zmute">Property Developer</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-[350px] bg-white border-2 border-zborder rounded-xl p-6 lg:p-8 shadow-sm shrink-0">
                        <i data-lucide="quote" class="h-6 w-6 text-zyellow fill-zyellow/10"></i>
                        <p class="mt-4 leading-relaxed text-sm text-zink font-medium">"Zerago transformed my apartment. The
                            team was punctual, professional, and left every surface gleaming."</p>
                        <div class="mt-6 flex items-center gap-3">
                            <img src="https://i.pravatar.cc/80?img=47" alt="Amelia R."
                                class="h-10 w-10 rounded-lg object-cover border-2 border-zborder" />
                            <div class="text-left">
                                <p class="font-display font-bold text-sm text-zink">Amelia R.</p>
                                <p class="text-xs text-zmute">Homeowner</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-[350px] bg-white border-2 border-zborder rounded-xl p-6 lg:p-8 shadow-sm shrink-0">
                        <i data-lucide="quote" class="h-6 w-6 text-zyellow fill-zyellow/10"></i>
                        <p class="mt-4 leading-relaxed text-sm text-zink font-medium">"We switched our office cleaning to
                            Zerago six months ago and the difference is night and day. Reliable and friendly."</p>
                        <div class="mt-6 flex items-center gap-3">
                            <img src="https://i.pravatar.cc/80?img=12" alt="Daniel K."
                                class="h-10 w-10 rounded-lg object-cover border-2 border-zborder" />
                            <div class="text-left">
                                <p class="font-display font-bold text-sm text-zink">Daniel K.</p>
                                <p class="text-xs text-zmute">Office Manager</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-[350px] bg-white border-2 border-zborder rounded-xl p-6 lg:p-8 shadow-sm shrink-0">
                        <i data-lucide="quote" class="h-6 w-6 text-zyellow fill-zyellow/10"></i>
                        <p class="mt-4 leading-relaxed text-sm text-zink font-medium">"Their attention to detail is
                            unmatched. From storefront windows to back office, everything sparkles."</p>
                        <div class="mt-6 flex items-center gap-3">
                            <img src="https://i.pravatar.cc/80?img=32" alt="Priya S."
                                class="h-10 w-10 rounded-lg object-cover border-2 border-zborder" />
                            <div class="text-left">
                                <p class="font-display font-bold text-sm text-zink">Priya S.</p>
                                <p class="text-xs text-zmute">Boutique Owner</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-[350px] bg-white border-2 border-zborder rounded-xl p-6 lg:p-8 shadow-sm shrink-0">
                        <i data-lucide="quote" class="h-6 w-6 text-zyellow fill-zyellow/10"></i>
                        <p class="mt-4 leading-relaxed text-sm text-zink font-medium">"Highly professional team. They
                            handled our post-renovation cleanup flawlessly. Very impressed!"</p>
                        <div class="mt-6 flex items-center gap-3">
                            <img src="https://i.pravatar.cc/80?img=50" alt="John D."
                                class="h-10 w-10 rounded-lg object-cover border-2 border-zborder" />
                            <div class="text-left">
                                <p class="font-display font-bold text-sm text-zink">John D.</p>
                                <p class="text-xs text-zmute">Property Developer</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div
                class="flex max-w-full overflow-hidden [mask-image:linear-gradient(to_right,transparent,transparent_5%,#000_10%,#000_90%,transparent_95%,transparent)]">

                <div class="flex w-max gap-6 animate-marquee-right py-2 hover:[animation-play-state:paused]">

                    <div class="w-[350px] bg-white border-2 border-zborder rounded-xl p-6 lg:p-8 shadow-sm shrink-0">
                        <i data-lucide="quote" class="h-6 w-6 text-zyellow fill-zyellow/10"></i>
                        <p class="mt-4 leading-relaxed text-sm text-zink font-medium">"Exceptional service! The team went
                            above and beyond to deep clean our studio before the big launch."</p>
                        <div class="mt-6 flex items-center gap-3">
                            <img src="https://i.pravatar.cc/80?img=33" alt="Marcus T."
                                class="h-10 w-10 rounded-lg object-cover border-2 border-zborder" />
                            <div class="text-left">
                                <p class="font-display font-bold text-sm text-zink">Marcus T.</p>
                                <p class="text-xs text-zmute">Studio Director</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-[350px] bg-white border-2 border-zborder rounded-xl p-6 lg:p-8 shadow-sm shrink-0">
                        <i data-lucide="quote" class="h-6 w-6 text-zyellow fill-zyellow/10"></i>
                        <p class="mt-4 leading-relaxed text-sm text-zink font-medium">"I love their eco-friendly approach.
                            Knowing my kids and pets are safe from harsh chemicals is priceless."</p>
                        <div class="mt-6 flex items-center gap-3">
                            <img src="https://i.pravatar.cc/80?img=44" alt="Sarah W."
                                class="h-10 w-10 rounded-lg object-cover border-2 border-zborder" />
                            <div class="text-left">
                                <p class="font-display font-bold text-sm text-zink">Sarah W.</p>
                                <p class="text-xs text-zmute">Mother of two</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-[350px] bg-white border-2 border-zborder rounded-xl p-6 lg:p-8 shadow-sm shrink-0">
                        <i data-lucide="quote" class="h-6 w-6 text-zyellow fill-zyellow/10"></i>
                        <p class="mt-4 leading-relaxed text-sm text-zink font-medium">"Best end-of-tenancy clean I've ever
                            seen. Landlord was happy, got my full deposit back with zero issues."</p>
                        <div class="mt-6 flex items-center gap-3">
                            <img src="https://i.pravatar.cc/80?img=15" alt="Liam P."
                                class="h-10 w-10 rounded-lg object-cover border-2 border-zborder" />
                            <div class="text-left">
                                <p class="font-display font-bold text-sm text-zink">Liam P.</p>
                                <p class="text-xs text-zmute">Tenant</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-[350px] bg-white border-2 border-zborder rounded-xl p-6 lg:p-8 shadow-sm shrink-0">
                        <i data-lucide="quote" class="h-6 w-6 text-zyellow fill-zyellow/10"></i>
                        <p class="mt-4 leading-relaxed text-sm text-zink font-medium">"Punctual, fast, and extremely
                            detail-oriented. The deep clean left my carpets looking brand new."</p>
                        <div class="mt-6 flex items-center gap-3">
                            <img src="https://i.pravatar.cc/80?img=28" alt="Emma C."
                                class="h-10 w-10 rounded-lg object-cover border-2 border-zborder" />
                            <div class="text-left">
                                <p class="font-display font-bold text-sm text-zink">Emma C.</p>
                                <p class="text-xs text-zmute">Homeowner</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-[350px] bg-white border-2 border-zborder rounded-xl p-6 lg:p-8 shadow-sm shrink-0">
                        <i data-lucide="quote" class="h-6 w-6 text-zyellow fill-zyellow/10"></i>
                        <p class="mt-4 leading-relaxed text-sm text-zink font-medium">"Exceptional service! The team went
                            above and beyond to deep clean our studio before the big launch."</p>
                        <div class="mt-6 flex items-center gap-3">
                            <img src="https://i.pravatar.cc/80?img=33" alt="Marcus T."
                                class="h-10 w-10 rounded-lg object-cover border-2 border-zborder" />
                            <div class="text-left">
                                <p class="font-display font-bold text-sm text-zink">Marcus T.</p>
                                <p class="text-xs text-zmute">Studio Director</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-[350px] bg-white border-2 border-zborder rounded-xl p-6 lg:p-8 shadow-sm shrink-0">
                        <i data-lucide="quote" class="h-6 w-6 text-zyellow fill-zyellow/10"></i>
                        <p class="mt-4 leading-relaxed text-sm text-zink font-medium">"I love their eco-friendly approach.
                            Knowing my kids and pets are safe from harsh chemicals is priceless."</p>
                        <div class="mt-6 flex items-center gap-3">
                            <img src="https://i.pravatar.cc/80?img=44" alt="Sarah W."
                                class="h-10 w-10 rounded-lg object-cover border-2 border-zborder" />
                            <div class="text-left">
                                <p class="font-display font-bold text-sm text-zink">Sarah W.</p>
                                <p class="text-xs text-zmute">Mother of two</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-[350px] bg-white border-2 border-zborder rounded-xl p-6 lg:p-8 shadow-sm shrink-0">
                        <i data-lucide="quote" class="h-6 w-6 text-zyellow fill-zyellow/10"></i>
                        <p class="mt-4 leading-relaxed text-sm text-zink font-medium">"Best end-of-tenancy clean I've ever
                            seen. Landlord was happy, got my full deposit back with zero issues."</p>
                        <div class="mt-6 flex items-center gap-3">
                            <img src="https://i.pravatar.cc/80?img=15" alt="Liam P."
                                class="h-10 w-10 rounded-lg object-cover border-2 border-zborder" />
                            <div class="text-left">
                                <p class="font-display font-bold text-sm text-zink">Liam P.</p>
                                <p class="text-xs text-zmute">Tenant</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-[350px] bg-white border-2 border-zborder rounded-xl p-6 lg:p-8 shadow-sm shrink-0">
                        <i data-lucide="quote" class="h-6 w-6 text-zyellow fill-zyellow/10"></i>
                        <p class="mt-4 leading-relaxed text-sm text-zink font-medium">"Punctual, fast, and extremely
                            detail-oriented. The deep clean left my carpets looking brand new."</p>
                        <div class="mt-6 flex items-center gap-3">
                            <img src="https://i.pravatar.cc/80?img=28" alt="Emma C."
                                class="h-10 w-10 rounded-lg object-cover border-2 border-zborder" />
                            <div class="text-left">
                                <p class="font-display font-bold text-sm text-zink">Emma C.</p>
                                <p class="text-xs text-zmute">Homeowner</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>



    <!-- Gallery -->
    <section class="py-20 lg:py-28 bg-zalt border-y-2 border-zborder overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-16">
                <div
                    class="inline-flex items-center gap-2 bg-white border border-zborder text-zblue text-[11px] font-bold tracking-widest uppercase px-4 py-2 rounded-none mb-5 shadow-sm">
                    <i data-lucide="image" class="h-4 w-4"></i> Our Portfolio
                </div>
                <h2 class="font-display text-zyellow text-3xl md:text-5xl font-black text-zink">
                    See the <span class="text-zblue font-display">Zerago Difference.</span>
                </h2>
                <p class="text-zmute font-medium mt-4 max-w-2xl mx-auto text-sm sm:text-base">
                    Explore our bento gallery to see how we transform messy and dusty spaces into pristine, healthy
                    environments.
                </p>
            </div>

            <div
                class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6 auto-rows-[200px] sm:auto-rows-[250px]">

                <div
                    class="relative group rounded-none overflow-hidden border-2 border-zborder shadow-sm hover:shadow-lg transition-all md:col-span-2 md:row-span-2">
                    <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952?q=80&w=800&auto=format&fit=crop"
                        alt="Living Room Deep Clean"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />

                    <div
                        class="absolute inset-0 bg-gradient-to-t from-white/90 via-white/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    </div>
                    <div
                        class="absolute bottom-0 left-0 p-6 sm:p-8 translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300">
                        <div class="h-10 w-10 bg-zyellow rounded-none grid place-items-center mb-3">
                            <i data-lucide="sparkles" class="h-5 w-5 text-white"></i>
                        </div>
                        <h3 class="text-white font-display text-2xl font-black">Residential Deep Clean</h3>
                        <p class="text-white/80 text-sm font-medium mt-1">Immaculate living spaces, week after week.</p>
                    </div>
                </div>

                <div
                    class="relative group rounded-none overflow-hidden border-2 border-zborder shadow-sm hover:shadow-lg transition-all md:col-span-1 md:row-span-1">
                    <img src="https://images.unsplash.com/photo-1585421514738-01798e348b17?q=80&w=600&auto=format&fit=crop"
                        alt="Eco Products"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />

                    <div
                        class="absolute inset-0 bg-gradient-to-t from-white/90 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    </div>
                    <div
                        class="absolute bottom-0 left-0 p-5 translate-y-2 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300">
                        <h3 class="text-white font-display text-lg font-bold">Eco-Friendly</h3>
                        <p class="text-white/80 text-xs font-medium mt-1">100% safe products.</p>
                    </div>
                </div>

                <div
                    class="relative group rounded-none overflow-hidden border-2 border-zborder shadow-sm hover:shadow-lg transition-all md:col-span-1 md:row-span-2">
                    <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=600&auto=format&fit=crop"
                        alt="Commercial Office"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />

                    <div
                        class="absolute inset-0 bg-gradient-to-t from-white/90 via-white/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    </div>
                    <div
                        class="absolute bottom-0 left-0 p-6 translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300">
                        <div class="h-8 w-8 bg-zblue rounded-none grid place-items-center mb-3">
                            <i data-lucide="building-2" class="h-4 w-4 text-white"></i>
                        </div>
                        <h3 class="text-white font-display text-xl font-bold">Commercial Spaces</h3>
                        <p class="text-white/80 text-xs font-medium mt-1">Boosting workplace productivity.</p>
                    </div>
                </div>

                <div
                    class="relative group rounded-none overflow-hidden border-2 border-zborder shadow-sm hover:shadow-lg transition-all md:col-span-1 md:row-span-1">
                    <img src="https://images.unsplash.com/photo-1556911220-e15b29be8c8f?q=80&w=600&auto=format&fit=crop"
                        alt="Kitchen Clean"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />

                    <div
                        class="absolute inset-0 bg-gradient-to-t from-white/90 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    </div>
                    <div
                        class="absolute bottom-0 left-0 p-5 translate-y-2 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300">
                        <h3 class="text-white font-display text-lg font-bold">Kitchens</h3>
                        <p class="text-white/80 text-xs font-medium mt-1">Grease-free countertops.</p>
                    </div>
                </div>

                <div
                    class="relative group rounded-none overflow-hidden border-2 border-zborder shadow-sm hover:shadow-lg transition-all md:col-span-2 md:row-span-1">
                    <img src="https://images.unsplash.com/photo-1584622650111-993a426fbf0a?q=80&w=800&auto=format&fit=crop"
                        alt="End of Tenancy"
                        class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105" />

                    <div
                        class="absolute inset-0 bg-gradient-to-t from-white/90 via-white/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    </div>
                    <div
                        class="absolute bottom-0 left-0 p-6 translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300">
                        <h3 class="text-white font-display text-xl font-bold">End-of-Tenancy Prep</h3>
                        <p class="text-white/80 text-xs font-medium mt-1">Spotless handover for landlords and tenants.</p>
                    </div>
                </div>

                <div
                    class="relative group rounded-none overflow-hidden border-2 border-zborder shadow-sm hover:shadow-lg transition-all md:col-span-2 lg:col-span-2 md:row-span-1">
                    <img src="https://images.unsplash.com/photo-1603712725038-e9334ae8f39f?q=80&w=800&auto=format&fit=crop"
                        alt="After Builder"
                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />

                    <div
                        class="absolute inset-0 bg-gradient-to-t from-white/90 via-white/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    </div>
                    <div
                        class="absolute bottom-0 left-0 p-6 translate-y-4 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300">
                        <h3 class="text-white font-display text-xl font-bold">After Builder Clean</h3>
                        <p class="text-white/80 text-xs font-medium mt-1">Clearing out dust and heavy debris.</p>
                    </div>
                </div>

            </div>

            <div class="mt-12 text-center">
                <a href="/quote"
                    class="inline-flex items-center gap-2 rounded-none bg-zyellow hover:bg-zblue hover:text-white text-zink font-bold tracking-wide px-8 py-3.5 text-sm uppercase transition-colors border-2 border-zborder hover:border-zblue shadow-sm">
                    Book A Service <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>

        </div>
    </section>



    <!-- Blog -->

    <section id="blog" class="py-20 lg:py-28 bg-white border-t-2 border-zborder" data-testid="blog-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-14 text-center lg:text-left">
                <div>
                    <div
                        class="inline-block bg-gradient-to-r from-zblue to-zblue-dark text-zblue text-[11px] font-bold tracking-widest uppercase px-5 py-2 rounded-lg shadow-sm border border-zblue/10">
                        Our Blog & Insights
                    </div>
                    <h2 class="font-display text-zyellow text-3xl lg:text-5xl font-black tracking-tight text-zink mt-4">
                        Latest news & <span class="text-zblue font-display">cleaning tips.</span>
                    </h2>
                </div>
                <p class="text-zmute max-w-md leading-relaxed font-medium mx-auto lg:mx-0">
                    Stay updated with expert tips, deep cleaning secrets, and professional advice to keep your environment
                    spotless and healthy.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

                <div data-testid="blog-card-0"
                    class="group border-2 border-zborder rounded-none bg-white cursor-pointer shadow-[0_15px_40px_-15px_rgba(0,71,173,0.05)] hover:shadow-[0_20px_50px_-10px_rgba(0,71,173,0.12)] hover:border-zblue/30 transition-all duration-300 p-4 flex flex-col h-full justify-between">
                    <div>
                        <div class="relative h-52 w-full overflow-hidden rounded-none">
                            <img src="https://images.pexels.com/photos/4099467/pexels-photo-4099467.jpeg?auto=compress&cs=tinysrgb&w=600"
                                alt="Cleaning Tips"
                                class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                            <span
                                class="absolute top-3 left-3 bg-zblue text-white text-[10px] font-bold uppercase px-3 py-1 rounded-none shadow-sm">
                                Tips & Tricks
                            </span>
                        </div>

                        <div class="pt-5 px-2">
                            <div class="flex items-center gap-3 text-xs text-zmute font-semibold mb-3">
                                <span class="flex items-center gap-1"><i data-lucide="calendar"
                                        class="h-3.5 w-3.5 text-zblue"></i> May 20, 2026</span>
                                <span class="h-1 w-1 rounded-full bg-zborder"></span>
                                <span class="flex items-center gap-1"><i data-lucide="user"
                                        class="h-3.5 w-3.5 text-zblue"></i> By Admin</span>
                            </div>
                            <h3
                                class="font-display text-lg lg:text-xl font-extrabold text-zink group-hover:text-zblue transition-colors leading-snug">
                                5 Deep Cleaning Secrets Shared by Professional Experts
                            </h3>
                            <p class="text-sm text-zmute mt-3 leading-relaxed line-clamp-2 font-medium">
                                Discover the hidden techniques that commercial cleaners use to save time and get flawless
                                results in less effort.
                            </p>
                        </div>
                    </div>

                    <a href="blog-details"
                        class="pt-4 px-2 mt-4 border-t border-zborder flex items-center gap-2 text-sm font-bold text-zblue group-hover:text-zblue-dark">
                        Read Full Article <i data-lucide="arrow-up-right"
                            class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1 group-hover:-translate-y-1"></i>
                    </a>
                </div>

                <div data-testid="blog-card-1"
                    class="group border-2 border-zborder rounded-none bg-white cursor-pointer shadow-[0_15px_40px_-15px_rgba(0,71,173,0.05)] hover:shadow-[0_20px_50px_-10px_rgba(0,71,173,0.12)] hover:border-zblue/30 transition-all duration-300 p-4 flex flex-col h-full justify-between">
                    <div>
                        <div class="relative h-52 w-full overflow-hidden rounded-none">
                            <img src="https://images.pexels.com/photos/4108715/pexels-photo-4108715.jpeg?auto=compress&cs=tinysrgb&w=600"
                                alt="Eco cleaning"
                                class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                            <span
                                class="absolute top-3 left-3 bg-zblue text-white text-[10px] font-bold uppercase px-3 py-1 rounded-none shadow-sm">
                                Eco-Friendly
                            </span>
                        </div>

                        <div class="pt-5 px-2">
                            <div class="flex items-center gap-3 text-xs text-zmute font-semibold mb-3">
                                <span class="flex items-center gap-1"><i data-lucide="calendar"
                                        class="h-3.5 w-3.5 text-zblue"></i> May 18, 2026</span>
                                <span class="h-1 w-1 rounded-full bg-zborder"></span>
                                <span class="flex items-center gap-1"><i data-lucide="user"
                                        class="h-3.5 w-3.5 text-zblue"></i> By Admin</span>
                            </div>
                            <h3
                                class="font-display text-lg lg:text-xl font-extrabold text-zink group-hover:text-zblue transition-colors leading-snug">
                                Why Switching to Eco-Friendly Products Matters for Health
                            </h3>
                            <p class="text-sm text-zmute mt-3 leading-relaxed line-clamp-2 font-medium">
                                Learn how non-toxic cleaning agents protect your pets, kids, and overall indoor air quality
                                from harmful chemical toxins.
                            </p>
                        </div>
                    </div>

                    <a href="blog-details"
                        class="pt-4 px-2 mt-4 border-t border-zborder flex items-center gap-2 text-sm font-bold text-zblue group-hover:text-zblue-dark">
                        Read Full Article <i data-lucide="arrow-up-right"
                            class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1 group-hover:-translate-y-1"></i>
                    </a>
                </div>

                <div data-testid="blog-card-2"
                    class="group border-2 border-zborder rounded-none bg-white cursor-pointer shadow-[0_15px_40px_-15px_rgba(0,71,173,0.05)] hover:shadow-[0_20px_50px_-10px_rgba(0,71,173,0.12)] hover:border-zblue/30 transition-all duration-300 p-4 flex flex-col h-full justify-between">
                    <div>
                        <div class="relative h-52 w-full overflow-hidden rounded-none">
                            <img src="https://images.pexels.com/photos/3734787/pexels-photo-3734787.jpeg?auto=compress&cs=tinysrgb&w=600"
                                alt="Office Commercial"
                                class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                            <span
                                class="absolute top-3 left-3 bg-zblue text-white text-[10px] font-bold uppercase px-3 py-1 rounded-none shadow-sm">
                                Commercial
                            </span>
                        </div>

                        <div class="pt-5 px-2">
                            <div class="flex items-center gap-3 text-xs text-zmute font-semibold mb-3">
                                <span class="flex items-center gap-1"><i data-lucide="calendar"
                                        class="h-3.5 w-3.5 text-zblue"></i> May 15, 2026</span>
                                <span class="h-1 w-1 rounded-full bg-zborder"></span>
                                <span class="flex items-center gap-1"><i data-lucide="user"
                                        class="h-3.5 w-3.5 text-zblue"></i> By Admin</span>
                            </div>
                            <h3
                                class="font-display text-lg lg:text-xl font-extrabold text-zink group-hover:text-zblue transition-colors leading-snug">
                                The Ultimate Corporate Office Cleaning Checklist
                            </h3>
                            <p class="text-sm text-zmute mt-3 leading-relaxed line-clamp-2 font-medium">
                                Keep workspace productivity high and employee sick-leaves low with our comprehensive office
                                cleaning guideline.
                            </p>
                        </div>
                    </div>

                    <a href="blog-details"
                        class="pt-4 px-2 mt-4 border-t border-zborder flex items-center gap-2 text-sm font-bold text-zblue group-hover:text-zblue-dark">
                        Read Full Article <i data-lucide="arrow-up-right"
                            class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1 group-hover:-translate-y-1"></i>
                    </a>
                </div>

            </div>

            <div class="text-center mt-16 group/btn">
                <a href="/blog" data-testid="blog-view-more-btn"
                    class="inline-flex items-center gap-2 rounded-none bg-zyellow hover:bg-zyellow-dark text-zink font-bold tracking-wide px-8 py-4 text-sm uppercase transition-all duration-300 border border-zyellow shadow-md hover:shadow-lg">
                    View All Posts <i data-lucide="arrow-right"
                        class="h-4 w-4 transition-transform duration-300 group-hover/btn:translate-x-1.5"></i>
                </a>
            </div>

        </div>
    </section>








    <!-- CTA BANNER -->
    <section class="bg-zblue py-16" data-testid="cta-banner">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-[1.4fr_1fr] gap-8 items-center">
            <div>
                <h2 class="font-display text-3xl lg:text-5xl font-bold tracking-tight text-white leading-tight">
                    Ready for a spotless space?<br />
                    <span class="text-zyellow">Book your Zerago clean today.</span>
                </h2>
                <p class="text-white/80 mt-5 max-w-xl">Get a free, no-obligation estimate in under 60 seconds.</p>
            </div>
            <div class="flex flex-wrap gap-4 lg:justify-end">
                <a href="#book" data-testid="cta-banner-book-btn"
                    class="inline-flex items-center gap-2 rounded-none bg-zyellow hover:bg-zyellow-dark text-zink font-semibold tracking-wide px-7 py-3.5 text-sm uppercase transition-colors border border-zyellow">
                    Book Now <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
                <a href="tel:
07414 132160" data-testid="cta-banner-call-btn"
                    class="inline-flex items-center gap-2 rounded-none bg-transparent text-white font-semibold tracking-wide px-6 py-3.5 text-sm uppercase border border-white/40 hover:bg-white hover:text-zblue transition-colors">
                    <i data-lucide="phone" class="h-4 w-4"></i>
                    07414 132160
                </a>
            </div>
        </div>
    </section>



@endsection
