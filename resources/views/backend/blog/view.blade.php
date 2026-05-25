@extends('backend.layouts.layout')

@section('page_title', 'View Blog: ' . $blog->title)

@section('content')

@php
    $images = is_string($blog->images) ? json_decode($blog->images, true) : ($blog->images ?? []);
    $wordCount = str_word_count(strip_tags($blog->description));
    $readTime = ceil($wordCount / 200);
@endphp

<div class="max-w-7xl mx-auto mt-4 sm:mt-8">

    {{-- Back --}}
    <a href="{{ route('admin.blog.index') }}" class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-widest text-muted-foreground hover:text-blue-600 transition-colors group mb-8">
        <span class="w-8 h-8 border-2 border-current flex items-center justify-center group-hover:bg-blue-600 group-hover:border-blue-600 group-hover:text-white transition-all">
            <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform"></i>
        </span>
        All Articles
    </a>

    <div class="flex flex-col lg:flex-row bg-card border border-border shadow-2xl overflow-hidden">

        {{-- ── LEFT: Sticky Image Panel ── --}}
        <div class="lg:w-[420px] xl:w-[460px] shrink-0 lg:sticky lg:top-6 lg:self-start">

            @if(!empty($images))
                {{-- Main image - full panel height --}}
                <div class="relative overflow-hidden bg-black" style="height: 520px;">
                    <img
                        id="mainImg"
                        src="{{ asset('uploads/blog/'.$images[0]) }}"
                        alt="{{ $blog->title }}"
                        class="w-full h-full object-cover transition-all duration-700"
                    >
                    {{-- Dark gradient at bottom --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent pointer-events-none"></div>

                    {{-- Zoom button --}}
                    <button onclick="openLightbox(currentThumb)" class="absolute bottom-4 right-4 bg-black/50 hover:bg-blue-600 backdrop-blur-sm text-white text-[10px] font-bold uppercase tracking-widest px-3 py-2 flex items-center gap-1.5 transition-all border border-white/10 hover:border-blue-600">
                        <i data-lucide="zoom-in" class="w-3.5 h-3.5"></i> View Full
                    </button>

                    {{-- Image counter badge --}}
                    @if(count($images) > 1)
                    <span class="absolute top-4 left-4 bg-black/50 backdrop-blur-sm text-white text-[10px] font-bold uppercase tracking-widest px-2.5 py-1.5 border border-white/10">
                        <span id="imgCounter">1</span> / {{ count($images) }}
                    </span>
                    @endif
                </div>

                {{-- Thumbnail row — inside panel, seamlessly attached --}}
                @if(count($images) > 1)
                <div class="flex gap-px bg-black border-t-2 border-blue-600">
                    @foreach($images as $idx => $img)
                        @if($idx < 5)
                        <button
                            onclick="switchImage('{{ asset('uploads/blog/'.$img) }}', {{ $idx }})"
                            id="thumb-{{ $idx }}"
                            class="flex-1 h-16 overflow-hidden relative {{ $idx === 0 ? 'ring-2 ring-blue-600 ring-inset' : '' }}"
                        >
                            <img src="{{ asset('uploads/blog/'.$img) }}" alt="" class="w-full h-full object-cover brightness-60 hover:brightness-100 transition-all duration-300">
                        </button>
                        @endif
                    @endforeach
                    @if(count($images) > 5)
                    <button onclick="openLightbox(5)" class="w-16 shrink-0 h-16 bg-blue-600 hover:bg-blue-700 flex flex-col items-center justify-center text-white transition-colors">
                        <span class="text-base font-black leading-none">+{{ count($images) - 5 }}</span>
                        <span class="text-[8px] uppercase tracking-widest opacity-70 mt-0.5">more</span>
                    </button>
                    @endif
                </div>
                @endif

            @else
                <div class="flex flex-col items-center justify-center bg-blue-50 gap-3" style="height: 520px;">
                    <i data-lucide="image-off" class="w-14 h-14 text-blue-200"></i>
                    <span class="text-xs font-bold uppercase tracking-widest text-blue-300">No Images</span>
                </div>
            @endif
        </div>

        {{-- ── RIGHT: Content Panel ── --}}
        <div class="flex-1 flex flex-col min-w-0 border-t lg:border-t-0 lg:border-l border-border">

            {{-- Meta bar --}}
            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 px-7 py-3.5 border-b border-border bg-blue-50/50 shrink-0">
                <span class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-widest text-blue-600">
                    <i data-lucide="calendar" class="w-3 h-3"></i>
                    {{ $blog->created_at->format('d M, Y') }}
                </span>
                <span class="w-px h-3 bg-border"></span>
                <span class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-widest text-blue-600">
                    <i data-lucide="clock" class="w-3 h-3"></i>
                    {{ $readTime }} min read
                </span>
                <span class="w-px h-3 bg-border"></span>
                <span class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-widest text-blue-600">
                    <i data-lucide="align-left" class="w-3 h-3"></i>
                    {{ number_format($wordCount) }} words
                </span>
                @if(!empty($images))
                <span class="w-px h-3 bg-border"></span>
                <span class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-widest text-blue-600">
                    <i data-lucide="images" class="w-3 h-3"></i>
                    {{ count($images) }} photo{{ count($images) > 1 ? 's' : '' }}
                </span>
                @endif
            </div>

            {{-- Scrollable body --}}
            <div class="flex-1 overflow-y-auto px-7 py-8 lg:max-h-[calc(520px+64px-56px-72px)]">

                <div class="w-10 h-[3px] bg-blue-600 mb-4"></div>
                <h1 class="text-2xl sm:text-3xl xl:text-4xl font-black tracking-tight leading-tight text-foreground uppercase mb-6">
                    {{ $blog->title }}
                </h1>

                {{-- Stats --}}
                <div class="flex flex-wrap gap-6 py-4 border-t border-b border-border mb-8">
                    <div>
                        <p class="text-xl font-black text-foreground leading-none">{{ $blog->created_at->format('Y') }}</p>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground mt-1">Published</p>
                    </div>
                    <div class="w-px bg-border self-stretch"></div>
                    <div>
                        <p class="text-xl font-black text-foreground leading-none">{{ $readTime }}'</p>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground mt-1">Read Time</p>
                    </div>
                    <div class="w-px bg-border self-stretch"></div>
                    <div>
                        <p class="text-xl font-black text-foreground leading-none">{{ number_format($wordCount) }}</p>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground mt-1">Words</p>
                    </div>
                    @if(!empty($images))
                    <div class="w-px bg-border self-stretch"></div>
                    <div>
                        <p class="text-xl font-black text-foreground leading-none">{{ count($images) }}</p>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground mt-1">Images</p>
                    </div>
                    @endif
                </div>

                {{-- Description --}}
                <div class="prose prose-sm max-w-none text-muted-foreground leading-relaxed">
                    {!! $blog->description !!}
                </div>
            </div>

            {{-- Action bar --}}
            <div class="px-7 py-4 border-t border-border flex items-center justify-between gap-4 flex-wrap shrink-0">
                <a href="{{ route('admin.blog.edit', $blog->id) }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-7 py-3 font-bold text-xs uppercase tracking-widest transition-all hover:-translate-y-px shadow-lg shadow-blue-600/20">
                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                    Edit Article
                </a>
                <button onclick="window.print()" class="inline-flex items-center gap-2 border-2 border-border hover:border-blue-600 hover:text-blue-600 text-muted-foreground px-5 py-2.5 font-bold text-xs uppercase tracking-widest transition-all">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    Print
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Lightbox --}}
@if(!empty($images))
<div id="lightbox" class="hidden fixed inset-0 z-[9999] bg-black/92 backdrop-blur-sm flex items-center justify-center p-5">
    <button onclick="closeLightbox()" class="absolute top-5 right-6 text-white/60 hover:text-white text-4xl leading-none bg-transparent border-none cursor-pointer">&times;</button>
    <button onclick="lbNav(-1)" class="absolute left-4 top-1/2 -translate-y-1/2 text-white/50 hover:text-white text-5xl leading-none bg-transparent border-none cursor-pointer px-3">&#8249;</button>
    <img id="lbImg" src="" alt="" class="max-w-[90vw] max-h-[88vh] object-contain border border-white/10">
    <button onclick="lbNav(1)" class="absolute right-4 top-1/2 -translate-y-1/2 text-white/50 hover:text-white text-5xl leading-none bg-transparent border-none cursor-pointer px-3">&#8250;</button>
    <span id="lbCounter" class="absolute bottom-5 left-1/2 -translate-x-1/2 text-white/40 text-xs font-bold uppercase tracking-widest"></span>
