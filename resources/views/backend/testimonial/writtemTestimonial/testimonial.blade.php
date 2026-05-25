@extends('backend.layouts.layout')

@section('page_title', 'Written Testimonials')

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
        <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tighter text-blue-600">Testimonials</h2>
        <p class="text-xs sm:text-sm text-muted-foreground mt-1">Manage client reviews and feedback.</p>
    </div>

    <button onclick="openAddModal()" class="w-full sm:w-auto flex items-center justify-center gap-2 bg-blue-600 text-white px-6 py-3.5 sm:py-3 font-bold text-sm uppercase hover:bg-blue-700 transition-all active:scale-95 shadow-lg shadow-blue-600/20 rounded-none">
        <i data-lucide="plus-circle" class="w-5 h-5 sm:w-4 sm:h-4"></i> Add Review
    </button>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6">
    @forelse($testimonials as $testimonial)
        <div class="bg-card border border-border p-5 transition-all hover:shadow-xl hover:border-blue-600 rounded-none flex flex-col group">

            <div class="flex items-center gap-4 mb-4">
                <div class="w-14 h-14 shrink-0 rounded-full border-2 border-blue-100 overflow-hidden bg-blue-50 flex items-center justify-center">
                    @if($testimonial->profile)
                        <img src="{{ asset('uploads/testimonials/'.$testimonial->profile) }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-xl font-black text-blue-400 uppercase">{{ substr($testimonial->name, 0, 1) }}</span>
                    @endif
                </div>
                <div class="flex-1 overflow-hidden">
                    <h3 class="text-sm font-black uppercase truncate text-foreground">{{ $testimonial->name }}</h3>
                    <p class="text-xs font-bold text-blue-600 truncate">{{ $testimonial->designation ?? 'Client' }}</p>
                </div>
                <i data-lucide="quote" class="w-8 h-8 text-blue-50 shrink-0 self-start"></i>
            </div>

            <p class="text-sm text-muted-foreground line-clamp-3 mb-5 flex-1 italic">
                "{{ $testimonial->description }}"
            </p>

            <div class="grid grid-cols-3 gap-1 pt-3 border-t border-border mt-auto">
                <button type="button" onclick="openViewModal('{{ $testimonial->profile ? asset('uploads/testimonials/'.$testimonial->profile) : '' }}', '{{ addslashes($testimonial->name) }}', '{{ addslashes($testimonial->designation) }}', `{{ addslashes($testimonial->description) }}`)" title="View Details" class="flex items-center justify-center py-2.5 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-800 transition-all active:scale-90 rounded-none group/btn">
                    <i data-lucide="eye" class="w-[18px] h-[18px] group-hover/btn:scale-110 transition-transform"></i>
                </button>

                <button type="button" onclick="openEditModal({{ $testimonial->id }}, '{{ addslashes($testimonial->name) }}', '{{ addslashes($testimonial->designation) }}', `{{ addslashes($testimonial->description) }}`, '{{ $testimonial->profile ? asset('uploads/testimonials/'.$testimonial->profile) : '' }}')" title="Edit Record" class="flex items-center justify-center py-2.5 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-800 transition-all active:scale-90 rounded-none group/btn">
                    <i data-lucide="edit" class="w-[18px] h-[18px] group-hover/btn:scale-110 transition-transform"></i>
                </button>

                <button type="button" onclick="openDeleteModal('{{ route('admin.testimonial.written.delete', $testimonial->id) }}')" title="Delete Record" class="flex items-center justify-center py-2.5 bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-800 transition-all active:scale-90 rounded-none group/btn">
                    <i data-lucide="trash-2" class="w-[18px] h-[18px] group-hover/btn:scale-110 transition-transform"></i>
                </button>
            </div>
        </div>
    @empty
        <div class="col-span-full py-20 text-center border-2 border-dashed border-border bg-blue-50/50">
            <i data-lucide="message-square-quote" class="w-16 h-16 mx-auto text-blue-300 mb-4"></i>
            <h3 class="font-black text-xl text-blue-900 mb-1 uppercase">No Testimonials Yet</h3>
            <p class="font-bold text-muted-foreground">Add some client reviews to build trust.</p>
        </div>
    @endforelse
</div>

