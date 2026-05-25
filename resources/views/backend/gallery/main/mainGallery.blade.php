@extends('backend.layouts.layout')

@section('page_title', 'Main Gallery')

@section('content')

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

<div class="flex flex-col xl:flex-row xl:items-center justify-between mb-6 sm:mb-10 pb-4 sm:pb-6 border-b border-border gap-6">
    <div>
        <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tighter text-blue-600">Main Gallery</h2>
        <p class="text-xs sm:text-sm text-muted-foreground mt-1">Manage and organize your portfolio photos.</p>
    </div>
    
    <div class="flex flex-col sm:flex-row gap-3 sm:items-center">
        <button onclick="openAddModal()" class="w-full sm:w-auto flex items-center justify-center gap-2 bg-blue-600 text-white px-6 py-3.5 sm:py-3 font-bold text-sm uppercase hover:bg-blue-700 transition-all active:scale-95 shadow-lg shadow-blue-600/20 rounded-none">
            <i data-lucide="plus-circle" class="w-5 h-5 sm:w-4 sm:h-4"></i> Add Images
        </button>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
    @forelse($galleries as $gallery)
        <div class="bg-card border border-border p-3 transition-all hover:shadow-xl hover:border-blue-600 rounded-none flex flex-col group">
            
            <div class="relative w-full h-48 mb-3 overflow-hidden bg-muted group-hover:opacity-90 transition-opacity">
                <img src="{{ asset('uploads/gallery/main/'.$gallery->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
            </div>
            
            <h3 class="text-sm font-black mb-3 line-clamp-1 text-foreground text-center">{{ $gallery->title ?? 'Untitled Image' }}</h3>
            
            <div class="grid grid-cols-3 gap-1 pt-3 border-t border-border mt-auto">
                <button type="button" onclick="openViewModal('{{ asset('uploads/gallery/main/'.$gallery->image) }}', '{{ addslashes($gallery->title ?? 'Untitled') }}')" title="View Image" class="flex items-center justify-center py-2 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-800 transition-all active:scale-90 rounded-none group/btn">
                    <i data-lucide="eye" class="w-[18px] h-[18px] group-hover/btn:scale-110 transition-transform"></i>
                </button>
                
                <button type="button" onclick="openEditModal({{ $gallery->id }}, '{{ addslashes($gallery->title) }}', '{{ asset('uploads/gallery/main/'.$gallery->image) }}')" title="Edit Data" class="flex items-center justify-center py-2 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-800 transition-all active:scale-90 rounded-none group/btn">
                    <i data-lucide="edit" class="w-[18px] h-[18px] group-hover/btn:scale-110 transition-transform"></i>
                </button>
                
                <button type="button" onclick="openDeleteModal('{{ route('admin.gallery.main.delete', $gallery->id) }}')" title="Delete Image" class="flex items-center justify-center py-2 bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-800 transition-all active:scale-90 rounded-none group/btn">
                    <i data-lucide="trash-2" class="w-[18px] h-[18px] group-hover/btn:scale-110 transition-transform"></i>
                </button>
            </div>
        </div>
    @empty
        <div class="col-span-full py-20 text-center border-2 border-dashed border-border bg-blue-50/50">
            <i data-lucide="image-off" class="w-16 h-16 mx-auto text-blue-300 mb-4"></i>
            <h3 class="font-black text-xl text-blue-900 mb-1 uppercase">Gallery is Empty</h3>
            <p class="font-bold text-muted-foreground">Upload some high-quality photos to showcase your work.</p>
        </div>
    @endforelse
</div>

