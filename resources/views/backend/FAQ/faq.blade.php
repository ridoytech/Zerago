@extends('backend.layouts.layout')

@section('page_title', 'FAQ Management')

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
        <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tighter text-blue-600">General FAQ</h2>
        <p class="text-xs sm:text-sm text-muted-foreground mt-1">Manage frequently asked questions and answers.</p>
    </div>
    
    <button onclick="openAddModal()" class="w-full sm:w-auto flex items-center justify-center gap-2 bg-blue-600 text-white px-6 py-3.5 sm:py-3 font-bold text-sm uppercase hover:bg-blue-700 transition-all active:scale-95 shadow-lg shadow-blue-600/20 rounded-none">
        <i data-lucide="plus-circle" class="w-5 h-5 sm:w-4 sm:h-4"></i> Add New FAQ
    </button>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
    @forelse($faqs as $faq)
        <div class="bg-card border border-border p-5 transition-all hover:shadow-xl hover:border-blue-600 rounded-none flex flex-col group relative overflow-hidden">
            <div class="absolute -top-4 -right-4 bg-blue-50 w-16 h-16 rounded-full flex items-center justify-center group-hover:bg-blue-100 transition-colors">
                <span class="text-blue-200 font-black text-2xl mt-4 mr-4">?</span>
            </div>
            
            <div class="flex-1">
                <h3 class="text-sm font-black uppercase text-foreground mb-3 leading-tight pr-6 line-clamp-2" title="{{ $faq->question }}">
                    {{ $faq->question }}
                </h3>
                <p class="text-xs font-bold text-muted-foreground line-clamp-2 italic">
                    "{{ $faq->answer }}"
                </p>
            </div>
            
            <div class="grid grid-cols-3 gap-1 pt-4 border-t border-border mt-5">
                <button type="button" onclick="openViewModal(`{{ addslashes($faq->question) }}`, `{{ addslashes($faq->answer) }}`)" title="View FAQ" class="flex items-center justify-center py-2.5 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-800 transition-all active:scale-90 rounded-none group/btn">
                    <i data-lucide="eye" class="w-[18px] h-[18px] group-hover/btn:scale-110 transition-transform"></i>
                </button>
                
                <button type="button" onclick="openEditModal({{ $faq->id }}, `{{ addslashes($faq->question) }}`, `{{ addslashes($faq->answer) }}`)" title="Edit FAQ" class="flex items-center justify-center py-2.5 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-800 transition-all active:scale-90 rounded-none group/btn">
                    <i data-lucide="edit" class="w-[18px] h-[18px] group-hover/btn:scale-110 transition-transform"></i>
                </button>
                
                <button type="button" onclick="openDeleteModal('{{ route('admin.faq.delete', $faq->id) }}')" title="Delete FAQ" class="flex items-center justify-center py-2.5 bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-800 transition-all active:scale-90 rounded-none group/btn">
                    <i data-lucide="trash-2" class="w-[18px] h-[18px] group-hover/btn:scale-110 transition-transform"></i>
                </button>
            </div>
        </div>
    @empty
        <div class="col-span-full py-20 text-center border-2 border-dashed border-border bg-blue-50/50">
            <i data-lucide="help-circle" class="w-16 h-16 mx-auto text-blue-300 mb-4"></i>
            <h3 class="font-black text-xl text-blue-900 mb-1 uppercase">No FAQ Found</h3>
            <p class="font-bold text-muted-foreground">Add common questions to help your users.</p>
        </div>
    @endforelse
</div>

<div id="addModal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm transition-opacity p-4">
    <div class="bg-card w-full max-w-2xl p-6 sm:p-8 border-t-4 border-blue-600 shadow-2xl rounded-none max-h-[90vh] overflow-y-auto animate-slide-up">
        
        <div class="flex justify-between items-center mb-6 pb-4 border-b border-border">
            <h3 class="text-xl sm:text-2xl font-black uppercase text-foreground">Add New FAQ</h3>
            <button onclick="closeModals()" class="text-muted-foreground hover:text-red-500 transition-colors bg-muted p-2">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="{{ route('admin.faq.store') }}" method="POST">
            @csrf
            <div class="mb-5">
                <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">Question <span class="text-red-500">*</span></label>
                <input type="text" name="question" required placeholder="e.g. How do I get started?" class="w-full bg-transparent border-2 border-border px-4 py-3 font-bold text-sm focus:border-blue-600 outline-none rounded-none">
            </div>

            <div class="mb-8">
                <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">Answer <span class="text-red-500">*</span></label>
                <textarea name="answer" rows="5" required placeholder="Provide a detailed answer here..." class="w-full bg-transparent border-2 border-border px-4 py-3 font-bold text-sm focus:border-blue-600 outline-none rounded-none resize-none"></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-border">
                <button type="button" onclick="closeModals()" class="px-8 py-3 font-bold text-sm uppercase bg-muted text-foreground hover:bg-border">Cancel</button>
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 font-bold text-sm uppercase hover:bg-blue-700 shadow-lg shadow-blue-600/20">Save FAQ</button>
            </div>
        </form>
    </div>
