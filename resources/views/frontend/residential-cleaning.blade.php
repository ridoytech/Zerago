@extends('layouts.app')

@section('title', 'Service Details')

@section('content')






    <main>
        <section class="relative pt-32 pb-24 lg:pt-20 lg:pb-24 overflow-hidden border-b-4 border-zyellow">
            <div class="absolute inset-0 w-full h-full">
                <img src="https://images.pexels.com/photos/4107120/pexels-photo-4107120.jpeg?auto=compress&cs=tinysrgb&w=1920"
                    alt="Residential Cleaning" class="w-full h-full object-cover" />
                <div class="absolute inset-0 bg-zblue/85 mix-blend-multiply"></div>
                <div class="absolute inset-0 bg-gradient-to-b from-zink/50 via-transparent to-zblue/90"></div>
            </div>

            <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div
                    class="inline-flex items-center gap-2 px-5 py-2 rounded-none bg-white/10 border border-white/20 backdrop-blur-md text-white text-[11px] font-bold tracking-widest uppercase mb-6 shadow-lg">
                    <i data-lucide="home" class="h-4 w-4"></i> Our Services
                </div>

                <h1
                    class="font-display text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.2] mb-6">
                    Residential Regular Cleaning in
                    <span class="text-zyellow drop-shadow-md font-display">Colchester, Chelmsford, Ipswich, & London</span>
                </h1>
            </div>
        </section>

        <section class="py-20 lg:py-28 bg-white border-b-2 border-zborder overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">

                    <div class="relative group">
                        <div
                            class="relative rounded-none overflow-hidden border-2 border-zborder shadow-[0_20px_50px_-15px_rgba(0,71,173,0.1)] aspect-[4/5] lg:aspect-auto lg:h-[600px]">
                            <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952?q=80&w=800&auto=format&fit=crop"
                                alt="Weekly Home Cleaning"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
                        </div>
                        <div
                            class="absolute -bottom-6 -right-6 lg:-right-10 bg-white border-2 border-zborder p-5 rounded-none shadow-xl flex items-center gap-4 z-20 hidden sm:flex">
                            <span class="h-12 w-12 rounded-full bg-zblue text-white grid place-items-center">
                                <i data-lucide="calendar-check-2" class="h-6 w-6"></i>
                            </span>
                            <div>
                                <p class="font-display font-black text-zink text-lg">Weekly Service</p>
                                <p class="text-xs text-zmute font-bold uppercase tracking-wider">Trusted by 1000+</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div
                            class="inline-block bg-zalt border border-zborder text-zblue text-[10px] font-bold tracking-widest uppercase px-3 py-1 rounded-none mb-4">
                            Overview
                        </div>
                        <h2 class="font-display text-zyellow text-3xl lg:text-4xl font-extrabold text-zink mb-6 leading-tight">
                            Reliable Weekly  <br /><span class="text-zblue font-display">Cleaning for Your Home</span>
                        </h2>

                        <div class="space-y-5 text-zmute leading-relaxed font-medium mb-10">
                            <p>
                                We understand the struggle of keeping up with household cleaning while balancing work,
                                family, and other responsibilities. That’s why we offer weekly standard cleaning services to
                                help maintain a fresh, tidy home. If you ever need an urgent or last-minute cleaning
                                session, we also offer same-day and emergency cleaning services.
                            </p>
                            <p>
                                Our services are designed to fit seamlessly into your routine, providing the same trusted
                                cleaner every time for consistency and reliability.
                            </p>
                            <p class="bg-zalt/50 border border-zborder p-5 rounded-2xl text-zink font-bold shadow-sm">
                                <i data-lucide="map-pin" class="inline-block h-5 w-5 text-zyellow mr-2 -mt-1"></i>
                                A clean home isn’t just about appearances—it’s about comfort, hygiene, and peace of mind. We
                                provide professional residential regular cleaning to homeowners in Essex county, including
                                Colchester, Chelmsford, Braintree, Clacton-on-Sea, and Harwich. We also cover Ipswich and
                                London. With us, your space stays spotless week after week.
                            </p>
                        </div>

                        <a href="#contact"
                            class="inline-flex items-center gap-2 rounded-none bg-zyellow hover:bg-zyellow-dark text-zink font-bold tracking-wide px-8 py-4 text-sm uppercase transition-all duration-300 border border-zyellow shadow-md hover:shadow-lg">
                            Contact us <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </a>
                    </div>

                </div>
            </div>
        </section>

        <section class="py-20 lg:py-28 bg-zalt border-b-2 border-zborder overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">

                    <div class="order-2 lg:order-1">
                        <div
                            class="inline-block bg-white border border-zborder text-zblue text-[10px] font-bold tracking-widest uppercase px-3 py-1 rounded-full mb-4">
                            Our Process
                        </div>
                        <h2 class="font-display text-zyellow text-3xl lg:text-4xl font-extrabold text-zink mb-6">
                            How We <span class="text-zblue font-display">Clean</span>
                        </h2>
                        <p class="text-zmute font-medium mb-8">
                            Our experienced cleaners follow a thorough process to ensure every part of your home is fresh
                            and hygienic:
                        </p>

                        <div class="space-y-4">
                            <div
                                class="flex items-start gap-4 p-5 rounded-none bg-white border-2 border-transparent hover:border-zblue/30 transition-colors shadow-sm group">
                                <span
                                    class="h-10 w-10 rounded-full bg-zalt border border-zborder grid place-items-center flex-shrink-0 group-hover:bg-zblue transition-colors mt-0.5">
                                    <i data-lucide="wind" class="h-5 w-5 text-zblue group-hover:text-white"></i>
                                </span>
                                <div>
                                    <h4
                                        class="font-display text-lg font-bold text-zink group-hover:text-zblue transition-colors">
                                        Dusting & Wiping</h4>
                                    <p class="text-sm text-zmute font-medium mt-1">Removing dust from all surfaces,
                                        including shelves, countertops, and furniture.</p>
                                </div>
                            </div>

                            <div
                                class="flex items-start gap-4 p-5 rounded-none bg-white border-2 border-transparent hover:border-zblue/30 transition-colors shadow-sm group">
                                <span
                                    class="h-10 w-10 rounded-full bg-zalt border border-zborder grid place-items-center flex-shrink-0 group-hover:bg-zblue transition-colors mt-0.5">
                                    <i data-lucide="waves" class="h-5 w-5 text-zblue group-hover:text-white"></i>
                                </span>
                                <div>
                                    <h4
                                        class="font-display text-lg font-bold text-zink group-hover:text-zblue transition-colors">
                                        Vacuuming & Mopping</h4>
                                    <p class="text-sm text-zmute font-medium mt-1">Keeping your floors spotless and free
                                        from dirt and allergens.</p>
                                </div>
                            </div>

                            <div
                                class="flex items-start gap-4 p-5 rounded-none bg-white border-2 border-transparent hover:border-zblue/30 transition-colors shadow-sm group">
                                <span
                                    class="h-10 w-10 rounded-full bg-zalt border border-zborder grid place-items-center flex-shrink-0 group-hover:bg-zblue transition-colors mt-0.5">
                                    <i data-lucide="sparkles" class="h-5 w-5 text-zblue group-hover:text-white"></i>
                                </span>
                                <div>
                                    <h4
                                        class="font-display text-lg font-bold text-zink group-hover:text-zblue transition-colors">
                                        Kitchen & Bathroom Cleaning</h4>
                                    <p class="text-sm text-zmute font-medium mt-1">Scrubbing sinks, countertops, and
                                        appliances to maintain a germ-free environment.</p>
                                </div>
                            </div>

                            <div
                                class="flex items-start gap-4 p-5 rounded-none bg-white border-2 border-transparent hover:border-zblue/30 transition-colors shadow-sm group">
                                <span
                                    class="h-10 w-10 rounded-full bg-zalt border border-zborder grid place-items-center flex-shrink-0 group-hover:bg-zblue transition-colors mt-0.5">
                                    <i data-lucide="check-square" class="h-5 w-5 text-zblue group-hover:text-white"></i>
                                </span>
                                <div>
                                    <h4
                                        class="font-display text-lg font-bold text-zink group-hover:text-zblue transition-colors">
                                        Tidying & Organizing</h4>
                                    <p class="text-sm text-zmute font-medium mt-1">Light organization to keep your home
                                        looking its best and welcoming.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="order-1 lg:order-2 relative group">
                        <div
                            class="absolute inset-0 bg-zblue translate-x-4 translate-y-4 rounded-none opacity-20 group-hover:translate-x-6 group-hover:translate-y-6 transition-transform duration-500">
                        </div>
                        <div
                            class="relative rounded-none overflow-hidden border-2 border-zborder shadow-lg aspect-[4/5] lg:aspect-square">
                            <img src="https://images.unsplash.com/photo-1585421514738-01798e348b17?q=80&w=800&auto=format&fit=crop"
                                alt="Our Cleaning Process"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="py-20 lg:py-28 bg-white overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">

                    <div class="relative group">
                        <div
                            class="relative rounded-none overflow-hidden border-2 border-zborder shadow-lg aspect-[4/5] lg:aspect-auto lg:h-[650px]">
                            <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=800&auto=format&fit=crop"
                                alt="Why Choose Us"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
                        </div>
                    </div>

                    <div>
                        <div
                            class="inline-block bg-zalt border border-zborder text-zblue text-[10px] font-bold tracking-widest uppercase px-3 py-1 rounded-full mb-4">
                            Benefits
                        </div>
                        <h2 class="font-display text-zyellow text-3xl lg:text-4xl font-extrabold text-zink mb-8">
                            Why Choose <span class="text-zblue font-display">Us?</span>
                        </h2>

                        <div class="space-y-6">

                            <div class="flex items-start gap-3">
                                <span
                                    class="mt-1 h-6 w-6 rounded-full bg-zblue/10 flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="check" class="h-4 w-4 text-zblue"></i>
                                </span>
                                <div>
                                    <h4 class="font-bold text-zink text-lg">Consistent Cleaners</h4>
                                    <p class="text-zmute text-sm font-medium">The same professional cleaner for each visit,
                                        ensuring familiarity and trust.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <span
                                    class="mt-1 h-6 w-6 rounded-full bg-zblue/10 flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="check" class="h-4 w-4 text-zblue"></i>
                                </span>
                                <div>
                                    <h4 class="font-bold text-zink text-lg">Flexible Scheduling</h4>
                                    <p class="text-zmute text-sm font-medium">Set up a weekly plan that works best for your
                                        personal routine.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <span
                                    class="mt-1 h-6 w-6 rounded-full bg-zblue/10 flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="check" class="h-4 w-4 text-zblue"></i>
                                </span>
                                <div>
                                    <h4 class="font-bold text-zink text-lg">Eco-Friendly Cleaning</h4>
                                    <p class="text-zmute text-sm font-medium">Safe, non-toxic products designed for a
                                        healthier home environment.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <span
                                    class="mt-1 h-6 w-6 rounded-full bg-zblue/10 flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="check" class="h-4 w-4 text-zblue"></i>
                                </span>
                                <div>
                                    <h4 class="font-bold text-zink text-lg">Affordable Pricing</h4>
                                    <p class="text-zmute text-sm font-medium">Competitive, transparent rates with
                                        absolutely no hidden fees.</p>
                                </div>
                            </div>

                            <div
                                class="flex items-start gap-4 p-5 rounded-none bg-zyellow/10 border-2 border-zyellow/30 mt-4">
                                <span class="h-10 w-10 rounded-full bg-zyellow grid place-items-center flex-shrink-0">
                                    <i data-lucide="zap" class="h-5 w-5 text-white"></i>
                                </span>
                                <div>
                                    <h4 class="font-display font-bold text-zink text-lg">Emergency Cleaning Available</h4>
                                    <p class="text-zmute text-sm font-medium mt-1">Need an urgent clean? We offer same-day
                                        cleaning services for unexpected situations.</p>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>



        {{-- cta --}}

        <section class="pb-20 lg:pb-28 bg-white px-4 sm:px-6 lg:px-8">
            <div
                class="max-w-5xl mx-auto bg-zblue rounded-none p-10 lg:p-16 text-center relative overflow-hidden shadow-[0_20px_50px_-12px_rgba(0,71,173,0.3)] border-4 border-zblue-dark">

                <i data-lucide="sparkles"
                    class="absolute -top-10 -right-10 h-64 w-64 text-white opacity-5 pointer-events-none"></i>
                <i data-lucide="droplets"
                    class="absolute -bottom-10 -left-10 h-64 w-64 text-white opacity-5 pointer-events-none"></i>

                <div class="relative z-10">
                    <h2 class="font-display text-3xl lg:text-5xl font-black text-white mb-6">Let’s make your space shine!
                    </h2>
                    <p class="text-white/90 text-lg lg:text-xl font-medium max-w-2xl mx-auto leading-relaxed mb-10">
                        For inquiries, bookings, or a free quote, call us or message us on WhatsApp today. We are always
                        ready to help!
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <a href="tel:01245790828"
                            class="inline-flex items-center justify-center gap-2 bg-white text-zblue font-extrabold px-8 py-4 rounded-none shadow-md hover:scale-105 transition-transform w-full sm:w-auto border-2 border-white">
                            <i data-lucide="phone-call" class="h-5 w-5"></i> 07414 132160
                        </a>
                        <a href="tel:0723141806"
                            class="inline-flex items-center justify-center gap-2 bg-white text-zblue font-extrabold px-8 py-4 rounded-none shadow-md hover:scale-105 transition-transform w-full sm:w-auto border-2 border-white">
                            <i data-lucide="phone" class="h-5 w-5"></i>00000000000
                        </a>
                        <a href="https://wa.me/0723141806" target="_blank"
                            class="inline-flex items-center justify-center gap-2 bg-zyellow hover:bg-zyellow-dark text-zink font-extrabold px-8 py-4 rounded-none shadow-md hover:scale-105 transition-transform w-full sm:w-auto border-2 border-zyellow">
                            <i data-lucide="message-circle" class="h-5 w-5"></i> WhatsApp
                        </a>
                    </div>
                </div>

            </div>
        </section>

    </main>





@endsection
