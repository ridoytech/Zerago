@extends('backend.layouts.layout')

@section('page_title', 'Create Premium Service')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />

<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4 mt-2">
    <div>
        <h2 class="text-2xl font-black uppercase text-blue-600 tracking-wide">ADD NEW SERVICE</h2>
        <p class="text-sm text-gray-500 mt-1">Build a rich service page with dynamic sections and rich-text content.</p>
    </div>
    
    <div>
        <a href="{{ route('admin.services') }}" class="w-full sm:w-auto flex items-center justify-center gap-2 bg-gray-100 text-gray-700 px-5 py-2.5 font-bold text-sm hover:bg-gray-200 transition-colors rounded shadow-sm border border-gray-200">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> BACK TO LIST
        </a>
    </div>
</div>

<hr class="border-gray-200 mb-8">

<form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data" id="serviceForm">
    @csrf
    
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8 mb-8">
        <div class="flex items-center gap-2 mb-6 pb-3 border-b border-gray-100">
            <i data-lucide="settings" class="w-5 h-5 text-blue-500"></i>
            <h2 class="text-base font-bold text-gray-900 uppercase">Core Service Settings</h2>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Service Name <span class="text-red-500">*</span></label>
                    <select name="service_name" required class="w-full bg-white border border-gray-300 px-4 py-2.5 text-sm rounded-md focus:ring-2 focus:ring-blue-500 outline-none text-gray-700">
                        <option value="">-- Choose Target Service --</option>
                        <option value="Residential Cleaning">Residential Cleaning</option>
                        <option value="Commercial Cleaning">Commercial Cleaning</option>
                        <option value="End of Tenancy Cleaning">End of Tenancy Cleaning</option>
                        <option value="Carpet Cleaning">Carpet Cleaning</option>
                    </select>
                </div>
                
                <div>
                    <label class="block mb-2 text-sm font-bold text-gray-700">Main Service Description</label>
                    <div class="bg-white border border-gray-300 rounded-md overflow-hidden">
                        <div id="mainEditor" class="min-h-[150px]"></div>
                    </div>
                    <input type="hidden" name="service_description" id="mainDescriptionInput">
                </div>
            </div>

            <div class="lg:col-span-1">
                <label class="block mb-2 text-sm font-bold text-gray-700">Service Main Image <span class="text-red-500">*</span></label>
                <div class="relative w-full h-64 border-2 border-dashed border-gray-300 rounded-lg bg-gray-50 flex flex-col items-center justify-center overflow-hidden group">
                    <img id="mainImagePreview" class="absolute inset-0 w-full h-full object-cover hidden z-10">
                    <div id="mainImagePlaceholder" class="flex flex-col items-center justify-center text-gray-400">
                        <i data-lucide="image-plus" class="w-10 h-10 mb-2"></i>
                        <span class="text-xs font-bold uppercase">Upload Main Image</span>
                    </div>
                    <input type="file" name="main_image" onchange="previewMainImage(this)" required accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer z-20">
                    <button type="button" id="removeMainImgBtn" onclick="removeMainImage()" class="hidden absolute top-3 right-3 bg-red-500 text-white p-1.5 rounded shadow-lg z-30 hover:bg-red-600 transition-colors">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-[#f8fafc] border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-gray-200 pb-4 mb-6 gap-4">
            <div>
                <h2 class="text-base font-bold text-gray-900 uppercase">Additional Dynamic Sections</h2>
                <p class="text-xs text-gray-500 mt-1">Add unlimited rich-content blocks below the main service.</p>
            </div>
            <button type="button" onclick="addNewSection()" class="flex items-center gap-2 bg-white text-blue-600 border border-blue-200 px-4 py-2 font-bold text-xs uppercase hover:bg-blue-50 transition-colors rounded shadow-sm">
                <i data-lucide="plus-circle" class="w-4 h-4"></i> Add Extra Section
            </button>
        </div>

        <div id="dynamicSectionsContainer" class="space-y-6">
            </div>
    </div>

    <div class="flex justify-end mt-8 pt-6 border-t border-gray-200">
        <button type="submit" class="w-full sm:w-auto bg-blue-600 text-white py-4 px-12 font-bold text-sm uppercase hover:bg-blue-700 transition-all rounded shadow-lg flex items-center justify-center gap-3">
            <i data-lucide="save" class="w-5 h-5"></i> Compile & Publish Service
        </button>
    </div>
</form>

<template id="sectionTemplate">
    <div class="section-row bg-white border border-gray-200 rounded-lg p-6 relative shadow-sm hover:shadow-md transition-shadow group">
        <button type="button" onclick="removeSection(this)" class="absolute top-4 right-4 text-gray-400 hover:text-red-500 bg-gray-50 hover:bg-red-50 p-2 rounded transition-colors border border-gray-100">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 pr-4">
            <div class="lg:col-span-3 space-y-6">
                <div>
                    <label class="block mb-2 text-xs font-bold text-gray-600 uppercase">Extra Section Title</label>
                    <input type="text" name="sections[INDEX][title]" placeholder="e.g. Benefits of Deep Cleaning" class="w-full bg-white border border-gray-300 px-4 py-2.5 text-sm rounded focus:ring-2 focus:ring-blue-500 outline-none text-gray-700">
                </div>
                <div>
                    <label class="block mb-2 text-xs font-bold text-gray-600 uppercase">Extra Section Content</label>
                    <div class="bg-white border border-gray-300 rounded-md overflow-hidden">
                        <div id="editor-INDEX" class="extra-editor min-h-[120px]"></div>
                    </div>
                    <input type="hidden" name="sections[INDEX][description]" class="extra-desc-input">
                </div>
            </div>

            <div class="lg:col-span-1 flex flex-col items-center justify-center pt-6 lg:pt-0">
                <label class="block mb-2 text-xs font-bold text-gray-600 uppercase text-center w-full tracking-wide">Section Image</label>
                <div class="relative w-full h-40 border-2 border-dashed border-gray-300 rounded bg-gray-50 flex flex-col items-center justify-center overflow-hidden">
                    <img class="extra-preview-img absolute inset-0 w-full h-full object-cover hidden z-10">
                    <div class="extra-placeholder flex flex-col items-center justify-center text-gray-400 pointer-events-none">
                        <i data-lucide="image" class="w-6 h-6 mb-1"></i>
                        <span class="text-[9px] font-bold uppercase">Upload Image</span>
                    </div>
                    <input type="file" name="sections[INDEX][image]" onchange="previewExtraImage(this)" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer z-20">
                    <button type="button" onclick="removeExtraImage(this)" class="remove-extra-btn hidden absolute top-2 right-2 bg-red-500 text-white p-1 rounded z-30 hover:bg-red-600 transition-colors shadow-md">
                        <i data-lucide="trash" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

<style>
    .ql-toolbar.ql-snow { border: none !important; border-bottom: 1px solid #e5e7eb !important; background: #f9fafb; padding: 10px !important; }
    .ql-container.ql-snow { border: none !important; }
    .ql-editor { padding: 15px !important; font-family: 'Inter', sans-serif; }
</style>

<script>
    lucide.createIcons();

    // 1. MAIN IMAGE HANDLERS
    function previewMainImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('mainImagePreview').src = e.target.result;
                document.getElementById('mainImagePreview').classList.remove('hidden');
                document.getElementById('mainImagePlaceholder').classList.add('hidden');
                document.getElementById('removeMainImgBtn').classList.remove('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeMainImage() {
        const input = document.querySelector('input[name="main_image"]');
        input.value = '';
        document.getElementById('mainImagePreview').src = '';
        document.getElementById('mainImagePreview').classList.add('hidden');
        document.getElementById('mainImagePlaceholder').classList.remove('hidden');
        document.getElementById('removeMainImgBtn').classList.add('hidden');
    }

    // 2. QUILL EDITOR INITIALIZATION (MAIN)
    const toolbarOptions = [
        ['bold', 'italic', 'underline'],
        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
        ['link', 'clean']
    ];

    const mainQuill = new Quill('#mainEditor', {
        theme: 'snow',
        placeholder: 'Provide the core description for this service...',
        modules: { toolbar: toolbarOptions }
    });

    // 3. DYNAMIC REPEATER LOGIC
    let sectionIndex = 0;
    const quillInstances = {}; // Store extra editors by index

    function addNewSection() {
        const container = document.getElementById('dynamicSectionsContainer');
        const template = document.getElementById('sectionTemplate').innerHTML;
        
        let newRowHtml = template.replace(/INDEX/g, sectionIndex);
        container.insertAdjacentHTML('beforeend', newRowHtml);
        
        // Initialize Quill for this new section
        const editorId = `#editor-${sectionIndex}`;
        quillInstances[sectionIndex] = new Quill(editorId, {
            theme: 'snow',
            placeholder: 'Detail content for this section...',
            modules: { toolbar: toolbarOptions }
        });
        
        sectionIndex++;
        lucide.createIcons();
    }

    function removeSection(button) {
        const row = button.closest('.section-row');
        row.remove();
    }

    // 4. EXTRA IMAGE HANDLERS
    function previewExtraImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            const row = input.closest('.section-row');
            const previewImg = row.querySelector('.extra-preview-img');
            const placeholder = row.querySelector('.extra-placeholder');
            const removeBtn = row.querySelector('.remove-extra-btn');
            
            reader.onload = e => {
                previewImg.src = e.target.result;
                previewImg.classList.remove('hidden');
                placeholder.classList.add('hidden');
                removeBtn.classList.remove('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeExtraImage(button) {
        const row = button.closest('.section-row');
        const input = row.querySelector('input[type="file"]');
        input.value = '';
        row.querySelector('.extra-preview-img').classList.add('hidden');
        row.querySelector('.extra-placeholder').classList.remove('hidden');
        button.classList.add('hidden');
    }

    // 5. FORM SUBMISSION SYNC
    const form = document.getElementById('serviceForm');
    form.onsubmit = function(e) {
        // Sync main description
        document.getElementById('mainDescriptionInput').value = mainQuill.root.innerHTML;

        // Sync all extra descriptions
        const rows = document.querySelectorAll('.section-row');
        rows.forEach(row => {
            const nameAttr = row.querySelector('input[type="text"]').name; // e.g., sections[0][title]
            const index = nameAttr.match(/\[(\d+)\]/)[1]; // Extract index e.g., 0
            
            if(quillInstances[index]) {
                row.querySelector('.extra-desc-input').value = quillInstances[index].root.innerHTML;
            }
        });
    };

    // Auto-add one row on page load
    document.addEventListener('DOMContentLoaded', () => {
        addNewSection();
    });
</script>
@endsection