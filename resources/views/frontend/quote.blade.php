@extends('layouts.app')

@section('title', 'Book a Service')

@section('content')

<main class="bg-gray-50 min-h-screen py-10 lg:py-16 font-sans">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="bg-white border border-gray-200 rounded-none p-6 mb-8 shadow-sm flex items-center justify-between overflow-x-auto gap-4 hide-scrollbar" id="stepIndicatorContainer">
            </div>

        <div class="flex flex-col lg:flex-row gap-8 items-start transition-all duration-500">
            
            <div id="formContainer" class="w-full lg:w-2/3 bg-white border border-gray-200 rounded-none p-8 sm:p-12 shadow-sm relative transition-all duration-500 mx-auto">
                <form id="bookingForm" onsubmit="event.preventDefault();">
                    
                    {{-- STEP 1: SERVICE (Common) --}}
                    <div class="step-pane" id="step-service">
                        <div class="mb-10 text-center border-b border-gray-100 pb-8">
                            <h1 class="text-3xl sm:text-4xl font-black text-blue-600 mb-3 tracking-tight uppercase">Book Your Cleaning Service</h1>
                            <p class="text-gray-500 text-sm font-bold uppercase tracking-wider">Let's start with your location and service type</p>
                        </div>
                        
                        <div class="space-y-8 max-w-2xl mx-auto">
                            <div>
                                <label class="block text-sm font-black text-gray-900 mb-3 uppercase tracking-wider">Service Location <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <select class="w-full bg-white border-2 border-gray-200 rounded-none px-4 py-3.5 text-sm text-gray-900 font-bold appearance-none focus:outline-none focus:border-blue-600 transition-colors cursor-pointer">
                                        <option value="Chelmsford" selected>Chelmsford</option>
                                        <option value="Colchester">Colchester</option>
                                        <option value="Ipswich">Ipswich</option>
                                    </select>
                                    <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-blue-600">
                                        <i data-lucide="chevron-down" class="h-5 w-5"></i>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500 mt-2 font-bold">We service major areas including Chelmsford, Colchester, Ipswich, and surrounding districts.</p>
                            </div>

                            <div>
                                <label class="block text-sm font-black text-gray-900 mb-3 uppercase tracking-wider">Select the type of service you require <span class="text-red-500">*</span></label>
                                <div class="space-y-3">
                                    <label class="relative flex items-center gap-4 p-5 bg-white border-2 border-gray-200 rounded-none cursor-pointer hover:border-blue-600 transition-colors group">
                                        <input type="radio" name="service_type" value="End Of Tenancy Cleaning" data-flow="normal" class="w-5 h-5 text-blue-600 focus:ring-0 border-gray-300 rounded-none" checked>
                                        <span class="text-gray-900 font-bold text-sm group-hover:text-blue-600 transition-colors">End Of Tenancy Cleaning</span>
                                    </label>
                                    
                                    <label class="relative flex items-center gap-4 p-5 bg-white border-2 border-gray-200 rounded-none cursor-pointer hover:border-blue-600 transition-colors group">
                                        <input type="radio" name="service_type" value="After Builder Cleaning" data-flow="normal" class="w-5 h-5 text-blue-600 focus:ring-0 border-gray-300 rounded-none">
                                        <span class="text-gray-900 font-bold text-sm group-hover:text-blue-600 transition-colors">After Builder Cleaning</span>
                                    </label>

                                    <label class="relative flex items-center gap-4 p-5 bg-white border-2 border-gray-200 rounded-none cursor-pointer hover:border-blue-600 transition-colors group">
                                        <input type="radio" name="service_type" value="One-Off/Deep Cleaning" data-flow="normal" class="w-5 h-5 text-blue-600 focus:ring-0 border-gray-300 rounded-none">
                                        <span class="text-gray-900 font-bold text-sm group-hover:text-blue-600 transition-colors">One-Off/Deep Cleaning</span>
                                    </label>

                                    <label class="relative flex items-center gap-4 p-5 bg-blue-50/50 border-2 border-blue-200 rounded-none cursor-pointer hover:border-blue-600 transition-colors group">
                                        <input type="radio" name="service_type" value="Regular/Domestic Cleaning" data-flow="regular" class="w-5 h-5 text-blue-600 focus:ring-0 border-gray-300 rounded-none">
                                        <span class="text-gray-900 font-bold text-sm group-hover:text-blue-600 transition-colors">Regular/Domestic Cleaning</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- FLOW 1: NORMAL - PROPERTY --}}
                    <div class="step-pane hidden" id="step-prop-normal">
                        <div class="mb-10 text-center border-b border-gray-100 pb-8">
                            <h1 class="text-3xl font-black text-blue-600 mb-3 tracking-tight uppercase">How big is your property?</h1>
                            <p class="text-gray-500 text-sm font-bold uppercase tracking-wider">All appliances and cleaning supplies are included.</p>
                        </div>
                        
                        <div class="space-y-8 max-w-2xl mx-auto">
                            <div>
                                <label class="block text-sm font-black text-gray-900 mb-4 uppercase tracking-wider">Property Size <span class="text-red-500">*</span></label>
                                <div class="space-y-3">
                                    <label class="flex items-center justify-between p-4 bg-white border-2 border-gray-200 rounded-none cursor-pointer hover:border-blue-600 transition-colors">
                                        <div class="flex items-center gap-4">
                                            <input type="radio" name="property_size" value="125" class="w-5 h-5 text-blue-600 focus:ring-0 border-gray-300 rounded-none" checked>
                                            <span class="text-gray-900 font-bold text-sm">Studio Flat</span>
                                        </div>
                                        <span class="text-blue-600 font-black text-sm">£125</span>
                                    </label>
                                    <label class="flex items-center justify-between p-4 bg-white border-2 border-gray-200 rounded-none cursor-pointer hover:border-blue-600 transition-colors">
                                        <div class="flex items-center gap-4">
                                            <input type="radio" name="property_size" value="155" class="w-5 h-5 text-blue-600 focus:ring-0 border-gray-300 rounded-none">
                                            <span class="text-gray-900 font-bold text-sm">1 Bed, 1 Bath, Hallway, Living Area</span>
                                        </div>
                                        <span class="text-blue-600 font-black text-sm">£155</span>
                                    </label>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-black text-gray-900 mb-4 uppercase tracking-wider">Add-on additional rooms</label>
                                <div class="grid grid-cols-2 gap-3">
                                    <label class="flex justify-between items-center p-4 bg-white border-2 border-gray-200 rounded-none cursor-pointer hover:border-blue-600 transition-colors peer-checked:border-blue-600">
                                        <div class="flex items-center gap-3">
                                            <input type="checkbox" class="w-5 h-5 text-blue-600 rounded-none border-gray-300 focus:ring-0">
                                            <span class="text-gray-900 font-bold text-sm">Study</span>
                                        </div>
                                        <span class="text-blue-600 text-xs font-black">+£10</span>
                                    </label>
                                    <label class="flex justify-between items-center p-4 bg-white border-2 border-gray-200 rounded-none cursor-pointer hover:border-blue-600 transition-colors">
                                        <div class="flex items-center gap-3">
                                            <input type="checkbox" class="w-5 h-5 text-blue-600 rounded-none border-gray-300 focus:ring-0">
                                            <span class="text-gray-900 font-bold text-sm">En-suite</span>
                                        </div>
                                        <span class="text-blue-600 text-xs font-black">+£10</span>
                                    </label>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-black text-gray-900 mb-1 uppercase tracking-wider">Do you need carpet cleaning?</label>
                                <p class="text-xs text-gray-500 mb-4 font-bold">Prices include hallways, stairs, and landing.</p>
                                <div class="space-y-3">
                                    <label class="flex items-center p-4 bg-white border-2 border-gray-200 rounded-none cursor-pointer hover:border-blue-600 transition-colors">
                                        <input type="radio" name="carpet" value="0" class="w-5 h-5 text-blue-600 focus:ring-0 border-gray-300 rounded-none mr-4" checked>
                                        <span class="text-gray-900 font-bold text-sm">No</span>
                                    </label>
                                    <label class="flex items-center justify-between p-4 bg-white border-2 border-gray-200 rounded-none cursor-pointer hover:border-blue-600 transition-colors">
                                        <div class="flex items-center gap-4">
                                            <input type="radio" name="carpet" value="39" class="w-5 h-5 text-blue-600 focus:ring-0 border-gray-300 rounded-none">
                                            <span class="text-gray-900 font-bold text-sm">1 Room</span>
                                        </div>
                                        <span class="text-blue-600 font-black text-sm">£39</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- FLOW 1: NORMAL - SCHEDULE --}}
                    <div class="step-pane hidden" id="step-sched-normal">
                        <div class="mb-10 text-center border-b border-gray-100 pb-8">
                            <h1 class="text-3xl font-black text-blue-600 mb-3 tracking-tight uppercase">Schedule Your Service</h1>
                            <p class="text-gray-500 text-sm font-bold uppercase tracking-wider">Choose your preferred date and time</p>
                        </div>
                        <div class="space-y-6 max-w-xl mx-auto">
                            <div class="bg-blue-50 border-l-4 border-blue-600 p-4 rounded-none flex gap-3 mb-6">
                                <i data-lucide="info" class="w-5 h-5 text-blue-600 mt-0.5"></i>
                                <p class="text-sm font-bold text-blue-900">If you're making a booking for the following day, please ensure it's done before 4 pm.</p>
                            </div>
                            <div>
                                <label class="block text-sm font-black text-gray-900 mb-2 uppercase tracking-wider">What is your preferred date? <span class="text-red-500">*</span></label>
                                <input type="date" class="w-full bg-white border-2 border-gray-200 rounded-none px-4 py-3 text-sm focus:border-blue-600 focus:ring-0 transition-colors font-bold">
                            </div>
                            <div>
                                <label class="block text-sm font-black text-gray-900 mb-1 uppercase tracking-wider">What is your preferred starting time? <span class="text-red-500">*</span></label>
                                <p class="text-xs text-gray-500 mb-3 font-bold">Kindly schedule between 7 am and 5 pm.</p>
                                <select class="w-full bg-white border-2 border-gray-200 rounded-none px-4 py-3 text-sm focus:border-blue-600 focus:ring-0 transition-colors font-bold">
                                    <option>08:00 AM</option>
                                    <option>14:30 PM</option>
                                </select>
                            </div>
                            <div class="pt-4">
                                <label class="block text-sm font-black text-gray-900 mb-3 uppercase tracking-wider">How do we access the property? <span class="text-red-500">*</span></label>
                                <div class="space-y-3">
                                    <label class="flex items-center gap-4 p-4 bg-white border-2 border-gray-200 rounded-none cursor-pointer hover:border-blue-600 transition-colors">
                                        <input type="radio" name="access" class="w-5 h-5 text-blue-600 focus:ring-0 border-gray-300 rounded-none" checked>
                                        <span class="text-gray-900 font-bold text-sm">Keys at the property</span>
                                    </label>
                                    <label class="flex items-center gap-4 p-4 bg-white border-2 border-gray-200 rounded-none cursor-pointer hover:border-blue-600 transition-colors">
                                        <input type="radio" name="access" class="w-5 h-5 text-blue-600 focus:ring-0 border-gray-300 rounded-none">
                                        <span class="text-gray-900 font-bold text-sm">Keys at a different location</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- FLOW 2: REGULAR - FREQUENCY --}}
                    <div class="step-pane hidden" id="step-freq">
                        <div class="mb-10 text-center border-b border-gray-100 pb-8">
                            <h1 class="text-3xl font-black text-blue-600 mb-3 tracking-tight uppercase">How often would you like cleaning?</h1>
                            <p class="text-gray-500 text-sm font-bold uppercase tracking-wider">Choose your preferred frequency</p>
                        </div>
                        <div class="space-y-4 max-w-2xl mx-auto">
                            <label class="flex flex-col p-6 bg-white border-2 border-gray-200 rounded-none cursor-pointer hover:border-blue-600 transition-colors">
                                <div class="flex justify-between items-start mb-3">
                                    <div class="flex items-center gap-4">
                                        <input type="radio" name="frequency" class="w-5 h-5 text-blue-600 focus:ring-0 border-gray-300 rounded-none" checked>
                                        <span class="font-black text-gray-900 text-lg uppercase tracking-tight">Once Weekly</span>
                                    </div>
                                    <span class="bg-blue-100 text-blue-700 text-[10px] font-black px-3 py-1 rounded-none uppercase tracking-widest border border-blue-200">Popular</span>
                                </div>
                                <p class="text-xs text-gray-500 font-bold ml-9 mb-4 uppercase tracking-wide">Perfect for maintaining a consistently clean home</p>
                                <p class="text-sm text-gray-900 font-bold ml-9"><span class="font-black text-blue-600 text-xl">£23</span> per hour per cleaner</p>
                            </label>

                            <label class="flex flex-col p-6 bg-white border-2 border-gray-200 rounded-none cursor-pointer hover:border-blue-600 transition-colors">
                                <div class="flex justify-between items-start mb-3">
                                    <div class="flex items-center gap-4">
                                        <input type="radio" name="frequency" class="w-5 h-5 text-blue-600 focus:ring-0 border-gray-300 rounded-none">
                                        <span class="font-black text-gray-900 text-lg uppercase tracking-tight">More Than Twice Weekly</span>
                                    </div>
                                    <span class="bg-green-100 text-green-700 text-[10px] font-black px-3 py-1 rounded-none uppercase tracking-widest border border-green-200">Best Value</span>
                                </div>
                                <p class="text-xs text-gray-500 font-bold ml-9 mb-4 uppercase tracking-wide">Best value for frequent cleaning needs</p>
                                <p class="text-sm text-gray-900 font-bold ml-9"><span class="font-black text-green-600 text-xl">£21</span> per hour per cleaner</p>
                            </label>
                        </div>
                    </div>

                    {{-- FLOW 2: REGULAR - PROPERTY --}}
                    <div class="step-pane hidden" id="step-prop-reg">
                        <div class="mb-10 text-center border-b border-gray-100 pb-8">
                            <h1 class="text-3xl font-black text-blue-600 mb-3 tracking-tight uppercase">Tell us about your property</h1>
                            <p class="text-gray-500 text-sm font-bold uppercase tracking-wider">All appliances and cleaning supplies are included.</p>
                        </div>
                        <div class="max-w-2xl mx-auto space-y-8">
                            <div class="flex flex-wrap gap-8 justify-center mb-8">
                                <div class="text-center">
                                    <label class="block text-xs font-black text-gray-900 mb-3 uppercase tracking-wider">Bedrooms</label>
                                    <div class="flex items-center gap-4 border-2 border-gray-200 p-2 rounded-none">
                                        <button type="button" class="w-10 h-10 bg-gray-100 hover:bg-gray-200 text-gray-900 font-black rounded-none flex items-center justify-center transition-colors"><i data-lucide="minus" class="w-4 h-4"></i></button>
                                        <span class="font-black text-2xl w-8 text-center text-blue-600">2</span>
                                        <button type="button" class="w-10 h-10 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-none flex items-center justify-center transition-colors"><i data-lucide="plus" class="w-4 h-4"></i></button>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <label class="block text-xs font-black text-gray-900 mb-3 uppercase tracking-wider">Bathrooms</label>
                                    <div class="flex items-center gap-4 border-2 border-gray-200 p-2 rounded-none">
                                        <button type="button" class="w-10 h-10 bg-gray-100 hover:bg-gray-200 text-gray-900 font-black rounded-none flex items-center justify-center transition-colors"><i data-lucide="minus" class="w-4 h-4"></i></button>
                                        <span class="font-black text-2xl w-8 text-center text-blue-600">0</span>
                                        <button type="button" class="w-10 h-10 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-none flex items-center justify-center transition-colors"><i data-lucide="plus" class="w-4 h-4"></i></button>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-green-50 border-2 border-green-600 rounded-none p-6 text-center">
                                <h4 class="font-black text-green-800 flex items-center justify-center gap-2 mb-3 uppercase tracking-wide"><i data-lucide="sparkles" class="w-5 h-5"></i> Recommended: Start with Deep Clean First</h4>
                                <p class="text-sm font-bold text-green-700 mb-5">We recommend starting with a one-off deep clean before setting up regular cleaning. This ensures your property is thoroughly cleaned from the start.</p>
                                <button type="button" class="bg-green-600 text-white font-black px-8 py-3 rounded-none text-xs uppercase tracking-widest hover:bg-green-700 transition-colors w-full sm:w-auto">Start with Deep Clean First</button>
                            </div>

                            <div class="flex flex-wrap gap-8 justify-center mt-8 pt-8 border-t border-gray-100">
                                <div class="text-center">
                                    <label class="block text-xs font-black text-gray-900 mb-3 uppercase tracking-wider">Number of cleaners</label>
                                    <div class="flex items-center gap-4 border-2 border-gray-200 p-2 rounded-none">
                                        <button type="button" class="w-10 h-10 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-none flex items-center justify-center transition-colors"><i data-lucide="minus" class="w-4 h-4"></i></button>
                                        <span class="font-black text-2xl w-8 text-center text-blue-600">4</span>
                                        <button type="button" class="w-10 h-10 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-none flex items-center justify-center transition-colors"><i data-lucide="plus" class="w-4 h-4"></i></button>
                                    </div>
                                </div>
                                <div class="w-full sm:w-auto">
                                    <label class="block text-xs font-black text-gray-900 mb-3 uppercase tracking-wider text-center sm:text-left">Cleaning duration</label>
                                    <select class="w-full sm:w-auto min-w-[150px] border-2 border-gray-200 bg-white rounded-none px-4 py-4 text-sm font-bold focus:border-blue-600 focus:outline-none">
                                        <option>7 hours</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- FLOW 2: REGULAR - SCHEDULE --}}
                    <div class="step-pane hidden" id="step-sched-reg">
                        <div class="mb-10 text-center border-b border-gray-100 pb-8">
                            <h1 class="text-3xl font-black text-blue-600 mb-3 tracking-tight uppercase">Schedule Your Recurring Service</h1>
                            <p class="text-gray-500 text-sm font-bold uppercase tracking-wider">Choose your preferred date and time</p>
                        </div>
                        <div class="space-y-8 max-w-xl mx-auto">
                            <div class="grid sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-black text-gray-900 mb-3 uppercase tracking-wider">Contract Start Date <span class="text-red-500">*</span></label>
                                    <input type="date" class="w-full bg-white border-2 border-gray-200 rounded-none px-4 py-3.5 text-sm font-bold focus:border-blue-600 transition-colors">
                                </div>
                                <div>
                                    <label class="block text-sm font-black text-gray-900 mb-3 uppercase tracking-wider">Contract End Date <span class="text-red-500">*</span></label>
                                    <input type="date" class="w-full bg-white border-2 border-gray-200 rounded-none px-4 py-3.5 text-sm font-bold focus:border-blue-600 transition-colors">
                                </div>
                            </div>
                            
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" class="w-5 h-5 rounded-none border-gray-300 text-blue-600 focus:ring-0">
                                <span class="text-sm font-bold text-gray-900 uppercase tracking-wide">Ongoing Contract (no end date)</span>
                            </label>

                            <div class="pt-4 border-t border-gray-100">
                                <label class="block text-sm font-black text-gray-900 mb-2 uppercase tracking-wider">Which day(s) would you like cleaning? <span class="text-red-500">*</span></label>
                                <p class="text-xs text-blue-600 font-bold mb-4 uppercase tracking-widest">Select exactly 2 days</p>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                    <button type="button" class="border-2 border-gray-200 bg-white py-3 rounded-none text-xs font-bold uppercase hover:border-blue-600 transition-colors">Monday</button>
                                    <button type="button" class="border-2 border-blue-600 bg-blue-50 text-blue-600 py-3 rounded-none text-xs font-black uppercase transition-colors">Tuesday</button>
                                    <button type="button" class="border-2 border-gray-200 bg-white py-3 rounded-none text-xs font-bold uppercase hover:border-blue-600 transition-colors">Wednesday</button>
                                    <button type="button" class="border-2 border-gray-200 bg-white py-3 rounded-none text-xs font-bold uppercase hover:border-blue-600 transition-colors">Thursday</button>
                                    <button type="button" class="border-2 border-gray-200 bg-white py-3 rounded-none text-xs font-bold uppercase hover:border-blue-600 transition-colors">Friday</button>
                                    <button type="button" class="border-2 border-gray-200 bg-white py-3 rounded-none text-xs font-bold uppercase hover:border-blue-600 transition-colors">Saturday</button>
                                    <button type="button" class="border-2 border-blue-600 bg-blue-50 text-blue-600 py-3 rounded-none text-xs font-black uppercase transition-colors">Sunday</button>
                                </div>
                            </div>

                            <div class="pt-4">
                                <label class="block text-sm font-black text-gray-900 mb-3 uppercase tracking-wider">Preferred starting time? <span class="text-red-500">*</span></label>
                                <select class="w-full bg-white border-2 border-gray-200 rounded-none px-4 py-3.5 text-sm font-bold focus:border-blue-600 transition-colors cursor-pointer">
                                    <option>15:30</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- STEP: CONTACT (Common) --}}
                    <div class="step-pane hidden" id="step-contact">
                        <div class="mb-10 text-center border-b border-gray-100 pb-8">
                            <h1 class="text-3xl font-black text-blue-600 mb-3 tracking-tight uppercase">Contact Information</h1>
                            <p class="text-gray-500 text-sm font-bold uppercase tracking-wider">We'll use this information to confirm your booking</p>
                        </div>
                        <div class="space-y-6 max-w-xl mx-auto">
                            <div>
                                <label class="block text-xs font-black text-gray-900 mb-2 uppercase tracking-wider">Full Name <span class="text-red-500">*</span></label>
                                <input type="text" placeholder="John Smith" class="w-full bg-white border-2 border-gray-200 rounded-none px-4 py-3.5 text-sm font-bold focus:border-blue-600 transition-colors">
                            </div>
                            <div>
                                <label class="block text-xs font-black text-gray-900 mb-2 uppercase tracking-wider">Email Address <span class="text-red-500">*</span></label>
                                <input type="email" placeholder="john@example.com" class="w-full bg-white border-2 border-gray-200 rounded-none px-4 py-3.5 text-sm font-bold focus:border-blue-600 transition-colors">
                            </div>
                            <div>
                                <label class="block text-xs font-black text-gray-900 mb-2 uppercase tracking-wider">Phone Number <span class="text-red-500">*</span></label>
                                <input type="text" placeholder="+44 7700 900000" class="w-full bg-white border-2 border-gray-200 rounded-none px-4 py-3.5 text-sm font-bold focus:border-blue-600 transition-colors">
                            </div>
                            <div>
                                <label class="block text-xs font-black text-gray-900 mb-2 uppercase tracking-wider">Property Address <span class="text-red-500">*</span></label>
                                <textarea rows="3" placeholder="123 Main Street&#10;London" class="w-full bg-white border-2 border-gray-200 rounded-none px-4 py-3.5 text-sm font-bold focus:border-blue-600 transition-colors"></textarea>
                            </div>
                            
                            <div class="p-6 border-2 border-blue-200 bg-blue-50/30 rounded-none mt-8">
                                <h4 class="font-black text-lg mb-5 text-gray-900 uppercase tracking-widest">Legal Agreement</h4>
                                <div class="space-y-4">
                                    <label class="flex items-start gap-4 cursor-pointer">
                                        <input type="checkbox" class="w-5 h-5 text-blue-600 rounded-none border-gray-400 mt-0.5 focus:ring-0">
                                        <span class="text-sm font-bold text-gray-700">I agree to the <a href="#" class="text-blue-600 font-black hover:underline">Terms & Conditions</a> *</span>
                                    </label>
                                    <label class="flex items-start gap-4 cursor-pointer">
                                        <input type="checkbox" class="w-5 h-5 text-blue-600 rounded-none border-gray-400 mt-0.5 focus:ring-0">
                                        <span class="text-sm font-bold text-gray-700">I consent to my data being processed in accordance with GDPR <a href="#" class="text-blue-600 font-black hover:underline">Privacy Policy</a> *</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- STEP: REVIEW (Common) --}}
                    <div class="step-pane hidden" id="step-review">
                        <div class="mb-10 text-center border-b border-gray-100 pb-8">
                            <h1 class="text-3xl font-black text-blue-600 mb-3 tracking-tight uppercase">Review & Submit</h1>
                            <p class="text-gray-500 text-sm font-bold uppercase tracking-wider">Please verify your details before confirming</p>
                        </div>
                        <div class="text-center max-w-md mx-auto">
                            <i data-lucide="check-square" class="w-16 h-16 text-blue-600 mx-auto mb-6"></i>
                            <p class="text-lg font-bold text-gray-900 mb-8 leading-relaxed">You are booking a <br><span class="font-black text-blue-600 text-2xl uppercase tracking-tight" id="reviewServiceName">End-Of-Tenancy</span><br> service.</p>
                            <div class="bg-blue-50 p-5 rounded-none border-2 border-blue-200">
                                <p class="text-sm text-blue-900 font-black uppercase tracking-widest">Click "Confirm Booking" below to complete your request.</p>
                            </div>
                        </div>
                    </div>

                    {{-- NAVIGATION BUTTONS --}}
                    <div class="pt-8 mt-10 border-t-2 border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <button type="button" id="btnPrev" class="hidden w-full sm:w-auto px-8 py-3.5 bg-white border-2 border-gray-300 text-gray-700 font-black text-xs uppercase tracking-widest rounded-none hover:border-gray-500 hover:bg-gray-50 transition-colors flex items-center justify-center gap-2">
                            <i data-lucide="arrow-left" class="h-4 w-4"></i> Back
                        </button>
                        <div class="ml-auto w-full sm:w-auto">
                            <button type="button" id="btnNext" class="w-full sm:w-auto px-10 py-4 bg-blue-600 text-white font-black text-xs uppercase tracking-widest rounded-none hover:bg-blue-700 transition-colors flex items-center justify-center gap-2">
                                Continue <i data-lucide="arrow-right" class="h-4 w-4"></i>
                            </button>
                            <button type="submit" id="btnSubmit" class="hidden w-full sm:w-auto px-10 py-4 bg-green-600 text-white font-black text-xs uppercase tracking-widest rounded-none hover:bg-green-700 transition-colors flex items-center justify-center gap-2">
                                Confirm Booking <i data-lucide="check" class="h-4 w-4"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- SUMMARY SIDEBAR --}}
            <div id="summaryContainer" class="w-full lg:w-1/3 hidden transition-all duration-500">
                <div class="sticky top-8 bg-blue-600 rounded-none shadow-sm text-white">
                    <div class="p-6 border-b border-blue-500 font-black text-xl uppercase tracking-widest flex items-center gap-3">
                        <i data-lucide="receipt" class="w-6 h-6"></i> Your Booking
                    </div>
                    <div class="p-6 bg-white text-gray-900" id="summaryContentBox">
                        </div>
                </div>
            </div>

        </div>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const formContainer = document.getElementById('formContainer');
        const stepIndicatorContainer = document.getElementById('stepIndicatorContainer');
        const summaryContainer = document.getElementById('summaryContainer');
        const summaryContentBox = document.getElementById('summaryContentBox');
        
        const btnNext = document.getElementById('btnNext');
        const btnPrev = document.getElementById('btnPrev');
        const btnSubmit = document.getElementById('btnSubmit');
        const reviewServiceName = document.getElementById('reviewServiceName');
        const serviceRadios = document.querySelectorAll('input[name="service_type"]');
        
        let currentFlow = 'normal';
        let currentStepIndex = 0;

        // The exact ordered sequence of steps (DOM IDs) for each flow
        const flowSteps = {
            normal: [
                { id: 'step-service', label: 'Service' },
                { id: 'step-prop-normal', label: 'Property' },
                { id: 'step-sched-normal', label: 'Schedule' },
                { id: 'step-contact', label: 'Contact' },
                { id: 'step-review', label: 'Review' }
            ],
            regular: [
                { id: 'step-service', label: 'Service' },
                { id: 'step-freq', label: 'Frequency' },
                { id: 'step-prop-reg', label: 'Property' },
                { id: 'step-sched-reg', label: 'Schedule' },
                { id: 'step-contact', label: 'Contact' },
                { id: 'step-review', label: 'Review' }
            ]
        };

        let activeSteps = flowSteps.normal; // Default

        function buildIndicators() {
            let html = '';
            activeSteps.forEach((step, index) => {
                const isActive = index === currentStepIndex;
                const isPast = index < currentStepIndex;
                
                // Box Styles
                let boxClass = 'bg-gray-100 border-2 border-gray-200 text-gray-400'; // Default Future
                if(isActive) boxClass = 'bg-blue-600 text-white';
                if(isPast) boxClass = 'bg-white border-2 border-blue-600 text-blue-600';

                // Text Styles
                let textClass = 'text-gray-400';
                if(isActive || isPast) textClass = 'text-blue-600';

                let iconOrNum = isPast ? '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>' : index + 1;

                html += `
                    <div class="flex flex-col items-center gap-3 flex-shrink-0 min-w-[70px] ${!isActive && !isPast ? 'opacity-50' : ''}">
                        <div class="h-10 w-10 rounded-none flex items-center justify-center font-black text-sm transition-all duration-300 ${boxClass}">
                            ${iconOrNum}
                        </div>
                        <p class="font-black text-[10px] uppercase tracking-widest ${textClass}">${step.label}</p>
                    </div>
                `;

                // Add Connector Line
                if(index < activeSteps.length - 1) {
                    let lineClass = isPast ? 'bg-blue-600' : 'bg-gray-200';
                    html += `<div class="h-1 flex-1 min-w-[30px] rounded-none transition-all ${lineClass}"></div>`;
                }
            });
            stepIndicatorContainer.innerHTML = html;
        }

        function updateView() {
            // Hide all step panes
            document.querySelectorAll('.step-pane').forEach(pane => {
                pane.classList.add('hidden');
            });

            // Show current step pane
            const currentStepId = activeSteps[currentStepIndex].id;
            const currentEl = document.getElementById(currentStepId);
            if(currentEl) {
                currentEl.classList.remove('hidden');
            }

            // Buttons
            btnPrev.classList.toggle('hidden', currentStepIndex === 0);
            if (currentStepIndex === activeSteps.length - 1) {
                btnNext.classList.add('hidden');
                btnSubmit.classList.remove('hidden');
            } else {
                btnNext.classList.remove('hidden');
                btnSubmit.classList.add('hidden');
            }

            // Sidebar
            if (currentStepIndex > 0 && currentStepIndex < activeSteps.length - 1) {
                summaryContainer.classList.remove('hidden');
                formContainer.classList.remove('lg:w-full');
            } else {
                summaryContainer.classList.add('hidden');
                formContainer.classList.add('lg:w-full');
            }

            buildIndicators();
            updateSummary();
        }

        function updateSummary() {
            if(currentFlow === 'normal') {
                summaryContentBox.innerHTML = `
                    <div class="space-y-4">
                        <div class="flex justify-between items-start border-b border-gray-100 pb-4">
                            <span class="text-xs font-black uppercase text-gray-500 tracking-wider">Service</span>
                            <span class="font-bold text-sm text-right text-gray-900">${document.querySelector('input[name="service_type"]:checked').value}</span>
                        </div>
                        <div class="flex justify-between items-start border-b border-gray-100 pb-4">
                            <span class="text-xs font-black uppercase text-gray-500 tracking-wider">Property</span>
                            <span class="font-bold text-sm text-right text-gray-900">Studio Flat</span>
                        </div>
                        <div class="flex justify-between items-center pt-2">
                            <span class="font-black text-sm uppercase tracking-widest text-gray-900">Total Est.</span>
                            <span class="font-black text-3xl text-blue-600">£125</span>
                        </div>
                    </div>
                `;
            } else {
                summaryContentBox.innerHTML = `
                    <div class="space-y-4">
                        <div class="flex justify-between items-start border-b border-gray-100 pb-4">
                            <span class="text-xs font-black uppercase text-gray-500 tracking-wider">Configuration</span>
                            <span class="font-bold text-sm text-right text-gray-900">4 Cleaners × 7 Hours</span>
                        </div>
                        <div class="flex justify-between items-start border-b border-gray-100 pb-4">
                            <span class="text-xs font-black uppercase text-gray-500 tracking-wider">Frequency</span>
                            <span class="font-bold text-sm text-right text-gray-900">Twice Weekly</span>
                        </div>
                        <div class="flex justify-between items-center pt-2">
                            <span class="font-black text-sm uppercase tracking-widest text-gray-900">Per Session</span>
                            <span class="font-black text-3xl text-blue-600">£644</span>
                        </div>
                    </div>
                `;
            }
        }

        serviceRadios.forEach(radio => {
            radio.addEventListener('change', () => {
                const selectedFlow = radio.dataset.flow;
                if(currentFlow !== selectedFlow) {
                    currentFlow = selectedFlow;
                    activeSteps = flowSteps[currentFlow];
                    // Reset to step 1 (index 0) if flow changes, or handle logic as needed
                }
                reviewServiceName.textContent = radio.value;
                updateView();
            });
        });

        btnNext.addEventListener('click', () => {
            if (currentStepIndex < activeSteps.length - 1) {
                currentStepIndex++;
                updateView();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });

        btnPrev.addEventListener('click', () => {
            if (currentStepIndex > 0) {
                currentStepIndex--;
                updateView();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });

        // Init
        updateView();
        if (window.lucide) { lucide.createIcons(); }
    });
</script>

@endsection