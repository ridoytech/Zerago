@extends('backend.layouts.layout')

@section('page_title', 'Add New Location')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />


<div class="max-w-5xl mx-auto mt-4 sm:mt-8">
    
    <div class="mb-6">
        <a href="{{ route('admin.location.index') }}" class="inline-flex items-center gap-2 text-xs font-black uppercase text-muted-foreground hover:text-blue-600 transition-colors group">
            <div class="bg-card border-2 border-border p-1.5 group-hover:border-blue-600 transition-colors rounded-none">
                <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i>
            </div>
            Back to Locations
        </a>
    </div>

    <div class="bg-card border border-border shadow-2xl p-6 sm:p-10 rounded-none relative">
        <div class="absolute top-0 left-0 w-full h-1 bg-blue-600"></div>

        <form action="{{ route('admin.location.store') }}" method="POST" enctype="multipart/form-data" id="locationForm">
            @csrf
            
            {{-- Row 1: City & Branch --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <label class="block mb-3 text-xs font-black uppercase text-muted-foreground tracking-widest">City Name <span class="text-red-500">*</span></label>
                    <input type="text" name="city_name" value="{{ old('city_name') }}" placeholder="e.g. Dhaka" class="w-full bg-transparent border-b-2 border-border px-0 py-3 font-bold text-base focus:border-blue-600 outline-none rounded-none transition-colors @error('city_name') border-red-500 @enderror" required>
                </div>
                <div>
                    <label class="block mb-3 text-xs font-black uppercase text-muted-foreground tracking-widest">Branch Name <span class="text-red-500">*</span></label>
                    <input type="text" name="branch_name" value="{{ old('branch_name') }}" placeholder="e.g. Gulshan Branch" class="w-full bg-transparent border-b-2 border-border px-0 py-3 font-bold text-base focus:border-blue-600 outline-none rounded-none transition-colors @error('branch_name') border-red-500 @enderror" required>
                </div>
            </div>

            {{-- Row 2: Email & Phone --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <label class="block mb-3 text-xs font-black uppercase text-muted-foreground tracking-widest">Email Address <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="e.g. info@zerago.com" class="w-full bg-transparent border-b-2 border-border px-0 py-3 font-bold text-base focus:border-blue-600 outline-none rounded-none transition-colors @error('email') border-red-500 @enderror" required>
                </div>
                <div>
                    <label class="block mb-3 text-xs font-black uppercase text-muted-foreground tracking-widest">Phone Number <span class="text-red-500">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="e.g. +8801700000000" class="w-full bg-transparent border-b-2 border-border px-0 py-3 font-bold text-base focus:border-blue-600 outline-none rounded-none transition-colors @error('phone') border-red-500 @enderror" required>
                </div>
            </div>

            {{-- Row 3: Map Link --}}
            <div class="mb-8">
                <label class="block mb-3 text-xs font-black uppercase text-muted-foreground tracking-widest">Google Map Link <span class="text-red-500">*</span></label>
                <input type="url" name="map_link" value="{{ old('map_link') }}" placeholder="Paste Google Map URL here..." class="w-full bg-transparent border-b-2 border-border px-0 py-3 font-bold text-base focus:border-blue-600 outline-none rounded-none transition-colors @error('map_link') border-red-500 @enderror" required>
            </div>

            {{-- Row 4: Address --}}
            <div class="mb-8">
                <label class="block mb-3 text-xs font-black uppercase text-muted-foreground tracking-widest">Physical Address <span class="text-red-500">*</span></label>
                <textarea name="address" rows="3" class="w-full bg-transparent border-b-2 border-border px-0 py-3 font-bold text-base focus:border-blue-600 outline-none rounded-none transition-colors resize-none" required>{{ old('address') }}</textarea>
            </div>

            {{-- Description --}}
            <div class="mb-10">
                <label class="block mb-3 text-xs font-black uppercase text-muted-foreground tracking-widest">Description <span class="text-red-500">*</span></label>
                
                <div class="bg-card border-2 border-border rounded-none focus-within:border-blue-600 transition-colors">
                    <div id="editor" class="min-h-[300px] text-base font-medium">
                        {!! old('description') !!}
                    </div>
                </div>
                
                <input type="hidden" name="description" id="descriptionInput">
                @error('description') <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col-reverse sm:flex-row gap-4 justify-end pt-6 border-t-2 border-border mt-10">
                <a href="{{ route('admin.location.index') }}" class="w-full sm:w-auto text-center py-4 px-10 font-black text-sm uppercase bg-transparent border-2 border-border text-foreground hover:bg-muted transition-all active:scale-95 rounded-none tracking-widest">Cancel</a>
                <button type="submit" class="w-full sm:w-auto bg-blue-600 text-white py-4 px-12 font-black text-sm uppercase hover:bg-blue-700 transition-all active:scale-95 shadow-[4px_4px_0px_rgba(0,0,0,0.1)] hover:shadow-[2px_2px_0px_rgba(0,0,0,0.1)] hover:translate-y-[2px] hover:translate-x-[2px] rounded-none tracking-widest">Save Location</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

<style>
    .ql-toolbar.ql-snow { border: none !important; border-bottom: 2px solid var(--border) !important; background: var(--muted); padding: 12px !important; }
    .ql-container.ql-snow { border: none !important; }
    .ql-editor { padding: 20px !important; line-height: 1.8; }
</style>

<script>
    lucide.createIcons();

    const quill = new Quill('#editor', {
        theme: 'snow',
        placeholder: 'Write location details or branch service info...',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                ['bold', 'italic', 'underline'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['link', 'clean']
            ]
        }
    });

    const form = document.getElementById('locationForm');
    form.onsubmit = function() {
        const descriptionInput = document.getElementById('descriptionInput');
        descriptionInput.value = quill.root.innerHTML;
        
        if(quill.getText().trim().length === 0) {
            alert('Please provide some description.');
            return false;
        }
    };
</script>
@endsection