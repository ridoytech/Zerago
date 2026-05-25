@extends('layouts.app')

@section('title', 'Blog Details')

@section('content')






    <main class="bg-white min-h-screen pb-20 lg:pb-28">

        <section class="pt-24 lg:pt-32 pb-10 bg-zalt border-b-2 border-zborder">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

                <nav class="flex items-center gap-2 text-sm text-zmute font-bold mb-8 uppercase tracking-wider text-[10px]">
                    <a href="/" class="hover:text-zblue transition-colors">Home</a>
                    <i data-lucide="chevron-right" class="h-3 w-3"></i>
                    <a href="/blog" class="hover:text-zblue transition-colors">Blog</a>
                    <i data-lucide="chevron-right" class="h-3 w-3"></i>
                    <span class="text-zblue">Tips & Tricks</span>
                </nav>

                <div class="max-w-4xl">
                    <h1 class="font-display text-3xl md:text-5xl lg:text-6xl font-black text-zink leading-[1.1] mb-6">
                        5 Deep Cleaning Secrets Shared by Professional Experts
                    </h1>

                    <div class="flex flex-wrap items-center gap-6 text-sm font-bold text-zmute">
                        <div class="flex items-center gap-2">
                            <img src="https://i.pravatar.cc/100?img=11" alt="Admin"
                                class="h-10 w-10 rounded-none border-2 border-zborder object-cover" />
                            <span class="text-zink">By Admin</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="h-8 w-8 rounded-none bg-white border border-zborder grid place-items-center"><i
                                    data-lucide="calendar" class="h-4 w-4 text-zblue"></i></span>
                            May 20, 2026
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="h-8 w-8 rounded-none bg-white border border-zborder grid place-items-center"><i
                                    data-lucide="clock" class="h-4 w-4 text-zblue"></i></span>
                            5 Min Read
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <section class="pt-12 lg:pt-16">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-12 gap-12 lg:gap-16 items-start">

                    <article class="lg:col-span-8">

                        <div
                            class="relative w-full h-[300px] md:h-[450px] rounded-none overflow-hidden border-2 border-zborder mb-10 shadow-sm">
                            <img src="https://images.pexels.com/photos/4099467/pexels-photo-4099467.jpeg?auto=compress&cs=tinysrgb&w=1200"
                                alt="Deep Cleaning Secrets" class="absolute inset-0 w-full h-full object-cover" />
                        </div>

                        <div
                            class="prose prose-lg max-w-none text-zmute font-medium leading-relaxed prose-headings:font-display prose-headings:font-black prose-headings:text-zink prose-a:text-zblue hover:prose-a:text-zblue-dark prose-img:rounded-none prose-img:border-2 prose-img:border-zborder prose-strong:text-zink">

                            <p class="text-xl text-zink font-bold leading-snug">
                                Keeping your home truly clean goes far beyond the regular weekly dusting and vacuuming. It
                                requires technique, the right tools, and knowing the hidden spots where dirt loves to hide.
                                We asked top industry experts for their best-kept secrets.
                            </p>

                            <h3 class="text-2xl mt-8 mb-4">1. Clean Top to Bottom, Left to Right</h3>
                            <p>
                                One of the biggest mistakes people make is cleaning random areas. Professionals always clean
                                a room from the highest point (like ceiling fans and high shelves) down to the floor. This
                                ensures that any dust or debris falling from above doesn't dirty the surfaces you've already
                                wiped. Following a left-to-right path ensures you don't miss any spots.
                            </p>

                            <h3 class="text-2xl mt-8 mb-4">2. The Power of Microfiber</h3>
                            <p>
                                Forget old t-shirts or paper towels. Professional cleaners swear by microfiber cloths. They
                                are positively charged, meaning they attract negatively charged dirt and grease like a
                                magnet.
                            </p>

                            <blockquote
                                class="my-10 p-6 sm:p-8 bg-zalt border-l-4 border-zblue rounded-r-lg border-y-2 border-r-2 border-y-zborder border-r-zborder shadow-sm">
                                <i data-lucide="quote" class="h-8 w-8 text-zblue/30 mb-3"></i>
                                <p class="text-xl font-bold text-zink italic m-0">"The secret to a spotless house isn't
                                    about working harder; it's about working smarter with the right tools and systematic
                                    approaches."</p>
                            </blockquote>

                            <h3 class="text-2xl mt-8 mb-4">3. Let Cleaning Products Do the Work</h3>
                            <p>
                                If you’re scrubbing until your arms ache, you’re doing it wrong. Spray your bathroom tiles,
                                sinks, and heavily soiled areas with cleaner and <strong>let it sit for 5-10
                                    minutes</strong>. The chemicals need time to break down the grime. By the time you come
                                back, it will wipe away effortlessly.
                            </p>

                            <div class="my-10">
                                <img src="https://images.pexels.com/photos/4108715/pexels-photo-4108715.jpeg?auto=compress&cs=tinysrgb&w=800"
                                    alt="Eco cleaning supplies"
                                    class="w-full h-[300px] object-cover rounded-none border-2 border-zborder" />
                                <p class="text-sm text-center font-bold mt-3 text-zmute">Always prioritize eco-friendly and
                                    non-toxic supplies.</p>
                            </div>

                            <h3 class="text-2xl mt-8 mb-4">4. Disinfect High-Touch Areas</h3>
                            <p>
                                Deep cleaning isn't just about what looks clean; it’s about hygiene. Light switches, door
                                handles, cabinet knobs, and remote controls harbor the most bacteria in a home. These should
                                be wiped down with a quality disinfectant during every deep clean session.
                            </p>

                        </div>

                        <div
                            class="mt-12 pt-8 border-t-2 border-zborder flex flex-col sm:flex-row items-center justify-between gap-6">
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-bold text-zink uppercase tracking-wider">Tags:</span>
                                <a href="#"
                                    class="px-4 py-2 rounded-none bg-zalt border border-zborder text-xs font-bold text-zink hover:border-zblue hover:text-zblue transition-colors">Cleaning</a>
                                <a href="#"
                                    class="px-4 py-2 rounded-none bg-zalt border border-zborder text-xs font-bold text-zink hover:border-zblue hover:text-zblue transition-colors">Tips</a>
                            </div>

                            <div class="flex items-center gap-3">
                                <span class="text-sm font-bold text-zink uppercase tracking-wider">Share:</span>
                                <a href="#"
                                    class="h-10 w-10 rounded-none bg-white border-2 border-zborder flex items-center justify-center hover:border-zblue hover:text-zblue transition-colors text-zmute shadow-sm"><i
                                        data-lucide="facebook" class="h-4 w-4"></i></a>
                                <a href="#"
                                    class="h-10 w-10 rounded-none bg-white border-2 border-zborder flex items-center justify-center hover:border-zblue hover:text-zblue transition-colors text-zmute shadow-sm"><i
                                        data-lucide="twitter" class="h-4 w-4"></i></a>
                                <a href="#"
                                    class="h-10 w-10 rounded-none bg-white border-2 border-zborder flex items-center justify-center hover:border-zblue hover:text-zblue transition-colors text-zmute shadow-sm"><i
                                        data-lucide="link" class="h-4 w-4"></i></a>
                            </div>
                        </div>

                    </article>

                    <aside class="lg:col-span-4 space-y-10 lg:sticky lg:top-28">

                        <div class="bg-white border-2 border-zborder rounded-none p-6 shadow-sm">
                            <h4 class="font-display text-xl font-black text-zink mb-4">Search</h4>
                            <div class="relative">
                                <input type="text" placeholder="Search articles..."
                                    class="w-full bg-zalt border border-zborder rounded-none pl-4 pr-12 py-3 text-sm font-bold focus:outline-none focus:border-zblue transition-colors text-zink" />
                                <button
                                    class="absolute right-2 top-1/2 -translate-y-1/2 h-8 w-8 rounded-none bg-zblue text-white grid place-items-center hover:bg-zblue-dark transition-colors">
                                    <i data-lucide="search" class="h-4 w-4"></i>
                                </button>
                            </div>
                        </div>

                        <div class="bg-white border-2 border-zborder rounded-none p-6 shadow-sm">
                            <h4 class="font-display text-xl font-black text-zink mb-6">Recent Articles</h4>
                            <div class="space-y-6">

                                <a href="#" class="flex items-center gap-4 group">
                                    <img src="https://images.pexels.com/photos/4108715/pexels-photo-4108715.jpeg?auto=compress&cs=tinysrgb&w=150"
                                        alt="Thumb"
                                        class="h-16 w-16 rounded-none object-cover border border-zborder flex-shrink-0" />
                                    <div>
                                        <h5
                                            class="text-sm font-bold text-zink group-hover:text-zblue transition-colors line-clamp-2 leading-snug">
                                            Why Switching to Eco-Friendly Products Matters</h5>
                                        <p class="text-xs text-zmute font-medium mt-1">May 18, 2026</p>
                                    </div>
                                </a>

                                <a href="#" class="flex items-center gap-4 group">
                                    <img src="https://images.pexels.com/photos/3734787/pexels-photo-3734787.jpeg?auto=compress&cs=tinysrgb&w=150"
                                        alt="Thumb"
                                        class="h-16 w-16 rounded-none object-cover border border-zborder flex-shrink-0" />
                                    <div>
                                        <h5
                                            class="text-sm font-bold text-zink group-hover:text-zblue transition-colors line-clamp-2 leading-snug">
                                            The Ultimate Corporate Office Cleaning Checklist</h5>
                                        <p class="text-xs text-zmute font-medium mt-1">May 15, 2026</p>
                                    </div>
                                </a>

                            </div>
                        </div>

                        <div
                            class="bg-gradient-to-b from-zblue to-zblue-dark border-2 border-zblue-dark rounded-none p-8 text-center shadow-lg relative overflow-hidden">
                            <i data-lucide="sparkles"
                                class="absolute -top-6 -right-6 h-32 w-32 text-white opacity-10"></i>
                            <h4 class="font-display text-2xl font-black text-zblue mb-3 relative z-10">Need a Deep Clean?
                            </h4>
                            <p class="text-sm text-black     font-medium mb-6 relative z-10">Let our professional experts
                                handle the mess while you relax.</p>
                            <a href="/get-quote"
                                class="inline-flex items-center justify-center gap-2 rounded-none bg-white text-zblue font-black tracking-wide px-8 py-3.5 text-sm uppercase transition-transform hover:scale-105 shadow-md relative z-10 w-full">
                                Book Now <i data-lucide="arrow-right" class="h-4 w-4"></i>
                            </a>
                        </div>

                    </aside>

                </div>
            </div>
        </section>

    </main>






@endsection
