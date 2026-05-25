@extends('backend.layouts.layout')

@section('page_title', 'View Location: ' . $location->branch_name)

@section('content')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />

    <div class="max-w-7xl mx-auto mt-4 sm:mt-8">
        <div class="mb-6">
            <a href="{{ route('admin.location.index') }}"
                class="inline-flex items-center gap-2 text-xs font-black uppercase text-muted-foreground hover:text-blue-600 transition-colors group">
                <div class="bg-card border-2 border-border p-1.5 group-hover:border-blue-600 transition-colors rounded-none">
                    <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i>
                </div>
                Back to All Locations
            </a>
        </div>

        <div class="bg-card border border-border shadow-2xl rounded-none overflow-hidden">

            <div class="p-8 border-b border-border bg-muted/20">
                <div class="flex flex-col sm:flex-row justify-between items-start gap-4">
                    <div>
                        <h1 class="text-3xl font-black uppercase tracking-tighter text-foreground">
                            {{ $location->city_name }}</h1>
                        <p class="text-sm font-black uppercase text-blue-600 tracking-widest">{{ $location->branch_name }}
                        </p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.location.edit', $location->id) }}"
                            class="bg-blue-600 text-white px-6 py-3 font-black text-xs uppercase hover:bg-blue-700 transition-all rounded-none">Edit
                            Details</a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-0">
                <div class="lg:col-span-1 p-8 border-r border-border bg-card">
                    <div class="space-y-8">
                        <div>
                            <h4 class="text-[10px] font-black uppercase text-muted-foreground mb-3">Contact Information</h4>
                            <div class="space-y-4">
                                <div class="flex items-center gap-3">
                                    <div class="bg-blue-50 p-2 text-blue-600"><i data-lucide="phone" class="w-4 h-4"></i>
                                    </div>
                                    <span class="text-sm font-bold text-foreground">{{ $location->phone }}</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="bg-blue-50 p-2 text-blue-600"><i data-lucide="mail" class="w-4 h-4"></i>
                                    </div>
                                    <span class="text-sm font-bold text-foreground">{{ $location->email }}</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-[10px] font-black uppercase text-muted-foreground mb-3">Physical Address</h4>
                            <p class="text-sm font-bold text-foreground leading-relaxed">{{ $location->address }}</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2 p-8">
                    <h4 class="text-[10px] font-black uppercase text-muted-foreground mb-4">Location Map</h4>
                    <div class="w-full h-[300px] mb-8 border-2 border-border p-1 bg-muted">
                        <iframe src="{{ $location->map_link }}" width="100%" height="100%" style="border:0;"
                            allowfullscreen="" loading="lazy"></iframe>
                    </div>

                    <h4 class="text-[10px] font-black uppercase text-muted-foreground mb-4">Description & Services</h4>
                    <div class="ql-container ql-snow" style="border:0;">
                        <div class="ql-editor" style="padding: 0;">
                            {!! $location->description !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
@endsection
