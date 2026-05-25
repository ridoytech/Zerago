<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Zerago — Admin Dashboard</title>
    <meta name="description" content="Admin dashboard for managing services, bookings, and staff." />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif']
                    },
                    colors: {
                        background: '#f8fafc',
                        foreground: '#0f172a',
                        card: '#ffffff',
                        muted: '#f1f5f9',
                        'muted-foreground': '#64748b',
                        border: '#e2e8f0',
                        panel: '#f8fafc',
                        zblue: {
                            DEFAULT: '#0047AD',
                            dark: '#003A8C'
                        },
                        zyellow: {
                            DEFAULT: '#D89A42',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        html,
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }

        .scrollbar-thin::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        .scrollbar-thin::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, .15);
        }
    </style>
</head>

<body class="min-h-screen">
    <div class="min-h-screen pb-16 lg:pb-0">
        <div class="bg-background overflow-hidden min-h-screen flex">

            @include('backend.layouts.sidebar')

            <main class="flex-1 bg-panel p-4 lg:p-8 overflow-x-hidden">

                <header class="flex items-center justify-between gap-3 mb-8">
                    <h1 class="text-2xl font-bold flex-shrink-0 text-foreground">
                        @yield('page_title', 'Dashboard')
                    </h1>

                    {{-- <div class="flex-1 flex justify-center max-w-md hidden sm:block">
                        <div class="relative w-full">
                            <i data-lucide="search" class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-muted-foreground"></i>
                            <input placeholder="Search bookings or clients" class="w-full bg-card pl-10 pr-4 py-2.5 text-sm border border-border focus:outline-none focus:border-zblue transition-colors rounded-none" />
                        </div>
                    </div> --}}

                    <img src="{{ Auth::user()->image && file_exists(public_path('uploads/admin/' . Auth::user()->image)) ? asset('uploads/admin/' . Auth::user()->image) : asset('uploads/admin/default.png') }}"
                        alt="Admin" class="w-10 h-10 object-cover rounded-none border-2 border-blue-600 bg-white">
                </header>

                @yield('content')


            </main>
        </div>
    </div>

    @include('backend.layouts.bottomnav')

    <script>
        const sidebar = document.getElementById('sidebar');
        const bottomMenuBtn = document.getElementById('bottomMenuBtn');
        const closeSidebarBtn = document.getElementById('closeSidebarBtn');

        function toggleSidebar() {
            sidebar.classList.toggle('hidden');
            sidebar.classList.toggle('flex');
        }

        if (bottomMenuBtn) bottomMenuBtn.addEventListener('click', toggleSidebar);
        if (closeSidebarBtn) closeSidebarBtn.addEventListener('click', toggleSidebar);

        lucide.createIcons();
    </script>
</body>

</html>
