@extends('backend.layouts.layout')

@section('page_title', 'Add New Blog')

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

        <form action="{{ route('admin.blog.store') }}" method="POST" enctype="multipart/form-data" id="blogForm">
            @csrf
            
            <div class="mb-8">
                <label class="block mb-3 text-xs font-black uppercase text-muted-foreground tracking-widest">Blog Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. 10 Tips for a Cleaner Home" class="w-full bg-transparent border-b-2 border-border px-0 py-3 font-black text-xl sm:text-2xl focus:border-blue-600 outline-none rounded-none transition-colors @error('title') border-red-500 @enderror" required>
                @error('title') <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p> @enderror
            </div>

            <div class="mb-10">
                <label class="block mb-3 text-xs font-black uppercase text-muted-foreground tracking-widest">Blog Images (Multiple Allowed) <span class="text-red-500">*</span></label>
                
                <div id="dropZone" class="relative w-full h-40 border-2 border-dashed border-border flex flex-col items-center justify-center cursor-pointer hover:border-blue-500 hover:bg-blue-50/50 transition-all rounded-none group">
                    <input type="file" name="images[]" id="imageInput" onchange="handleImageUpload(this)" accept="image/*" multiple class="absolute inset-0 opacity-0 cursor-pointer z-20">
                    
                    <div class="bg-blue-100 p-3 mb-3 group-hover:scale-110 transition-transform pointer-events-none">
                        <i data-lucide="images" class="w-8 h-8 text-blue-600"></i>
                    </div>
                    <span id="dropZoneText" class="text-sm font-bold text-foreground pointer-events-none">Click or drag images here</span>
                    <span class="text-[11px] font-bold text-muted-foreground mt-2 uppercase tracking-wider pointer-events-none">High-Res JPG, PNG (Max 2MB each)</span>
                </div>

                <div id="imagePreviewContainer" class="hidden mt-6 bg-muted border-2 border-border p-4 relative">
                    <div class="flex justify-between items-center mb-4 border-b border-border pb-2">
                        <span class="text-xs font-black uppercase text-muted-foreground">Selected Previews</span>
                        </div>
                    <div id="imagePreviewGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                        </div>
                </div>
                @error('images') <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                @error('images.*') <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p> @enderror
            </div>

            <div class="mb-10">
                <label class="block mb-3 text-xs font-black uppercase text-muted-foreground tracking-widest">Blog Content <span class="text-red-500">*</span></label>
                
                <div class="bg-card border-2 border-border rounded-none focus-within:border-blue-600 transition-colors">
                    <div id="editor" class="min-h-[400px] text-base font-medium">
                        {!! old('description') !!}
                    </div>
                </div>
                
                <input type="hidden" name="description" id="descriptionInput">
                @error('description') <p class="text-red-500 text-xs mt-2 font-bold">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col-reverse sm:flex-row gap-4 justify-end pt-6 border-t-2 border-border mt-10">
                <a href="{{ route('admin.blog.index') }}" class="w-full sm:w-auto text-center py-4 px-10 font-black text-sm uppercase bg-transparent border-2 border-border text-foreground hover:bg-muted transition-all active:scale-95 rounded-none tracking-widest">Cancel</a>
                <button type="submit" class="w-full sm:w-auto bg-blue-600 text-white py-4 px-12 font-black text-sm uppercase hover:bg-blue-700 transition-all active:scale-95 shadow-[4px_4px_0px_rgba(0,0,0,0.1)] hover:shadow-[2px_2px_0px_rgba(0,0,0,0.1)] hover:translate-y-[2px] hover:translate-x-[2px] rounded-none tracking-widest">Publish Blog</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

