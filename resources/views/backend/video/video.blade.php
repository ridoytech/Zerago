@extends('backend.layouts.layout')

@section('page_title', 'Video Management')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />

@if(session('success'))
<div id="toastMessage" class="fixed top-5 right-5 sm:top-10 sm:right-10 z-[9999] flex items-center gap-4 bg-card border-l-4 border-blue-600 shadow-2xl p-4 min-w-[300px] max-w-[90vw] animate-slide-left-toast rounded-none">
    <div class="bg-blue-50 p-2 rounded-none">
        <i data-lucide="check-circle" class="w-6 h-6 text-blue-600"></i>
    </div>
    <div class="flex-1">
        <h4 class="font-black text-sm uppercase text-foreground">Success</h4>
        <p class="text-xs font-bold text-muted-foreground">{{ session('success') }}</p>
    </div>
    <button onclick="closeToast()" class="text-muted-foreground hover:text-red-500 transition-colors">
        <i data-lucide="x" class="w-5 h-5"></i>
    </button>
</div>
@endif

<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 sm:mb-10 pb-4 sm:pb-6 border-b border-border gap-4">
    <div>
        <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tighter text-blue-600">Video Library</h2>
        <p class="text-xs sm:text-sm text-muted-foreground mt-1">Manage all your video content.</p>
    </div>
    
    <button onclick="openModal('addVideoModal')" class="w-full sm:w-auto flex items-center justify-center gap-2 bg-blue-600 text-white px-6 py-3.5 sm:py-3 font-bold text-sm uppercase hover:bg-blue-700 transition-all active:scale-95 shadow-lg shadow-blue-600/20 rounded-none">
        <i data-lucide="plus-circle" class="w-5 h-5 sm:w-4 sm:h-4"></i> Add New Video
    </button>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
    @forelse($videos as $video)
    <div class="bg-card border border-border transition-all hover:shadow-xl hover:border-blue-600 rounded-none flex flex-col group relative overflow-hidden">
        
        <div class="relative aspect-video bg-muted border-b border-border overflow-hidden">
            @php
                parse_str(parse_url($video->link, PHP_URL_QUERY), $urlParams);
                $ytId = $urlParams['v'] ?? '';
            @endphp
            <img src="https://img.youtube.com/vi/{{ $ytId }}/mqdefault.jpg" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" alt="Thumbnail">
            <div class="absolute inset-0 flex items-center justify-center bg-black/40 opacity-0 group-hover:opacity-100 transition-all duration-300">
                <button type="button" 
                    data-link="{{ $video->link }}" 
                    data-title="{{ $video->title }}" 
                    data-desc="{{ $video->description }}" 
                    onclick="handleViewModal(this)" 
                    class="bg-blue-600/90 text-white p-3 rounded-none shadow-lg hover:bg-blue-700 transition-colors">
                    <i data-lucide="play" class="w-6 h-6 fill-current"></i>
                </button>
            </div>
        </div>

        <div class="p-5 flex-1">
            <h3 class="text-sm font-black uppercase text-foreground mb-2 leading-tight line-clamp-1" title="{{ $video->title }}">
                {{ $video->title }}
            </h3>
            <div class="text-xs font-bold text-muted-foreground line-clamp-2 italic">
                {!! strip_tags($video->description) !!}
            </div>
        </div>

        <div class="grid grid-cols-3 gap-1 pt-4 border-t border-border mt-auto">
            <button type="button" 
                data-link="{{ $video->link }}" 
                data-title="{{ $video->title }}" 
                data-desc="{{ $video->description }}" 
                onclick="handleViewModal(this)" 
                title="View Video" class="flex items-center justify-center py-2.5 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-800 transition-all active:scale-90 rounded-none group/btn">
                <i data-lucide="eye" class="w-[18px] h-[18px] group-hover/btn:scale-110 transition-transform"></i>
            </button>
            
            <button type="button" 
                data-id="{{ $video->id }}" 
                data-link="{{ $video->link }}" 
                data-title="{{ $video->title }}" 
                data-desc="{{ $video->description }}" 
                onclick="handleEditModal(this)" 
                title="Edit Video" class="flex items-center justify-center py-2.5 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-800 transition-all active:scale-90 rounded-none group/btn">
                <i data-lucide="edit" class="w-[18px] h-[18px] group-hover/btn:scale-110 transition-transform"></i>
            </button>
            
            <button type="button" onclick="openDeleteModal('{{ route('admin.video.delete', $video->id) }}')" title="Delete Video" class="flex items-center justify-center py-2.5 bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-800 transition-all active:scale-90 rounded-none group/btn">
                <i data-lucide="trash-2" class="w-[18px] h-[18px] group-hover/btn:scale-110 transition-transform"></i>
            </button>
        </div>

    </div>
    @empty
    <div class="col-span-full py-20 text-center border-2 border-dashed border-border bg-blue-50/50">
        <i data-lucide="video-off" class="w-16 h-16 mx-auto text-blue-300 mb-4"></i>
        <h3 class="font-black text-xl text-blue-900 mb-1 uppercase">No Videos Found</h3>
        <p class="font-bold text-muted-foreground">Click the "Add New Video" button to upload your first video.</p>
    </div>
    @endforelse
