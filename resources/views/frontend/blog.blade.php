@extends('layouts.app')

@section('title', 'Blogs')

@section('content')






    <main>

        <section class="relative bg-zink pt-28 pb-16 lg:pt-24 lg:pb-24 overflow-hidden border-b-2 border-zborder">
            <div class="absolute inset-0 w-full h-full">
                <img src="https://images.pexels.com/photos/3183150/pexels-photo-3183150.jpeg?auto=compress&cs=tinysrgb&w=1920"
                    alt="Blog and Insights" class="w-full h-full object-cover opacity-20" />
                <div class="absolute inset-0 bg-gradient-to-t from-zink to-transparent"></div>
            </div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div
                    class="inline-block bg-zyellow text-zink    font-extrabold px-5 py-2 rounded-noneuppercase tracking-widest text-[11px] mb-5 shadow-md">
                    Our Blog & Insights
                </div>

                <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.1]">
                    Expert tips for a
                    <span class="text-zyellow font-display">spotless home.</span>
                </h1>

                <p class="mt-6 text-white/80 text-sm sm:text-base lg:text-sm max-w-2xl mx-auto leading-relaxed font-medium">
                    Stay updated with our latest articles, professional cleaning secrets, and eco-friendly tips to help you
                    maintain a healthier and cleaner environment.
                </p>
            </div>
        </section>




        <!-- Blog -->

        <section id="blog" class="py-20 lg:py-28 bg-white border-t-2 border-zborder" data-testid="blog-section">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-14 text-center lg:text-left">
                    <div>
                        <div
                            class="inline-block bg-gradient-to-r from-zblue to-zblue-dark text-white text-[11px] font-bold tracking-widest uppercase px-5 py-2 rounded-none shadow-sm border border-zblue/10">
                            Our Blog & Insights
                        </div>
                        <h2 class="font-display text-zyellow text-3xl lg:text-5xl font-black tracking-tight text-zink mt-4">
                            Latest news & <span class="text-zblue font-display ">cleaning tips.</span>
                        </h2>
                    </div>
                    <p class="text-zmute max-w-md leading-relaxed font-medium mx-auto lg:mx-0">
                        Stay updated with expert tips, deep cleaning secrets, and professional advice to keep your
                        environment spotless and healthy.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

                    <div data-testid="blog-card-0"
                        class="group border-2 border-zborder rounded-nonebg-white cursor-pointer shadow-[0_15px_40px_-15px_rgba(0,71,173,0.05)] hover:shadow-[0_20px_50px_-10px_rgba(0,71,173,0.12)] hover:border-zblue/30 transition-all duration-300 p-4 flex flex-col h-full justify-between">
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
                                    <span class="h-1 w-1 rounded-none bg-zborder"></span>
                                    <span class="flex items-center gap-1"><i data-lucide="user"
                                            class="h-3.5 w-3.5 text-zblue"></i> By Admin</span>
                                </div>
                                <h3
                                    class="font-display text-lg lg:text-xl font-extrabold text-zink group-hover:text-zblue transition-colors leading-snug">
                                    5 Deep Cleaning Secrets Shared by Professional Experts
                                </h3>
                                <p class="text-sm text-zmute mt-3 leading-relaxed line-clamp-2 font-medium">
                                    Discover the hidden techniques that commercial cleaners use to save time and get
                                    flawless results in less effort.
                                </p>
                            </div>
                        </div>

                        <a href="/blog-details"
                            class="pt-4 px-2 mt-4 border-t border-zborder flex items-center gap-2 text-sm font-bold text-zblue group-hover:text-zblue-dark">
                            Read Full Article <i data-lucide="arrow-up-right"
                                class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1 group-hover:-translate-y-1"></i>
                        </a>
                    </div>

                    <div data-testid="blog-card-1"
                        class="group border-2 border-zborder rounded-nonebg-white cursor-pointer shadow-[0_15px_40px_-15px_rgba(0,71,173,0.05)] hover:shadow-[0_20px_50px_-10px_rgba(0,71,173,0.12)] hover:border-zblue/30 transition-all duration-300 p-4 flex flex-col h-full justify-between">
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
                                    <span class="h-1 w-1 rounded-none bg-zborder"></span>
                                    <span class="flex items-center gap-1"><i data-lucide="user"
                                            class="h-3.5 w-3.5 text-zblue"></i> By Admin</span>
                                </div>
                                <h3
                                    class="font-display text-lg lg:text-xl font-extrabold text-zink group-hover:text-zblue transition-colors leading-snug">
                                    Why Switching to Eco-Friendly Products Matters for Health
                                </h3>
                                <p class="text-sm text-zmute mt-3 leading-relaxed line-clamp-2 font-medium">
                                    Learn how non-toxic cleaning agents protect your pets, kids, and overall indoor air
                                    quality from harmful chemical toxins.
                                </p>
                            </div>
                        </div>

                        <a href="/blog-details"
                            class="pt-4 px-2 mt-4 border-t border-zborder flex items-center gap-2 text-sm font-bold text-zblue group-hover:text-zblue-dark">
                            Read Full Article <i data-lucide="arrow-up-right"
                                class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1 group-hover:-translate-y-1"></i>
                        </a>
                    </div>

                    <div data-testid="blog-card-2"
                        class="group border-2 border-zborder rounded-nonebg-white cursor-pointer shadow-[0_15px_40px_-15px_rgba(0,71,173,0.05)] hover:shadow-[0_20px_50px_-10px_rgba(0,71,173,0.12)] hover:border-zblue/30 transition-all duration-300 p-4 flex flex-col h-full justify-between">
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
                                    <span class="h-1 w-1 rounded-none bg-zborder"></span>
                                    <span class="flex items-center gap-1"><i data-lucide="user"
                                            class="h-3.5 w-3.5 text-zblue"></i> By Admin</span>
                                </div>
                                <h3
                                    class="font-display text-lg lg:text-xl font-extrabold text-zink group-hover:text-zblue transition-colors leading-snug">
                                    The Ultimate Corporate Office Cleaning Checklist
                                </h3>
                                <p class="text-sm text-zmute mt-3 leading-relaxed line-clamp-2 font-medium">
                                    Keep workspace productivity high and employee sick-leaves low with our comprehensive
                                    office cleaning guideline.
                                </p>
                            </div>
                        </div>

                        <div
                            class="pt-4 px-2 mt-4 border-t border-zborder flex items-center gap-2 text-sm font-bold text-zblue group-hover:text-zblue-dark">
                            Read Full Article <i data-lucide="arrow-up-right"
                                class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1 group-hover:-translate-y-1"></i>
                        </div>
                    </div>

                </div>


            </div>
        </section>




    </main>






@endsection