</div>

<script>
    const lbImages = @json(array_map(fn($img) => asset('uploads/blog/'.$img), $images));
    let lbIndex = 0;
    let currentThumb = 0;

    function switchImage(src, idx) {
        // Update main image
        document.getElementById('mainImg').src = src;
        document.getElementById('imgCounter').innerText = idx + 1;
        currentThumb = idx;

        // Update active thumb ring
        lbImages.forEach((_, i) => {
            const t = document.getElementById('thumb-' + i);
            if (!t) return;
            if (i === idx) {
                t.classList.add('ring-2', 'ring-blue-600', 'ring-inset');
                t.querySelector('img').classList.remove('brightness-60');
                t.querySelector('img').classList.add('brightness-100');
            } else {
                t.classList.remove('ring-2', 'ring-blue-600', 'ring-inset');
                t.querySelector('img').classList.add('brightness-60');
                t.querySelector('img').classList.remove('brightness-100');
            }
        });
    }

    function openLightbox(i) {
        lbIndex = i;
        document.getElementById('lbImg').src = lbImages[lbIndex];
        document.getElementById('lbCounter').innerText = (lbIndex + 1) + ' / ' + lbImages.length;
        document.getElementById('lightbox').classList.remove('hidden');
        document.getElementById('lightbox').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
    function closeLightbox() {
        document.getElementById('lightbox').classList.add('hidden');
        document.getElementById('lightbox').classList.remove('flex');
        document.body.style.overflow = '';
    }
    function lbNav(dir) {
        lbIndex = (lbIndex + dir + lbImages.length) % lbImages.length;
        document.getElementById('lbImg').src = lbImages[lbIndex];
        document.getElementById('lbCounter').innerText = (lbIndex + 1) + ' / ' + lbImages.length;
    }
    document.getElementById('lightbox').addEventListener('click', function(e) {
        if (e.target === this) closeLightbox();
    });
    document.addEventListener('keydown', e => {
        if (document.getElementById('lightbox').classList.contains('hidden')) return;
        if (e.key === 'ArrowLeft') lbNav(-1);
        if (e.key === 'ArrowRight') lbNav(1);
        if (e.key === 'Escape') closeLightbox();
    });
</script>
@endif

<script>lucide.createIcons();</script>

@endsection