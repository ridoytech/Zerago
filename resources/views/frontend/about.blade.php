@extends('layouts.app')

@section('title', 'About')

@section('content')




    <main>

        <section class="relative bg-zink pt-28 pb-16 lg:pt-24 lg:pb-20 overflow-hidden border-b-2 border-zborder">
            <div class="absolute inset-0 w-full h-full">
                <img src="https://images.pexels.com/photos/6195129/pexels-photo-6195129.jpeg?auto=compress&cs=tinysrgb&w=1920"
                    alt="About Zerago" class="w-full h-full object-cover opacity-30" />
                <div class="absolute inset-0 bg-gradient-to-t from-zink to-transparent"></div>
            </div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div
                    class="inline-block bg-zyellow text-zink font-extrabold px-5 py-2 rounded-none uppercase tracking-widest text-[11px] mb-5 shadow-md">
                    About Zerago
                </div>

                <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.1]">
                    We refresh, restore,
                    <span class="text-zyellow font-display">and transform.</span>
                </h1>

                <p class="mt-6 text-white/80 text-sm sm:text-sm lg:text-lg max-w-2xl mx-auto leading-relaxed font-medium">
                    Discover the passion behind Zerago.
                </p>
            </div>
        </section>

        <section class="py-20 lg:py-28 bg-white relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16 lg:gap-20 items-center">

                    <div>
                        <h2 class="font-display text-zyellow text-3xl lg:text-4xl font-extrabold text-zink mb-6 leading-tight">
                            Going beyond <br /> <span class="text-zblue font-display">surface cleaning.</span>
                        </h2>
                        <div class="space-y-5 text-zmute leading-relaxed font-medium">
                            <p>
                                At <strong class="text-zink">Zerago Cleaning Services</strong>, we don’t just clean—we
                                refresh, restore, and transform spaces to feel like new again. Whether it’s making a home
                                spotless, keeping an office fresh and welcoming, or ensuring a rental property is move-out
                                ready, we take the stress off your hands and deliver a deep, thorough clean you can count
                                on.
                            </p>
                            <p>
                                We proudly serve <strong class="text-zink">Ipswich, London, and all counties in
                                    Essex</strong>, including Colchester, Clacton-on-Sea, Harwich, Chelmsford, and beyond.
                            </p>
                            <p>
                                At Zerago, we go beyond surface cleaning, tackling hidden dirt, stubborn grime, and
                                high-touch areas to create a truly spotless environment. Our cleaning services involve
                                eco-friendly products and a meticulous approach to make homes and workplaces healthier and
                                more inviting.
                            </p>
                        </div>
                    </div>

                    <div class="relative mt-10 lg:mt-0">
                        <div class="relative rounded-none overflow-hidden border-2 border-zborder shadow-md">
                            <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952?q=80&w=800&auto=format&fit=crop"
                                alt="Professional Cleaning" class="w-full h-[400px] lg:h-[450px] object-cover" />
                        </div>

                        <div
                            class="absolute -bottom-8 -left-4 sm:-left-8 bg-white border-2 border-zborder p-6 rounded-none shadow-[0_20px_50px_-10px_rgba(0,71,173,0.15)] max-w-[300px] sm:max-w-sm z-20">
                            <div class="flex items-center gap-3 mb-3">
                                <span class="h-12 w-12 rounded-full bg-white grid place-items-center flex-shrink-0">
                                    <i data-lucide="shield-check" class="h-6 w-6 text-zink"></i>
                                </span>
                                <h4 class="font-display font-extrabold text-lg text-zink leading-tight">Our
                                    48-Hour<br />Satisfaction Policy</h4>
                            </div>
                            <p class="text-sm text-zmute font-medium leading-relaxed">
                                We stand by the quality of our work. If you have any complaints or are not completely
                                satisfied with our service, let us know within 48 hours, and we’ll resolve it at no extra
                                cost.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="py-20 lg:py-28 bg-zalt border-t-2 border-zborder pt-32 lg:pt-28">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">

                    <div
                        class="bg-white border-2 border-zborder rounded-none p-8 lg:p-10 shadow-sm hover:shadow-[0_15px_40px_-15px_rgba(0,71,173,0.1)] hover:-translate-y-1 hover:border-zblue/30 transition-all duration-300 group">
                        <span
                            class="h-14 w-14 rounded-none bg-zalt grid place-items-center mb-6 group-hover:bg-zblue transition-colors border border-zborder group-hover:border-zblue">
                            <i data-lucide="eye" class="h-6 w-6 text-zblue group-hover:text-white transition-colors"></i>
                        </span>
                        <h3 class="font-display text-xl font-extrabold text-zink mb-4 uppercase tracking-wide">Our Vision
                        </h3>
                        <p class="text-sm text-zmute leading-relaxed font-medium">
                            To become the most trusted and sought-after cleaning service provider, setting the standard for
                            excellence in cleanliness and customer satisfaction across residential and commercial spaces.
                        </p>
                    </div>

                    <div
                        class="bg-white border-2 border-zborder rounded-none p-8 lg:p-10 shadow-sm hover:shadow-[0_15px_40px_-15px_rgba(0,71,173,0.1)] hover:-translate-y-1 hover:border-zblue/30 transition-all duration-300 group">
                        <span
                            class="h-14 w-14 rounded-none bg-zalt grid place-items-center mb-6 group-hover:bg-zblue transition-colors border border-zborder group-hover:border-zblue">
                            <i data-lucide="target" class="h-6 w-6 text-zblue group-hover:text-white transition-colors"></i>
                        </span>
                        <h3 class="font-display text-xl font-extrabold text-zink mb-4 uppercase tracking-wide">Our Mission
                        </h3>
                        <p class="text-sm text-zmute leading-relaxed font-medium">
                            At Zerago Cleaning Services, our mission is to deliver exceptional cleaning solutions tailored
                            to meet the unique needs of our clients. We are committed to providing meticulous, reliable, and
                            eco-friendly cleaning services that enhance the comfort and hygiene of homes and workplaces.
                        </p>
                    </div>

                    <div
                        class="bg-white border-2 border-zborder rounded-none p-8 lg:p-10 shadow-sm hover:shadow-[0_15px_40px_-15px_rgba(0,71,173,0.1)] hover:-translate-y-1 hover:border-zblue/30 transition-all duration-300 group sm:col-span-2 lg:col-span-1">
                        <span
                            class="h-14 w-14 rounded-none bg-zalt grid place-items-center mb-6 group-hover:bg-zblue transition-colors border border-zborder group-hover:border-zblue">
                            <i data-lucide="flag" class="h-6 w-6 text-zblue group-hover:text-white transition-colors"></i>
                        </span>
                        <h3 class="font-display text-xl font-extrabold text-zink mb-4 uppercase tracking-wide">Our Aim</h3>
                        <p class="text-sm text-zmute leading-relaxed font-medium">
                            To provide top-quality cleaning services that exceed client expectations and contribute to a
                            healthier, cleaner environment.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <section class="py-20 lg:py-28 bg-white border-t-2 border-zborder">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

                <h2 class="font-display text-3xl lg:text-4xl font-extrabold text-zink mb-12 uppercase tracking-wide">Our
                    Core Values</h2>

                <div class="space-y-6 text-left">
                    <div
                        class="flex items-start gap-4 p-5 rounded-none border-2 border-zalt hover:border-zborder transition-colors bg-zalt/50">
                        <span
                            class="h-10 w-10 rounded-full bg-white border-2 border-zborder grid place-items-center flex-shrink-0 mt-0.5">
                            <i data-lucide="award" class="h-5 w-5 text-zblue"></i>
                        </span>
                        <div>
                            <h4 class="font-display text-lg font-bold text-zink">Excellence</h4>
                            <p class="text-sm text-zmute font-medium mt-1">We strive for perfection in every cleaning task
                                we undertake.</p>
                        </div>
                    </div>

                    <div
                        class="flex items-start gap-4 p-5 rounded-none border-2 border-zalt hover:border-zborder transition-colors bg-zalt/50">
                        <span
                            class="h-10 w-10 rounded-full bg-white border-2 border-zborder grid place-items-center flex-shrink-0 mt-0.5">
                            <i data-lucide="heart" class="h-5 w-5 text-zblue"></i>
                        </span>
                        <div>
                            <h4 class="font-display text-lg font-bold text-zink">Customer-Centric</h4>
                            <p class="text-sm text-zmute font-medium mt-1">Our clients’ satisfaction is at the heart of
                                everything we do.</p>
                        </div>
                    </div>

                    <div
                        class="flex items-start gap-4 p-5 rounded-none border-2 border-zalt hover:border-zborder transition-colors bg-zalt/50">
                        <span
                            class="h-10 w-10 rounded-full bg-white border-2 border-zborder grid place-items-center flex-shrink-0 mt-0.5">
                            <i data-lucide="check-circle-2" class="h-5 w-5 text-zblue"></i>
                        </span>
                        <div>
                            <h4 class="font-display text-lg font-bold text-zink">Reliability</h4>
                            <p class="text-sm text-zmute font-medium mt-1">We deliver on our promises with consistency and
                                dependability.</p>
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
                            <i data-lucide="phone-call" class="h-5 w-5"></i> 
07414 132160
                        </a>
                        <a href="tel:0723141806"
                            class="inline-flex items-center justify-center gap-2 bg-white text-zblue font-extrabold px-8 py-4 rounded-none shadow-md hover:scale-105 transition-transform w-full sm:w-auto border-2 border-white">
                            <i data-lucide="phone" class="h-5 w-5"></i> 000000000
                        </a>
                        <a href="https://wa.me/0723141806" target="_blank"
                            class="inline-flex items-center justify-center gap-2 bg-zyellow hover:bg-zyellow-dark text-white font-extrabold px-8 py-4 rounded-none shadow-md hover:scale-105 transition-transform w-full sm:w-auto border-2 border-zyellow">
                            <i data-lucide="message-circle" class="h-5 w-5"></i> WhatsApp
                        </a>
                    </div>
                </div>

            </div>
        </section>

    </main>









@endsection
