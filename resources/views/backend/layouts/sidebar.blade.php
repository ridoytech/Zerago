<aside id="sidebar"
    class="hidden lg:flex w-full lg:w-64 bg-card border-r border-border flex-col p-6 gap-2 fixed inset-0 lg:inset-y-0 lg:left-0 z-[60] lg:z-40 lg:relative rounded-none">

    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-zblue flex items-center justify-center rounded-none">
                <div class="w-4 h-4 border-2 border-white rotate-45"></div>
            </div>
            <span class="text-xl font-bold tracking-tight text-zblue">Zerago Admin</span>
        </div>

        <button id="closeSidebarBtn"
            class="lg:hidden p-2 bg-muted text-muted-foreground hover:text-foreground transition-colors rounded-none">
            <i data-lucide="x" class="w-6 h-6"></i>
        </button>
    </div>

    <nav class="flex flex-col gap-1">

        <a href="{{ route('admin.dashboard') }}"
            class="flex items-center gap-3 px-4 py-3.5 lg:py-3 text-sm font-medium rounded-none transition-colors {{ request()->routeIs('admin.dashboard') ? 'text-white bg-zblue hover:bg-zblue-dark' : 'text-muted-foreground hover:bg-muted hover:text-zblue' }}">
            <i data-lucide="layout-grid" class="w-5 h-5 lg:w-4 lg:h-4"></i>Dashboard
        </a>

        <a href="{{ route('admin.services') }}"
            class="flex items-center gap-3 px-4 py-3.5 lg:py-3 text-sm font-medium rounded-none transition-colors {{ request()->routeIs('admin.services*') ? 'text-white bg-zblue hover:bg-zblue-dark' : 'text-muted-foreground hover:bg-muted hover:text-zblue' }}">
            <i data-lucide="calendar-check" class="w-5 h-5 lg:w-4 lg:h-4"></i>Services
        </a>



        {{-- Gallery Dropdown Group --}}
        <div class="flex flex-col gap-1" id="galleryDropdownGroup">
            {{-- Main Gallery Trigger --}}
            <button onclick="toggleDropdown('galleryDropdown')"
                class="w-full flex items-center justify-between px-4 py-3.5 lg:py-3 text-sm font-medium rounded-none transition-all group {{ request()->routeIs('admin.gallery*') || request()->routeIs('admin.before-after*') ? 'text-white bg-zblue shadow-lg shadow-zblue/20' : 'text-muted-foreground hover:bg-muted hover:text-zblue' }}">
                <div class="flex items-center gap-3">
                    <i data-lucide="images" class="w-5 h-5 lg:w-4 lg:h-4"></i>
                    <span>Gallery</span>
                </div>
                <i data-lucide="chevron-right" id="galleryArrow"
                    class="w-4 h-4 transition-transform duration-300 {{ request()->routeIs('admin.gallery*') || request()->routeIs('admin.before-after*') ? 'rotate-90' : '' }}"></i>
            </button>

            {{-- Sub-menu items --}}
            <div id="galleryDropdown"
                class="{{ request()->routeIs('admin.gallery*') || request()->routeIs('admin.before-after*') ? '' : 'hidden' }} flex flex-col gap-1 pl-4 mt-1 overflow-hidden transition-all duration-300">

                <a href="{{ route('admin.gallery.main') }}"
                    class="flex items-center gap-3 px-4 py-3 lg:py-2.5 text-xs font-bold uppercase tracking-wider transition-colors rounded-none {{ request()->routeIs('admin.gallery*') ? 'text-zblue bg-blue-50 border-r-4 border-zblue' : 'text-muted-foreground hover:text-zblue hover:bg-muted' }}">
                    <i data-lucide="image" class="w-4 h-4"></i>Main Gallery
                </a>

                <a href="{{ route('admin.before-after.index') }}"
                    class="flex items-center gap-3 px-4 py-3 lg:py-2.5 text-xs font-bold uppercase tracking-wider transition-colors rounded-none {{ request()->routeIs('admin.before-after*') ? 'text-zblue bg-blue-50 border-r-4 border-zblue' : 'text-muted-foreground hover:text-zblue hover:bg-muted' }}">
                    <i data-lucide="split-square-horizontal" class="w-4 h-4"></i>After Before
                </a>

            </div>
        </div>



        <a href="{{ route('admin.testimonial.written') }}"
            class="flex items-center gap-3 px-4 py-3.5 lg:py-3 text-sm font-medium rounded-none transition-all {{ request()->routeIs('admin.testimonial.written*') ? 'text-white bg-zblue shadow-lg shadow-zblue/20' : 'text-muted-foreground hover:bg-muted hover:text-zblue' }}">
            <i data-lucide="message-square-quote" class="w-5 h-5 lg:w-4 lg:h-4"></i>
            <span>Testimonials</span>
        </a>

        <a href="{{ route('admin.blog.index') }}"
            class="flex items-center gap-3 px-4 py-3.5 lg:py-3 text-sm font-medium rounded-none transition-all {{ request()->routeIs('admin.blog*') ? 'text-white bg-zblue shadow-lg shadow-zblue/20' : 'text-muted-foreground hover:bg-muted hover:text-zblue' }}">
            <i data-lucide="newspaper" class="w-5 h-5 lg:w-4 lg:h-4"></i>

            <span>Blogs</span>
        </a>


        <a href="{{ route('admin.faq.index') }}"
            class="flex items-center gap-3 px-4 py-3.5 lg:py-3 text-sm font-medium rounded-none transition-all {{ request()->routeIs('admin.faq*') ? 'text-white bg-zblue shadow-lg shadow-zblue/20' : 'text-muted-foreground hover:bg-muted hover:text-zblue' }}">
            <i data-lucide="help-circle" class="w-5 h-5 lg:w-4 lg:h-4"></i>

            <span>FAQ</span>
        </a>


        <a href="{{ route('admin.location.index') }}"
            class="flex items-center gap-3 px-4 py-3.5 lg:py-3 text-sm font-medium rounded-none transition-all {{ request()->routeIs('admin.location*') ? 'text-white bg-zblue shadow-lg shadow-zblue/20' : 'text-muted-foreground hover:bg-muted hover:text-zblue' }}">
            <i data-lucide="map-pin" class="w-5 h-5 lg:w-4 lg:h-4"></i>

            <span>Locations</span>
        </a>

        <a href="{{ route('admin.video') }}"
            class="flex items-center gap-3 px-4 py-3.5 lg:py-3 text-sm font-medium rounded-none transition-all {{ request()->routeIs('admin.video*') ? 'text-white bg-zblue shadow-lg shadow-zblue/20' : 'text-muted-foreground hover:bg-muted hover:text-zblue' }}">
            <i data-lucide="video" class="w-5 h-5 lg:w-4 lg:h-4"></i>

            <span>Videos</span>
        </a>




    </nav>



    <div class="mt-auto border-t-2 border-border bg-card">

        <a href="{{ route('admin.settings') }}"
            class="flex items-center gap-3 px-6 py-4 text-sm font-black uppercase text-muted-foreground hover:text-blue-600 hover:bg-blue-50/50 transition-all group">
            <i data-lucide="settings" class="w-5 h-5 group-hover:rotate-90 transition-transform duration-500"></i>
            <span>Settings</span>
        </a>

        <a href="{{ route('admin.logout') }}"
            class="flex items-center gap-3 px-6 py-4 text-sm font-black uppercase text-red-500 hover:text-white hover:bg-red-600 transition-all group">
            <i data-lucide="log-out" class="w-5 h-5 group-hover:-translate-x-1 transition-transform"></i>
            <span>Logout</span>
        </a>

    </div>


</aside>



{{-- JavaScript for Dropdown Toggle --}}
<script>
    function toggleDropdown(id) {
        const dropdown = document.getElementById(id);
        const arrow = document.getElementById('galleryArrow');

        // Toggle the hidden class
        dropdown.classList.toggle('hidden');

        // Rotate arrow icon
        if (dropdown.classList.contains('hidden')) {
            arrow.classList.remove('rotate-90');
        } else {
            arrow.classList.add('rotate-90');
        }
    }
</script>