<div id="addModal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black/70 backdrop-blur-sm transition-opacity p-4">
    <div class="bg-card w-full max-w-4xl p-6 sm:p-8 border-t-4 border-blue-600 shadow-2xl rounded-none max-h-[90vh] overflow-y-auto animate-slide-up">
        
        <div class="flex justify-between items-center mb-6 pb-4 border-b border-border">
            <div>
                <h3 class="text-xl sm:text-2xl font-black uppercase text-foreground">Upload Images</h3>
                <p class="text-xs font-bold text-muted-foreground">Add one or multiple images to the gallery</p>
            </div>
            <button onclick="closeModals()" class="text-muted-foreground hover:text-red-500 transition-colors bg-muted p-2 rounded-none">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="{{ route('admin.gallery.main.store') }}" method="POST" enctype="multipart/form-data" id="addForm">
            @csrf
            
            <div class="mb-6">
                <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">Common Title (Optional)</label>
                <input type="text" name="title" placeholder="E.g. House Cleaning, Office Cleaning..." class="w-full bg-transparent border-2 border-border px-4 py-3 font-bold text-sm focus:border-blue-600 outline-none rounded-none">
            </div>

            <div class="mb-6">
                <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">Select Images (Multiple allowed) <span class="text-red-500">*</span></label>
                <div class="relative w-full h-32 border-2 border-dashed border-border flex flex-col items-center justify-center cursor-pointer hover:border-blue-500 transition-all rounded-none bg-blue-50/30">
                    <input type="file" name="images[]" id="multiImageInput" onchange="previewMultipleImages(this)" multiple accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer" required>
                    <i data-lucide="upload-cloud" class="w-8 h-8 text-blue-500 mb-2"></i>
                    <span class="text-sm font-bold text-foreground">Click or Drag images here</span>
                </div>

                <div id="multiPreviewContainer" class="hidden mt-4 grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3 p-4 bg-muted border border-border">
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-border">
                <button type="button" onclick="closeModals()" class="px-8 py-3 font-bold text-sm uppercase bg-muted text-foreground hover:bg-border transition-all">Cancel</button>
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 font-bold text-sm uppercase hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/20">Upload Now</button>
            </div>
        </form>
    </div>
</div>

<div id="editModal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black/70 backdrop-blur-sm transition-opacity p-4">
    <div class="bg-card w-full max-w-lg p-6 sm:p-8 border-t-4 border-blue-600 shadow-2xl rounded-none max-h-[90vh] overflow-y-auto animate-slide-up">
        
        <h3 class="text-xl font-black uppercase text-foreground mb-6 pb-4 border-b border-border">Edit Gallery Info</h3>
        
        <form action="" method="POST" enctype="multipart/form-data" id="editForm">
            @csrf
            
            <div class="mb-5">
                <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">Title</label>
                <input type="text" name="title" id="editTitle" class="w-full bg-transparent border-2 border-border px-4 py-3 font-bold text-sm focus:border-blue-600 outline-none rounded-none">
            </div>

            <div class="mb-6">
                <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">Update Image</label>
                <div class="relative w-full h-40 border-2 border-dashed border-border flex flex-col items-center justify-center cursor-pointer hover:border-blue-500 transition-all rounded-none bg-blue-50/30 group">
                    <input type="file" name="image" id="editImageInput" onchange="previewEditImage(this)" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer z-20">
                    
                    <div class="flex flex-col items-center justify-center pointer-events-none">
                        <i data-lucide="image-plus" class="w-8 h-8 text-blue-500 mb-2 group-hover:scale-110 transition-transform"></i>
                        <span class="text-sm font-bold text-foreground">Click or Drag new image here</span>
                    </div>

                    <img id="editImagePreview" class="absolute inset-0 w-full h-full object-cover z-10 hidden bg-card">
                    
                    <button type="button" id="removeEditImgBtn" onclick="removeEditPreview(event)" class="absolute -top-3 -right-3 bg-red-600 text-white p-2 shadow-lg hover:bg-red-700 hover:scale-110 transition-all rounded-none border-2 border-white z-30 hidden">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-border">
                <button type="button" onclick="closeModals()" class="px-6 py-3 font-bold text-sm uppercase bg-muted text-foreground hover:bg-border transition-all">Cancel</button>
                <button type="submit" class="bg-blue-600 text-white px-6 py-3 font-bold text-sm uppercase hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/20">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<div id="viewModal" class="hidden fixed inset-0 z-[120] flex items-center justify-center bg-black/60 backdrop-blur-md transition-opacity p-4">
    <div class="relative w-full max-w-4xl bg-transparent animate-slide-up flex flex-col">
        <button onclick="closeModals()" class="absolute -top-10 right-0 sm:-right-10 text-white hover:text-red-500 transition-colors">
            <i data-lucide="x-circle" class="w-8 h-8"></i>
        </button>

        <div class="relative w-full h-[60vh] sm:h-[75vh] border-4 border-white bg-black rounded-none shadow-2xl">
            <img id="viewLargeImage" class="w-full h-full object-contain">
        </div>
        
        <div class="bg-card border-x-4 border-b-4 border-white p-4 flex justify-between items-center gap-2">
            <h3 id="viewTitle" class="text-xl font-black uppercase tracking-tight text-foreground"></h3>
        </div>
    </div>
</div>

