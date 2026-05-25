@extends('layouts.app')

@section('title', 'Contact')

@section('content')




    <main>
        <section class="relative bg-zink pt-28 pb-16 lg:pt-24 lg:pb-24 overflow-hidden border-b-2 border-zborder">
            <div class="absolute inset-0 w-full h-full">
                <img src="https://images.pexels.com/photos/4107120/pexels-photo-4107120.jpeg?auto=compress&cs=tinysrgb&w=1920"
                    alt="Contact Us" class="w-full h-full object-cover opacity-20" />
                <div class="absolute inset-0 bg-gradient-to-t from-zink to-transparent"></div>
            </div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div
                    class="inline-block bg-zyellow text-zink font-extrabold px-5 py-2 rounded-none uppercase tracking-widest text-[11px] mb-5 shadow-md">
                    Get In Touch
                </div>

                <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.1]">
                    Let's discuss your
                    <span class="text-zyellow font-display">cleaning needs.</span>
                </h1>

                <p class="mt-6 text-white/80 text-sm sm:text-base lg:text-sm max-w-2xl mx-auto leading-relaxed font-medium">
                    Whether you need a free quote, want to book a service, or have a question, our team is ready to assist
                    you. Reach out to us today!
                </p>
            </div>
        </section>

        <section class="py-20 lg:py-28 bg-zalt relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="grid lg:grid-cols-12 gap-12 lg:gap-16 items-start">

                    <div class="lg:col-span-5 space-y-6">
                        <h2 class="font-display text-3xl font-black text-zink mb-8">Contact <span
                                class="text-zblue">Information</span></h2>

                        <div
                            class="bg-white border-2 border-zborder rounded-none p-6 shadow-sm hover:shadow-md hover:border-zblue/30 transition-all duration-300 flex items-start gap-5 group">
                            <span
                                class="h-12 w-12 rounded-none bg-zalt border border-zborder grid place-items-center flex-shrink-0 group-hover:bg-zblue transition-colors">
                                <i data-lucide="map-pin"
                                    class="h-5 w-5 text-zblue group-hover:text-white transition-colors"></i>
                            </span>
                            <div>
                                <h4 class="font-display text-lg font-bold text-zink mb-1">Main Office</h4>
                                <p class="text-sm text-zmute font-medium leading-relaxed">
                                    Zerago Cleaning Services<br />
                                    High Street, Colchester<br />
                                    Essex, CO1 1XX, UK
                                </p>
                            </div>
                        </div>

                        <div
                            class="bg-white border-2 border-zborder rounded-none p-6 shadow-sm hover:shadow-md hover:border-zblue/30 transition-all duration-300 flex items-start gap-5 group">
                            <span
                                class="h-12 w-12 rounded-none bg-zalt border border-zborder grid place-items-center flex-shrink-0 group-hover:bg-zblue transition-colors">
                                <i data-lucide="phone-call"
                                    class="h-5 w-5 text-zblue group-hover:text-white transition-colors"></i>
                            </span>
                            <div>
                                <h4 class="font-display text-lg font-bold text-zink mb-1">Phone & WhatsApp</h4>
                                <p class="text-sm text-zmute font-medium leading-relaxed">
                                    <a href="tel:01245790828" class="hover:text-zblue transition-colors block">07414 132160
                                        (Office)</a>
                                    <a href="tel:0723141806" class="hover:text-zblue transition-colors block mt-1">000000
                                        06 (Mobile/WA)</a>
                                </p>
                            </div>
                        </div>

                        <div
                            class="bg-white border-2 border-zborder rounded-none p-6 shadow-sm hover:shadow-md hover:border-zblue/30 transition-all duration-300 flex items-start gap-5 group">
                            <span
                                class="h-12 w-12 rounded-none bg-zalt border border-zborder grid place-items-center flex-shrink-0 group-hover:bg-zblue transition-colors">
                                <i data-lucide="mail"
                                    class="h-5 w-5 text-zblue group-hover:text-white transition-colors"></i>
                            </span>
                            <div>
                                <h4 class="font-display text-lg font-bold text-zink mb-1">Email Address</h4>
                                <p class="text-sm text-zmute font-medium leading-relaxed">
                                    <a href="mailto:info@zerago.com"
                                        class="hover:text-zblue transition-colors block">info@zerago.com</a>
                                    <a href="mailto:support@zerago.com"
                                        class="hover:text-zblue transition-colors block mt-1">support@zerago.com</a>
                                </p>
                            </div>
                        </div>

                        <div
                            class="bg-white border-2 border-zborder rounded-none p-6 shadow-sm hover:shadow-md hover:border-zblue/30 transition-all duration-300 flex items-start gap-5 group">
                            <span
                                class="h-12 w-12 rounded-none bg-zalt border border-zborder grid place-items-center flex-shrink-0 group-hover:bg-zblue transition-colors">
                                <i data-lucide="clock"
                                    class="h-5 w-5 text-zblue group-hover:text-white transition-colors"></i>
                            </span>
                            <div>
                                <h4 class="font-display text-lg font-bold text-zink mb-1">Business Hours</h4>
                                <p class="text-sm text-zmute font-medium leading-relaxed">
                                    Mon - Fri: 8:00 AM - 6:00 PM<br />
                                    Sat - Sun: 9:00 AM - 4:00 PM<br />
                                    <span class="text-zblue font-bold mt-1 block">Emergency Cleaning 24/7</span>
                                </p>
                            </div>
                        </div>

                    </div>

                    <div class="lg:col-span-7">
                        <div
                            class="bg-white border-2 border-zborder rounded-none p-8 lg:p-10 shadow-[0_20px_50px_-15px_rgba(0,71,173,0.1)]">
                            <h3 class="font-display text-2xl font-black text-zink mb-2">Send us a message</h3>
                            <p class="text-sm text-zmute font-medium mb-8">Fill out the form below and we will get back to
                                you within 24 hours.</p>

                            <form action="#" method="POST" class="space-y-5">

                                <div class="grid sm:grid-cols-2 gap-5">
                                    <div class="flex flex-col gap-2">
                                        <label class="text-[11px] font-bold uppercase tracking-wider text-zmute">Full
                                            Name</label>
                                        <input type="text" placeholder="John Doe"
                                            class="w-full bg-zalt border border-zborder rounded-none px-4 py-3.5 text-sm focus:outline-none focus:ring-0 focus:border-zblue transition-colors text-zink"
                                            required />
                                    </div>
                                    <div class="flex flex-col gap-2">
                                        <label class="text-[11px] font-bold uppercase tracking-wider text-zmute">Phone
                                            Number</label>
                                        <input type="tel" placeholder="+44 123 456 7890"
                                            class="w-full bg-zalt border border-zborder rounded-none px-4 py-3.5 text-sm focus:outline-none focus:ring-0 focus:border-zblue transition-colors text-zink"
                                            required />
                                    </div>
                                </div>

                                <div class="flex flex-col gap-2">
                                    <label class="text-[11px] font-bold uppercase tracking-wider text-zmute">Email
                                        Address</label>
                                    <input type="email" placeholder="you@example.com"
                                        class="w-full bg-zalt border border-zborder rounded-none px-4 py-3.5 text-sm focus:outline-none focus:ring-0 focus:border-zblue transition-colors text-zink"
                                        required />
                                </div>

                                <div class="flex flex-col gap-2">
                                    <label class="text-[11px] font-bold uppercase tracking-wider text-zmute">Service
                                        Required</label>
                                    <select
                                        class="w-full bg-zalt border border-zborder rounded-none px-4 py-3.5 text-sm appearance-none focus:outline-none focus:ring-0 focus:border-zblue transition-colors text-zink cursor-pointer">
                                        <option value="" disabled selected>Select a cleaning service</option>
                                        <option value="residential">Residential Regular Cleaning</option>
                                        <option value="commercial">Commercial & Office Cleaning</option>
                                        <option value="deep-cleaning">Deep Cleaning</option>
                                        <option value="end-of-tenancy">End-of-Tenancy Cleaning</option>
                                        <option value="after-builder">After Builder Cleaning</option>
                                        <option value="other">Other / Emergency Cleaning</option>
                                    </select>
                                </div>

                                <div class="flex flex-col gap-2">
                                    <label class="text-[11px] font-bold uppercase tracking-wider text-zmute">Your
                                        Message</label>
                                    <textarea rows="4" placeholder="Tell us about your space and specific cleaning needs..."
                                        class="w-full bg-zalt border border-zborder rounded-none px-4 py-3.5 text-sm focus:outline-none focus:ring-0 focus:border-zblue transition-colors text-zink resize-none"
                                        required></textarea>
                                </div>

                                <button type="submit"
                                    class="w-full inline-flex items-center justify-center gap-2 rounded-none bg-zyellow hover:bg-zyellow-dark text-white font-extrabold tracking-wide px-8 py-4 text-sm uppercase transition-all duration-300 border border-zyellow shadow-md mt-4">
                                    Send Message <i data-lucide="send" class="h-4 w-4"></i>
                                </button>

                            </form>
                        </div>
                    </div>

                </div>

            </div>
        </section>
    </main>











@endsection
