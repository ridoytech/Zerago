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



                    <div class="flex items-center gap-4">

                        <img src="{{ Auth::user()->image && file_exists(public_path('uploads/admin/' . Auth::user()->image)) ? asset('uploads/admin/' . Auth::user()->image) : asset('uploads/admin/default.png') }}"
                            alt="Admin"
                            class="w-10 h-10 object-cover rounded-none border-2 border-blue-600 bg-white">
                    </div>
                </header>

                <div
                    class="bg-gradient-to-r from-zblue-dark to-zblue text-white p-6 sm:p-8 mb-8 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex items-center justify-between rounded-none relative overflow-hidden group">
                    <i data-lucide="sparkles"
                        class="absolute -top-6 -right-6 w-40 h-40 text-white opacity-10 group-hover:rotate-12 transition-transform duration-700"></i>

                    <div class="relative z-10">
                        <h2 class="text-2xl sm:text-3xl font-bold mb-2">Welcome back, Admin! 👋</h2>
                        <p class="text-white/80 text-sm sm:text-base font-medium">Here is the latest overview of your
                            cleaning services and bookings for today.</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">

                    <div
                        class="bg-zyellow hover:opacity-90 p-6 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 flex flex-col justify-center rounded-none">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-bold text-foreground uppercase tracking-wider">Total
                                Bookings</span>
                            <i data-lucide="calendar" class="w-5 h-5 text-foreground"></i>
                        </div>
                        <div class="text-3xl font-bold text-foreground">1,248</div>
                    </div>

                    <div
                        class="bg-zyellow hover:opacity-90 p-6 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 flex flex-col justify-center rounded-none">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-bold text-foreground uppercase tracking-wider">Active Staff</span>
                            <i data-lucide="users" class="w-5 h-5 text-foreground"></i>
                        </div>
                        <div class="text-3xl font-bold text-foreground">145</div>
                    </div>

                    <div
                        class="bg-zyellow hover:opacity-90 p-6 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 flex flex-col justify-center rounded-none">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-bold text-foreground uppercase tracking-wider">Pending
                                Tasks</span>
                            <i data-lucide="clock" class="w-5 h-5 text-foreground"></i>
                        </div>
                        <div class="text-3xl font-bold text-foreground">38</div>
                    </div>

                    <div
                        class="bg-zblue hover:bg-zblue-dark p-6 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 flex flex-col justify-center rounded-none">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-bold text-white/80 uppercase tracking-wider">Total Revenue</span>
                            <i data-lucide="dollar-sign" class="w-5 h-5 text-white"></i>
                        </div>
                        <div class="text-3xl font-bold text-white">$45,290</div>
                    </div>

                </div>

                <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 lg:gap-8">

                    <div class="bg-card border border-border shadow-sm rounded-none">
                        <div class="p-5 border-b border-border flex items-center justify-between">
                            <h3 class="font-bold text-lg text-foreground">Recent Bookings</h3>
                            <button class="text-sm text-zblue font-semibold hover:underline">View All</button>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm whitespace-nowrap">
                                <thead class="bg-muted text-muted-foreground">
                                    <tr>
                                        <th class="px-5 py-3 font-semibold">Client Name</th>
                                        <th class="px-5 py-3 font-semibold">Service Type</th>
                                        <th class="px-5 py-3 font-semibold">Status</th>
                                        <th class="px-5 py-3 font-semibold text-right">Amount</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border">
                                    <tr class="hover:bg-muted/50 transition-colors">
                                        <td class="px-5 py-4 font-medium text-foreground">Sarah Williams</td>
                                        <td class="px-5 py-4 text-muted-foreground">End of Tenancy</td>
                                        <td class="px-5 py-4"><span
                                                class="bg-green-100 text-green-700 px-2.5 py-1 text-[11px] font-bold uppercase rounded-none">Completed</span>
                                        </td>
                                        <td class="px-5 py-4 font-semibold text-right">$250.00</td>
                                    </tr>
                                    <tr class="hover:bg-muted/50 transition-colors">
                                        <td class="px-5 py-4 font-medium text-foreground">Michael Brown</td>
                                        <td class="px-5 py-4 text-muted-foreground">After Builder</td>
                                        <td class="px-5 py-4"><span
                                                class="bg-zyellow/20 text-yellow-700 px-2.5 py-1 text-[11px] font-bold uppercase rounded-none">Pending</span>
                                        </td>
                                        <td class="px-5 py-4 font-semibold text-right">$420.00</td>
                                    </tr>
                                    <tr class="hover:bg-muted/50 transition-colors">
                                        <td class="px-5 py-4 font-medium text-foreground">Emma Davies</td>
                                        <td class="px-5 py-4 text-muted-foreground">Regular Cleaning</td>
                                        <td class="px-5 py-4"><span
                                                class="bg-zblue/10 text-zblue px-2.5 py-1 text-[11px] font-bold uppercase rounded-none">In
                                                Progress</span></td>
                                        <td class="px-5 py-4 font-semibold text-right">$120.00</td>
                                    </tr>
                                    <tr class="hover:bg-muted/50 transition-colors">
                                        <td class="px-5 py-4 font-medium text-foreground">David Smith</td>
                                        <td class="px-5 py-4 text-muted-foreground">Commercial Office</td>
                                        <td class="px-5 py-4"><span
                                                class="bg-green-100 text-green-700 px-2.5 py-1 text-[11px] font-bold uppercase rounded-none">Completed</span>
                                        </td>
                                        <td class="px-5 py-4 font-semibold text-right">$850.00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-card border border-border shadow-sm rounded-none">
                        <div class="p-5 border-b border-border flex items-center justify-between">
                            <h3 class="font-bold text-lg text-foreground">Top Performing Staff</h3>
                            <button class="text-sm text-zblue font-semibold hover:underline">View All</button>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm whitespace-nowrap">
                                <thead class="bg-muted text-muted-foreground">
                                    <tr>
                                        <th class="px-5 py-3 font-semibold">Staff Info</th>
                                        <th class="px-5 py-3 font-semibold">Jobs Done</th>
                                        <th class="px-5 py-3 font-semibold">Rating</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border">
                                    <tr class="hover:bg-muted/50 transition-colors">
                                        <td class="px-5 py-4 flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 bg-zblue/10 text-zblue font-bold flex items-center justify-center rounded-none">
                                                JR</div>
                                            <div>
                                                <div class="font-medium text-foreground">Jessica Roberts</div>
                                                <div class="text-[11px] text-muted-foreground">Senior Cleaner</div>
                                            </div>
                                        </td>
                                        <td class="px-5 py-4 text-muted-foreground">42 Jobs</td>
                                        <td class="px-5 py-4">
                                            <div class="flex items-center gap-1 text-zyellow">
                                                <i data-lucide="star" class="w-3.5 h-3.5 fill-current"></i>
                                                <span class="text-foreground font-semibold text-xs ml-1">4.9</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-muted/50 transition-colors">
                                        <td class="px-5 py-4 flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 bg-zblue/10 text-zblue font-bold flex items-center justify-center rounded-none">
                                                AT</div>
                                            <div>
                                                <div class="font-medium text-foreground">Alex Turner</div>
                                                <div class="text-[11px] text-muted-foreground">Team Lead</div>
                                            </div>
                                        </td>
                                        <td class="px-5 py-4 text-muted-foreground">38 Jobs</td>
                                        <td class="px-5 py-4">
                                            <div class="flex items-center gap-1 text-zyellow">
                                                <i data-lucide="star" class="w-3.5 h-3.5 fill-current"></i>
                                                <span class="text-foreground font-semibold text-xs ml-1">4.8</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-muted/50 transition-colors">
                                        <td class="px-5 py-4 flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 bg-zblue/10 text-zblue font-bold flex items-center justify-center rounded-none">
                                                LM</div>
                                            <div>
                                                <div class="font-medium text-foreground">Lisa Martin</div>
                                                <div class="text-[11px] text-muted-foreground">Commercial Expert</div>
                                            </div>
                                        </td>
                                        <td class="px-5 py-4 text-muted-foreground">31 Jobs</td>
                                        <td class="px-5 py-4">
                                            <div class="flex items-center gap-1 text-zyellow">
                                                <i data-lucide="star" class="w-3.5 h-3.5 fill-current"></i>
                                                <span class="text-foreground font-semibold text-xs ml-1">5.0</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-muted/50 transition-colors">
                                        <td class="px-5 py-4 flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 bg-zblue/10 text-zblue font-bold flex items-center justify-center rounded-none">
                                                PK</div>
                                            <div>
                                                <div class="font-medium text-foreground">Paul King</div>
                                                <div class="text-[11px] text-muted-foreground">Deep Clean Specialist
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-5 py-4 text-muted-foreground">27 Jobs</td>
                                        <td class="px-5 py-4">
                                            <div class="flex items-center gap-1 text-zyellow">
                                                <i data-lucide="star" class="w-3.5 h-3.5 fill-current"></i>
                                                <span class="text-foreground font-semibold text-xs ml-1">4.7</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>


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
