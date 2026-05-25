@extends('backend.layouts.layout')

@section('page_title', 'Edit Blog: ' . $blog->title)

@section('content')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />

<div class="max-w-5xl mx-auto mt-4 sm:mt-8">
    
    <div class="mb-6">
        <a href="{{ route('admin.blog.index') }}" class="inline-flex items-center gap-2 text-xs font-black uppercase text-muted-foreground hover:text-blue-600 transition-colors group">
            <div class="bg-card border-2 border-border p-1.5 group-hover:border-blue-600 transition-colors rounded-none">
                <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i>
            </div>
            Back to Blogs
        </a>
    </div>

    <div class="bg-card border border-border shadow-2xl p-6 sm:p-10 rounded-none relative">
        <div class="absolute top-0 left-0 w-full h-1 bg-blue-600"></div>

        <form action="{{ route('admin.blog.update', $blog->id) }}" method="POST" enctype="multipart/form-data" id="blogForm">
            @csrf
            
            <div id="removedImagesContainer"></div>

            <div class="mb-8">
                <label class="block mb-3 text-xs font-black uppercase text-muted-foreground tracking-widest">Blog Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $blog->title) }}" placeholder="e.g. 10 Tips for a Cleaner Home" class="w-full bg-transparent border-b-2 border-border px-0 py-3 font-black text-xl sm:text-2xl focus:border-blue-600 outline-none rounded-none transition-colors @error('title') border-red-500 @enderror" required>
                @error('title') <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p> @enderror
            </div>

            <div class="mb-10">
                <label class="block mb-3 text-xs font-black uppercase text-muted-foreground tracking-widest">Blog Images <span class="text-red-500">*</span></label>
                
                <div id="dropZone" class="relative w-full h-32 border-2 border-dashed border-border flex flex-col items-center justify-center cursor-pointer hover:border-blue-500 hover:bg-blue-50/50 transition-all rounded-none group">
                    <input type="file" name="images[]" id="imageInput" onchange="handleImageUpload(this)" accept="image/*" multiple class="absolute inset-0 opacity-0 cursor-pointer z-20">
                    
                    <div class="bg-blue-100 p-2.5 mb-2 group-hover:scale-110 transition-transform pointer-events-none">
                        <i data-lucide="image-plus" class="w-7 h-7 text-blue-600"></i>
                    </div>
                    <span id="dropZoneText" class="text-sm font-bold text-foreground pointer-events-none">Click or drag new images here</span>
                </div>
                
                @error('images') <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                @error('images.*') <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p> @enderror

                @php
                    // ডাটাবেস থেকে ইমেজগুলো অ্যারে হিসেবে নেওয়া
                    $existingImages = is_string($blog->images) ? json_decode($blog->images, true) : ($blog->images ?? []);
                    $hasExistingImages = !empty($existingImages) && count($existingImages) > 0;
                @endphp

                <div id="unifiedPreviewWrapper" class="mt-6 bg-muted/30 border-2 border-border p-5 relative {{ $hasExistingImages ? '' : 'hidden' }}">
                    
                    @if($hasExistingImages)
                    <div id="existingImagesSection" class="mb-6">
                        <div class="flex items-center gap-2 mb-4 border-b border-border pb-2">
                            <i data-lucide="library-big" class="w-4 h-4 text-blue-600"></i>
                            <h4 class="text-xs font-black uppercase text-foreground tracking-wider">Current Images</h4>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                            @foreach($existingImages as $index => $image)
                                <div class="relative w-full h-24 sm:h-32 border-2 border-border bg-white p-1 group" id="existing-img-{{ $index }}">
                                    <img src="{{ asset('uploads/blog/'.$image) }}" class="w-full h-full object-cover">
                                    
                                    <button type="button" onclick="removeExistingImage({{ $index }}, '{{ $image }}')" class="absolute -top-2 -right-2 bg-red-600 text-white p-1 shadow-lg hover:bg-red-700 hover:scale-110 transition-all rounded-none border border-white z-10 opacity-0 group-hover:opacity-100">
                                        <i data-lucide="x" class="w-3 h-3"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div id="newImagesSection" class="hidden">
                        <div class="flex items-center gap-2 mb-4 border-b border-border pb-2">
                            <i data-lucide="image-plus" class="w-4 h-4 text-blue-600"></i>
                            <h4 class="text-xs font-black uppercase text-foreground tracking-wider">New Images to Upload</h4>
                        </div>
                        <div id="imagePreviewGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-10">
                <label class="block mb-3 text-xs font-black uppercase text-muted-foreground tracking-widest">Blog Content <span class="text-red-500">*</span></label>
                
                <div class="bg-card border-2 border-border rounded-none focus-within:border-blue-600 transition-colors">
                    <div id="editor" class="min-h-[450px] text-base font-medium">
                        {!! old('description', $blog->description) !!}
                    </div>
                </div>
                
                <input type="hidden" name="description" id="descriptionInput">
                @error('description') <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col-reverse sm:flex-row gap-4 justify-end pt-6 border-t-2 border-border mt-10">
                <a href="{{ route('admin.blog.index') }}" class="w-full sm:w-auto text-center py-4 px-10 font-black text-sm uppercase bg-transparent border-2 border-border text-foreground hover:bg-muted transition-all active:scale-95 rounded-none tracking-widest">Cancel</a>
                <button type="submit" class="w-full sm:w-auto bg-blue-600 text-white py-4 px-12 font-black text-sm uppercase hover:bg-blue-700 transition-all active:scale-95 shadow-[4px_4px_0px_rgba(0,0,0,0.1)] hover:shadow-[2px_2px_0px_rgba(0,0,0,0.1)] hover:translate-y-[2px] hover:translate-x-[2px] rounded-none tracking-widest">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

