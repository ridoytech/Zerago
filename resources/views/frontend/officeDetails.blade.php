@extends('layouts.app')

@section('title', 'Location Details')

@section('content')




 

<div class="bg-zalt/50">
    <section class="py-16 lg:py-24">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-none bg-zblue/10 text-zblue font-bold text-xs tracking-widest uppercase mb-6">
                <i data-lucide="map-pin" class="h-4 w-4"></i> Colchester, Essex
            </span>
            <h2 class="font-display text-3xl md:text-5xl font-black text-zink leading-tight mb-6">
                Premium Cleaning Services in <span class="text-zyellow">Colchester</span>
            </h2>
            <p class="text-lg text-zmute leading-relaxed font-medium">
                Looking for satisfactory cleaning services in Colchester, Essex? At Zerago Cleaning Services, we provide expert residential and commercial cleaning solutions designed to meet your needs. As a homeowner, tenant, landlord, business owner, or office manager, our trained cleaners ensure your space is spotless, fresh, and hygienic.
            </p>
        </div>
    </section>

    <section class="py-16 bg-white border-y border-zborder">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <h3 class="font-display text-2xl md:text-4xl font-extrabold text-zink">
                    Why Choose Zerago in Colchester?
                </h3>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                <div class="bg-zalt rounded-none p-8 border border-zborder hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                    <div class="h-12 w-12 bg-zblue/5 rounded-none grid place-items-center mb-6 group-hover:bg-zblue transition-colors">
                        <i data-lucide="users" class="h-6 w-6 text-zblue group-hover:text-white"></i>
                    </div>
                    <h4 class="text-xl font-bold text-zink mb-3">Trusted Local Cleaners</h4>
                    <p class="text-zmute text-sm leading-relaxed">Serving Colchester and surrounding areas in Essex County with highly reliable cleaning services.</p>
                </div>
                <div class="bg-zalt rounded-none p-8 border border-zborder hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                    <div class="h-12 w-12 bg-zblue/5 rounded-none grid place-items-center mb-6 group-hover:bg-zblue transition-colors">
                        <i data-lucide="leaf" class="h-6 w-6 text-zblue group-hover:text-white"></i>
                    </div>
                    <h4 class="text-xl font-bold text-zink mb-3">Eco-Friendly Products</h4>
                    <p class="text-zmute text-sm leading-relaxed">100% safe for families, pets, and businesses, ensuring a healthy environment for everyone.</p>
                </div>
                <div class="bg-zalt rounded-none p-8 border border-zborder hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                    <div class="h-12 w-12 bg-zblue/5 rounded-none grid place-items-center mb-6 group-hover:bg-zblue transition-colors">
                        <i data-lucide="clipboard-list" class="h-6 w-6 text-zblue group-hover:text-white"></i>
                    </div>
                    <h4 class="text-xl font-bold text-zink mb-3">Tailored Cleaning Plans</h4>
                    <p class="text-zmute text-sm leading-relaxed">From one-time deep cleaning sessions to regular scheduled maintenance services.</p>
                </div>
                <div class="bg-zalt rounded-none p-8 border border-zborder hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                    <div class="h-12 w-12 bg-zblue/5 rounded-none grid place-items-center mb-6 group-hover:bg-zblue transition-colors">
                        <i data-lucide="tag" class="h-6 w-6 text-zblue group-hover:text-white"></i>
                    </div>
                    <h4 class="text-xl font-bold text-zink mb-3">Affordable & Transparent</h4>
                    <p class="text-zmute text-sm leading-relaxed">Each service has its prices clearly listed out. No hidden fees, just high-quality service.</p>
                </div>
                <div class="bg-zalt rounded-none p-8 border border-zborder hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                    <div class="h-12 w-12 bg-zblue/5 rounded-none grid place-items-center mb-6 group-hover:bg-zblue transition-colors">
                        <i data-lucide="star" class="h-6 w-6 text-zblue group-hover:text-white"></i>
                    </div>
                    <h4 class="text-xl font-bold text-zink mb-3">100% Satisfaction</h4>
                    <p class="text-zmute text-sm leading-relaxed">We take pride in our work. We don’t leave until you’re completely happy with our service.</p>
                </div>
                <div class="bg-zblue rounded-none p-8 border border-zblue shadow-lg hover:-translate-y-1 transition-transform duration-300 relative overflow-hidden">
                    <div class="absolute -right-4 -top-4 opacity-10">
                        <i data-lucide="zap" class="h-32 w-32 text-white"></i>
                    </div>
                    <div class="h-12 w-12 bg-zyellow rounded-none grid place-items-center mb-6 relative z-10">
                        <i data-lucide="zap" class="h-6 w-6 text-zink"></i>
                    </div>
                    <h4 class="text-xl font-bold text-white mb-3 relative z-10">Emergency Cleaning</h4>
                    <p class="text-white/80 text-sm leading-relaxed relative z-10">Need a last-minute clean? We offer same-day and emergency cleaning services for when you need immediate assistance.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid md:grid-cols-2 gap-8 mb-20">
                <div class="bg-white p-8 rounded-none shadow-sm border border-zborder">
                    <div class="flex items-center gap-3 mb-6">
                        <i data-lucide="home" class="h-6 w-6 text-zyellow"></i>
                        <h3 class="text-2xl font-bold text-zink">Residential Cleaning</h3>
                    </div>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3 text-zmute font-medium"><i data-lucide="check-circle-2" class="h-5 w-5 text-zblue shrink-0 mt-0.5"></i> Regular Cleaning</li>
                        <li class="flex items-start gap-3 text-zmute font-medium"><i data-lucide="check-circle-2" class="h-5 w-5 text-zblue shrink-0 mt-0.5"></i> Deep Cleaning</li>
                        <li class="flex items-start gap-3 text-zmute font-medium"><i data-lucide="check-circle-2" class="h-5 w-5 text-zblue shrink-0 mt-0.5"></i> End-of-Tenancy Cleaning</li>
                        <li class="flex items-start gap-3 text-zmute font-medium"><i data-lucide="check-circle-2" class="h-5 w-5 text-zblue shrink-0 mt-0.5"></i> Move-In & Move-Out Cleaning</li>
                    </ul>
                </div>
                <div class="bg-white p-8 rounded-none shadow-sm border border-zborder">
                    <div class="flex items-center gap-3 mb-6">
                        <i data-lucide="building-2" class="h-6 w-6 text-zyellow"></i>
                        <h3 class="text-2xl font-bold text-zink">Commercial Cleaning</h3>
                    </div>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3 text-zmute font-medium"><i data-lucide="check-circle-2" class="h-5 w-5 text-zblue shrink-0 mt-0.5"></i> Office Cleaning</li>
                        <li class="flex items-start gap-3 text-zmute font-medium"><i data-lucide="check-circle-2" class="h-5 w-5 text-zblue shrink-0 mt-0.5"></i> School & Educational Facilities</li>
                        <li class="flex items-start gap-3 text-zmute font-medium"><i data-lucide="check-circle-2" class="h-5 w-5 text-zblue shrink-0 mt-0.5"></i> Retail & Store Cleaning</li>
                        <li class="flex items-start gap-3 text-zmute font-medium"><i data-lucide="check-circle-2" class="h-5 w-5 text-zblue shrink-0 mt-0.5"></i> Industrial & Warehouse Cleaning</li>
                    </ul>
                </div>
            </div>

            <div class="space-y-8">
                <div class="bg-white rounded-none p-6 lg:p-10 border border-zborder shadow-sm flex flex-col md:flex-row gap-6 md:gap-10 items-center">
                    <div class="h-20 w-20 shrink-0 bg-zyellow/10 rounded-none grid place-items-center">
                        <i data-lucide="keys" class="h-10 w-10 text-zyellow"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-zink mb-3">End-of-Tenancy Cleaning</h3>
                        <p class="text-zmute leading-relaxed">Moving out? Our end-of-tenancy cleaning in Colchester, Essex is designed to help you secure your deposit and ensure the landlord receives their property in top condition. We clean every nook and cranny, from carpets to kitchen appliances, leaving your rental spotless.</p>
                    </div>
                </div>

                <div class="bg-white rounded-none p-6 lg:p-10 border border-zborder shadow-sm flex flex-col md:flex-row gap-6 md:gap-10 items-center">
                    <div class="h-20 w-20 shrink-0 bg-zyellow/10 rounded-none grid place-items-center">
                        <i data-lucide="sparkles" class="h-10 w-10 text-zyellow"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-zink mb-3">Deep Cleaning Services</h3>
                        <p class="text-zmute leading-relaxed">Need a full refresh? Our deep cleaning services in Colchester tackle stubborn grime, hidden dirt, and overlooked spaces, making your home or office look and feel brand new.</p>
                    </div>
                </div>

                <div class="bg-white rounded-none p-6 lg:p-10 border border-zborder shadow-sm flex flex-col md:flex-row gap-6 md:gap-10 items-center">
                    <div class="h-20 w-20 shrink-0 bg-zyellow/10 rounded-none grid place-items-center">
                        <i data-lucide="hammer" class="h-10 w-10 text-zyellow"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-zink mb-3">After Builder Cleaning</h3>
                        <p class="text-zmute leading-relaxed">Renovation mess? Our After Builder Cleaning service in Colchester clears away dust, debris, and stains, making your space move-in ready.</p>
                    </div>
                </div>

                <div class="bg-white rounded-none p-6 lg:p-10 border border-zborder shadow-sm flex flex-col md:flex-row gap-6 md:gap-10 items-center">
                    <div class="h-20 w-20 shrink-0 bg-zyellow/10 rounded-none grid place-items-center">
                        <i data-lucide="briefcase" class="h-10 w-10 text-zyellow"></i>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-zink mb-3">Commercial & Office Cleaning</h3>
                        <p class="text-zmute leading-relaxed">We provide customized commercial cleaning in Colchester for businesses, ensuring a clean and reliable workspace. Our team ensures a spotless and welcoming environment, from daily office cleaning to periodic deep cleans.</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="py-16 bg-zblue relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-white via-transparent to-transparent"></div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <h2 class="text-3xl md:text-5xl font-black text-white mb-6">Book a Cleaning Service in Colchester Today!</h2>
            <p class="text-zyellow text-lg mb-10 font-medium">We offer same-day and emergency cleaning services in Colchester, Essex.</p>
            
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="#contact" class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-8 py-4 bg-zyellow hover:bg-zyellow-dark text-zink font-bold uppercase tracking-wider rounded-none transition-colors shadow-lg border border-zyellow">
                    Contact Us
                </a>
                <a href="#quote" class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-8 py-4 bg-transparent border-2 border-white hover:bg-white text-white hover:text-zink font-bold uppercase tracking-wider rounded-none transition-colors shadow-lg">
                    Get a Free Quote
                </a>
            </div>
        </div>
    </section>
</div>






@endsection