{{-- ==================== ADD MODAL ==================== --}}
<div id="addModal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm transition-opacity p-4">
    <div class="bg-card w-full max-w-2xl p-6 sm:p-8 border-t-4 border-blue-600 shadow-2xl rounded-none max-h-[90vh] overflow-y-auto animate-slide-up">

        <div class="flex justify-between items-center mb-6 pb-4 border-b border-border">
            <div>
                <h3 class="text-xl sm:text-2xl font-black uppercase text-foreground">Add Testimonial</h3>
            </div>
            <button onclick="closeModals()" class="text-muted-foreground hover:text-red-500 transition-colors bg-muted p-2 rounded-none">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="{{ route('admin.testimonial.written.store') }}" method="POST" enctype="multipart/form-data" id="addForm">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">Client Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" required class="w-full bg-transparent border-2 border-border px-4 py-3 font-bold text-sm focus:border-blue-600 outline-none rounded-none">
                </div>
                <div>
                    <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">Designation (Optional)</label>
                    <input type="text" name="designation" placeholder="e.g. CEO, XYZ Corp" class="w-full bg-transparent border-2 border-border px-4 py-3 font-bold text-sm focus:border-blue-600 outline-none rounded-none">
                </div>
            </div>

            <div class="mb-5">
                <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">Description/Review <span class="text-red-500">*</span></label>
                <textarea name="description" rows="4" required class="w-full bg-transparent border-2 border-border px-4 py-3 font-bold text-sm focus:border-blue-600 outline-none rounded-none resize-none"></textarea>
            </div>

            <div class="mb-8">
                <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">Profile Picture (Optional)</label>
                <div class="relative w-32 h-32 border-2 border-dashed border-blue-300 flex flex-col items-center justify-center cursor-pointer hover:border-blue-500 transition-all rounded-full bg-blue-50/30 group mx-auto overflow-hidden">
                    <input type="file" name="profile" id="addProfileInput" onchange="previewAddImage(this)" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer z-20">

                    <div id="addProfileContent" class="flex flex-col items-center justify-center pointer-events-none">
                        <i data-lucide="camera" class="w-6 h-6 text-blue-500 mb-1 group-hover:scale-110 transition-transform"></i>
                        <span class="text-[10px] font-bold text-foreground uppercase">Upload</span>
                    </div>

                    <img id="addProfilePreview" class="absolute inset-0 w-full h-full object-cover z-10 hidden bg-card">
                </div>
                <div class="flex justify-center mt-2">
                    <button type="button" id="removeAddProfileBtn" onclick="removeAddImage(event)" class="hidden text-xs font-bold text-red-600 hover:text-red-800 uppercase flex items-center gap-1">
                        <i data-lucide="x-circle" class="w-4 h-4"></i> Remove Image
                    </button>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-border">
                <button type="button" onclick="closeModals()" class="px-8 py-3 font-bold text-sm uppercase bg-muted text-foreground hover:bg-border transition-all">Cancel</button>
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 font-bold text-sm uppercase hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/20">Save Review</button>
            </div>
        </form>
    </div>
</div>

{{-- ==================== EDIT MODAL ==================== --}}
<div id="editModal" class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm transition-opacity p-4">
    <div class="bg-card w-full max-w-2xl p-6 sm:p-8 border-t-4 border-blue-600 shadow-2xl rounded-none max-h-[90vh] overflow-y-auto animate-slide-up">

        <div class="flex justify-between items-center mb-6 pb-4 border-b border-border">
            <h3 class="text-xl sm:text-2xl font-black uppercase text-foreground">Edit Testimonial</h3>
            <button onclick="closeModals()" class="text-muted-foreground hover:text-red-500 transition-colors bg-muted p-2 rounded-none">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="" method="POST" enctype="multipart/form-data" id="editForm">
            @csrf
            {{-- remove_profile = 1 হলে backend ছবি মুছে দেবে --}}
            <input type="hidden" name="remove_profile" id="removeProfileFlag" value="0">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">Client Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="editName" required class="w-full bg-transparent border-2 border-border px-4 py-3 font-bold text-sm focus:border-blue-600 outline-none rounded-none">
                </div>
                <div>
                    <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">Designation</label>
                    <input type="text" name="designation" id="editDesignation" class="w-full bg-transparent border-2 border-border px-4 py-3 font-bold text-sm focus:border-blue-600 outline-none rounded-none">
                </div>
            </div>

            <div class="mb-5">
                <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">Description/Review <span class="text-red-500">*</span></label>
                <textarea name="description" id="editDescription" rows="4" required class="w-full bg-transparent border-2 border-border px-4 py-3 font-bold text-sm focus:border-blue-600 outline-none rounded-none resize-none"></textarea>
            </div>

            <div class="mb-8">
                <label class="block mb-2 text-xs font-black uppercase text-muted-foreground">Update Profile Picture</label>
                <div class="relative w-32 h-32 border-2 border-dashed border-blue-300 flex flex-col items-center justify-center cursor-pointer hover:border-blue-500 transition-all rounded-full bg-blue-50/30 group mx-auto overflow-hidden">
                    <input type="file" name="profile" id="editProfileInput" onchange="previewEditImage(this)" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer z-20">

                    <div id="editProfileContent" class="flex flex-col items-center justify-center pointer-events-none hidden">
                        <i data-lucide="camera" class="w-6 h-6 text-blue-500 mb-1 group-hover:scale-110 transition-transform"></i>
                        <span class="text-[10px] font-bold text-foreground uppercase">Upload</span>
                    </div>

                    {{-- ছবি না থাকলে নামের প্রথম অক্ষর --}}
                    <span id="editProfileInitial" class="text-2xl font-black text-blue-400 uppercase hidden pointer-events-none z-10"></span>

                    <img id="editProfilePreview" class="absolute inset-0 w-full h-full object-cover z-10 bg-card hidden">
                </div>
                <div class="flex justify-center mt-2">
                    <button type="button" id="removeEditProfileBtn" onclick="removeEditImage(event)" class="hidden text-xs font-bold text-red-600 hover:text-red-800 uppercase flex items-center gap-1">
                        <i data-lucide="x-circle" class="w-4 h-4"></i> Remove Image
                    </button>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-border">
                <button type="button" onclick="closeModals()" class="px-6 py-3 font-bold text-sm uppercase bg-muted text-foreground hover:bg-border transition-all">Cancel</button>
                <button type="submit" class="bg-blue-600 text-white px-8 py-3 font-bold text-sm uppercase hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/20">Save Changes</button>
            </div>
        </form>
    </div>