<div id="deleteModal" class="hidden fixed inset-0 z-[110] flex items-center justify-center bg-black/60 backdrop-blur-sm transition-opacity">
    <div class="bg-card w-full max-w-sm p-6 border-t border-border shadow-2xl text-center rounded-none animate-slide-up">
        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-none bg-red-50 mb-6 border-2 border-red-500">
            <i data-lucide="alert-triangle" class="h-8 w-8 text-red-600"></i>
        </div>
        <h3 class="text-xl font-black mb-2 uppercase text-foreground">Are you sure?</h3>
        <p class="text-sm text-muted-foreground mb-8">This image will be permanently deleted from the gallery.</p>
        
        <div class="flex gap-4">
            <button type="button" onclick="closeModals()" class="w-full py-3 font-bold text-sm uppercase bg-muted text-foreground hover:bg-border transition-all">Cancel</button>
            <a href="#" id="confirmDeleteBtn" class="w-full block py-3 font-bold text-sm uppercase bg-red-600 text-white hover:bg-red-700 transition-all">Delete</a>
        </div>
    </div>
</div>

<style>
    @keyframes slideLeftToast { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    .animate-slide-left-toast { animation: slideLeftToast 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    .animate-slide-up { animation: slideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
</style>

<script>
    lucide.createIcons();

    document.addEventListener('DOMContentLoaded', () => { setTimeout(() => closeToast(), 4000); });
    function closeToast() {
        const toast = document.getElementById('toastMessage');
        if(toast) { toast.style.opacity = '0'; toast.style.transform = 'translateX(100%)'; setTimeout(() => toast.remove(), 400); }
    }

    function closeModals() {
        document.getElementById('addModal').classList.add('hidden');
        document.getElementById('editModal').classList.add('hidden');
        document.getElementById('viewModal').classList.add('hidden');
        document.getElementById('deleteModal').classList.add('hidden');
    }

    let selectedFiles = [];

    function openAddModal() {
        closeModals();
        document.getElementById('addForm').reset();
        selectedFiles = [];
        updateFileInputAndPreview();
        document.getElementById('addModal').classList.remove('hidden');
    }

    function previewMultipleImages(input) {
        if (input.files) { Array.from(input.files).forEach(file => selectedFiles.push(file)); }
        updateFileInputAndPreview();
    }

    function removeFile(index) {
        selectedFiles.splice(index, 1);
        updateFileInputAndPreview();
    }

    function updateFileInputAndPreview() {
        const container = document.getElementById('multiPreviewContainer');
        const input = document.getElementById('multiImageInput');
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => dataTransfer.items.add(file));
        input.files = dataTransfer.files;

        container.innerHTML = ''; 
        if (selectedFiles.length > 0) {
            container.classList.remove('hidden');
            selectedFiles.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = e => {
                    const imgBox = `
                        <div class="relative w-full h-24 border-2 border-border bg-white p-1 group">
                            <img src="${e.target.result}" class="w-full h-full object-cover">
                            <button type="button" onclick="removeFile(${index})" class="absolute -top-2 -right-2 bg-red-600 text-white p-1 shadow-lg hover:bg-red-700 hover:scale-110 transition-all rounded-none border border-white z-10 opacity-0 group-hover:opacity-100"><i data-lucide="x" class="w-3 h-3"></i></button>
                        </div>`;
                    container.insertAdjacentHTML('beforeend', imgBox);
                    lucide.createIcons();
                }
                reader.readAsDataURL(file);
            });
        } else { container.classList.add('hidden'); }
    }

    function openEditModal(id, title, imageUrl) {
        closeModals();
        const modal = document.getElementById('editModal');
        modal.classList.remove('hidden');
        document.getElementById('editTitle').value = title;
        document.getElementById('editImagePreview').src = imageUrl;
        document.getElementById('editImagePreview').classList.remove('hidden');
        document.getElementById('removeEditImgBtn').classList.remove('hidden');
        document.getElementById('editImageInput').value = ''; 
        document.getElementById('editForm').action = '/admin/gallery/main/update/' + id;
    }

    function previewEditImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('editImagePreview').src = e.target.result;
                document.getElementById('editImagePreview').classList.remove('hidden');
                document.getElementById('removeEditImgBtn').classList.remove('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeEditPreview(event) {
        if(event) { event.preventDefault(); event.stopPropagation(); }
        document.getElementById('editImageInput').value = ''; 
        document.getElementById('editImagePreview').src = '';
        document.getElementById('editImagePreview').classList.add('hidden');
        document.getElementById('removeEditImgBtn').classList.add('hidden');
    }

    function openViewModal(imageUrl, title) {
        closeModals();
        document.getElementById('viewModal').classList.remove('hidden');
        document.getElementById('viewLargeImage').src = imageUrl;
        document.getElementById('viewTitle').innerText = title;
    }

    function openDeleteModal(url) {
        closeModals();
        document.getElementById('deleteModal').classList.remove('hidden');
        document.getElementById('confirmDeleteBtn').href = url;
    }
</script>
@endsection