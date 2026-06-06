@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/intl-tel/intl-tel.css') }}">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="{{ asset('assets/flatpickr/flatpickr.min.css') }}">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .iti { width: 100% !important; }
    
    /* DataTable Premium Tailwind Integration */
    .dataTables_wrapper {
        padding: 1rem 1.5rem;
    }
    .dataTables_wrapper .dataTables_length select {
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 0.375rem 2rem 0.375rem 0.75rem;
        font-size: 0.875rem;
        color: #374151;
        outline: none;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        background-color: white;
    }
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        color: #374151;
        outline: none;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        min-width: 250px;
    }
    .dataTables_wrapper .dataTables_filter input:focus,
    .dataTables_wrapper .dataTables_length select:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 1px #6366f1;
    }
    
    /* Pagination Styling */
    .dataTables_wrapper .dataTables_paginate {
        margin-top: 1rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0.375rem 0.875rem !important;
        margin-left: 0 !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 0.375rem;
        background: white !important;
        color: #374151 !important;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #f9fafb !important;
        color: #111827 !important;
        border-color: #d1d5db !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current, 
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: #4f46e5 !important;
        color: white !important;
        border-color: #4f46e5 !important;
        box-shadow: 0 1px 2px 0 rgba(79, 70, 229, 0.2);
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
        background: #f3f4f6 !important;
        color: #9ca3af !important;
        border-color: #e5e7eb !important;
        cursor: not-allowed;
        box-shadow: none;
    }
    
    /* Table borders */
    table.dataTable.no-footer {
        border-bottom: 1px solid #f3f4f6;
    }
    table.dataTable thead th {
        border-bottom: 1px solid #e5e7eb;
        background-color: #f9fafb;
    }
    table.dataTable tbody tr {
        transition: background-color 0.15s ease-in-out;
    }
    table.dataTable tbody tr:hover {
        background-color: #f9fafb !important;
    }
    .dataTables_info {
        font-size: 0.875rem;
        color: #6b7280;
        margin-top: 1rem;
    }

    /* Merge Modal Steps */
    .merge-step { display: none; }
    .merge-step.active { display: block; }
    .step-indicator {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0;
        margin-bottom: 1.5rem;
    }
    .step-dot {
        width: 2rem;
        height: 2rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 600;
        border: 2px solid #e5e7eb;
        background: white;
        color: #9ca3af;
        transition: all 0.3s;
        position: relative;
        z-index: 1;
    }
    .step-dot.active {
        border-color: #4f46e5;
        background: #4f46e5;
        color: white;
    }
    .step-dot.done {
        border-color: #22c55e;
        background: #22c55e;
        color: white;
    }
    .step-line {
        width: 4rem;
        height: 2px;
        background: #e5e7eb;
        transition: background 0.3s;
    }
    .step-line.done {
        background: #22c55e;
    }

    /* Select2 inside modal */
    .select2-container--default .select2-selection--single {
        height: 38px;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        padding: 4px 8px;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 28px;
        color: #374151;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
    }
    .select2-dropdown {
        border-radius: 0.5rem;
        border-color: #d1d5db;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }

    /* Comparison table */
    .compare-table th {
        background: #f9fafb;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #6b7280;
        padding: 0.5rem 0.75rem;
        text-align: left;
    }
    .compare-table td {
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
        border-top: 1px solid #f3f4f6;
    }
    .compare-table .val-master { color: #059669; font-weight: 500; }
    .compare-table .val-secondary { color: #6b7280; }
    .compare-table .val-conflict { background: #fefce8; }

    /* Modal animation */
    .modal-enter {
        animation: modalIn 0.25s ease-out;
    }
    @keyframes modalIn {
        from { opacity: 0; transform: translateY(16px) scale(0.97); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    /* Action button group */
    .action-btn-group {
        display: inline-flex;
        align-items: center;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(0,0,0,0.04);
    }
    .action-btn {
        padding: 0.375rem 0.5rem;
        transition: all 0.15s;
        border-right: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .action-btn:last-child { border-right: none; }
    .action-btn:hover { background: #f3f4f6; }
    .action-btn.merge-btn:hover { background: #ecfdf5; color: #059669; }
    .action-btn.edit-btn:hover { background: #eef2ff; color: #4f46e5; }
    .action-btn.delete-btn:hover { background: #fef2f2; color: #dc2626; }
    .action-btn.doc-btn:hover { background: #f0f9ff; color: #0284c7; }
    .action-btn.view-btn:hover { background: #f0fdf4; color: #16a34a; }
</style>

<div class="sm:flex sm:items-center sm:justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold leading-tight text-gray-900">Contacts Directory</h1>
        <p class="mt-2 text-sm text-gray-700">A list of all contacts including their name, phone, email, and dynamic fields.</p>
    </div>
    <div class="mt-4 sm:mt-0 flex space-x-3">
        <button onclick="$('#filterAccordion').slideToggle(250)" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto transition-colors">
            <svg class="-ml-1 h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
            </svg>
        </button>
        <button onclick="openContactModal()" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto transition-colors">
            <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Add New Contact
        </button>
    </div>
</div>

<!-- Filters Section -->
<div id="filterAccordion" style="display: none;" class="mb-6 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="bg-gray-50 px-5 py-3 border-b border-gray-100 flex justify-between items-center">
        <h3 class="text-sm font-medium text-gray-700">Advanced Filters</h3>
        <button onclick="$('#filterAccordion').slideToggle(250)" class="text-gray-400 hover:text-gray-500">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    <div class="p-5 flex flex-wrap gap-4 items-start">
        <div class="w-full sm:w-auto flex-1 min-w-[250px]">
            <label class="block text-sm font-medium text-gray-700 mb-1">Keyword</label>
            <input type="text" id="filter_keyword" placeholder="Search name, email..." class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
        </div>
        <div class="w-full sm:w-auto flex-1 min-w-[150px]">
            <label class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
            <select id="filter_gender" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border bg-white">
                <option value="">All Genders</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
            </select>
        </div>
        @foreach($tableCustomFields as $field)
        <div class="w-full sm:w-auto flex-1 min-w-[200px]">
            <label class="block text-sm font-medium text-gray-700 mb-1">{{ $field->name }}</label>
            <input type="{{ $field->type == 'date' ? 'text' : 'text' }}" id="filter_cf_{{ $field->id }}" placeholder="Search {{ strtolower($field->name) }}..." class="filter-custom-field block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border {{ $field->type == 'date' ? 'flatpickr-date bg-white' : '' }}" data-cf-id="{{ $field->id }}">
        </div>
        @endforeach
    </div>
    <div class="px-5 py-3 bg-gray-50 border-t border-gray-100 flex justify-start gap-3">
        <button id="btn_filter" class="inline-flex justify-center rounded-md border border-transparent bg-indigo-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none">
            Filter
        </button>
        <button id="btn_reset" class="inline-flex justify-center rounded-md border border-gray-300 bg-white py-2 px-4 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none">
            Reset
        </button>
    </div>
    </div>
</div>

<div class="mt-4">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap divide-y divide-gray-200" id="contactsTable">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 sm:pl-6">Contact Name</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Contact Info</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Gender</th>
                        @foreach($tableCustomFields as $field)
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">{{ $field->name }}</th>
                        @endforeach
                        <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6 text-right font-semibold text-gray-900 text-sm">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    <!-- DataTable will populate this -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Contact CRUD Modal -->
<div id="contactModalWrapper" class="relative z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" id="modalBackdrop"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div class="modal-enter relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-gray-100">
                <form id="contactForm" enctype="multipart/form-data" data-validate data-disable_submit="true">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start w-full">
                            <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                <div class="flex items-center justify-between border-b pb-3">
                                    <h3 class="text-xl font-bold leading-6 text-gray-900" id="contactModalTitle">Add Contact</h3>
                                    <button type="button" onclick="closeContactModal()" class="text-gray-400 hover:text-gray-500 transition-colors">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                                
                                <div id="formErrors" class="mt-4 rounded-md bg-red-50 p-4 hidden"></div>
                                
                                <input type="hidden" id="contact_id" name="contact_id">
                                
                                <!-- Section: Personal Info -->
                                <div class="mt-5">
                                    <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3 flex items-center">
                                        <svg class="w-4 h-4 mr-1.5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        Personal Information
                                    </h4>
                                    <div class="grid grid-cols-1 gap-y-4 gap-x-4 sm:grid-cols-2">
                                        <div>
                                            <label for="name" class="block text-sm font-medium text-gray-700">Full Name<span class="text-red-500"> *</span></label>
                                            <div class="mt-1">
                                                <input type="text" name="name" id="name" data-required="true" placeholder="Enter full name" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                                            </div>
                                        </div>
                                        
                                        <div>
                                            <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                                            <div class="mt-1">
                                                <input type="email" name="email" id="email" data-valid_email placeholder="name@example.com" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                                            </div>
                                        </div>

                                        <div>
                                            <label for="contact_no" class="block text-sm font-medium text-gray-700">Phone Number</label>
                                            <div class="mt-1">
                                                <input type="text" name="contact_no" id="contact_no" data-bouncer-target="#contact_no_cus_error" data-input_phone="true" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                                                <span id="contact_no_cus_error" class="error-message"></span>

                                                {{-- Hidden Country Code --}}
                                                <input type="hidden" id="contact_no_country" name="contact_no_country">    
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Gender</label>
                                            <div class="mt-2 flex items-center space-x-4">
                                                <div class="flex items-center">
                                                    <input id="genderMale" name="gender" type="radio" value="male" class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                                    <label for="genderMale" class="ml-2 text-sm text-gray-700">Male</label>
                                                </div>
                                                <div class="flex items-center">
                                                    <input id="genderFemale" name="gender" type="radio" value="female" class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                                    <label for="genderFemale" class="ml-2 text-sm text-gray-700">Female</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Section: Files -->
                                <div class="mt-6">
                                    <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3 flex items-center">
                                        <svg class="w-4 h-4 mr-1.5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        Files & Documents
                                    </h4>
                                    <div class="grid grid-cols-1 gap-y-4 gap-x-4 sm:grid-cols-2">
                                        <div>
                                            <div class="flex items-center justify-between">
                                                <label for="profile_image" class="block text-sm font-medium text-gray-700">Profile Image</label>
                                                <a id="view_profile_image" href="#" target="_blank" class="hidden inline-flex items-center text-xs font-medium text-indigo-600 hover:text-indigo-800 transition-colors">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                    View Current
                                                </a>
                                            </div>
                                            <div class="mt-1">
                                                <input type="file" name="profile_image" id="profile_image" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 p-2 border border-gray-300 rounded-md">
                                            </div>
                                        </div>
                                        <div>
                                            <div class="flex items-center justify-between">
                                                <label for="additional_file" class="block text-sm font-medium text-gray-700">Additional Document</label>
                                                <a id="view_additional_file" href="#" target="_blank" class="hidden inline-flex items-center text-xs font-medium text-sky-600 hover:text-sky-800 transition-colors">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                                    View Current
                                                </a>
                                            </div>
                                            <div class="mt-1">
                                                <input type="file" name="additional_file" id="additional_file" accept=".pdf,.doc,.docx,.txt" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 p-2 border border-gray-300 rounded-md">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Merged Data Display Area -->
                                <div id="mergedDataContainer" class="hidden mt-6">
                                    <div class="bg-amber-50 p-4 rounded-lg border border-amber-200">
                                        <h4 class="text-sm font-semibold text-amber-800 mb-3 flex items-center">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            Preserved Data from Merged Contact
                                        </h4>
                                        <div id="mergedDataList" class="space-y-2">
                                            <!-- Populated by JS -->
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Section: Custom Fields -->
                                @if($customFields->count() > 0)
                                <div class="mt-6">
                                    <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3 flex items-center">
                                        <svg class="w-4 h-4 mr-1.5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                                        Custom Fields
                                    </h4>
                                    <div class="grid grid-cols-1 gap-y-4 gap-x-4 sm:grid-cols-2">
                                        @foreach($customFields as $field)
                                        @php $isWide = in_array($field->type, ['textarea','checkboxgroup','radio','multiselect']); @endphp
                                        <div class="{{ $isWide ? 'sm:col-span-2' : '' }}">
                                            <label for="custom_field_{{ $field->id }}" class="block text-sm font-medium text-gray-700">
                                                {{ $field->name }}
                                                @if($field->is_required)
                                                    <span class="text-red-500">*</span>
                                                @endif
                                            </label>
                                            <div class="mt-1">

                                                @if($field->type === 'textarea')
                                                    <textarea name="custom_field_{{ $field->id }}" id="custom_field_{{ $field->id }}" rows="3" {{ $field->is_required ? 'required' : '' }}
                                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border"></textarea>

                                                @elseif($field->type === 'number')
                                                    <input type="number" name="custom_field_{{ $field->id }}" id="custom_field_{{ $field->id }}" {{ $field->is_required ? 'required' : '' }}
                                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">

                                                @elseif($field->type === 'date')
                                                    <input type="text" name="custom_field_{{ $field->id }}" id="custom_field_{{ $field->id }}" {{ $field->is_required ? 'required' : '' }}
                                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border flatpickr-date bg-white">

                                                @elseif($field->type === 'select')
                                                    <select name="custom_field_{{ $field->id }}" id="custom_field_{{ $field->id }}" {{ $field->is_required ? 'required' : '' }}
                                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border bg-white cf-select2">
                                                        <option value="">— Select —</option>
                                                        @foreach(($field->options ?? []) as $opt)
                                                            <option value="{{ $opt }}">{{ $opt }}</option>
                                                        @endforeach
                                                    </select>

                                                @elseif($field->type === 'multiselect')
                                                    <select name="custom_field_{{ $field->id }}[]" id="custom_field_{{ $field->id }}" multiple {{ $field->is_required ? 'required' : '' }}
                                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border cf-select2-multi">
                                                        @foreach(($field->options ?? []) as $opt)
                                                            <option value="{{ $opt }}">{{ $opt }}</option>
                                                        @endforeach
                                                    </select>

                                                @elseif($field->type === 'checkbox')
                                                    <label class="flex items-center gap-2 cursor-pointer mt-2">
                                                        <input type="checkbox" name="custom_field_{{ $field->id }}" id="custom_field_{{ $field->id }}" value="1"
                                                            class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                                        <span class="text-sm text-gray-700">Yes / Checked</span>
                                                    </label>

                                                @elseif($field->type === 'checkboxgroup')
                                                    <div class="grid grid-cols-2 gap-2 mt-1" id="custom_field_{{ $field->id }}_group">
                                                        @foreach(($field->options ?? []) as $opt)
                                                        <label class="flex items-center gap-2 cursor-pointer">
                                                            <input type="checkbox" name="custom_field_{{ $field->id }}[]" value="{{ $opt }}"
                                                                class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                                            <span class="text-sm text-gray-700">{{ $opt }}</span>
                                                        </label>
                                                        @endforeach
                                                    </div>

                                                @elseif($field->type === 'radio')
                                                    <div class="flex flex-wrap gap-4 mt-2" id="custom_field_{{ $field->id }}_group">
                                                        @foreach(($field->options ?? []) as $opt)
                                                        <label class="flex items-center gap-2 cursor-pointer">
                                                            <input type="radio" name="custom_field_{{ $field->id }}" value="{{ $opt }}"
                                                                class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                                            <span class="text-sm text-gray-700">{{ $opt }}</span>
                                                        </label>
                                                        @endforeach
                                                    </div>

                                                @else
                                                    {{-- default: single line text --}}
                                                    <input type="text" name="custom_field_{{ $field->id }}" id="custom_field_{{ $field->id }}" {{ $field->is_required ? 'required' : '' }}
                                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                                                @endif

                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 rounded-b-xl border-t border-gray-200">
                        <button type="submit" id="saveContactBtn" class="inline-flex w-full justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-base font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            Save Contact
                        </button>
                        <button type="button" onclick="closeContactModal()" class="mt-3 inline-flex w-full justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:mt-0 sm:w-auto sm:text-sm transition-colors">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Merge Contact Modal (Multi-Step) -->
<div id="mergeModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex min-h-screen items-end justify-center px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
        <span class="hidden sm:inline-block sm:h-screen sm:align-middle" aria-hidden="true">&#8203;</span>
        <div class="modal-enter inline-block transform overflow-hidden rounded-xl bg-white text-left align-bottom shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-3xl sm:align-middle">
            <div class="bg-white px-6 pt-6 pb-4">
                <!-- Modal Header -->
                <div class="flex items-center justify-between border-b pb-4 mb-2">
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Merge Contacts</h3>
                            <p class="text-xs text-gray-500">Combine two contacts into one master record</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeMergeModal()" class="text-gray-400 hover:text-gray-500 transition-colors">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Step Indicator -->
                <div class="step-indicator">
                    <div class="step-dot active" id="stepDot1">1</div>
                    <div class="step-line" id="stepLine1"></div>
                    <div class="step-dot" id="stepDot2">2</div>
                    <div class="step-line" id="stepLine2"></div>
                    <div class="step-dot" id="stepDot3">3</div>
                </div>

                <form id="mergeForm">
                    @csrf
                    <input type="hidden" id="merge_primary_id" name="primary_id">

                    <!-- Step 1: Select Contact -->
                    <div class="merge-step active" id="mergeStep1">
                        <h4 class="text-sm font-semibold text-gray-800 mb-4">Step 1: Select the contact to merge with</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                <div class="flex items-center space-x-2 mb-2">
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-indigo-100 text-indigo-600 text-xs font-bold">A</span>
                                    <h5 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Target Contact</h5>
                                </div>
                                <div id="merge_target_info" class="text-sm text-gray-900 font-medium">
                                    <!-- Target info populated by JS -->
                                </div>
                            </div>
                            <div class="bg-indigo-50 p-4 rounded-lg border border-indigo-200">
                                <div class="flex items-center space-x-2 mb-2">
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-indigo-100 text-indigo-600 text-xs font-bold">B</span>
                                    <h5 class="text-xs font-semibold text-indigo-600 uppercase tracking-wider">Secondary Contact</h5>
                                </div>
                                <select id="merge_secondary_id" name="secondary_id" class="w-full" style="width: 100%"></select>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Choose Master -->
                    <div class="merge-step" id="mergeStep2">
                        <h4 class="text-sm font-semibold text-gray-800 mb-4">Step 2: Choose the Master contact</h4>
                        <p class="text-xs text-gray-500 mb-4">The Master contact will be kept as the primary record. The other contact's unique data will be preserved under the master.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <label id="masterOptionPrimary" class="relative cursor-pointer rounded-lg border-2 border-gray-200 p-4 hover:border-indigo-400 transition-all">
                                <input type="radio" name="master_id" value="primary" class="sr-only" checked>
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                        <svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                    </div>
                                    <div>
                                        <span id="masterOptPrimaryName" class="block text-sm font-semibold text-gray-900">Target Contact</span>
                                        <span id="masterOptPrimaryEmail" class="block text-xs text-gray-500">—</span>
                                    </div>
                                </div>
                                <div class="absolute top-3 right-3 master-check hidden">
                                    <svg class="w-5 h-5 text-indigo-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                </div>
                            </label>
                            <label id="masterOptionSecondary" class="relative cursor-pointer rounded-lg border-2 border-gray-200 p-4 hover:border-indigo-400 transition-all">
                                <input type="radio" name="master_id" value="secondary" class="sr-only">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                                        <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                    </div>
                                    <div>
                                        <span id="masterOptSecondaryName" class="block text-sm font-semibold text-gray-900">Secondary Contact</span>
                                        <span id="masterOptSecondaryEmail" class="block text-xs text-gray-500">—</span>
                                    </div>
                                </div>
                                <div class="absolute top-3 right-3 master-check hidden">
                                    <svg class="w-5 h-5 text-indigo-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Step 3: Confirm & Preview -->
                    <div class="merge-step" id="mergeStep3">
                        <h4 class="text-sm font-semibold text-gray-800 mb-4">Step 3: Review & Confirm</h4>
                        
                        <!-- Side-by-side comparison -->
                        <div class="border border-gray-200 rounded-lg overflow-hidden mb-4">
                            <table class="w-full compare-table">
                                <thead>
                                    <tr>
                                        <th class="w-1/4">Field</th>
                                        <th class="w-5/12">
                                            <span class="inline-flex items-center">
                                                <svg class="w-3.5 h-3.5 mr-1 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                                Master (Kept)
                                            </span>
                                        </th>
                                        <th class="w-5/12">
                                            <span class="inline-flex items-center">
                                                <svg class="w-3.5 h-3.5 mr-1 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                                                Secondary (Merged In)
                                            </span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="comparisonTableBody">
                                    <!-- Populated by JS -->
                                </tbody>
                            </table>
                        </div>

                        <div class="bg-amber-50 border border-amber-200 rounded-lg p-3">
                            <div class="flex">
                                <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                                <div class="ml-2">
                                    <p class="text-sm font-medium text-amber-800">This action cannot be undone.</p>
                                    <p class="text-xs text-amber-700 mt-1">The secondary contact will be marked as <strong>merged</strong> and hidden from the active list. All differing data will be preserved under the master record.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="bg-gray-50 px-6 py-3 flex items-center justify-between rounded-b-xl border-t border-gray-200">
                <button type="button" id="mergePrevBtn" onclick="mergePrevStep()" class="hidden inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Back
                </button>
                <div class="flex-1"></div>
                <div class="flex items-center space-x-3">
                    <button type="button" onclick="closeMergeModal()" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 transition-colors">
                        Cancel
                    </button>
                    <button type="button" id="mergeNextBtn" onclick="mergeNextStep()" class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 transition-colors disabled:opacity-50">
                        Next
                        <svg class="w-4 h-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <button type="button" id="confirmMergeBtn" onclick="executeMerge()" class="hidden inline-flex items-center rounded-md border border-transparent bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-red-700 transition-colors disabled:opacity-50">
                        <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                        Confirm Merge
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="{{ asset('assets/intl-tel/intl-tel.min.js') }}"></script>
<script src="{{ asset('assets/flatpickr/flatpickr.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    let table = $('#contactsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('contacts.index') }}",
            data: function (d) {
                d.filter_keyword = $('#filter_keyword').val();
                d.filter_gender = $('#filter_gender').val();
                
                let customFilters = {};
                $('.filter-custom-field').each(function() {
                    let val = $(this).val();
                    if(val) customFilters[$(this).data('cf-id')] = val;
                });
                d.filter_custom = customFilters;
            }
        },
        dom: '<"flex flex-col md:flex-row justify-between items-center mb-4"lf>rt<"flex flex-col md:flex-row justify-between items-center mt-4"ip>',
        language: {
            search: "",
            searchPlaceholder: "Search contacts...",
            lengthMenu: "Show _MENU_ entries"
        },
        columns: [
            {data: 'name', name: 'name', className: 'sm:pl-6'},
            {data: 'contact_info', name: 'email'},
            {data: 'gender_label', name: 'gender', searchable: false},
            @foreach($tableCustomFields as $field)
            {data: 'cf_{{ $field->id }}', name: 'cf_{{ $field->id }}', orderable: false, searchable: false},
            @endforeach
            {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-right'}
        ]
    });

    $('#btn_filter').click(function() {
        table.draw();
    });

    $('#btn_reset').click(function() {
        $('#filter_keyword').val('');
        $('#filter_gender').val('');
        $('.filter-custom-field').val('');
        table.draw();
    });

    const phoneInputElem = document.querySelector("#contact_no");
    const iti = window.intlTelInput(phoneInputElem, {
        initialCountry: "auto",
        geoIpLookup: function(callback) {
            fetch("https://ipapi.co/json")
                .then(function(res) { return res.json(); })
                .then(function(data) { callback(data.country_code); })
                .catch(function() { callback("us"); });
        },
        separateDialCode: true,
        loadUtils: () => import("https://cdn.jsdelivr.net/npm/intl-tel-input@25.10.5/build/js/utils.js")
    });
    
    // validation.js expects the instance to be accessible via jQuery's data()
    $(phoneInputElem).data('iti', iti);

    phoneInputElem.addEventListener("change", function () {
        const countryData = iti.getSelectedCountryData();
        document.getElementById("contact_no_country").value = countryData.dialCode;
    });

    const modalWrapper = document.getElementById('contactModalWrapper');

    function openContactModal() {
        $('#contactForm')[0].reset();
        $('#contact_id').val('');
        iti.setNumber(''); // Reset phone plugin
        $('#contactModalTitle').text('Add Contact');
        $('#formErrors').addClass('hidden').html('');
        $('#mergedDataContainer').addClass('hidden');
        // Hide file view links for new contacts
        $('#view_profile_image').addClass('hidden').attr('href', '#');
        $('#view_additional_file').addClass('hidden').attr('href', '#');
        
        // Reset select2 and custom fields
        $('.cf-select2').val('').trigger('change');
        $('.cf-select2-multi').val(null).trigger('change');
        
        modalWrapper.classList.remove('hidden');
    }

    function closeContactModal() {
        modalWrapper.classList.add('hidden');
    }

    function editContact(id) {
        $.get(`/contacts/${id}/edit`, function(data) {
            $('#contactForm')[0].reset();
            $('#contact_id').val(data.id);
            $('#name').val(data.name);
            $('#email').val(data.email);
            $('#phone').val(data.phone);
            iti.setNumber(data.phone || ''); // Update plugin state
            $(`input[name="gender"][value="${data.gender}"]`).prop('checked', true);
            
            if(data.custom_field_values) {
                data.custom_field_values.forEach(field => {
                    let fieldId = `#custom_field_${field.custom_field_id}`;
                    let input = $(fieldId);
                    
                    if (input.length) { 
                        if (input.is(':checkbox')) {
                            input.prop('checked', field.value == 1 || field.value === '1' || field.value === 'true' || field.value === true);
                        } else if (input.hasClass('cf-select2-multi')) {
                            let vals = field.value;
                            if (typeof vals === 'string') {
                                try { vals = JSON.parse(vals); } catch (e) {}
                            }
                            if (typeof vals === 'string' && vals.includes(',')) {
                                vals = vals.split(',').map(s => s.trim());
                            }
                            input.val(vals).trigger('change');
                        } else if (input.hasClass('cf-select2')) {
                            input.val(field.value).trigger('change');
                        } else {
                            input.val(field.value);
                        }
                    } else {
                        let group = $(`${fieldId}_group`);
                        if (group.length) {
                            let isRadio = group.find('input[type="radio"]').length > 0;
                            if (isRadio) {
                                group.find(`input[type="radio"][value="${field.value}"]`).prop('checked', true);
                            } else {
                                let vals = field.value;
                                if (typeof vals === 'string') {
                                    try { vals = JSON.parse(vals); } catch (e) {}
                                }
                                if (typeof vals === 'string' && vals.includes(',')) {
                                    vals = vals.split(',').map(s => s.trim());
                                }
                                if (Array.isArray(vals)) {
                                    vals.forEach(v => {
                                        group.find(`input[type="checkbox"][value="${v}"]`).prop('checked', true);
                                    });
                                } else if (typeof vals === 'string') {
                                    group.find(`input[type="checkbox"][value="${vals}"]`).prop('checked', true);
                                }
                            }
                        }
                    }
                });
            }
            
            // Show Merged Data if available
            $('#mergedDataContainer').addClass('hidden');
            $('#mergedDataList').empty();
            if(data.additional_data) {
                let hasMerged = false;
                let html = '';
                if(data.additional_data.merged_emails && data.additional_data.merged_emails.length > 0) {
                    hasMerged = true;
                    data.additional_data.merged_emails.forEach(email => {
                        html += `<div class="flex items-center space-x-2 text-sm">
                            <span class="inline-flex items-center justify-center w-5 h-5 rounded bg-amber-200 text-amber-700 text-xs font-bold">@</span>
                            <span class="text-amber-800"><strong>Additional Email:</strong> ${email}</span>
                        </div>`;
                    });
                }
                if(data.additional_data.merged_phones && data.additional_data.merged_phones.length > 0) {
                    hasMerged = true;
                    data.additional_data.merged_phones.forEach(phone => {
                        html += `<div class="flex items-center space-x-2 text-sm">
                            <span class="inline-flex items-center justify-center w-5 h-5 rounded bg-amber-200 text-amber-700 text-xs font-bold">📞</span>
                            <span class="text-amber-800"><strong>Additional Phone:</strong> ${phone}</span>
                        </div>`;
                    });
                }
                if(data.additional_data.merged_custom_fields && Object.keys(data.additional_data.merged_custom_fields).length > 0) {
                    hasMerged = true;
                    for (const [key, values] of Object.entries(data.additional_data.merged_custom_fields)) {
                        values.forEach(val => {
                            html += `<div class="flex items-center space-x-2 text-sm">
                                <span class="inline-flex items-center justify-center w-5 h-5 rounded bg-amber-200 text-amber-700 text-xs font-bold">⚙</span>
                                <span class="text-amber-800"><strong>${key}:</strong> ${val}</span>
                            </div>`;
                        });
                    }
                }
                
                if(hasMerged) {
                    $('#mergedDataList').html(html);
                    $('#mergedDataContainer').removeClass('hidden');
                }
            }

            // Show / hide existing file view links
            if (data.profile_image_url) {
                $('#view_profile_image').attr('href', data.profile_image_url).removeClass('hidden');
            } else {
                $('#view_profile_image').addClass('hidden').attr('href', '#');
            }
            if (data.additional_file_url) {
                $('#view_additional_file').attr('href', data.additional_file_url).removeClass('hidden');
            } else {
                $('#view_additional_file').addClass('hidden').attr('href', '#');
            }

            $('#contactModalTitle').text('Edit Contact');
            $('#formErrors').addClass('hidden').html('');
            modalWrapper.classList.remove('hidden');
        }).fail(function() {
            showToast('Error fetching contact details.', 'error');
        });
    }

    $('#contactForm').on('bouncerFormValid', function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        let id = $('#contact_id').val();
        let url = id ? `/contacts/${id}` : `/contacts`;
        
        if (iti.isValidNumber()) {
            formData.set('country_code', '+' + iti.getSelectedCountryData().dialCode);
            formData.set('phone', iti.getNumber()); 
        }
        
        if (id) {
            formData.append('_method', 'PUT');
        }

        const btn = $('#saveContactBtn');
        const originalText = btn.text();
        btn.prop('disabled', true).text('Saving...');
        
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(res) {
                if (res.success) {
                    showToast(res.message, 'success');
                    closeContactModal();
                    table.ajax.reload(null, false);
                }
            },
            error: function(xhr) {
                let errors = xhr.responseJSON.errors;
                let errorHtml = '<div class="flex"><div class="flex-shrink-0"><svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg></div><div class="ml-3"><h3 class="text-sm font-medium text-red-800">There were errors with your submission</h3><div class="mt-2 text-sm text-red-700"><ul class="list-disc pl-5 space-y-1">';
                
                for (let key in errors) {
                    errorHtml += `<li>${errors[key][0]}</li>`;
                }
                errorHtml += '</ul></div></div></div>';
                $('#formErrors').removeClass('hidden').html(errorHtml);
            },
            complete: function() {
                btn.prop('disabled', false).text(originalText);
            }
        });
    });

    function deleteContact(id) {
        openDeleteModal(
            'Delete Contact',
            'Are you sure you want to delete this contact? All associated data will be removed. This action cannot be undone.',
            function() {
                $.ajax({
                    url: `/contacts/${id}`,
                    type: 'DELETE',
                    success: function(res) {
                        if (res.success) {
                            showToast(res.message, 'success');
                            table.ajax.reload(null, false);
                        }
                    },
                    error: function() {
                        showToast('Error deleting contact.', 'error');
                    }
                });
            }
        );
    }

    // Initialize flatpickr for custom date fields
    flatpickr(".flatpickr-date", {
        dateFormat: "Y-m-d",
        allowInput: true
    });

    // ==========================================
    // MERGE FEATURE - Multi-Step Logic
    // ==========================================
    let mergeCurrentStep = 1;
    let mergeTargetData = null;
    let mergeSecondaryData = null;

    function openMergeModal(id) {
        mergeCurrentStep = 1;
        mergeTargetData = null;
        mergeSecondaryData = null;
        updateMergeStepUI();

        $.get(`/contacts/${id}/edit`, function (data) {
            mergeTargetData = data;
            $('#merge_primary_id').val(id);
            $('#merge_target_info').html(`
                <p class="font-semibold text-gray-900">${data.name}</p>
                <p class="text-xs text-gray-500 mt-1">${data.email || 'No email'}</p>
                <p class="text-xs text-gray-500">${data.phone || 'No phone'}</p>
            `);
            
            // Initialize select2
            if ($('#merge_secondary_id').hasClass("select2-hidden-accessible")) {
                $('#merge_secondary_id').select2('destroy');
            }
            $('#merge_secondary_id').empty();
            $('#merge_secondary_id').select2({
                dropdownParent: $('#mergeModal'),
                placeholder: 'Type to search by name or email...',
                minimumInputLength: 1,
                ajax: {
                    url: "{{ route('contacts.search') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            q: params.term,
                            exclude_id: id
                        };
                    },
                    processResults: function (data) {
                        return {
                            results: data.results
                        };
                    },
                    cache: true
                }
            });

            $('#mergeModal').removeClass('hidden');
        }).fail(function () {
            toastr.error('Failed to load contact data.');
        });
    }

    function closeMergeModal() {
        $('#mergeModal').addClass('hidden');
        if ($('#merge_secondary_id').hasClass("select2-hidden-accessible")) {
            $('#merge_secondary_id').select2('destroy');
        }
        $('#merge_secondary_id').empty();
        mergeCurrentStep = 1;
        mergeTargetData = null;
        mergeSecondaryData = null;
    }

    function updateMergeStepUI() {
        $('.merge-step').removeClass('active');
        $(`#mergeStep${mergeCurrentStep}`).addClass('active');

        // Step dots
        for (let i = 1; i <= 3; i++) {
            let dot = $(`#stepDot${i}`);
            dot.removeClass('active done');
            if (i < mergeCurrentStep) dot.addClass('done').html('✓');
            else if (i === mergeCurrentStep) dot.addClass('active').html(i);
            else dot.html(i);
        }
        // Step lines
        $('#stepLine1').toggleClass('done', mergeCurrentStep > 1);
        $('#stepLine2').toggleClass('done', mergeCurrentStep > 2);

        // Buttons
        $('#mergePrevBtn').toggleClass('hidden', mergeCurrentStep === 1);
        $('#mergeNextBtn').toggleClass('hidden', mergeCurrentStep === 3);
        $('#confirmMergeBtn').toggleClass('hidden', mergeCurrentStep !== 3);
    }

    function mergeNextStep() {
        if (mergeCurrentStep === 1) {
            let secondaryId = $('#merge_secondary_id').val();
            if (!secondaryId) {
                toastr.warning('Please select a secondary contact first.');
                return;
            }
            // Fetch secondary contact data for preview
            $.get(`/contacts/${secondaryId}/edit`, function(data) {
                mergeSecondaryData = data;
                // Populate step 2 labels
                $('#masterOptPrimaryName').text(mergeTargetData.name);
                $('#masterOptPrimaryEmail').text(mergeTargetData.email || 'No email');
                $('#masterOptSecondaryName').text(mergeSecondaryData.name);
                $('#masterOptSecondaryEmail').text(mergeSecondaryData.email || 'No email');
                // Default selection styling
                $('input[name="master_id"][value="primary"]').prop('checked', true);
                updateMasterSelectionUI();

                mergeCurrentStep = 2;
                updateMergeStepUI();
            }).fail(function() {
                toastr.error('Failed to load secondary contact data.');
            });
            return;
        }
        if (mergeCurrentStep === 2) {
            buildComparisonTable();
            mergeCurrentStep = 3;
            updateMergeStepUI();
            return;
        }
    }

    function mergePrevStep() {
        if (mergeCurrentStep > 1) {
            mergeCurrentStep--;
            updateMergeStepUI();
        }
    }

    // Master selection card UI
    $('input[name="master_id"]').change(function() {
        updateMasterSelectionUI();
    });

    function updateMasterSelectionUI() {
        let val = $('input[name="master_id"]:checked').val();
        $('#masterOptionPrimary').removeClass('border-indigo-500 bg-indigo-50').addClass('border-gray-200');
        $('#masterOptionSecondary').removeClass('border-indigo-500 bg-indigo-50').addClass('border-gray-200');
        $('.master-check').addClass('hidden');

        if (val === 'primary') {
            $('#masterOptionPrimary').removeClass('border-gray-200').addClass('border-indigo-500 bg-indigo-50');
            $('#masterOptionPrimary .master-check').removeClass('hidden');
        } else {
            $('#masterOptionSecondary').removeClass('border-gray-200').addClass('border-indigo-500 bg-indigo-50');
            $('#masterOptionSecondary .master-check').removeClass('hidden');
        }
    }

    function buildComparisonTable() {
        let masterSelection = $('input[name="master_id"]:checked').val();
        let master = masterSelection === 'primary' ? mergeTargetData : mergeSecondaryData;
        let secondary = masterSelection === 'primary' ? mergeSecondaryData : mergeTargetData;

        let rows = '';
        let fields = [
            { label: 'Name', master: master.name, secondary: secondary.name },
            { label: 'Email', master: master.email || '—', secondary: secondary.email || '—' },
            { label: 'Phone', master: master.phone || '—', secondary: secondary.phone || '—' },
            { label: 'Gender', master: master.gender ? master.gender.charAt(0).toUpperCase() + master.gender.slice(1) : '—', secondary: secondary.gender ? secondary.gender.charAt(0).toUpperCase() + secondary.gender.slice(1) : '—' },
        ];

        // Add custom fields comparison
        let allCfIds = new Set();
        if (master.custom_field_values) master.custom_field_values.forEach(cf => allCfIds.add(cf.custom_field_id));
        if (secondary.custom_field_values) secondary.custom_field_values.forEach(cf => allCfIds.add(cf.custom_field_id));

        allCfIds.forEach(cfId => {
            let masterCf = master.custom_field_values ? master.custom_field_values.find(c => c.custom_field_id == cfId) : null;
            let secondaryCf = secondary.custom_field_values ? secondary.custom_field_values.find(c => c.custom_field_id == cfId) : null;
            let cfName = (masterCf && masterCf.custom_field ? masterCf.custom_field.name : (secondaryCf && secondaryCf.custom_field ? secondaryCf.custom_field.name : 'Custom #' + cfId));
            fields.push({
                label: cfName,
                master: masterCf ? masterCf.value || '—' : '—',
                secondary: secondaryCf ? secondaryCf.value || '—' : '—'
            });
        });

        fields.forEach(f => {
            let isConflict = f.master !== f.secondary && f.master !== '—' && f.secondary !== '—';
            let rowClass = isConflict ? 'val-conflict' : '';
            let statusIcon = '';
            if (isConflict) {
                statusIcon = '<span class="ml-1 text-xs text-amber-600" title="Conflicting values — secondary value will be preserved as additional data">⚠️</span>';
            } else if (f.master === '—' && f.secondary !== '—') {
                statusIcon = '<span class="ml-1 text-xs text-green-600" title="This value will be added from secondary">✅</span>';
            }
            rows += `<tr class="${rowClass}">
                <td class="font-medium text-gray-700">${f.label}</td>
                <td class="val-master">${f.master}</td>
                <td class="val-secondary">${f.secondary}${statusIcon}</td>
            </tr>`;
        });

        $('#comparisonTableBody').html(rows);
    }

    function executeMerge() {
        let primaryId = $('#merge_primary_id').val();
        let secondaryId = $('#merge_secondary_id').val();
        let masterSelection = $('input[name="master_id"]:checked').val();

        let masterId = (masterSelection === 'primary') ? primaryId : secondaryId;
        let mergedId = (masterSelection === 'primary') ? secondaryId : primaryId;

        let btn = $('#confirmMergeBtn');
        btn.prop('disabled', true).html(`
            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            Merging...
        `);
        $.ajax({
            url: "{{ route('contacts.merge') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                master_id: masterId,
                secondary_id: mergedId
            },
            success: function (res) {
                toastr.success(res.message);
                closeMergeModal();
                table.draw();
            },
            error: function (xhr) {
                toastr.error('Failed to merge contacts.');
            },
            complete: function () {
                btn.prop('disabled', false).html(`
                    <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    Confirm Merge
                `);
            }
        });
    }

    $(document).ready(function() {
        $('.cf-select2').select2({ width: '100%', dropdownParent: $('#contactModalWrapper') });
        $('.cf-select2-multi').select2({ width: '100%', dropdownParent: $('#contactModalWrapper') });
    });
</script>
@endsection