<style>
    /* Quill Editor এর টুলবার ডিজাইন প্রিমিয়াম করার জন্য কাস্টম CSS */
    .ql-toolbar.ql-snow { border: none !important; border-bottom: 2px solid var(--border) !important; background: var(--muted); padding: 12px !important; }
    .ql-container.ql-snow { border: none !important; }
    .ql-editor { padding: 20px !important; line-height: 1.8; }
    .ql-editor.ql-blank::before { color: #9ca3af; font-style: normal; font-weight: 600; }
</style>

<script>
    lucide.createIcons();

    // অ্যাডভান্সড Quill Editor টুলবার
    const quill = new Quill('#editor', {
        theme: 'snow',
        placeholder: 'Write your comprehensive blog article here...',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                [{ 'font': [] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'color': [] }, { 'background': [] }],
                [{ 'script': 'sub'}, { 'script': 'super' }],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                [{ 'indent': '-1'}, { 'indent': '+1' }],
                [{ 'align': [] }],
                ['blockquote', 'code-block'],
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
            alert('Please provide some content for the blog article.');
            return false;
        }

        // ফর্ম সাবমিট করার আগে নিশ্চিত করা যে অন্তত একটি ছবি সিলেক্ট করা হয়েছে (যেহেতু required দেওয়া আছে)
        const fileInput = document.getElementById('imageInput');
        if (fileInput.files.length === 0) {
            alert('Please select at least one image.');
            return false;
        }
    };

    // ==========================================
    // MULTIPLE IMAGE UPLOAD WITH INDIVIDUAL REMOVE
    // ==========================================
    
    // সিলেক্টেড ফাইলগুলো ট্র্যাক করার জন্য অ্যারে
    let selectedFiles = [];
    const imageInput = document.getElementById('imageInput');
    const container = document.getElementById('imagePreviewGrid');
    const mainContainer = document.getElementById('imagePreviewContainer');
    const dropZoneText = document.getElementById('dropZoneText');

    // ফাইল ইনপুট চেঞ্জ হলে কল হবে
    function handleImageUpload(input) {
        if (!input.files || input.files.length === 0) return;

        // নতুন সিলেক্ট করা ফাইলগুলো অ্যারেতে যোগ করা
        Array.from(input.files).forEach(file => {
            // ডুপ্লিকেট ফাইল চেক (ঐচ্ছিক, নাম এবং সাইজ দিয়ে)
            const isDuplicate = selectedFiles.some(f => f.name === file.name && f.size === file.size);
            if (!isDuplicate) {
                selectedFiles.push(file);
            }
        });

        updateInputAndPreview();
    }

    // ইন্ডিভিজুয়াল ফাইল রিমুভ করার ফাংশন
    function removeSingleImage(index) {
        // অ্যারে থেকে নির্দিষ্ট ইনডেক্সের ফাইল বাদ দেওয়া
        selectedFiles.splice(index, 1);
        updateInputAndPreview();
    }

    // ফাইল ইনপুট অবজেক্ট এবং প্রিভিউ UI আপডেট করার মেইন ফাংশন
    function updateInputAndPreview() {
        // 1. ফাইল ইনপুট আপডেট করা (DataTransfer ব্যবহার করে)
        // সরাসরি input.files আপডেট করা যায় না, তাই DataTransfer লাগে
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => {
            dataTransfer.items.add(file);
        });
        imageInput.files = dataTransfer.files;

        // 2. UI আপডেট করা
        container.innerHTML = ''; // আগের প্রিভিউ ক্লিয়ার করা
        
        if (selectedFiles.length > 0) {
            mainContainer.classList.remove('hidden');
            dropZoneText.innerText = selectedFiles.length + ' image(s) selected! Click to add more';

            // অ্যারে লুপ করে প্রিভিউ তৈরি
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
                    // নতুন এলিমেন্টের জন্য লুসিড আইকন ক্রিয়েট করা
                    lucide.createIcons();
                }
                reader.readAsDataURL(file);
            });
        } else {
            // কোনো ফাইল না থাকলে কন্টেইনার হাইড করা
            mainContainer.classList.add('hidden');
            dropZoneText.innerText = 'Click or drag images here';
            // যেহেতু input required, তাই HTML5 ভ্যালিডেশন ট্রিগার করার জন্য ইনপুট ক্লিয়ার নিশ্চিত করা
            imageInput.value = ''; 
        }
    }
</script>
@endsection