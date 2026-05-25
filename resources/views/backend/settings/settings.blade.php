@extends('backend.layouts.layout')

@section('page_title', 'System Configuration')

@section('content')
<div class="max-w-6xl mx-auto  sm:mt-8">
    
    <div class="mb-8 border-b-2 border-border pb-4">
        <h1 class="text-3xl font-black uppercase tracking-tighter text-foreground"></h1>
    </div>

    @if(session('success'))
    <div class="mb-8 bg-blue-600 text-white p-4 font-black text-xs uppercase tracking-wider flex items-center gap-3">
        <div class="bg-white text-blue-600 p-1"><i data-lucide="check" class="w-4 h-4"></i></div>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data"  autocomplete="off">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1 bg-card border border-border p-8 flex flex-col items-center justify-start relative">
                <h3 class="text-xs font-black uppercase text-muted-foreground tracking-widest mb-6 text-center w-full">Profile Image</h3>
                
                <div class="relative w-48 h-48 border-4 border-blue-600 mb-6 group overflow-hidden">
                    <img id="profilePreview" src="{{ $user->image && file_exists(public_path('uploads/admin/' . $user->image)) ? asset('uploads/admin/' . $user->image) : asset('uploads/admin/default.png') }}" class="w-full h-full object-cover">
                    
                    <div class="absolute inset-0 bg-blue-600/80 flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-200 cursor-pointer">
                        <i data-lucide="upload" class="w-8 h-8 text-white mb-1"></i>
                        <span class="text-[10px] font-black uppercase text-white tracking-wider">Change</span>
                    </div>
                    <input type="file" name="image" id="profileInput" onchange="previewImage(this)" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer z-10">
                </div>
                
                <span class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest block">PNG, JPG (MAX 2MB)</span>
                @error('image') <p class="text-red-500 text-xs mt-3 font-bold uppercase tracking-wider">{{ $message }}</p> @enderror
            </div>

            <div class="lg:col-span-2 space-y-8">
                
                <div class="bg-card border border-border p-6 sm:p-8">
                    <h2 class="text-xs font-black uppercase text-blue-600 tracking-widest mb-6 border-b border-border pb-2">Identity Matrix</h2>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block mb-2 text-xs font-black uppercase text-muted-foreground tracking-widest">Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required autocomplete="off" class="w-full bg-transparent border-b-2 border-border px-0 py-3 font-bold text-base focus:border-blue-600 outline-none transition-colors @error('name') border-red-500 @enderror">
                            @error('name') <p class="text-red-500 text-xs mt-2 font-bold uppercase">{{ $message }}</p> @enderror
                        </div>
                        
                        <div>
                            <label class="block mb-2 text-xs font-black uppercase text-muted-foreground tracking-widest">Email Address</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="off" class="w-full bg-transparent border-b-2 border-border px-0 py-3 font-bold text-base focus:border-blue-600 outline-none transition-colors @error('email') border-red-500 @enderror">
                            @error('email') <p class="text-red-500 text-xs mt-2 font-bold uppercase">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="bg-card border border-border p-6 sm:p-8">
                    <h2 class="text-xs font-black uppercase text-blue-600 tracking-widest mb-4 border-b border-border pb-2">Change Password</h2>
                    <p class="text-[10px] font-bold text-muted-foreground uppercase tracking-wider mb-6">Type a new password below. Leave empty if you don't want to change it.</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block mb-2 text-xs font-black uppercase text-muted-foreground tracking-widest">New Secure Pass</label>
                            <div class="relative">
                                <input type="password" name="new_password" id="new_password" autocomplete="new-password" class="w-full bg-transparent border-b-2 border-border px-0 py-3 font-bold text-base focus:border-blue-600 outline-none transition-colors @error('new_password') border-red-500 @enderror" placeholder="Type new password...">
                                <button type="button" onclick="togglePassVisibility('new_password', 'eye_icon_1')" class="absolute inset-y-0 right-0 pr-2 flex items-center text-muted-foreground hover:text-blue-600 transition-colors">
                                    <i data-lucide="eye" id="eye_icon_1" class="w-5 h-5"></i>
                                </button>
                            </div>
                            @error('new_password') <p class="text-red-500 text-xs mt-2 font-bold uppercase">{{ $message }}</p> @enderror
                        </div>
                        
                        <div>
                            <label class="block mb-2 text-xs font-black uppercase text-muted-foreground tracking-widest">Confirm New Pass</label>
                            <div class="relative">
                                <input type="password" name="new_password_confirmation" id="new_password_confirmation" autocomplete="new-password" class="w-full bg-transparent border-b-2 border-border px-0 py-3 font-bold text-base focus:border-blue-600 outline-none transition-colors" placeholder="Confirm new password...">
                                <button type="button" onclick="togglePassVisibility('new_password_confirmation', 'eye_icon_2')" class="absolute inset-y-0 right-0 pr-2 flex items-center text-muted-foreground hover:text-blue-600 transition-colors">
                                    <i data-lucide="eye" id="eye_icon_2" class="w-5 h-5"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="flex justify-end pt-6 border-t-2 border-border mt-8">
            <button type="submit" class="w-full sm:w-auto bg-blue-600 text-white py-4 px-16 font-black text-sm uppercase hover:bg-blue-700 transition-colors tracking-widest">
                Save Changes
            </button>
        </div>
    </form>
</div>

<script>
    lucide.createIcons();

    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profilePreview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function togglePassVisibility(inputId, iconId) {
        const inputField = document.getElementById(inputId);
        const eyeIcon = document.getElementById(iconId);
        
        if (inputField.type === 'password') {
            inputField.type = 'text';
            eyeIcon.setAttribute('data-lucide', 'eye-off');
        } else {
            inputField.type = 'password';
            eyeIcon.setAttribute('data-lucide', 'eye');
        }
        lucide.createIcons();
    }
</script>
@endsection