</div>

{{-- ==================== VIEW MODAL ==================== --}}
<div id="viewModal" class="hidden fixed inset-0 z-[120] flex items-center justify-center bg-black/60 backdrop-blur-md transition-opacity p-4">
    <div class="bg-card w-full max-w-md border-t-4 border-blue-600 shadow-2xl rounded-none relative animate-slide-up flex flex-col pt-12 pb-8 px-6 text-center">

        <button onclick="closeModals()" class="absolute top-4 right-4 text-muted-foreground hover:text-red-500 transition-colors bg-muted p-2 rounded-none">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>

        <div class="absolute -top-12 left-1/2 transform -translate-x-1/2">
            <div class="w-24 h-24 rounded-full border-4 border-card bg-blue-50 flex items-center justify-center overflow-hidden shadow-xl">
                <img id="viewImage" src="" class="w-full h-full object-cover hidden">
                <span id="viewInitial" class="text-3xl font-black text-blue-400 uppercase hidden"></span>
                <i id="viewIcon" data-lucide="user" class="w-10 h-10 text-blue-300 hidden"></i>
            </div>
        </div>

        <div class="mt-4 mb-6">
            <h3 id="viewName" class="text-xl font-black uppercase text-foreground"></h3>
            <p id="viewDesignation" class="text-xs font-bold text-blue-600 mt-1 uppercase tracking-widest"></p>
        </div>

        <div class="relative">
            <i data-lucide="quote" class="w-8 h-8 text-blue-50 absolute -top-4 -left-2 z-0"></i>
            <p id="viewDescription" class="text-sm text-muted-foreground italic relative z-10 leading-relaxed pb-4"></p>
            <i data-lucide="quote" class="w-8 h-8 text-blue-50 absolute -bottom-4 -right-2 z-0 rotate-180"></i>
        </div>

    </div>
</div>

