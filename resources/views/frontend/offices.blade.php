@extends('layouts.app')

@section('title', 'Locations We Serve')

@section('content')






    <main>
        <section class="relative bg-zink pt-28 pb-16 lg:pt-24 lg:pb-24 overflow-hidden border-b-2 border-zborder">
            <div class="absolute inset-0 w-full h-full">
                <img src="https://images.pexels.com/photos/3183150/pexels-photo-3183150.jpeg?auto=compress&cs=tinysrgb&w=1920"
                    alt="Our Locations" class="w-full h-full object-cover opacity-20" />
                <div class="absolute inset-0 bg-gradient-to-t from-zink to-transparent"></div>
            </div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div
                    class="inline-block bg-zyellow text-zink font-extrabold px-5 py-2 rounded-none uppercase tracking-widest text-[11px] mb-5 shadow-md">
                    Locations We Serve
                </div>
                <h1 class="font-display  text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.1]">
                    Find an office
                    <span class="text-zyellow font-display">near you.</span>
                </h1>
                <p class="mt-6 text-white/80 text-sm sm:text-base lg:text-sm max-w-2xl mx-auto leading-relaxed font-medium">
                    We provide top-rated cleaning services across multiple locations. Find your nearest Zerago branch and
                    let us make your space shine.
                </p>
            </div>
        </section>

    <section class="py-20 lg:py-28 bg-zalt border-b-2 border-zborder">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">

            <div class="bg-white border-2 border-zborder rounded-none p-5 flex flex-col sm:flex-row gap-6 items-center shadow-sm hover:shadow-lg hover:border-zblue/30 transition-all duration-300 group relative">
                <div class="w-full sm:w-2/5 h-48 sm:h-full relative rounded-none overflow-hidden bg-zalt flex-shrink-0 border border-zborder">
                    <img src="https://images.pexels.com/photos/322207/pexels-photo-322207.jpeg?auto=compress&cs=tinysrgb&w=600"
                        alt="Map Placeholder"
                        class="absolute inset-0 w-full h-full object-cover opacity-50 grayscale group-hover:grayscale-0 transition-all duration-500" />
                    <div class="absolute inset-0 bg-zblue/20 group-hover:bg-transparent transition-colors"></div>
                    <span class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 h-12 w-12 rounded-full bg-zyellow grid place-items-center shadow-md animate-bounce">
                        <i data-lucide="map-pin" class="h-6 w-6 text-white"></i>
                    </span>
                </div>
                <div class="w-full sm:w-3/5 flex flex-col h-full justify-center">
                    <h3 class="font-display text-2xl font-extrabold text-zink mb-1 group-hover:text-zblue transition-colors">
                        Colchester</h3>
                    <p class="text-xs text-zmute font-bold uppercase tracking-wider mb-4">Essex Branch</p>
                    <div class="space-y-2 text-sm font-medium text-zink mb-6">
                        <p class="flex items-center gap-2"><i data-lucide="phone" class="h-4 w-4 text-zblue"></i>
                            01245 790 828</p>
                        <p class="flex items-center gap-2"><i data-lucide="mail" class="h-4 w-4 text-zblue"></i>
                            colchester@zerago.com</p>
                        <p class="flex items-start gap-2"><i data-lucide="map" class="h-4 w-4 text-zblue mt-0.5"></i> Servicing Central Colchester & surrounding areas</p>
                    </div>
                    <a href="/office-details" class="inline-flex items-center justify-center gap-2 w-full px-5 py-2.5 bg-zblue hover:bg-zyellow text-white hover:text-zink font-bold text-sm tracking-wide rounded-none transition-colors border border-transparent shadow-sm">
                        View Details <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </div>

            <div class="bg-white border-2 border-zborder rounded-none p-5 flex flex-col sm:flex-row gap-6 items-center shadow-sm hover:shadow-lg hover:border-zblue/30 transition-all duration-300 group relative">
                <div class="w-full sm:w-2/5 h-48 sm:h-full relative rounded-none overflow-hidden bg-zalt flex-shrink-0 border border-zborder">
                    <img src="https://images.pexels.com/photos/322207/pexels-photo-322207.jpeg?auto=compress&cs=tinysrgb&w=600"
                        alt="Map Placeholder"
                        class="absolute inset-0 w-full h-full object-cover opacity-50 grayscale group-hover:grayscale-0 transition-all duration-500" />
                    <div class="absolute inset-0 bg-zblue/20 group-hover:bg-transparent transition-colors"></div>
                    <span class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 h-12 w-12 rounded-full bg-zyellow grid place-items-center shadow-md animate-bounce">
                        <i data-lucide="map-pin" class="h-6 w-6 text-white"></i>
                    </span>
                </div>
                <div class="w-full sm:w-3/5 flex flex-col h-full justify-center">
                    <h3 class="font-display text-2xl font-extrabold text-zink mb-1 group-hover:text-zblue transition-colors">
                        Chelmsford</h3>
                    <p class="text-xs text-zmute font-bold uppercase tracking-wider mb-4">Essex Branch</p>
                    <div class="space-y-2 text-sm font-medium text-zink mb-6">
                        <p class="flex items-center gap-2"><i data-lucide="phone" class="h-4 w-4 text-zblue"></i>
                            07231 418 06</p>
                        <p class="flex items-center gap-2"><i data-lucide="mail" class="h-4 w-4 text-zblue"></i>
                            chelmsford@zerago.com</p>
                        <p class="flex items-start gap-2"><i data-lucide="map" class="h-4 w-4 text-zblue mt-0.5"></i> Servicing Central Chelmsford & surrounds</p>
                    </div>
                    <a href="office-details" class="inline-flex items-center justify-center gap-2 w-full px-5 py-2.5 bg-zblue hover:bg-zyellow text-white hover:text-zink font-bold text-sm tracking-wide rounded-none transition-colors border border-transparent shadow-sm">
                        View Details <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </div>

            <div class="bg-white border-2 border-zborder rounded-none p-5 flex flex-col sm:flex-row gap-6 items-center shadow-sm hover:shadow-lg hover:border-zblue/30 transition-all duration-300 group relative">
                <div class="w-full sm:w-2/5 h-48 sm:h-full relative rounded-none overflow-hidden bg-zalt flex-shrink-0 border border-zborder">
                    <img src="https://images.pexels.com/photos/322207/pexels-photo-322207.jpeg?auto=compress&cs=tinysrgb&w=600"
                        alt="Map Placeholder"
                        class="absolute inset-0 w-full h-full object-cover opacity-50 grayscale group-hover:grayscale-0 transition-all duration-500" />
                    <div class="absolute inset-0 bg-zblue/20 group-hover:bg-transparent transition-colors"></div>
                    <span class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 h-12 w-12 rounded-full bg-zyellow grid place-items-center shadow-md animate-bounce">
                        <i data-lucide="map-pin" class="h-6 w-6 text-white"></i>
                    </span>
                </div>
                <div class="w-full sm:w-3/5 flex flex-col h-full justify-center">
                    <h3 class="font-display text-2xl font-extrabold text-zink mb-1 group-hover:text-zblue transition-colors">
                        Ipswich</h3>
                    <p class="text-xs text-zmute font-bold uppercase tracking-wider mb-4">Suffolk Branch</p>
                    <div class="space-y-2 text-sm font-medium text-zink mb-6">
                        <p class="flex items-center gap-2"><i data-lucide="phone" class="h-4 w-4 text-zblue"></i>
                            01245 790 828</p>
                        <p class="flex items-center gap-2"><i data-lucide="mail" class="h-4 w-4 text-zblue"></i>
                            ipswich@zerago.com</p>
                        <p class="flex items-start gap-2"><i data-lucide="map" class="h-4 w-4 text-zblue mt-0.5"></i> Full coverage across Ipswich</p>
                    </div>
                    <a href="office-details" class="inline-flex items-center justify-center gap-2 w-full px-5 py-2.5 bg-zblue hover:bg-zyellow text-white hover:text-zink font-bold text-sm tracking-wide rounded-none transition-colors border border-transparent shadow-sm">
                        View Details <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </div>

            <div class="bg-white border-2 border-zborder rounded-none p-5 flex flex-col sm:flex-row gap-6 items-center shadow-sm hover:shadow-lg hover:border-zblue/30 transition-all duration-300 group relative">
                <div class="w-full sm:w-2/5 h-48 sm:h-full relative rounded-none overflow-hidden bg-zalt flex-shrink-0 border border-zborder">
                    <img src="https://images.pexels.com/photos/322207/pexels-photo-322207.jpeg?auto=compress&cs=tinysrgb&w=600"
                        alt="Map Placeholder"
                        class="absolute inset-0 w-full h-full object-cover opacity-50 grayscale group-hover:grayscale-0 transition-all duration-500" />
                    <div class="absolute inset-0 bg-zblue/20 group-hover:bg-transparent transition-colors"></div>
                    <span class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 h-12 w-12 rounded-full bg-zyellow grid place-items-center shadow-md animate-bounce">
                        <i data-lucide="map-pin" class="h-6 w-6 text-white"></i>
                    </span>
                </div>
                <div class="w-full sm:w-3/5 flex flex-col h-full justify-center">
                    <h3 class="font-display text-2xl font-extrabold text-zink mb-1 group-hover:text-zblue transition-colors">
                        Harwich</h3>
                    <p class="text-xs text-zmute font-bold uppercase tracking-wider mb-4">Essex Branch</p>
                    <div class="space-y-2 text-sm font-medium text-zink mb-6">
                        <p class="flex items-center gap-2"><i data-lucide="phone" class="h-4 w-4 text-zblue"></i>
                            07231 418 06</p>
                        <p class="flex items-center gap-2"><i data-lucide="mail" class="h-4 w-4 text-zblue"></i>
                            harwich@zerago.com</p>
                        <p class="flex items-start gap-2"><i data-lucide="map" class="h-4 w-4 text-zblue mt-0.5"></i> Covering Harwich & coastal areas</p>
                    </div>
                    <a href="/office-details" class="inline-flex items-center justify-center gap-2 w-full px-5 py-2.5 bg-zblue hover:bg-zyellow text-white hover:text-zink font-bold text-sm tracking-wide rounded-none transition-colors border border-transparent shadow-sm">
                        View Details <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </div>

            <div class="bg-white border-2 border-zborder rounded-none p-5 flex flex-col sm:flex-row gap-6 items-center shadow-sm hover:shadow-lg hover:border-zblue/30 transition-all duration-300 group relative">
                <div class="w-full sm:w-2/5 h-48 sm:h-full relative rounded-none overflow-hidden bg-zalt flex-shrink-0 border border-zborder">
                    <img src="https://images.pexels.com/photos/322207/pexels-photo-322207.jpeg?auto=compress&cs=tinysrgb&w=600"
                        alt="Map Placeholder"
                        class="absolute inset-0 w-full h-full object-cover opacity-50 grayscale group-hover:grayscale-0 transition-all duration-500" />
                    <div class="absolute inset-0 bg-zblue/20 group-hover:bg-transparent transition-colors"></div>
                    <span class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 h-12 w-12 rounded-full bg-zyellow grid place-items-center shadow-md animate-bounce">
                        <i data-lucide="map-pin" class="h-6 w-6 text-white"></i>
                    </span>
                </div>
                <div class="w-full sm:w-3/5 flex flex-col h-full justify-center">
                    <h3 class="font-display text-2xl font-extrabold text-zink mb-1 group-hover:text-zblue transition-colors">
                        Clacton-on-Sea</h3>
                    <p class="text-xs text-zmute font-bold uppercase tracking-wider mb-4">Essex Branch</p>
                    <div class="space-y-2 text-sm font-medium text-zink mb-6">
                        <p class="flex items-center gap-2"><i data-lucide="phone" class="h-4 w-4 text-zblue"></i>
                            01245 790 828</p>
                        <p class="flex items-center gap-2"><i data-lucide="mail" class="h-4 w-4 text-zblue"></i>
                            clacton@zerago.com</p>
                        <p class="flex items-start gap-2"><i data-lucide="map" class="h-4 w-4 text-zblue mt-0.5"></i> Serving Clacton & surrounding coast</p>
                    </div>
                    <a href="/office-details" class="inline-flex items-center justify-center gap-2 w-full px-5 py-2.5 bg-zblue hover:bg-zyellow text-white hover:text-zink font-bold text-sm tracking-wide rounded-none transition-colors border border-transparent shadow-sm">
                        View Details <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </div>

            <div class="bg-white border-2 border-zborder rounded-none p-5 flex flex-col sm:flex-row gap-6 items-center shadow-sm hover:shadow-lg hover:border-zblue/30 transition-all duration-300 group relative">
                <div class="w-full sm:w-2/5 h-48 sm:h-full relative rounded-none overflow-hidden bg-zalt flex-shrink-0 border border-zborder">
                    <img src="https://images.pexels.com/photos/322207/pexels-photo-322207.jpeg?auto=compress&cs=tinysrgb&w=600"
                        alt="Map Placeholder"
                        class="absolute inset-0 w-full h-full object-cover opacity-50 grayscale group-hover:grayscale-0 transition-all duration-500" />
                    <div class="absolute inset-0 bg-zblue/20 group-hover:bg-transparent transition-colors"></div>
                    <span class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 h-12 w-12 rounded-full bg-zyellow grid place-items-center shadow-md animate-bounce">
                        <i data-lucide="map-pin" class="h-6 w-6 text-white"></i>
                    </span>
                </div>
                <div class="w-full sm:w-3/5 flex flex-col h-full justify-center">
                    <h3 class="font-display text-2xl font-extrabold text-zink mb-1 group-hover:text-zblue transition-colors">
                        Braintree</h3>
                    <p class="text-xs text-zmute font-bold uppercase tracking-wider mb-4">Essex Branch</p>
                    <div class="space-y-2 text-sm font-medium text-zink mb-6">
                        <p class="flex items-center gap-2"><i data-lucide="phone" class="h-4 w-4 text-zblue"></i>
                            07231 418 06</p>
                        <p class="flex items-center gap-2"><i data-lucide="mail" class="h-4 w-4 text-zblue"></i>
                            braintree@zerago.com</p>
                        <p class="flex items-start gap-2"><i data-lucide="map" class="h-4 w-4 text-zblue mt-0.5"></i> Central Braintree & local areas</p>
                    </div>
                    <a href="/office-details" class="inline-flex items-center justify-center gap-2 w-full px-5 py-2.5 bg-zblue hover:bg-zyellow text-white hover:text-zink font-bold text-sm tracking-wide rounded-none transition-colors border border-transparent shadow-sm">
                        View Details <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </div>

            <div class="bg-white border-2 border-zborder rounded-none p-5 flex flex-col sm:flex-row gap-6 items-center shadow-sm hover:shadow-lg hover:border-zblue/30 transition-all duration-300 group sm:col-span-1 lg:col-span-2 lg:w-1/2 lg:mx-auto relative">
                <div class="w-full sm:w-2/5 h-48 sm:h-full relative rounded-none overflow-hidden bg-zalt flex-shrink-0 border border-zborder">
                    <img src="https://images.pexels.com/photos/322207/pexels-photo-322207.jpeg?auto=compress&cs=tinysrgb&w=600"
                        alt="Map Placeholder"
                        class="absolute inset-0 w-full h-full object-cover opacity-50 grayscale group-hover:grayscale-0 transition-all duration-500" />
                    <div class="absolute inset-0 bg-zblue/20 group-hover:bg-transparent transition-colors"></div>
                    <span class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 h-12 w-12 rounded-full bg-zyellow grid place-items-center shadow-md animate-bounce">
                        <i data-lucide="map-pin" class="h-6 w-6 text-white"></i>
                    </span>
                </div>
                <div class="w-full sm:w-3/5 flex flex-col h-full justify-center">
                    <h3 class="font-display text-2xl font-extrabold text-zink mb-1 group-hover:text-zblue transition-colors">
                        London</h3>
                    <p class="text-xs text-zmute font-bold uppercase tracking-wider mb-4">Greater London Branch</p>
                    <div class="space-y-2 text-sm font-medium text-zink mb-6">
                        <p class="flex items-center gap-2"><i data-lucide="phone" class="h-4 w-4 text-zblue"></i>
                            01245 790 828</p>
                        <p class="flex items-center gap-2"><i data-lucide="mail" class="h-4 w-4 text-zblue"></i>
                            london@zerago.com</p>
                        <p class="flex items-start gap-2"><i data-lucide="map" class="h-4 w-4 text-zblue mt-0.5"></i> Comprehensive London coverage</p>
                    </div>
                    <a href="/office-details" class="inline-flex items-center justify-center gap-2 w-full px-5 py-2.5 bg-zblue hover:bg-zyellow text-white hover:text-zink font-bold text-sm tracking-wide rounded-none transition-colors border border-transparent shadow-sm">
                        View Details <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

        <section class="py-20 lg:py-28 bg-white overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="mb-20">
                    <div
                        class="inline-block bg-zalt border border-zborder text-zblue text-[10px] font-bold tracking-widest uppercase px-3 py-1 rounded-full mb-4">
                        Benefits
                    </div>
                    <h2 class="font-display text-zyellow text-3xl lg:text-4xl font-extrabold text-zink mb-8">
                        Why Choose <span class="text-zblue font-display">Zerago Cleaning Services?</span>
                    </h2>

                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="flex items-start gap-4 p-5 rounded-none bg-zalt border border-zborder shadow-sm">
                            <span
                                class="h-10 w-10 rounded-full bg-zblue text-white grid place-items-center flex-shrink-0 mt-0.5"><i
                                    data-lucide="users" class="h-5 w-5"></i></span>
                            <div>
                                <h4 class="font-bold text-zink text-lg">Reliable Local Cleaners</h4>
                                <p class="text-zmute text-sm font-medium mt-1">Serving all our local communities with
                                    top-rated, professional cleaning services.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 p-5 rounded-none bg-zalt border border-zborder shadow-sm">
                            <span
                                class="h-10 w-10 rounded-full bg-zblue text-white grid place-items-center flex-shrink-0 mt-0.5"><i
                                    data-lucide="leaf" class="h-5 w-5"></i></span>
                            <div>
                                <h4 class="font-bold text-zink text-lg">Eco-Friendly Products</h4>
                                <p class="text-zmute text-sm font-medium mt-1">Safe, non-toxic products ensuring a healthy
                                    environment for your family, pets, and employees.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 p-5 rounded-none bg-zalt border border-zborder shadow-sm">
                            <span
                                class="h-10 w-10 rounded-full bg-zblue text-white grid place-items-center flex-shrink-0 mt-0.5"><i
                                    data-lucide="calendar" class="h-5 w-5"></i></span>
                            <div>
                                <h4 class="font-bold text-zink text-lg">Tailored Cleaning Plans</h4>
                                <p class="text-zmute text-sm font-medium mt-1">Whether it’s a one-off deep clean or
                                    scheduled maintenance, we create a plan that works for you.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 p-5 rounded-none bg-zalt border border-zborder shadow-sm">
                            <span
                                class="h-10 w-10 rounded-full bg-zblue text-white grid place-items-center flex-shrink-0 mt-0.5"><i
                                    data-lucide="pound-sterling" class="h-5 w-5"></i></span>
                            <div>
                                <h4 class="font-bold text-zink text-lg">Clear, Competitive Pricing</h4>
                                <p class="text-zmute text-sm font-medium mt-1">No surprises or hidden fees—just
                                    high-quality cleaning at fair and transparent rates.</p>
                            </div>
                        </div>
                        <div
                            class="flex items-start gap-4 p-5 rounded-none bg-zyellow/20 border-2 border-zyellow shadow-sm md:col-span-2">
                            <span
                                class="h-10 w-10 rounded-full bg-zyellow text-white grid place-items-center flex-shrink-0 mt-0.5"><i
                                    data-lucide="zap" class="h-5 w-5"></i></span>
                            <div>
                                <h4 class="font-bold text-zink text-lg">Urgent & Emergency Cleaning Available</h4>
                                <p class="text-zmute text-sm font-medium mt-1">Need a last-minute clean? We offer same-day
                                    and emergency cleaning services for when you need immediate assistance.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-20">
                    <h2 class="font-display text-3xl lg:text-4xl font-extrabold text-zink mb-8 text-center">
                        Our <span class="text-zblue">Cleaning Services</span>
                    </h2>

                    <div class="grid md:grid-cols-2 gap-8">
                        <div class="border-2 border-zborder rounded-3xl p-8 bg-white shadow-sm">
                            <div class="flex items-center gap-3 mb-6">
                                <span class="h-12 w-12 rounded-xl bg-zalt grid place-items-center border border-zborder"><i
                                        data-lucide="home" class="h-6 w-6 text-zblue"></i></span>
                                <h3 class="font-display text-2xl font-bold text-zink">Residential Cleaning</h3>
                            </div>
                            <ul class="space-y-3">
                                <li class="flex items-center gap-2 text-zmute font-medium"><i data-lucide="check"
                                        class="h-4 w-4 text-zyellow"></i> Regular Maintenance Cleaning</li>
                                <li class="flex items-center gap-2 text-zmute font-medium"><i data-lucide="check"
                                        class="h-4 w-4 text-zyellow"></i> Deep Cleaning</li>
                                <li class="flex items-center gap-2 text-zmute font-medium"><i data-lucide="check"
                                        class="h-4 w-4 text-zyellow"></i> End-of-Tenancy Cleaning</li>
                                <li class="flex items-center gap-2 text-zmute font-medium"><i data-lucide="check"
                                        class="h-4 w-4 text-zyellow"></i> Move-In & Move-Out Cleaning</li>
                            </ul>
                        </div>

                        <div class="border-2 border-zborder rounded-3xl p-8 bg-white shadow-sm">
                            <div class="flex items-center gap-3 mb-6">
                                <span class="h-12 w-12 rounded-xl bg-zalt grid place-items-center border border-zborder"><i
                                        data-lucide="building" class="h-6 w-6 text-zblue"></i></span>
                                <h3 class="font-display text-2xl font-bold text-zink">Commercial Cleaning</h3>
                            </div>
                            <ul class="space-y-3">
                                <li class="flex items-center gap-2 text-zmute font-medium"><i data-lucide="check"
                                        class="h-4 w-4 text-zyellow"></i> Office & Workspace Cleaning</li>
                                <li class="flex items-center gap-2 text-zmute font-medium"><i data-lucide="check"
                                        class="h-4 w-4 text-zyellow"></i> School & Educational Facility Cleaning</li>
                                <li class="flex items-center gap-2 text-zmute font-medium"><i data-lucide="check"
                                        class="h-4 w-4 text-zyellow"></i> Retail & Store Cleaning</li>
                                <li class="flex items-center gap-2 text-zmute font-medium"><i data-lucide="check"
                                        class="h-4 w-4 text-zyellow"></i> Industrial & Warehouse Cleaning</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-8 mb-16">

                    <div class="p-6 border-l-4 border-zblue bg-zalt/50 rounded-r-2xl">
                        <h4 class="font-display text-xl font-bold text-zink mb-2">End-of-Tenancy Cleaning</h4>
                        <p class="text-sm text-zmute font-medium leading-relaxed">
                            Landlords and letting agents expect properties to be left in pristine condition. We ensure you
                            meet that standard by scrubbing kitchens, sanitizing bathrooms, and wiping down every
                            surface—helping you leave the property spotless and deposit-ready.
                        </p>
                    </div>

                    <div class="p-6 border-l-4 border-zblue bg-zalt/50 rounded-r-2xl">
                        <h4 class="font-display text-xl font-bold text-zink mb-2">Deep Cleaning Services</h4>
                        <p class="text-sm text-zmute font-medium leading-relaxed">
                            For homes and businesses that need more than a regular clean, our deep cleaning service
                            eliminates built-up dirt, hidden dust, and stubborn stains, leaving your space looking and
                            feeling completely refreshed.
                        </p>
                    </div>

                    <div class="p-6 border-l-4 border-zblue bg-zalt/50 rounded-r-2xl">
                        <h4 class="font-display text-xl font-bold text-zink mb-2">After Builder Cleaning</h4>
                        <p class="text-sm text-zmute font-medium leading-relaxed">
                            Renovations can leave behind dust, debris, and stubborn stains. We ensure your newly built or
                            renovated space is spotless, safe, and move-in ready by removing fine dust and polishing all
                            surfaces.
                        </p>
                    </div>

                    <div class="p-6 border-l-4 border-zblue bg-zalt/50 rounded-r-2xl">
                        <h4 class="font-display text-xl font-bold text-zink mb-2">Commercial & Office Cleaning</h4>
                        <p class="text-sm text-zmute font-medium leading-relaxed">
                            A clean workplace boosts productivity and creates a positive impression. Our commercial services
                            ensure offices, shops, and business premises are fresh, hygienic, and always presentable.
                        </p>
                    </div>

                </div>

                <div
                    class="text-center bg-gradient-to-r from-zblue to-zblue-dark p-10 rounded-[2.5rem] shadow-xl relative overflow-hidden">
                    <i data-lucide="sparkles"
                        class="absolute -top-5 -right-5 h-32 w-32 text-white/10 pointer-events-none"></i>
                    <h3 class="font-display text-3xl font-black text-zblue mb-4 relative z-10">Book a Cleaning Service
                        Today!</h3>
                    <p class="text-black font-medium mb-8 relative z-10">We offer same-day and emergency cleaning services
                        across all our locations.</p>
                    <a href="#contact"
                        class="inline-flex items-center gap-2 rounded-none bg-zyellow hover:bg-zyellow-dark text-zink font-bold tracking-wide px-8 py-4 text-sm uppercase transition-all duration-300 border border-zyellow shadow-md relative z-10">
                        Get Your Free Quote <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                </div>

            </div>
        </section>
    </main>






@endsection
