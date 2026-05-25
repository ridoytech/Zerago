@extends('backend.layouts.layout')

@section('page_title', 'All Blogs')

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

<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 sm:mb-10 pb-4 sm:pb-6 border-b border-border gap-4">
    <div>
        <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tighter text-blue-600">Our Blogs</h2>
        <p class="text-xs sm:text-sm text-muted-foreground mt-1">Manage all your articles and news here.</p>
    </div>
    
    <a href="{{ route('admin.blog.add') }}" class="w-full sm:w-auto flex items-center justify-center gap-2 bg-blue-600 text-white px-6 py-3.5 sm:py-3 font-bold text-sm uppercase hover:bg-blue-700 transition-all active:scale-95 shadow-lg shadow-blue-600/20 rounded-none">
        <i data-lucide="plus-circle" class="w-5 h-5 sm:w-4 sm:h-4"></i> Add New Blog
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
    @forelse($blogs as $blog)
        @php
            // মাল্টিপল ইমেজ থেকে প্রথম ইমেজটা বের করা হচ্ছে
            $images = is_array($blog->images) ? $blog->images : json_decode($blog->images, true);
            $coverImage = !empty($images) ? $images[0] : null;
        @endphp

        <div class="bg-card border border-border p-3 transition-all hover:shadow-xl hover:border-blue-600 rounded-none flex flex-col group">
            
            <div class="relative w-full h-48 mb-4 overflow-hidden bg-muted group-hover:opacity-95 transition-opacity">
                @if($coverImage)
                    <img src="{{ asset('uploads/blog/'.$coverImage) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
                @else
                    <div class="flex items-center justify-center w-full h-full text-muted-foreground">
                        <i data-lucide="image-off" class="w-10 h-10 opacity-50"></i>
                    </div>
                @endif
                
                <div class="absolute top-2 right-2 bg-blue-600 text-white text-[10px] font-black px-3 py-1.5 uppercase tracking-wider rounded-none shadow-md">
                    <i data-lucide="calendar" class="w-3 h-3 inline-block mr-1 -mt-0.5"></i>
                    {{ $blog->created_at->format('d M, Y') }}
                </div>
            </div>
            
            <h3 class="text-base font-black mb-2 line-clamp-1 text-foreground" title="{{ $blog->title }}">
                {{ $blog->title }}
            </h3>
            
            <p class="text-xs text-muted-foreground line-clamp-2 mb-4 flex-1">
                {{ strip_tags($blog->description) }}
            </p>
            
            <div class="grid grid-cols-3 gap-1 pt-3 border-t border-border mt-auto">
                <a href="{{ route('admin.blog.view', $blog->id) }}" title="View Blog" class="flex items-center justify-center py-2.5 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-800 transition-all active:scale-90 rounded-none group/btn">
                    <i data-lucide="eye" class="w-[18px] h-[18px] group-hover/btn:scale-110 transition-transform"></i>
                </a>
                
                <a href="{{ route('admin.blog.edit', $blog->id) }}" title="Edit Blog" class="flex items-center justify-center py-2.5 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-800 transition-all active:scale-90 rounded-none group/btn">
                    <i data-lucide="edit" class="w-[18px] h-[18px] group-hover/btn:scale-110 transition-transform"></i>
                </a>
                
                <button type="button" onclick="openDeleteModal('{{ route('admin.blog.delete', $blog->id) }}')" title="Delete Blog" class="flex items-center justify-center py-2.5 bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-800 transition-all active:scale-90 rounded-none group/btn">
                    <i data-lucide="trash-2" class="w-[18px] h-[18px] group-hover/btn:scale-110 transition-transform"></i>
                </button>
            </div>
        </div>
    @empty
        <div class="col-span-full py-20 text-center border-2 border-dashed border-border bg-blue-50/50">
            <i data-lucide="newspaper" class="w-16 h-16 mx-auto text-blue-300 mb-4"></i>
            <h3 class="font-black text-xl text-blue-900 mb-1 uppercase">No Blogs Found</h3>
            <p class="font-bold text-muted-foreground">Start creating awesome content for your website.</p>
        </div>
    @endforelse
</div>

<div id="deleteModal" class="hidden fixed inset-0 z-[110] flex items-center justify-center bg-black/60 backdrop-blur-sm transition-opacity p-4">
    <div class="bg-card w-full max-w-sm p-6 border-t border-border shadow-2xl text-center rounded-none animate-slide-up">
        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-none bg-red-50 mb-6 border-2 border-red-500">
            <i data-lucide="alert-triangle" class="h-8 w-8 text-red-600"></i>
        </div>
        <h3 class="text-xl font-black mb-2 uppercase text-foreground">Are you sure?</h3>
        <p class="text-sm text-muted-foreground mb-8">This blog and all its images will be permanently deleted.</p>
        
        <div class="flex gap-4">
            <button type="button" onclick="closeDeleteModal()" class="w-full py-3 font-bold text-sm uppercase bg-muted text-foreground hover:bg-border transition-all">Cancel</button>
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

    // Toast Logic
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

    // Delete Modal Logic
    function openDeleteModal(url) {
        document.getElementById('deleteModal').classList.remove('hidden');
        document.getElementById('confirmDeleteBtn').href = url;
    }
    
    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }
</script>
@endsection