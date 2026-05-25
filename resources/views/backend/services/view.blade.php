@extends('backend.layouts.layout')

@section('page_title', 'Service Details')

@section('content')

<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 pb-4 border-b border-gray-200 gap-4 mt-2">
    <div>
        <h2 class="text-2xl sm:text-3xl font-black uppercase text-blue-600 tracking-tighter">Service Details</h2>
        <p class="text-sm text-gray-500 mt-1">Full overview of the core service and its extra sections.</p>
    </div>
    
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.services') }}" class="flex items-center justify-center gap-2 bg-gray-100 text-gray-700 px-5 py-2.5 font-bold text-sm hover:bg-gray-200 transition-colors rounded-none border border-gray-200 uppercase">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Back
        </a>
        <a href="{{ route('admin.services.edit', $service->id) }}" class="flex items-center justify-center gap-2 bg-blue-600 text-white px-6 py-2.5 font-bold text-sm hover:bg-blue-700 transition-colors rounded-none shadow-sm shadow-blue-600/20 uppercase">
            <i data-lucide="edit-3" class="w-4 h-4"></i> Edit Service
        </a>
    </div>
</div>

<div class="bg-white border-2 border-gray-200 rounded-none mb-10 overflow-hidden relative">
    <div class="absolute top-0 left-0 w-full h-1 bg-blue-600"></div>
    
    <div class="p-4 bg-gray-50/80 border-b border-gray-200 flex items-center gap-2">
        <div class="bg-blue-100 p-1.5">
            <i data-lucide="layers" class="w-4 h-4 text-blue-600"></i>
        </div>
        <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider">Core Information</h3>
    </div>
    
    <div class="flex flex-col md:flex-row">
        <div class="w-full md:w-1/3 lg:w-1/4 p-6 border-b md:border-b-0 md:border-r border-gray-200 flex items-center justify-center bg-white">
            @if($service->image)
                <div class="border border-gray-200 bg-gray-50 p-2 w-full">
                    <img src="{{ asset('uploads/services/'.$service->image) }}" class="w-full h-auto object-contain" alt="{{ $service->service_name }}">
                </div>
            @else
                <div class="w-full h-48 bg-gray-50 border-2 border-dashed border-gray-300 flex flex-col items-center justify-center text-gray-400">
                    <i data-lucide="image-off" class="w-8 h-8 mb-2 text-gray-300"></i>
                    <span class="text-[10px] font-black uppercase tracking-widest text-gray-400">No Image</span>
                </div>
            @endif
        </div>
        
        <div class="w-full md:w-2/3 lg:w-3/4 p-6 sm:p-8 flex flex-col justify-center">
            <h2 class="text-2xl sm:text-3xl font-black text-gray-900 mb-6 uppercase tracking-tight">{{ $service->service_name }}</h2>
            
            <div class="bg-gray-50/50 p-5 border-l-4 border-blue-600">
                <h4 class="text-[10px] font-black text-gray-500 uppercase tracking-widest mb-3">Service Description</h4>
                <div class="quill-content text-sm text-gray-700 leading-relaxed">
                    @if(!empty($service->service_description))
                        {!! $service->service_description !!}
                    @else
                        <p class="text-gray-400 italic font-bold">No description provided.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mb-10">
    <div class="flex items-center gap-2 mb-6">
        <div class="bg-blue-100 p-1.5">
            <i data-lucide="blocks" class="w-4 h-4 text-blue-600"></i>
        </div>
        <h3 class="text-base font-black text-gray-900 uppercase tracking-wide">Additional Sections</h3>
    </div>

    @if(!empty($service->extra_details) && is_array($service->extra_details) && count($service->extra_details) > 0)
        <div class="space-y-4">
            @foreach($service->extra_details as $index => $detail)
                <div class="bg-white border border-gray-200 rounded-none flex flex-col sm:flex-row overflow-hidden hover:border-blue-300 transition-colors group">
                    
                    @if(!empty($detail['image']))
                        <div class="w-full sm:w-48 h-48 sm:h-auto border-b sm:border-b-0 sm:border-r border-gray-200 bg-gray-50 p-3 shrink-0 flex items-center justify-center">
                            <img src="{{ asset('uploads/services/details/'.$detail['image']) }}" class="max-w-full max-h-full object-cover border border-gray-200 group-hover:shadow-sm transition-shadow" alt="Extra Section Image">
                        </div>
                    @endif
                    
                    <div class="p-6 flex-1 bg-white">
                        @if(!empty($detail['title']))
                            <h4 class="text-base font-black text-gray-900 mb-3 uppercase tracking-tight">{{ $detail['title'] }}</h4>
                        @endif
                        
                        <div class="quill-content text-sm text-gray-600 leading-relaxed">
                            @if(!empty($detail['description']))
                                {!! $detail['description'] !!}
                            @else
                                <p class="text-gray-400 italic font-bold">No content available.</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-blue-50/30 border-2 border-dashed border-gray-300 py-16 flex flex-col items-center justify-center">
            <div class="bg-white p-3 border border-gray-200 mb-4 shadow-sm">
                <i data-lucide="layout-grid" class="w-8 h-8 text-blue-400"></i>
            </div>
            <h3 class="text-sm font-black text-gray-700 uppercase tracking-wider mb-2">No Extra Sections</h3>
            <p class="text-xs font-bold text-gray-500 mb-5">This service doesn't have any additional details blocks.</p>
            <a href="{{ route('admin.services.edit', $service->id) }}" class="bg-white border border-gray-300 text-blue-600 hover:bg-blue-50 hover:border-blue-300 px-5 py-2 text-xs font-black uppercase transition-colors flex items-center gap-2 shadow-sm">
                <i data-lucide="plus" class="w-3 h-3"></i> Add Sections
            </a>
        </div>
    @endif
</div>

<style>
    .quill-content p { margin-bottom: 0.75em; }
    .quill-content ul { list-style-type: disc; margin-left: 1.5em; margin-bottom: 0.75em; color: #4b5563; }
    .quill-content ol { list-style-type: decimal; margin-left: 1.5em; margin-bottom: 0.75em; color: #4b5563; }
    .quill-content a { color: #2563eb; font-weight: bold; text-decoration: none; border-bottom: 1px solid #2563eb; transition: all 0.2s;}
    .quill-content a:hover { color: #1d4ed8; border-bottom-color: #1d4ed8; }
    .quill-content strong, .quill-content b { font-weight: 900; color: #111827; }
</style>

<script>
    lucide.createIcons();
</script>

@endsection