<style>
    .ql-toolbar.ql-snow { border: none !important; border-bottom: 2px solid var(--border) !important; background: var(--muted); padding: 12px !important; }
    .ql-container.ql-snow { border: none !important; }
    .ql-editor { padding: 25px !important; line-height: 1.8; font-size: 16px; }
    .ql-editor.ql-blank::before { color: #9ca3af; font-style: normal; font-weight: 600; }
</style>

<script>
    lucide.createIcons();

    const quill = new Quill('#editor', {
        theme: 'snow',
        placeholder: 'Update your blog article content here...',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                [{ 'font': [] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'color': [] }, { 'background': [] }],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                [{ 'align': [] }],
                ['link', 'image', 'video'],
                ['clean']
            ]
        }
    });

    const form = document.getElementById('blogForm');
    form.onsubmit = function() {
        const descriptionInput = document.getElementById('descriptionInput');
        descriptionInput.value = quill.root.innerHTML;
        
        if(quill.getText().trim().length === 0) {
            alert('Please provide content for the blog article.');
            return false;
        }
    };

    // ==========================================
    // EXISTING IMAGES REMOVE LOGIC
    // ==========================================
    
    function removeExistingImage(index, imageName) {
        // ১. ছবিটা হাইড করা
        const imgElement = document.getElementById(`existing-img-${index}`);
        if(imgElement) imgElement.classList.add('hidden');

        // ২. হিডেন ইনপুট তৈরি করে ফর্মে ঢোকানো
        const container = document.getElementById('removedImagesContainer');
        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'removed_images[]'; 
        hiddenInput.value = imageName;
        container.appendChild(hiddenInput);
    }

    // ==========================================
    // NEW IMAGES UPLOAD LOGIC
    // ==========================================
    
    let selectedFiles = [];
    const imageInput = document.getElementById('imageInput');
    const container = document.getElementById('imagePreviewGrid');
    const unifiedWrapper = document.getElementById('unifiedPreviewWrapper');
    const newImagesSection = document.getElementById('newImagesSection');
    const dropZoneText = document.getElementById('dropZoneText');
    const hasExistingImages = {{ $hasExistingImages ? 'true' : 'false' }};

    function handleImageUpload(input) {
        if (!input.files || input.files.length === 0) return;

        Array.from(input.files).forEach(file => {
            const isDuplicate = selectedFiles.some(f => f.name === file.name && f.size === file.size);
            if (!isDuplicate) {
                selectedFiles.push(file);
            }
        });

        updateInputAndPreview();
    }

    function removeSingleImage(index) {
        selectedFiles.splice(index, 1);
        updateInputAndPreview();
    }

    function updateInputAndPreview() {
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => {
            dataTransfer.items.add(file);
        });
        imageInput.files = dataTransfer.files;

        container.innerHTML = ''; 
        
        if (selectedFiles.length > 0) {
            unifiedWrapper.classList.remove('hidden');
            newImagesSection.classList.remove('hidden');
            dropZoneText.innerText = selectedFiles.length + ' new image(s) selected';

            selectedFiles.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = e => {
                    const imgBox = `
                        <div class="relative w-full h-24 sm:h-32 border-2 border-border bg-white p-1 group">
                            <img src="${e.target.result}" class="w-full h-full object-cover">
                            <button type="button" onclick="removeSingleImage(${index})" class="absolute -top-2 -right-2 bg-red-600 text-white p-1 shadow-lg hover:bg-red-700 hover:scale-110 transition-all rounded-none border border-white z-10 opacity-0 group-hover:opacity-100">
                                <i data-lucide="x" class="w-3 h-3"></i>
                            </button>
                        </div>
                    `;
                    container.insertAdjacentHTML('beforeend', imgBox);
                    lucide.createIcons();
                }
                reader.readAsDataURL(file);
            });
        } else {
            newImagesSection.classList.add('hidden');
            dropZoneText.innerText = 'Click or drag new images here';
            imageInput.value = ''; 
            
            if(!hasExistingImages) {
                unifiedWrapper.classList.add('hidden');
            }
        }
    }
</script>
@endsection