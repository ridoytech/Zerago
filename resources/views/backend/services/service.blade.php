@extends('backend.layouts.layout')

@section('page_title', 'Services List')

@section('content')

@if(session('success'))
<div id="toastMessage" class="fixed top-5 right-5 sm:top-10 sm:right-10 z-[9999] flex items-center gap-3 bg-white border-l-4 border-blue-600 shadow-lg p-4 min-w-[300px] max-w-[90vw] animate-slide-left-toast rounded-none">
    <div class="bg-blue-50 p-1.5 rounded-none">
        <i data-lucide="check-circle" class="w-5 h-5 text-blue-600"></i>
    </div>
    <div class="flex-1">
        <h4 class="font-bold text-sm text-gray-900 uppercase tracking-wider">Success</h4>
        <p class="text-xs font-bold text-gray-500">{{ session('success') }}</p>
    </div>
    <button onclick="closeToast()" class="text-gray-400 hover:text-red-500 transition-colors">
        <i data-lucide="x" class="w-5 h-5"></i>
    </button>
</div>
@endif

<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-4 gap-4 mt-2">
    <div>
        <h2 class="text-2xl font-black uppercase text-blue-600 tracking-wide">SERVICES</h2>
        <p class="text-sm text-gray-500 mt-1">Manage core services and offerings.</p>
    </div>
    
    <div>
        <a href="{{ route('admin.services.create') }}" class="w-full sm:w-auto flex items-center justify-center gap-2 bg-blue-600 text-white px-5 py-2.5 font-bold text-sm hover:bg-blue-700 transition-colors rounded-none shadow-sm">
            <i data-lucide="plus-circle" class="w-4 h-4"></i> ADD SERVICE
        </a>
    </div>
</div>

<hr class="border-gray-200 mb-8">

@if($services->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($services as $service)
            <div class="bg-white border border-gray-200 rounded-none shadow-sm hover:shadow-xl hover:border-blue-600 transition-all duration-300 flex flex-col group overflow-hidden">
                
                <div class="relative w-full h-48 bg-gray-100 overflow-hidden border-b border-gray-100">
                    <img src="{{ asset('uploads/services/'.$service->image) }}" alt="{{ $service->service_name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-in-out">
                    
                    @if(!empty($service->extra_details) && count($service->extra_details) > 0)
                        <div class="absolute top-2 right-2 bg-blue-600 text-white text-[10px] font-bold px-2 py-1 rounded-none shadow-sm">
                            {{ count($service->extra_details) }} Extras
                        </div>
                    @endif
                </div>
                
                <div class="p-5 flex-1 flex flex-col">
                    <h3 class="text-sm font-black uppercase mb-2 text-gray-900 line-clamp-1" title="{{ $service->service_name }}">{{ $service->service_name }}</h3>
                    <p class="text-xs font-bold italic text-gray-500 line-clamp-2 mb-2">{{ !empty($service->service_description) ? strip_tags($service->service_description) : 'No description provided.' }}</p>
                </div>
                
                <div class="grid grid-cols-3 gap-1 pt-3 border-t border-gray-200 mt-auto bg-gray-50/50">
                    <a href="{{ route('admin.services.show', $service->id) }}" title="View Service" class="flex items-center justify-center py-2.5 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-800 transition-all active:scale-90 rounded-none group/btn">
                        <i data-lucide="eye" class="w-[18px] h-[18px] group-hover/btn:scale-110 transition-transform"></i>
                    </a>
                    
                    <a href="{{ route('admin.services.edit', $service->id) }}" title="Edit Service" class="flex items-center justify-center py-2.5 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-800 transition-all active:scale-90 rounded-none group/btn">
                        <i data-lucide="edit" class="w-[18px] h-[18px] group-hover/btn:scale-110 transition-transform"></i>
                    </a>
                    
                    <button type="button" onclick="openDeleteModal('{{ route('admin.services.delete', $service->id) }}')" title="Delete Service" class="flex items-center justify-center py-2.5 bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-800 transition-all active:scale-90 rounded-none group/btn">
                        <i data-lucide="trash-2" class="w-[18px] h-[18px] group-hover/btn:scale-110 transition-transform"></i>
                    </button>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="bg-gray-50 border border-dashed border-gray-300 rounded-none py-24 flex flex-col items-center justify-center">
        <i data-lucide="layout-grid" class="w-12 h-12 text-blue-300 mb-4"></i>
        <h3 class="text-base font-black text-blue-900 uppercase mb-1">NO SERVICES YET</h3>
        <p class="text-sm font-bold text-gray-500">Add some core services to build trust.</p>
    </div>
@endif

<div id="deleteModal" class="hidden fixed inset-0 z-[110] flex items-center justify-center bg-black/60 backdrop-blur-sm transition-opacity p-4">
    <div class="bg-white w-full max-w-sm p-6 border-t-4 border-red-600 shadow-2xl text-center rounded-none animate-slide-up relative">
        
        <button onclick="closeDeleteModal()" class="absolute top-4 right-4 text-gray-400 hover:text-red-600 transition-colors">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>

        <div class="mx-auto flex items-center justify-center h-16 w-16 bg-red-50 mb-6 border-2 border-red-500 rounded-none">
            <i data-lucide="alert-triangle" class="h-8 w-8 text-red-600"></i>
        </div>
        
        <h3 class="text-xl font-black mb-2 uppercase text-gray-900">Delete Service?</h3>
        <p class="text-sm font-bold text-gray-500 mb-8">This service and all its dynamic extra sections will be permanently removed.</p>
        
        <div class="flex gap-4">
            <button type="button" onclick="closeDeleteModal()" class="w-full py-3 text-sm font-bold uppercase bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors rounded-none">Cancel</button>
            <a href="#" id="confirmDeleteBtn" class="w-full flex items-center justify-center py-3 text-sm font-bold uppercase bg-red-600 text-white hover:bg-red-700 transition-colors rounded-none">Delete</a>
        </div>
    </div>
</div>

<style>
    @keyframes slideLeftToast { 
        from { transform: translateX(100%); opacity: 0; } 
        to { transform: translateX(0); opacity: 1; } 
    }
    .animate-slide-left-toast { 
        animation: slideLeftToast 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards; 
    }
    
    @keyframes slideUp { 
        from { transform: translateY(20px); opacity: 0; } 
        to { transform: translateY(0); opacity: 1; } 
    }
    .animate-slide-up { 
        animation: slideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards; 
    }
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
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
</script>
@endsection