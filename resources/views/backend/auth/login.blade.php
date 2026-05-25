<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Secure Access</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; background-color: #f0f9ff; } /* Light Blue Background */
        .glass-panel { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.3); }
        
        /* Smooth Background Animations */
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob { animation: blob 7s infinite; }
        .animation-delay-2000 { animation-delay: 2s; }
        .animation-delay-4000 { animation-delay: 4s; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center relative overflow-hidden">
    
    <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob"></div>
    <div class="absolute top-[20%] right-[-10%] w-96 h-96 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob animation-delay-2000"></div>
    <div class="absolute bottom-[-20%] left-[20%] w-96 h-96 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-blob animation-delay-4000"></div>

    <div class="relative w-full max-w-md px-6 z-10">
        
        @if($errors->any())
        <div class="mb-5 bg-red-50 border-l-4 border-red-500 p-4 shadow-lg animate-bounce" role="alert">
            <div class="flex items-center gap-2 mb-1">
                <i data-lucide="alert-circle" class="w-4 h-4 text-red-600"></i>
                <h3 class="text-sm font-black text-red-800 uppercase">Login Failed</h3>
            </div>
            <ul class="list-disc pl-6 text-xs font-bold text-red-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if(session('success'))
        <div class="mb-5 bg-green-50 border-l-4 border-green-500 p-4 shadow-lg" role="alert">
            <p class="font-bold text-sm text-green-700">{{ session('success') }}</p>
        </div>
        @endif

        <div class="glass-panel border-t-4 border-blue-600 shadow-2xl p-8 sm:p-10 rounded-none relative">
            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 text-white rounded-full mb-5 shadow-lg shadow-blue-600/30">
                    <i data-lucide="lock" class="w-8 h-8"></i>
                </div>
                <h2 class="text-2xl font-black uppercase tracking-tighter text-gray-900">Admin Portal</h2>
                <p class="text-xs font-bold text-gray-500 mt-1 uppercase tracking-widest">Authorized Access Only</p>
            </div>

            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf
                
                <div class="mb-6">
                    <label class="block mb-2 text-[10px] font-black uppercase text-gray-500 tracking-widest">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="mail" class="w-5 h-5 text-blue-600"></i>
                        </div>
                        <input type="email" name="email" value="{{ old('email') }}" required class="w-full bg-transparent border-b-2 border-gray-300 pl-10 pr-4 py-3 font-bold text-base focus:border-blue-600 outline-none transition-colors rounded-none placeholder-gray-400" placeholder="admin@gmail.com">
                    </div>
                </div>

                <div class="mb-8">
                    <label class="block mb-2 text-[10px] font-black uppercase text-gray-500 tracking-widest">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="key" class="w-5 h-5 text-blue-600"></i>
                        </div>
                        <input type="password" name="password" id="password" required class="w-full bg-transparent border-b-2 border-gray-300 pl-10 pr-10 py-3 font-bold text-base focus:border-blue-600 outline-none transition-colors rounded-none placeholder-gray-400" placeholder="••••••••">
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-blue-600 transition-colors">
                            <i data-lucide="eye" id="eyeIcon" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between mb-10">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <div class="relative flex items-center justify-center w-5 h-5 border-2 border-gray-300 group-hover:border-blue-600 transition-colors">
                            <input type="checkbox" name="remember" class="peer sr-only">
                            <i data-lucide="check" class="w-3.5 h-3.5 text-blue-600 opacity-0 peer-checked:opacity-100 transition-opacity absolute"></i>
                        </div>
                        <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider group-hover:text-blue-600 transition-colors">Remember Me</span>
                    </label>

                    <a href="#" class="text-[10px] font-bold text-gray-500 hover:text-blue-600 uppercase tracking-wider transition-colors">Forgot Password?</a>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-4 font-black text-sm uppercase hover:bg-blue-700 transition-all active:scale-95 shadow-[4px_4px_0px_rgba(0,0,0,0.1)] hover:shadow-[2px_2px_0px_rgba(0,0,0,0.1)] hover:translate-y-[2px] hover:translate-x-[2px] rounded-none tracking-widest flex justify-center items-center gap-3">
                    <span>Secure Login</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>
        </div>
        
        <p class="text-center text-[10px] font-bold text-gray-400 mt-8 uppercase tracking-widest">
            &copy; {{ date('Y') }} Protected by Admin System
        </p>
    </div>

    <script>
        // আইকন ইনিশিয়ালাইজ করা
        lucide.createIcons();

        // পাসওয়ার্ড শো/হাইড করার ফাংশন
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.setAttribute('data-lucide', 'eye-off');
            } else {
                passwordInput.type = 'password';
                eyeIcon.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons(); // আইকন আপডেট করার জন্য
        }
    </script>
</body>
</html>