</div>


<div id="addVideoModal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm transition-opacity p-4">
    <div class="bg-card w-full max-w-2xl p-6 sm:p-8 border-t-4 border-blue-600 shadow-2xl rounded-none max-h-[90vh] overflow-y-auto animate-slide-up">
        
        <div class="flex justify-between items-center mb-6 pb-4 border-b border-border">
            <h3 class="text-xl sm:text-2xl font-black uppercase text-foreground">Add New Video</h3>
            <button onclick="closeModal('addVideoModal')" class="text-muted-foreground hover:text-red-500 transition-colors bg-muted p-2">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="{{ route('admin.video.store') }}" method="POST" id="addVideoForm">
            @csrf
            <div class="mb-5">
                <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">Video Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" required placeholder="e.g. Promo Video 2026" class="w-full bg-transparent border-2 border-border px-4 py-3 font-bold text-sm focus:border-blue-600 outline-none rounded-none">
            </div>
            
            <div class="mb-5">
                <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">YouTube Link <span class="text-red-500">*</span></label>
                <input type="url" name="link" required placeholder="https://www.youtube.com/watch?v=..." class="w-full bg-transparent border-2 border-border px-4 py-3 font-bold text-sm focus:border-blue-600 outline-none rounded-none">
            </div>

            <div class="mb-8">
                <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">Description <span class="text-red-500">*</span></label>
                <div class="w-full border-2 border-border focus-within:border-blue-600 rounded-none bg-transparent">
                    <div id="addEditor" class="h-40 text-sm font-bold text-foreground"></div>
                </div>
                <input type="hidden" name="description" id="addDescInput">
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-border">
                <button type="button" onclick="closeModal('addVideoModal')" class="px-8 py-3 font-bold text-sm uppercase bg-muted text-foreground hover:bg-border transition-colors">Cancel</button>
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 font-bold text-sm uppercase hover:bg-blue-700 shadow-lg shadow-blue-600/20 transition-all">Save Video</button>
            </div>
        </form>
    </div>
</div>

<div id="editVideoModal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm transition-opacity p-4">
    <div class="bg-card w-full max-w-2xl p-6 sm:p-8 border-t-4 border-blue-600 shadow-2xl rounded-none max-h-[90vh] overflow-y-auto animate-slide-up">
        
        <div class="flex justify-between items-center mb-6 pb-4 border-b border-border">
            <h3 class="text-xl sm:text-2xl font-black uppercase text-foreground">Edit Video</h3>
            <button onclick="closeModal('editVideoModal')" class="text-muted-foreground hover:text-red-500 transition-colors bg-muted p-2">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="#" method="POST" id="editVideoForm">
            @csrf
            <div class="mb-5">
                <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">Video Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" id="editTitle" required class="w-full bg-transparent border-2 border-border px-4 py-3 font-bold text-sm focus:border-blue-600 outline-none rounded-none">
            </div>

            <div class="mb-5">
                <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">YouTube Link <span class="text-red-500">*</span></label>
                <input type="url" name="link" id="editLink" required class="w-full bg-transparent border-2 border-border px-4 py-3 font-bold text-sm focus:border-blue-600 outline-none rounded-none">
            </div>

            <div class="mb-8">
                <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">Description <span class="text-red-500">*</span></label>
                <div class="w-full border-2 border-border focus-within:border-blue-600 rounded-none bg-transparent">
                    <div id="editEditor" class="h-40 text-sm font-bold text-foreground"></div>
                </div>
                <input type="hidden" name="description" id="editDescInput">
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-border">
                <button type="button" onclick="closeModal('editVideoModal')" class="px-8 py-3 font-bold text-sm uppercase bg-muted text-foreground hover:bg-border transition-colors">Cancel</button>
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 font-bold text-sm uppercase hover:bg-blue-700 shadow-lg shadow-blue-600/20 transition-all">Update Video</button>
            </div>
        </form>
    </div>
</div>

<div id="viewVideoModal" class="hidden fixed inset-0 z-[120] flex items-center justify-center bg-black/80 backdrop-blur-md transition-opacity p-4">
    <div class="bg-card w-full max-w-3xl border-t-4 border-blue-600 shadow-2xl rounded-none relative animate-slide-up p-8 flex flex-col max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('viewVideoModal')" class="absolute top-4 right-4 text-muted-foreground hover:text-red-500 bg-muted p-2 z-10">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>

        <div class="mb-6">
            <span class="inline-block bg-blue-100 text-blue-600 text-[10px] font-black uppercase px-3 py-1 mb-3">Video Preview</span>
            <h3 id="viewTitle" class="text-xl font-black uppercase text-foreground leading-tight"></h3>
        </div>

        <div class="w-full aspect-video bg-black border border-border mb-6">
            <iframe id="viewIframe" class="w-full h-full" src="" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
        </div>

        <div class="bg-muted/30 p-5 border-l-4 border-blue-600">
            <h4 class="text-xs font-black uppercase text-muted-foreground mb-2">Description</h4>
            <div id="viewDesc" class="text-sm text-foreground italic leading-relaxed quill-content"></div>
        </div>
    </div>
