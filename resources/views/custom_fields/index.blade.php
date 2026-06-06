@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Toggle switch */
    .toggle-switch { position: relative; display: inline-block; width: 40px; height: 22px; }
    .toggle-switch input { opacity: 0; width: 0; height: 0; }
    .toggle-slider {
        position: absolute; cursor: pointer; inset: 0;
        background-color: #d1d5db; border-radius: 22px;
        transition: background-color .25s;
    }
    .toggle-slider:before {
        content: ""; position: absolute;
        height: 16px; width: 16px;
        left: 3px; bottom: 3px;
        background-color: white; border-radius: 50%;
        transition: transform .25s;
        box-shadow: 0 1px 3px rgba(0,0,0,.2);
    }
    input:checked + .toggle-slider { background-color: #4f46e5; }
    input:checked + .toggle-slider:before { transform: translateX(18px); }

    /* Field type badge colours */
    .badge-text        { background:#dbeafe; color:#1d4ed8; }
    .badge-textarea    { background:#e0e7ff; color:#4338ca; }
    .badge-number      { background:#dcfce7; color:#15803d; }
    .badge-date        { background:#f3e8ff; color:#7e22ce; }
    .badge-select      { background:#fef3c7; color:#92400e; }
    .badge-multiselect { background:#ffedd5; color:#9a3412; }
    .badge-checkbox    { background:#ccfbf1; color:#0f766e; }
    .badge-checkboxgroup { background:#cffafe; color:#0e7490; }
    .badge-radio       { background:#ffe4e6; color:#be123c; }

    /* Options section */
    #options-container, #edit-options-container { display:none; }
    .option-row { display:flex; gap:.5rem; align-items:center; margin-top:.5rem; }
    .option-row input { flex:1; }

    /* Card drag handle placeholder */
    .cf-card {
        transition: box-shadow .15s, transform .15s;
    }
    .cf-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,.08);
        transform: translateY(-1px);
    }

    /* Modal backdrop */
    #editCfModal { display:none; position:fixed; inset:0; z-index:60; }
    #editCfModal.open { display:flex; }
</style>

<div class="sm:flex sm:items-center sm:justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold leading-tight text-gray-900">Custom Fields</h1>
        <p class="mt-2 text-sm text-gray-700">Add rich field types to your contact form and toggle visibility per field.</p>
    </div>
    <span class="mt-3 sm:mt-0 inline-flex items-center rounded-full bg-indigo-100 px-4 py-1 text-sm font-semibold text-indigo-800" id="fieldCountBadge">
        {{ $customFields->count() }} Fields
    </span>
</div>

<div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

    {{-- ===== Left: Existing Fields ===== --}}
    <div class="lg:col-span-2 space-y-3" id="cfList">
        @forelse($customFields as $field)
        @php
            $typeLabels = [
                'text' => 'Single Line', 'textarea' => 'Multi-line Text',
                'number' => 'Number', 'date' => 'Date Picker',
                'select' => 'Single Select', 'multiselect' => 'Multi Select',
                'checkbox' => 'Checkbox', 'checkboxgroup' => 'Checkbox Group',
                'radio' => 'Radio Buttons',
            ];
            $typeIcons = [
                'text'        => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h10"/>',
                'textarea'    => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h10"/>',
                'number'      => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>',
                'date'        => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>',
                'select'      => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"/>',
                'multiselect' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>',
                'checkbox'    => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                'checkboxgroup'=> '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>',
                'radio'       => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>',
            ];
        @endphp
        <div id="cf-row-{{ $field->id }}" class="cf-card bg-white rounded-xl border border-gray-100 shadow-sm px-5 py-4 flex items-center gap-4">
            {{-- Icon --}}
            <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-gray-50 border border-gray-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    {!! $typeIcons[$field->type] ?? $typeIcons['text'] !!}
                </svg>
            </div>

            {{-- Info --}}
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-gray-900 truncate" id="cf-name-{{ $field->id }}">{{ $field->name }}</p>
                <div class="flex items-center gap-2 mt-1 flex-wrap">
                    <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium badge-{{ $field->type }}">
                        {{ $typeLabels[$field->type] ?? ucfirst($field->type) }}
                    </span>
                    @if($field->options && count($field->options))
                        <span class="text-xs text-gray-400">{{ count($field->options) }} options</span>
                    @endif
                    @if($field->show_in_table)
                        <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium bg-gray-100 text-gray-600" title="Visible in Datatable">
                            <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Table View
                        </span>
                    @endif
                    @if($field->is_required)
                        <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium bg-red-100 text-red-700" title="Mandatory Field">
                            <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                            Required
                        </span>
                    @endif
                </div>
            </div>

            {{-- Toggles --}}
            <div class="flex-shrink-0 flex flex-col justify-center gap-2.5 border-l border-gray-100 pl-5 min-w-[140px]">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-[11px] uppercase font-semibold text-gray-500 tracking-wider">Datatable</span>
                    <label class="toggle-switch shrink-0" title="Toggle Show in Datatable">
                        <input type="checkbox" class="cf-table-toggle" data-id="{{ $field->id }}" {{ $field->show_in_table ? 'checked' : '' }}>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-[11px] uppercase font-semibold text-gray-500 tracking-wider">Active</span>
                    <label class="toggle-switch shrink-0" title="Toggle Active">
                        <input type="checkbox" class="cf-toggle" data-id="{{ $field->id }}" {{ $field->is_active ? 'checked' : '' }}>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-[11px] uppercase font-semibold text-gray-500 tracking-wider">Mandatory</span>
                    <label class="toggle-switch shrink-0" title="Toggle Required">
                        <input type="checkbox" class="cf-required-toggle" data-id="{{ $field->id }}" {{ $field->is_required ? 'checked' : '' }}>
                        <span class="toggle-slider"></span>
                    </label>
                </div>
            </div>

            {{-- Edit --}}
            <button class="edit-cf-btn flex-shrink-0 p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Edit"
                data-id="{{ $field->id }}"
                data-name="{{ $field->name }}"
                data-type="{{ $field->type }}"
                data-options="{{ json_encode($field->options ?? []) }}"
                data-active="{{ $field->is_active ? '1' : '0' }}"
                data-show_in_table="{{ $field->show_in_table ? '1' : '0' }}"
                data-is_required="{{ $field->is_required ? '1' : '0' }}">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </button>

            {{-- Delete --}}
            <button onclick="deleteCustomField({{ $field->id }})"
                class="flex-shrink-0 p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
        </div>
        @empty
        <div id="cf-empty" class="bg-white rounded-xl border border-dashed border-gray-300 px-6 py-14 text-center">
            <svg class="mx-auto h-10 w-10 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <p class="text-sm text-gray-500">No custom fields yet. Add one from the form →</p>
        </div>
        @endforelse
    </div>

    {{-- ===== Right: Add Form ===== --}}
    <div class="lg:col-span-1">
        <div class="bg-white shadow-sm rounded-xl border border-gray-100 border-t-4 border-t-indigo-500 sticky top-6">
            <div class="px-5 py-5">
                <h3 class="text-base font-semibold text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add New Custom Field
                </h3>

                <form id="cfForm" data-validate data-disable_submit="true">
                    <div id="cfFormErrors" class="mb-4 rounded-md bg-red-50 p-3 hidden text-sm text-red-700"></div>

                    <div class="space-y-4">
                        {{-- Name --}}
                        <div>
                            <label for="cf_name" class="block text-sm font-medium text-gray-700">Field Label <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="cf_name" data-required="true"
                                placeholder="e.g., Birthday, Company, Preference"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                        </div>

                        {{-- Type --}}
                        <div>
                            <label for="cf_type" class="block text-sm font-medium text-gray-700">Field Type <span class="text-red-500">*</span></label>
                            <select name="type" id="cf_type" data-required="true"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border bg-white"
                                onchange="handleTypeChange(this.value, 'options-container')">
                                <optgroup label="Text">
                                    <option value="text">Single Line Text</option>
                                    <option value="textarea">Multi-line Text (Textarea)</option>
                                    <option value="number">Number</option>
                                </optgroup>
                                <optgroup label="Pickers">
                                    <option value="date">Date Picker</option>
                                </optgroup>
                                <optgroup label="Selection">
                                    <option value="select">Single Select (Dropdown)</option>
                                    <option value="multiselect">Multi Select</option>
                                    <option value="radio">Radio Buttons</option>
                                </optgroup>
                                <optgroup label="Toggles">
                                    <option value="checkbox">Single Checkbox</option>
                                    <option value="checkboxgroup">Checkbox Group</option>
                                </optgroup>
                            </select>
                        </div>

                        {{-- Options (for select/multiselect/checkboxgroup/radio) --}}
                        <div id="options-container" class="border border-dashed border-gray-300 rounded-lg p-3 bg-gray-50">
                            <div class="flex items-center justify-between mb-2">
                                <label class="text-sm font-medium text-gray-700">Options / Choices</label>
                                <button type="button" onclick="addOptionRow('options-list')"
                                    class="text-xs text-indigo-600 hover:text-indigo-800 font-medium flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    Add Option
                                </button>
                            </div>
                            <div id="options-list" class="space-y-1.5">
                                <div class="option-row">
                                    <input type="text" name="options[]" placeholder="Option label" class="block w-full rounded-md border-gray-300 shadow-sm sm:text-sm p-2 border focus:border-indigo-500 focus:ring-indigo-500">
                                    <button type="button" onclick="removeOptionRow(this)" class="flex-shrink-0 text-red-400 hover:text-red-600 p-1">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Active toggle --}}
                        <div class="flex items-center justify-between pt-1">
                            <div>
                                <p class="text-sm font-medium text-gray-700">Show on Contact Form</p>
                                <p class="text-xs text-gray-500">Active fields appear when adding/editing contacts</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="is_active" id="cf_is_active" value="1" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="flex items-center justify-between pt-1 pb-2">
                            <div>
                                <p class="text-sm font-medium text-gray-700">Show in Datatable</p>
                                <p class="text-xs text-gray-500">Display this field as a column and filter</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="show_in_table" id="cf_show_in_table" value="1">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="flex items-center justify-between pt-1 pb-2">
                            <div>
                                <p class="text-sm font-medium text-gray-700">Mandatory Field</p>
                                <p class="text-xs text-gray-500">Require this field when saving contacts</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="is_required" id="cf_is_required" value="1">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <button type="submit" id="saveCfBtn"
                            class="flex w-full justify-center items-center gap-2 rounded-md border border-transparent bg-indigo-600 py-2.5 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Create Custom Field
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ===== Edit Modal ===== --}}
<div id="editCfModal" class="fixed inset-0 z-60 items-center justify-center" aria-modal="true" role="dialog">
    <div class="absolute inset-0 bg-gray-900 bg-opacity-50" onclick="closeEditModal()"></div>
    <div class="relative bg-white rounded-xl shadow-2xl w-full max-w-md mx-4 z-10 border border-gray-100">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <h3 class="text-base font-semibold text-gray-900">Edit Custom Field</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="editCfForm" class="px-5 py-5">
            <input type="hidden" id="edit_cf_id">
            <div id="editCfFormErrors" class="mb-4 rounded-md bg-red-50 p-3 hidden text-sm text-red-700"></div>

            <div class="space-y-4">
                <div>
                    <label for="edit_cf_name" class="block text-sm font-medium text-gray-700">Field Label <span class="text-red-500">*</span></label>
                    <input type="text" id="edit_cf_name" name="name"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border">
                </div>

                <div>
                    <label for="edit_cf_type" class="block text-sm font-medium text-gray-700">Field Type <span class="text-red-500">*</span></label>
                    <select id="edit_cf_type" name="type"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2 border bg-white"
                        onchange="handleTypeChange(this.value, 'edit-options-container')">
                        <optgroup label="Text">
                            <option value="text">Single Line Text</option>
                            <option value="textarea">Multi-line Text (Textarea)</option>
                            <option value="number">Number</option>
                        </optgroup>
                        <optgroup label="Pickers">
                            <option value="date">Date Picker</option>
                        </optgroup>
                        <optgroup label="Selection">
                            <option value="select">Single Select (Dropdown)</option>
                            <option value="multiselect">Multi Select</option>
                            <option value="radio">Radio Buttons</option>
                        </optgroup>
                        <optgroup label="Toggles">
                            <option value="checkbox">Single Checkbox</option>
                            <option value="checkboxgroup">Checkbox Group</option>
                        </optgroup>
                    </select>
                </div>

                <div id="edit-options-container" class="border border-dashed border-gray-300 rounded-lg p-3 bg-gray-50">
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-sm font-medium text-gray-700">Options / Choices</label>
                        <button type="button" onclick="addOptionRow('edit-options-list')"
                            class="text-xs text-indigo-600 hover:text-indigo-800 font-medium flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Add Option
                        </button>
                    </div>
                    <div id="edit-options-list" class="space-y-1.5"></div>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <div>
                        <p class="text-sm font-medium text-gray-700">Show on Contact Form</p>
                        <p class="text-xs text-gray-500">Active fields appear when adding/editing contacts</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" id="edit_cf_is_active" name="is_active" value="1">
                        <span class="toggle-slider"></span>
                    </label>
                </div>

                <div class="flex items-center justify-between pt-1 pb-2">
                    <div>
                        <p class="text-sm font-medium text-gray-700">Show in Datatable</p>
                        <p class="text-xs text-gray-500">Display this field as a column and filter</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" id="edit_cf_show_in_table" name="show_in_table" value="1">
                        <span class="toggle-slider"></span>
                    </label>
                </div>

                <div class="flex items-center justify-between pt-1 pb-2">
                    <div>
                        <p class="text-sm font-medium text-gray-700">Mandatory Field</p>
                        <p class="text-xs text-gray-500">Require this field when saving contacts</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" id="edit_cf_is_required" name="is_required" value="1">
                        <span class="toggle-slider"></span>
                    </label>
                </div>

                <div class="flex gap-3 pt-1">
                    <button type="button" onclick="closeEditModal()"
                        class="flex-1 rounded-md border border-gray-300 bg-white py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        Cancel
                    </button>
                    <button type="submit" id="updateCfBtn"
                        class="flex-1 rounded-md border border-transparent bg-indigo-600 py-2.5 text-sm font-medium text-white hover:bg-indigo-700 transition-colors">
                        Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
const OPTION_BASED_TYPES = ['select', 'multiselect', 'checkboxgroup', 'radio'];

const TYPE_LABELS = {
    text: 'Single Line', textarea: 'Multi-line Text', number: 'Number',
    date: 'Date Picker', select: 'Single Select', multiselect: 'Multi Select',
    checkbox: 'Checkbox', checkboxgroup: 'Checkbox Group', radio: 'Radio Buttons',
};

const TYPE_BADGE_CLASS = {
    text: 'badge-text', textarea: 'badge-textarea', number: 'badge-number',
    date: 'badge-date', select: 'badge-select', multiselect: 'badge-multiselect',
    checkbox: 'badge-checkbox', checkboxgroup: 'badge-checkboxgroup', radio: 'badge-radio',
};

// ─── Show / hide options section based on type ───────────────────────────────
function handleTypeChange(type, containerId) {
    const container = document.getElementById(containerId);
    if (OPTION_BASED_TYPES.includes(type)) {
        container.style.display = 'block';
    } else {
        container.style.display = 'none';
    }
}

// ─── Options rows ─────────────────────────────────────────────────────────────
function addOptionRow(listId, value = '') {
    const list = document.getElementById(listId);
    const row = document.createElement('div');
    row.className = 'option-row';
    row.innerHTML = `
        <input type="text" name="options[]" value="${value}" placeholder="Option label"
            class="block w-full rounded-md border-gray-300 shadow-sm sm:text-sm p-2 border focus:border-indigo-500 focus:ring-indigo-500">
        <button type="button" onclick="removeOptionRow(this)" class="flex-shrink-0 text-red-400 hover:text-red-600 p-1">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>`;
    list.appendChild(row);
}

function removeOptionRow(btn) {
    const list = btn.closest('[id$="-list"], #options-list');
    if (list.querySelectorAll('.option-row').length > 1) {
        btn.closest('.option-row').remove();
    } else {
        btn.closest('.option-row').querySelector('input').value = '';
    }
}

// ─── Build field card HTML ────────────────────────────────────────────────────
function buildFieldCard(field) {
    const typeLabel = TYPE_LABELS[field.type] || field.type;
    const badgeCls  = TYPE_BADGE_CLASS[field.type] || 'badge-text';
    const optCount  = (field.options && field.options.length) ? `<span class="text-xs text-gray-400">${field.options.length} options</span>` : '';
    const checked   = field.is_active ? 'checked' : '';
    const statusLbl = field.is_active ? 'Active' : 'Inactive';
    const tableChecked = field.show_in_table ? 'checked' : '';
    const tableStatusLbl = field.show_in_table ? 'Visible' : 'Hidden';
    const reqChecked = field.is_required ? 'checked' : '';
    const reqStatusLbl = field.is_required ? 'Yes' : 'No';
    const reqBadge = field.is_required ? `
        <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium bg-red-100 text-red-700" title="Mandatory Field">
            <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            Required
        </span>` : '';

    return `
    <div id="cf-row-${field.id}" class="cf-card bg-white rounded-xl border border-gray-100 shadow-sm px-5 py-4 flex items-center gap-4">
        <div class="flex-shrink-0 w-10 h-10 rounded-lg bg-gray-50 border border-gray-100 flex items-center justify-center">
            <svg class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h10"/>
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold text-gray-900 truncate" id="cf-name-${field.id}">${field.name}</p>
            <div class="flex items-center gap-2 mt-1 flex-wrap">
                <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ${badgeCls}">${typeLabel}</span>
                ${optCount}
                ${reqBadge}
            </div>
        </div>
        <div class="flex-shrink-0 flex flex-col justify-center gap-2.5 border-l border-gray-100 pl-5 min-w-[140px]">
            <div class="flex items-center justify-between gap-3">
                <span class="text-[11px] uppercase font-semibold text-gray-500 tracking-wider">Datatable</span>
                <label class="toggle-switch shrink-0" title="Toggle Show in Datatable">
                    <input type="checkbox" class="cf-table-toggle" data-id="${field.id}" ${tableChecked}>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            <div class="flex items-center justify-between gap-3">
                <span class="text-[11px] uppercase font-semibold text-gray-500 tracking-wider">Active</span>
                <label class="toggle-switch shrink-0" title="Toggle Active">
                    <input type="checkbox" class="cf-toggle" data-id="${field.id}" ${checked}>
                    <span class="toggle-slider"></span>
                </label>
            </div>
            <div class="flex items-center justify-between gap-3">
                <span class="text-[11px] uppercase font-semibold text-gray-500 tracking-wider">Mandatory</span>
                <label class="toggle-switch shrink-0" title="Toggle Required">
                    <input type="checkbox" class="cf-required-toggle" data-id="${field.id}" ${reqChecked}>
                    <span class="toggle-slider"></span>
                </label>
            </div>
        </div>
        <button class="edit-cf-btn flex-shrink-0 p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Edit"
            data-id="${field.id}"
            data-name="${escapeAttr(field.name)}"
            data-type="${escapeAttr(field.type)}"
            data-options="${escapeAttr(JSON.stringify(field.options || []))}"
            data-active="${field.is_active ? '1' : '0'}"
            data-show_in_table="${field.show_in_table ? '1' : '0'}">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
        </button>
        <button onclick="deleteCustomField(${field.id})"
            class="flex-shrink-0 p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
        </button>
    </div>`;
}

// ─── Create form submission ───────────────────────────────────────────────────
$('#cfForm').on('bouncerFormValid', function(e) {
    e.preventDefault();

    const type = $('#cf_type').val();
    const formData = {
        name:      $('#cf_name').val(),
        type:      type,
        is_active: $('#cf_is_active').is(':checked') ? 1 : 0,
        show_in_table: $('#cf_show_in_table').is(':checked') ? 1 : 0,
        is_required: $('#cf_is_required').is(':checked') ? 1 : 0,
    };

    if (OPTION_BASED_TYPES.includes(type)) {
        formData['options[]'] = [];
        $('#options-list input[name="options[]"]').each(function() {
            if ($(this).val().trim()) formData['options[]'].push($(this).val().trim());
        });
    }

    const btn = $('#saveCfBtn');
    btn.prop('disabled', true).html('<svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Creating...');

    $.ajax({
        url: `/custom-fields`,
        type: 'POST',
        data: formData,
        success: function(res) {
            if (res.success) {
                showToast(res.message);
                if ($('#cf-empty').length) $('#cf-empty').remove();
                $('#cfList').append(res.custom_field_html || buildFieldCard(res.custom_field));
                bindToggle($(`#cf-row-${res.custom_field.id} .cf-toggle`));
                bindTableToggle($(`#cf-row-${res.custom_field.id} .cf-table-toggle`));
                bindRequiredToggle($(`#cf-row-${res.custom_field.id} .cf-required-toggle`));
                $('#cfForm')[0].reset();
                $('#options-container').hide();
                $('#cfFormErrors').addClass('hidden').html('');
                updateFieldCount(1);
            }
        },
        error: function(xhr) {
            const errors = xhr.responseJSON?.errors || {};
            let html = '<ul class="list-disc pl-4 space-y-1">';
            for (let k in errors) html += `<li>${errors[k][0]}</li>`;
            html += '</ul>';
            $('#cfFormErrors').removeClass('hidden').html(html);
        },
        complete: function() {
            btn.prop('disabled', false).html('<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg> Create Custom Field');
        }
    });
});

// ─── Delete ───────────────────────────────────────────────────────────────────
function deleteCustomField(id) {
    openDeleteModal(
        'Delete Custom Field',
        'Are you sure you want to delete this custom field? All saved data for contacts will also be removed. This action cannot be undone.',
        function() {
            $.ajax({
                url: `/custom-fields/${id}`,
                type: 'DELETE',
                success: function(res) {
                    if (res.success) {
                        showToast(res.message);
                        $(`#cf-row-${id}`).fadeOut(250, function() {
                            $(this).remove();
                            updateFieldCount(-1);
                            if ($('#cfList .cf-card').length === 0) {
                                $('#cfList').html(`<div id="cf-empty" class="bg-white rounded-xl border border-dashed border-gray-300 px-6 py-14 text-center">
                                    <p class="text-sm text-gray-500">No custom fields yet. Add one from the form →</p></div>`);
                            }
                        });
                    }
                },
                error: function() { showToast('Error deleting field.', 'error'); }
            });
        }
    );
}

// ─── Toggle active ────────────────────────────────────────────────────────────
function bindToggle(el) {
    el.off('change').on('change', function() {
        const id = $(this).data('id');
        $.ajax({
            url: `/custom-fields/${id}/toggle-active`,
            type: 'PATCH',
            success: function(res) {
                showToast(res.message, res.is_active ? 'success' : 'warning');
                $(`.cf-status-label-${id}`).text(res.is_active ? 'Active' : 'Inactive');
                $(`#cf-row-${id} .edit-cf-btn`).attr('data-active', res.is_active ? '1' : '0');
            },
            error: function() { showToast('Error toggling field.', 'error'); }
        });
    });
}
$('.cf-toggle').each(function() { bindToggle($(this)); });

// ─── Toggle Show in Table ─────────────────────────────────────────────────────
function bindTableToggle(el) {
    el.off('change').on('change', function() {
        const id = $(this).data('id');
        $.ajax({
            url: `/custom-fields/${id}/toggle-show-in-table`,
            type: 'PATCH',
            success: function(res) {
                showToast(res.message, res.show_in_table ? 'success' : 'warning');
                $(`.cf-table-status-label-${id}`).text(res.show_in_table ? 'Visible' : 'Hidden');
                $(`#cf-row-${id} .edit-cf-btn`).attr('data-show_in_table', res.show_in_table ? '1' : '0');
            },
            error: function() { showToast('Error toggling table visibility.', 'error'); }
        });
    });
}
$('.cf-table-toggle').each(function() { bindTableToggle($(this)); });

// ─── Toggle Required ──────────────────────────────────────────────────────────
function bindRequiredToggle(el) {
    el.off('change').on('change', function() {
        const id = $(this).data('id');
        $.ajax({
            url: `/custom-fields/${id}/toggle-required`,
            type: 'PATCH',
            success: function(res) {
                showToast(res.message, res.is_required ? 'success' : 'warning');
                $(`.cf-required-status-label-${id}`).text(res.is_required ? 'Yes' : 'No');
                $(`#cf-row-${id} .edit-cf-btn`).attr('data-is_required', res.is_required ? '1' : '0');
                if (res.is_required) {
                    if ($(`#cf-name-${id}`).parent().find('.bg-red-100').length === 0) {
                        $(`#cf-name-${id}`).parent().find('.flex-wrap').append(`
                            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium bg-red-100 text-red-700" title="Mandatory Field">
                                <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                                Required
                            </span>
                        `);
                    }
                } else {
                    $(`#cf-name-${id}`).parent().find('.bg-red-100').remove();
                }
            },
            error: function() { showToast('Error toggling required status.', 'error'); }
        });
    });
}
$('.cf-required-toggle').each(function() { bindRequiredToggle($(this)); });

// ─── Edit modal ───────────────────────────────────────────────────────────────
// Helper to escape strings for use inside HTML attributes in JS-built markup
function escapeAttr(str) {
    return String(str).replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/'/g,'&#39;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}

function openEditModal(id, name, type, options, isActive, showInTable, isRequired) {
    document.getElementById('edit_cf_id').value = id;
    document.getElementById('edit_cf_name').value = name;
    document.getElementById('edit_cf_type').value = type;
    document.getElementById('edit_cf_is_active').checked = isActive;
    document.getElementById('edit_cf_show_in_table').checked = showInTable;
    document.getElementById('edit_cf_is_required').checked = isRequired;

    // Reset options list
    const list = document.getElementById('edit-options-list');
    list.innerHTML = '';
    if (OPTION_BASED_TYPES.includes(type)) {
        document.getElementById('edit-options-container').style.display = 'block';
        const opts = Array.isArray(options) && options.length ? options : [''];
        opts.forEach(function(val) { addOptionRow('edit-options-list', val); });
    } else {
        document.getElementById('edit-options-container').style.display = 'none';
        addOptionRow('edit-options-list', '');
    }

    document.getElementById('editCfFormErrors').classList.add('hidden');
    document.getElementById('editCfModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

// Delegate click events for edit buttons (works for server-rendered and JS-appended cards)
$(document).on('click', '.edit-cf-btn', function() {
    const btn     = $(this);
    const id      = btn.data('id');
    const name    = btn.attr('data-name');
    const type    = btn.attr('data-type');
    const active  = btn.attr('data-active') === '1';
    const showInTable = btn.attr('data-show_in_table') === '1';
    const isRequired = btn.attr('data-is_required') === '1';
    let   options = [];
    try { options = JSON.parse(btn.attr('data-options')); } catch(e) { options = []; }
    openEditModal(id, name, type, options, active, showInTable, isRequired);
});

function closeEditModal() {
    document.getElementById('editCfModal').classList.remove('open');
    document.body.style.overflow = '';
}

$('#editCfForm').on('submit', function(e) {
    e.preventDefault();
    const id   = $('#edit_cf_id').val();
    const type = $('#edit_cf_type').val();

    const formData = {
        _method:   'PUT',
        name:      $('#edit_cf_name').val().trim(),
        type:      type,
        is_active: $('#edit_cf_is_active').is(':checked') ? 1 : 0,
        show_in_table: $('#edit_cf_show_in_table').is(':checked') ? 1 : 0,
        is_required: $('#edit_cf_is_required').is(':checked') ? 1 : 0,
    };

    if (!formData.name) {
        $('#editCfFormErrors').removeClass('hidden').html('<ul class="list-disc pl-4"><li>Field label is required.</li></ul>');
        return;
    }

    if (OPTION_BASED_TYPES.includes(type)) {
        formData['options[]'] = [];
        $('#edit-options-list input[name="options[]"]').each(function() {
            if ($(this).val().trim()) formData['options[]'].push($(this).val().trim());
        });
        if (!formData['options[]'].length) {
            $('#editCfFormErrors').removeClass('hidden').html('<ul class="list-disc pl-4"><li>Please add at least one option.</li></ul>');
            return;
        }
    }

    const btn = $('#updateCfBtn');
    btn.prop('disabled', true).text('Saving...');

    $.ajax({
        url: `/custom-fields/${id}`,
        type: 'POST',
        data: formData,
        success: function(res) {
            if (res.success) {
                showToast(res.message);
                closeEditModal();
                // Update card in-place
                const existing = $(`#cf-row-${id}`);
                const newCard  = $(buildFieldCard(res.custom_field));
                existing.replaceWith(newCard);
                bindToggle(newCard.find('.cf-toggle'));
                bindTableToggle(newCard.find('.cf-table-toggle'));
                bindRequiredToggle(newCard.find('.cf-required-toggle'));
            }
        },
        error: function(xhr) {
            const errors = xhr.responseJSON?.errors || {};
            let html = '<ul class="list-disc pl-4 space-y-1">';
            for (let k in errors) html += `<li>${errors[k][0]}</li>`;
            html += '</ul>';
            $('#editCfFormErrors').removeClass('hidden').html(html);
        },
        complete: function() { btn.prop('disabled', false).text('Save Changes'); }
    });
});

// ─── Counter badge ────────────────────────────────────────────────────────────
function updateFieldCount(delta) {
    const badge = document.getElementById('fieldCountBadge');
    const n = parseInt(badge.textContent) + delta;
    badge.textContent = n + ' Fields';
}
</script>
@endsection