</div>

<div id="editModal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm transition-opacity p-4">
    <div class="bg-card w-full max-w-2xl p-6 sm:p-8 border-t-4 border-blue-600 shadow-2xl rounded-none max-h-[90vh] overflow-y-auto animate-slide-up">
        
        <div class="flex justify-between items-center mb-6 pb-4 border-b border-border">
            <h3 class="text-xl sm:text-2xl font-black uppercase text-foreground">Edit FAQ</h3>
            <button onclick="closeModals()" class="text-muted-foreground hover:text-red-500 transition-colors bg-muted p-2">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="" method="POST" id="editForm">
            @csrf
            <div class="mb-5">
                <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">Question <span class="text-red-500">*</span></label>
                <input type="text" name="question" id="editQuestion" required class="w-full bg-transparent border-2 border-border px-4 py-3 font-bold text-sm focus:border-blue-600 outline-none rounded-none">
            </div>

            <div class="mb-8">
                <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">Answer <span class="text-red-500">*</span></label>
                <textarea name="answer" id="editAnswer" rows="5" required class="w-full bg-transparent border-2 border-border px-4 py-3 font-bold text-sm focus:border-blue-600 outline-none rounded-none resize-none"></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-border">
                <button type="button" onclick="closeModals()" class="px-8 py-3 font-bold text-sm uppercase bg-muted text-foreground hover:bg-border">Cancel</button>
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 font-bold text-sm uppercase hover:bg-blue-700 shadow-lg shadow-blue-600/20">Update FAQ</button>
            </div>
        </form>
    </div>
</div>

<div id="viewModal" class="hidden fixed inset-0 z-[120] flex items-center justify-center bg-black/60 backdrop-blur-md transition-opacity p-4">
    <div class="bg-card w-full max-w-lg border-t-4 border-blue-600 shadow-2xl rounded-none relative animate-slide-up p-8 flex flex-col">
        <button onclick="closeModals()" class="absolute top-4 right-4 text-muted-foreground hover:text-red-500 bg-muted p-2">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>

        <div class="mb-6">
            <span class="inline-block bg-blue-100 text-blue-600 text-[10px] font-black uppercase px-3 py-1 mb-3">Question Details</span>
            <h3 id="viewQuestion" class="text-xl font-black uppercase text-foreground leading-tight"></h3>
        </div>

        <div class="bg-muted/30 p-5 border-l-4 border-blue-600">
            <p id="viewAnswer" class="text-sm text-muted-foreground italic leading-relaxed"></p>
        </div>
    </div>
</div>

<div id="deleteModal" class="hidden fixed inset-0 z-[110] flex items-center justify-center bg-black/60 backdrop-blur-sm transition-opacity p-4">
    <div class="bg-card w-full max-w-sm p-6 border-t border-border shadow-2xl text-center rounded-none animate-slide-up">
        <div class="mx-auto flex items-center justify-center h-16 w-16 bg-red-50 mb-6 border-2 border-red-500">
            <i data-lucide="alert-triangle" class="h-8 w-8 text-red-600"></i>
        </div>
        <h3 class="text-xl font-black mb-2 uppercase text-foreground">Are you sure?</h3>
        <p class="text-sm text-muted-foreground mb-8">This FAQ will be permanently deleted.</p>
        
        <div class="flex gap-4">
            <button type="button" onclick="closeModals()" class="w-full py-3 font-bold text-sm uppercase bg-muted text-foreground hover:bg-border">Cancel</button>
            <a href="#" id="confirmDeleteBtn" class="w-full block py-3 font-bold text-sm uppercase bg-red-600 text-white hover:bg-red-700">Delete</a>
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

    // Modal Closing Logic
    function closeModals() {
        document.getElementById('addModal').classList.add('hidden');
        document.getElementById('editModal').classList.add('hidden');
        document.getElementById('viewModal').classList.add('hidden');
        document.getElementById('deleteModal').classList.add('hidden');
    }

    // ADD FAQ
    function openAddModal() {
        closeModals();
        document.getElementById('addModal').classList.remove('hidden');
    }

    // EDIT FAQ
    function openEditModal(id, question, answer) {
        closeModals();
        document.getElementById('editQuestion').value = question;
        document.getElementById('editAnswer').value = answer;
        document.getElementById('editForm').action = '/admin/faq/update/' + id;
        document.getElementById('editModal').classList.remove('hidden');
    }

    // VIEW FAQ
    function openViewModal(question, answer) {
        closeModals();
        document.getElementById('viewQuestion').innerText = question;
        document.getElementById('viewAnswer').innerText = answer;
        document.getElementById('viewModal').classList.remove('hidden');
    }

    // DELETE FAQ
    function openDeleteModal(url) {
        closeModals();
        document.getElementById('confirmDeleteBtn').href = url;
        document.getElementById('deleteModal').classList.remove('hidden');
    }
</script>
@endsection