</div>

<div id="deleteModal" class="hidden fixed inset-0 z-[110] flex items-center justify-center bg-black/60 backdrop-blur-sm transition-opacity p-4">
    <div class="bg-card w-full max-w-sm p-6 border-t border-border shadow-2xl text-center rounded-none animate-slide-up">
        <div class="mx-auto flex items-center justify-center h-16 w-16 bg-red-50 mb-6 border-2 border-red-500">
            <i data-lucide="alert-triangle" class="h-8 w-8 text-red-600"></i>
        </div>
        <h3 class="text-xl font-black mb-2 uppercase text-foreground">Are you sure?</h3>
        <p class="text-sm text-muted-foreground mb-8">This Video will be permanently deleted.</p>
        
        <div class="flex gap-4">
            <button type="button" onclick="closeModal('deleteModal')" class="w-full py-3 font-bold text-sm uppercase bg-muted text-foreground hover:bg-border transition-colors">Cancel</button>
            <a href="#" id="confirmDeleteBtn" class="w-full block py-3 font-bold text-sm uppercase bg-red-600 text-white hover:bg-red-700 transition-colors flex items-center justify-center">Delete</a>
        </div>
    </div>
</div>

<style>
    @keyframes slideLeftToast { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    .animate-slide-left-toast { animation: slideLeftToast 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    
    @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    .animate-slide-up { animation: slideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

    .ql-toolbar.ql-snow { border: none !important; border-bottom: 2px solid var(--border) !important; background: var(--muted); }
    .ql-container.ql-snow { border: none !important; }
    .quill-content p { margin-bottom: 0.75em; }
    .quill-content a { color: #2563eb; text-decoration: underline; }
    .quill-content ul { list-style-type: disc; margin-left: 1.5em; margin-bottom: 0.75em; }
    .quill-content ol { list-style-type: decimal; margin-left: 1.5em; margin-bottom: 0.75em; }
</style>

<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<script>
    lucide.createIcons();

    // TOAST LOGIC
    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(() => closeToast(), 4000);
    });
    
    function closeToast() {
        const toast = document.getElementById('toastMessage');
        if(toast) {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)';
            setTimeout(() => toast.remove(), 400);
        }
    }

    // Quill Initializer
    const quillOptions = {
        theme: 'snow',
        modules: {
            toolbar: [
                ['bold', 'italic', 'underline'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['clean']
            ]
        }
    };
    const addQuill = new Quill('#addEditor', quillOptions);
    const editQuill = new Quill('#editEditor', quillOptions);

    // MODAL CONTROL LOGIC
    function closeModal(id) { 
        document.getElementById(id).classList.add('hidden'); 
        document.body.style.overflow = 'auto';
        if(id === 'viewVideoModal') {
            document.getElementById('viewIframe').src = ''; 
        }
    }

    function openModal(id) { 
        document.getElementById(id).classList.remove('hidden'); 
        document.body.style.overflow = 'hidden';
    }

    // --- NEW SAFE DATA HANDLERS ---
    function handleViewModal(element) {
        const link = element.getAttribute('data-link');
        const title = element.getAttribute('data-title');
        const desc = element.getAttribute('data-desc');
        openViewModal(link, title, desc);
    }

    function handleEditModal(element) {
        const id = element.getAttribute('data-id');
        const link = element.getAttribute('data-link');
        const title = element.getAttribute('data-title');
        const desc = element.getAttribute('data-desc');
        openEditModal(id, title, link, desc);
    }
    
    // ACTION FUNCTIONS
    function openEditModal(id, title, link, desc) {
        document.getElementById('editVideoForm').action = `/admin/video/update/${id}`;
        document.getElementById('editTitle').value = title;
        document.getElementById('editLink').value = link;
        editQuill.root.innerHTML = desc;
        openModal('editVideoModal');
    }

    function openViewModal(link, title, desc) {
        let videoId = '';
        if (link.includes('v=')) { videoId = link.split('v=')[1].split('&')[0]; } 
        else if (link.includes('youtu.be/')) { videoId = link.split('youtu.be/')[1].split('?')[0]; }
        
        document.getElementById('viewIframe').src = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
        document.getElementById('viewTitle').innerText = title;
        document.getElementById('viewDesc').innerHTML = desc;
        openModal('viewVideoModal');
    }

    function openDeleteModal(url) { 
        document.getElementById('confirmDeleteBtn').href = url; 
        openModal('deleteModal'); 
    }

    // Handle Editor data on submit
    document.getElementById('addVideoForm').onsubmit = function() { 
        document.getElementById('addDescInput').value = addQuill.root.innerHTML; 
    };
    document.getElementById('editVideoForm').onsubmit = function() { 
        document.getElementById('editDescInput').value = editQuill.root.innerHTML; 
    };
</script>
@endsection