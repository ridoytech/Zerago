@extends('backend.layouts.layout')

@section('page_title', 'Manage Locations')

@section('content')

    {{-- Flash Message --}}
    @if (session('success'))
        <div id="toastMessage"
            class="fixed top-5 right-5 z-[9999] flex items-center gap-4 bg-card border-l-4 border-blue-600 shadow-2xl p-4 min-w-[300px] max-w-[90vw] animate-slide-left-toast">
            <div class="bg-blue-50 p-2"><i data-lucide="check-circle" class="w-6 h-6 text-blue-600"></i></div>
            <div class="flex-1">
                <h4 class="font-black text-sm uppercase">Success</h4>
                <p class="text-xs font-bold text-muted-foreground">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 pb-6 border-b border-border gap-4">
        <div>
            <h2 class="text-2xl font-black uppercase tracking-tighter text-blue-600">Branch Locations</h2>
            <p class="text-xs font-bold text-muted-foreground mt-1">Manage all your branch office information.</p>
        </div>
        <a href="{{ route('admin.location.add') }}"
            class="flex items-center justify-center gap-2 bg-blue-600 text-white px-6 py-3.5 font-bold text-sm uppercase hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/20 rounded-none">
            <i data-lucide="plus-circle" class="w-4 h-4"></i> Add New Location
        </a>
    </div>

    {{-- Location Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        @forelse($locations as $loc)
            {{-- Card: left map thumbnail | right details --}}
            <div
                class="bg-card border border-border hover:border-blue-600 hover:shadow-xl transition-all group flex flex-col rounded-none overflow-hidden">

                {{-- Top row: map + info+actions --}}
                <div class="flex gap-0 flex-1">

                    {{-- Map thumbnail with padding --}}
                    <div class="w-[150px] shrink-0 relative bg-slate-100 p-2">
                        <div class="relative w-full h-full overflow-hidden rounded-sm">
                            @if (!empty($loc->map_link))
                                <iframe src="{{ $loc->map_link }}" class="w-full h-full border-0 pointer-events-none"
                                    loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
                                {{-- Clickable overlay --}}
                                <a href="{{ $loc->map_link }}" target="_blank"
                                    class="absolute inset-0 z-10 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 bg-blue-600/20 backdrop-blur-[1px]">
                                    <span
                                        class="bg-blue-600 text-white text-[9px] font-black uppercase tracking-widest px-3 py-1.5 shadow-lg flex items-center gap-1.5">
                                        <i data-lucide="external-link" class="w-3 h-3"></i> Open
                                    </span>
                                </a>
                            @else
                                <a href="https://www.google.com/maps/search/{{ urlencode(($loc->address ?? '') . ' ' . ($loc->city_name ?? '')) }}"
                                    target="_blank"
                                    class="w-full h-full flex flex-col items-center justify-center gap-2 bg-blue-50 hover:bg-blue-100 transition-colors">
                                    <div
                                        class="bg-blue-600 text-white rounded-full w-10 h-10 flex items-center justify-center shadow-md">
                                        <i data-lucide="map-pin" class="w-5 h-5"></i>
                                    </div>
                                    <span class="text-[9px] font-bold uppercase tracking-widest text-blue-500">View
                                        Map</span>
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Info + action buttons --}}
                    <div class="flex-1 flex flex-col min-w-0 border-l border-border">

                        {{-- Info --}}
                        <div class="flex-1 p-4">
                            <h3
                                class="text-base font-black mb-2 uppercase text-foreground group-hover:text-blue-600 transition-colors leading-tight truncate">
                                {{ $loc->city_name }}</h3>
                            <p class="text-[9px] font-black uppercase tracking-widest text-blue-600 mb-3">
                                {{ $loc->branch_name }}</p>

                            <div class="space-y-1.5">
                                <div class="flex items-center gap-2 text-xs font-bold text-muted-foreground">
                                    <i data-lucide="phone" class="w-3.5 h-3.5 text-blue-500 shrink-0"></i>
                                    <span class="truncate">{{ $loc->phone }}</span>
                                </div>
                                <div class="flex items-center gap-2 text-xs font-bold text-muted-foreground">
                                    <i data-lucide="mail" class="w-3.5 h-3.5 text-blue-500 shrink-0"></i>
                                    <span class="truncate">{{ $loc->email }}</span>
                                </div>
                                <div class="flex items-start gap-2 text-xs font-bold text-muted-foreground">
                                    <i data-lucide="map" class="w-3.5 h-3.5 text-blue-500 shrink-0 mt-0.5"></i>
                                    <span class="line-clamp-2">{{ Str::limit($loc->address, 55) }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Action buttons — under info, not under map --}}
       


                        <div class="grid grid-cols-3 gap-1 pt-3 mb-2 border-t border-border mt-auto">
                            <a href="{{ route('admin.location.view', $loc->id) }}" title="View Blog"
                                class="flex items-center justify-center py-2.5 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-800 transition-all active:scale-90 rounded-none group/btn">
                                <i data-lucide="eye"
                                    class="w-[18px] h-[18px] group-hover/btn:scale-110 transition-transform"></i>
                            </a>

                            <a href="{{ route('admin.location.edit', $loc->id) }}" title="Edit Location"
                                class="flex items-center justify-center py-2.5 bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-800 transition-all active:scale-90 rounded-none group/btn">
                                <i data-lucide="edit"
                                    class="w-[18px] h-[18px] group-hover/btn:scale-110 transition-transform"></i>
                            </a>

                            <button type="button" onclick="openDeleteModal('{{ route('admin.location.delete', $loc->id) }}')"
                                title="Delete Location"
                                class="flex items-center justify-center py-2.5 bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-800 transition-all active:scale-90 rounded-none group/btn">
                                <i data-lucide="trash-2"
                                    class="w-[18px] h-[18px] group-hover/btn:scale-110 transition-transform"></i>
                            </button>
                        </div>


                    </div>
                </div>

            </div>

        @empty
            <div class="col-span-full py-20 text-center border-2 border-dashed border-border bg-blue-50/30">
                <i data-lucide="map-off" class="w-16 h-16 mx-auto text-blue-200 mb-4"></i>
                <h3 class="font-black text-xl text-muted-foreground uppercase mb-1">No Locations Found</h3>
                <p class="text-xs font-bold text-muted-foreground">Add your first branch location to get started.</p>
            </div>
        @endforelse
    </div>

    {{-- Delete Modal --}}
    <div id="deleteModal"
        class="hidden fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div class="bg-card w-full max-w-sm p-8 border-t-4 border-red-600 shadow-2xl text-center rounded-none">
            <div class="mx-auto flex items-center justify-center h-16 w-16 bg-red-50 border-2 border-red-500 mb-6">
                <i data-lucide="alert-triangle" class="h-8 w-8 text-red-600"></i>
            </div>
            <h3 class="text-xl font-black mb-2 uppercase">Are you sure?</h3>
            <p class="text-sm font-bold text-muted-foreground mb-8">This location record will be deleted permanently.</p>
            <div class="flex gap-4">
                <button onclick="closeDeleteModal()"
                    class="w-full py-3 font-bold text-sm uppercase bg-muted hover:bg-border transition-all">Cancel</button>
                <a href="#" id="confirmDeleteBtn"
                    class="w-full py-3 font-bold text-sm uppercase bg-red-600 text-white hover:bg-red-700 transition-all">Delete</a>
            </div>
        </div>
    </div>

    <style>
        @keyframes slideLeftToast {
            from {
                transform: translateX(110%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .animate-slide-left-toast {
            animation: slideLeftToast 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>

    <script>
        lucide.createIcons();

        function openDeleteModal(url) {
            document.getElementById('confirmDeleteBtn').href = url;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        setTimeout(() => {
            const toast = document.getElementById('toastMessage');
            if (toast) {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(110%)';
                setTimeout(() => toast.remove(), 400);
            }
        }, 4000);
    </script>

@endsection