{{-- ==================== DELETE MODAL ==================== --}}
<div id="deleteModal" class="hidden fixed inset-0 z-[110] flex items-center justify-center bg-black/60 backdrop-blur-sm transition-opacity p-4">
    <div class="bg-card w-full max-w-sm p-6 border-t border-border shadow-2xl text-center rounded-none animate-slide-up">
        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-none bg-red-50 mb-6 border-2 border-red-500">
            <i data-lucide="alert-triangle" class="h-8 w-8 text-red-600"></i>
        </div>
        <h3 class="text-xl font-black mb-2 uppercase text-foreground">Are you sure?</h3>
        <p class="text-sm text-muted-foreground mb-8">This testimonial will be permanently deleted.</p>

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

    // ==========================================
    // TOAST LOGIC
    // ==========================================
    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(() => closeToast(), 4000);
    });
    function closeToast() {
        const toast = document.getElementById('toastMessage');
        if (toast) {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)';
            setTimeout(() => toast.remove(), 400);
        }
    }

    // ==========================================
    // MODAL GLOBAL CLOSE
    // ==========================================
    function closeModals() {
        document.getElementById('addModal').classList.add('hidden');
        document.getElementById('editModal').classList.add('hidden');
        document.getElementById('viewModal').classList.add('hidden');
        document.getElementById('deleteModal').classList.add('hidden');
    }

    // ==========================================
    // ADD MODAL LOGIC
    // ==========================================
    function openAddModal() {
        closeModals();
        document.getElementById('addForm').reset();

        document.getElementById('addProfilePreview').src = '';
        document.getElementById('addProfilePreview').classList.add('hidden');
        document.getElementById('addProfileContent').classList.remove('hidden');
        document.getElementById('removeAddProfileBtn').classList.add('hidden');

        document.getElementById('addModal').classList.remove('hidden');
    }

    function previewAddImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('addProfilePreview').src = e.target.result;
                document.getElementById('addProfilePreview').classList.remove('hidden');
                document.getElementById('addProfileContent').classList.add('hidden');
                document.getElementById('removeAddProfileBtn').classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeAddImage(event) {
        event.preventDefault();
        document.getElementById('addProfileInput').value = '';
        document.getElementById('addProfilePreview').src = '';
        document.getElementById('addProfilePreview').classList.add('hidden');
        document.getElementById('addProfileContent').classList.remove('hidden');
        document.getElementById('removeAddProfileBtn').classList.add('hidden');
    }

    // ==========================================
    // EDIT MODAL LOGIC — FIXED
    // ==========================================
    function openEditModal(id, name, designation, description, profileUrl) {
        closeModals();

        document.getElementById('editName').value = name;
        document.getElementById('editDesignation').value = designation;
        document.getElementById('editDescription').value = description;
        document.getElementById('editProfileInput').value = '';

        // Flag রিসেট করো
        document.getElementById('removeProfileFlag').value = '0';

        const preview  = document.getElementById('editProfilePreview');
        const content  = document.getElementById('editProfileContent');
        const initial  = document.getElementById('editProfileInitial');
        const removeBtn = document.getElementById('removeEditProfileBtn');

        if (profileUrl) {
            // ছবি আছে — preview দেখাও
            preview.src = profileUrl;
            preview.classList.remove('hidden');
            content.classList.add('hidden');
            initial.classList.add('hidden');
            removeBtn.classList.remove('hidden');
        } else {
            // ছবি নেই — নামের প্রথম অক্ষর দেখাও
            preview.src = '';
            preview.classList.add('hidden');
            content.classList.add('hidden');
            initial.innerText = name.charAt(0);
            initial.classList.remove('hidden');
            removeBtn.classList.add('hidden');
        }

        document.getElementById('editForm').action = '/admin/testimonial/written/update/' + id;
        document.getElementById('editModal').classList.remove('hidden');
    }

    function previewEditImage(input) {
        if (input.files && input.files[0]) {
            // নতুন ছবি আসছে — remove flag বাদ দাও
            document.getElementById('removeProfileFlag').value = '0';

            const reader = new FileReader();
            reader.onload = e => {
                const preview  = document.getElementById('editProfilePreview');
                const content  = document.getElementById('editProfileContent');
                const initial  = document.getElementById('editProfileInitial');
                const removeBtn = document.getElementById('removeEditProfileBtn');

                preview.src = e.target.result;
                preview.classList.remove('hidden');
                content.classList.add('hidden');
                initial.classList.add('hidden');
                removeBtn.classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeEditImage(event) {
        event.preventDefault();

        // File input খালি করো
        document.getElementById('editProfileInput').value = '';
        // Backend কে জানাও যে ছবি মুছতে হবে
        document.getElementById('removeProfileFlag').value = '1';

        const preview   = document.getElementById('editProfilePreview');
        const content   = document.getElementById('editProfileContent');
        const initial   = document.getElementById('editProfileInitial');
        const removeBtn = document.getElementById('removeEditProfileBtn');
        const name      = document.getElementById('editName').value;

        // Preview লুকাও, initial দেখাও
        preview.src = '';
        preview.classList.add('hidden');
        content.classList.add('hidden');
        initial.innerText = name.charAt(0);
        initial.classList.remove('hidden');
        removeBtn.classList.add('hidden');
    }

    // ==========================================
    // VIEW MODAL — নামের প্রথম অক্ষর সাপোর্টসহ
    // ==========================================
    function openViewModal(profileUrl, name, designation, description) {
        closeModals();
        document.getElementById('viewModal').classList.remove('hidden');

        const viewImage   = document.getElementById('viewImage');
        const viewInitial = document.getElementById('viewInitial');
        const viewIcon    = document.getElementById('viewIcon');

        if (profileUrl) {
            viewImage.src = profileUrl;
            viewImage.classList.remove('hidden');
            viewInitial.classList.add('hidden');
            viewIcon.classList.add('hidden');
        } else {
            viewImage.classList.add('hidden');
            viewIcon.classList.add('hidden');
            viewInitial.innerText = name.charAt(0);
            viewInitial.classList.remove('hidden');
        }

        document.getElementById('viewName').innerText = name;
        document.getElementById('viewDesignation').innerText = designation || 'Client';
        document.getElementById('viewDescription').innerText = description;
    }

    // ==========================================
    // DELETE MODAL
    // ==========================================
    function openDeleteModal(url) {
        closeModals();
        document.getElementById('deleteModal').classList.remove('hidden');
        document.getElementById('confirmDeleteBtn').href = url;
    }
</script>

@endsection