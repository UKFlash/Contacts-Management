@extends('layouts.app')

@section('content')
<style>
    .detail-card {
        background: white;
        border-radius: 0.75rem;
        border: 1px solid #f3f4f6;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }
    .detail-card-header {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #f3f4f6;
        background: #f9fafb;
    }
    .detail-card-body {
        padding: 1.5rem;
    }
    .detail-row {
        display: flex;
        padding: 0.625rem 0;
        border-bottom: 1px solid #f9fafb;
    }
    .detail-row:last-child { border-bottom: none; }
    .detail-label {
        width: 40%;
        font-size: 0.8125rem;
        font-weight: 500;
        color: #6b7280;
        flex-shrink: 0;
    }
    .detail-value {
        font-size: 0.875rem;
        color: #111827;
        font-weight: 500;
    }
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.125rem 0.625rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: capitalize;
    }
    .status-active { background: #dcfce7; color: #166534; }
    .status-merged { background: #fef3c7; color: #92400e; }
    .timeline-line {
        position: absolute;
        left: 1.125rem;
        top: 2.5rem;
        bottom: 0;
        width: 2px;
        background: #e5e7eb;
    }
    .timeline-dot {
        width: 0.75rem;
        height: 0.75rem;
        border-radius: 50%;
        border: 2px solid white;
        position: absolute;
        left: 0.75rem;
        top: 0.375rem;
        z-index: 1;
    }
    .merged-contact-card {
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        overflow: hidden;
        transition: all 0.2s;
    }
    .merged-contact-card:hover {
        border-color: #c7d2fe;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.08);
    }
</style>

<!-- Breadcrumb & Header -->
<div class="mb-6">
    <nav class="flex items-center text-sm text-gray-500 mb-4" aria-label="Breadcrumb">
        <a href="{{ route('contacts.index') }}" class="hover:text-indigo-600 transition-colors">Contacts</a>
        <svg class="w-4 h-4 mx-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-900 font-medium">{{ $contact->name }}</span>
    </nav>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center space-x-4">
            @if($contact->profile_image)
                <img src="{{ asset('storage/' . $contact->profile_image) }}" alt="{{ $contact->name }}" class="h-16 w-16 rounded-full object-cover shadow-md border-2 border-white ring-2 ring-indigo-100">
            @else
                <div class="h-16 w-16 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-2xl font-bold shadow-md">
                    {{ strtoupper(substr($contact->name, 0, 1)) }}
                </div>
            @endif
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $contact->name }}</h1>
                <div class="flex items-center space-x-3 mt-1">
                    <span class="status-badge {{ $contact->status === 'active' ? 'status-active' : 'status-merged' }}">
                        <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $contact->status === 'active' ? 'bg-green-500' : 'bg-amber-500' }}"></span>
                        {{ $contact->status }}
                    </span>
                    @if($contact->mergedContacts->count() > 0)
                        <span class="text-xs text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full font-medium">
                            {{ $contact->mergedContacts->count() }} contact(s) merged in
                        </span>
                    @endif
                </div>
            </div>
        </div>
        <div class="mt-4 sm:mt-0 flex items-center space-x-3">
            <a href="{{ route('contacts.index') }}" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Back to List
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column: Contact Details -->
    <div class="lg:col-span-2 space-y-6">

        <!-- Personal Information -->
        <div class="detail-card">
            <div class="detail-card-header">
                <h2 class="text-sm font-semibold text-gray-800 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Personal Information
                </h2>
            </div>
            <div class="detail-card-body">
                <div class="detail-row">
                    <div class="detail-label">Full Name</div>
                    <div class="detail-value">{{ $contact->name }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Email Address</div>
                    <div class="detail-value">
                        @if($contact->email)
                            <a href="mailto:{{ $contact->email }}" class="text-indigo-600 hover:underline">{{ $contact->email }}</a>
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Phone Number</div>
                    <div class="detail-value">
                        @if($contact->phone)
                            {{ $contact->country_code }} {{ $contact->phone }}
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Gender</div>
                    <div class="detail-value">
                        @if($contact->gender)
                            <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-800">{{ ucfirst($contact->gender) }}</span>
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        <span class="status-badge {{ $contact->status === 'active' ? 'status-active' : 'status-merged' }}">{{ ucfirst($contact->status) }}</span>
                        @if($contact->status === 'merged' && $contact->mergedInto)
                            <span class="ml-2 text-xs text-gray-500">→ merged into 
                                <a href="{{ route('contacts.show', $contact->mergedInto->id) }}" class="text-indigo-600 hover:underline font-medium">{{ $contact->mergedInto->name }}</a>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Custom Fields -->
        @if($contact->customFieldValues->count() > 0)
        <div class="detail-card">
            <div class="detail-card-header">
                <h2 class="text-sm font-semibold text-gray-800 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                    Custom Fields
                </h2>
            </div>
            <div class="detail-card-body">
                @foreach($contact->customFieldValues as $cfv)
                    <div class="detail-row">
                        <div class="detail-label">{{ $cfv->customField->name ?? 'Unknown Field' }}</div>
                        <div class="detail-value">
                            @if(isset($cfv->customField) && $cfv->customField->type === 'checkbox')
                                {{ ($cfv->value == 1 || $cfv->value === '1' || $cfv->value === 'true' || $cfv->value === true) ? 'Yes' : 'No' }}
                            @else
                                {{ $cfv->value ?: '—' }}
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Preserved / Merged Data (additional_data JSON) -->
        @if($contact->additional_data && (
            !empty($contact->additional_data['merged_emails'] ?? []) ||
            !empty($contact->additional_data['merged_phones'] ?? []) ||
            !empty($contact->additional_data['merged_custom_fields'] ?? [])
        ))
        <div class="detail-card border-amber-200">
            <div class="detail-card-header bg-amber-50">
                <h2 class="text-sm font-semibold text-amber-800 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Preserved Data from Merged Contacts
                </h2>
            </div>
            <div class="detail-card-body">
                <p class="text-xs text-gray-500 mb-3">These values were different from the master record and have been preserved for data integrity.</p>

                @if(!empty($contact->additional_data['merged_emails'] ?? []))
                    @foreach($contact->additional_data['merged_emails'] as $mergedEmail)
                        <div class="detail-row">
                            <div class="detail-label flex items-center">
                                <span class="inline-flex items-center justify-center w-5 h-5 rounded bg-amber-100 text-amber-600 text-xs font-bold mr-2">@</span>
                                Additional Email
                            </div>
                            <div class="detail-value text-amber-800">{{ $mergedEmail }}</div>
                        </div>
                    @endforeach
                @endif

                @if(!empty($contact->additional_data['merged_phones'] ?? []))
                    @foreach($contact->additional_data['merged_phones'] as $mergedPhone)
                        <div class="detail-row">
                            <div class="detail-label flex items-center">
                                <span class="inline-flex items-center justify-center w-5 h-5 rounded bg-amber-100 text-amber-600 text-xs font-bold mr-2">📞</span>
                                Additional Phone
                            </div>
                            <div class="detail-value text-amber-800">{{ $mergedPhone }}</div>
                        </div>
                    @endforeach
                @endif

                @if(!empty($contact->additional_data['merged_custom_fields'] ?? []))
                    @foreach($contact->additional_data['merged_custom_fields'] as $cfName => $values)
                        @foreach($values as $val)
                            <div class="detail-row">
                                <div class="detail-label flex items-center">
                                    <span class="inline-flex items-center justify-center w-5 h-5 rounded bg-amber-100 text-amber-600 text-xs font-bold mr-2">⚙</span>
                                    {{ $cfName }}
                                </div>
                                <div class="detail-value text-amber-800">{{ $val }}</div>
                            </div>
                        @endforeach
                    @endforeach
                @endif
            </div>
        </div>
        @endif

        <!-- Merge History / Tracking -->
        @if($contact->mergedContacts->count() > 0)
        <div class="detail-card border-indigo-200">
            <div class="detail-card-header bg-indigo-50">
                <h2 class="text-sm font-semibold text-indigo-800 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    Contacts Merged Into This Record
                </h2>
            </div>
            <div class="detail-card-body space-y-4">
                @foreach($contact->mergedContacts as $merged)
                    <div class="merged-contact-card">
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center space-x-3">
                                    @if($merged->profile_image)
                                        <img src="{{ asset('storage/' . $merged->profile_image) }}" alt="{{ $merged->name }}" class="h-10 w-10 rounded-full object-cover border border-gray-200">
                                    @else
                                        <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-sm font-bold">
                                            {{ strtoupper(substr($merged->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <h4 class="text-sm font-semibold text-gray-900">{{ $merged->name }}</h4>
                                        <p class="text-xs text-gray-500">Merged on {{ $merged->updated_at->format('M d, Y \a\t h:i A') }}</p>
                                    </div>
                                </div>
                                <span class="status-badge status-merged">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></span>
                                    Merged
                                </span>
                            </div>

                            <!-- Merged contact's original data -->
                            <div class="bg-gray-50 rounded-lg p-3">
                                <h5 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Original Data (Before Merge)</h5>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-1">
                                    <div class="flex justify-between text-xs py-1">
                                        <span class="text-gray-500">Email</span>
                                        <span class="text-gray-900 font-medium">{{ $merged->email ?: '—' }}</span>
                                    </div>
                                    <div class="flex justify-between text-xs py-1">
                                        <span class="text-gray-500">Phone</span>
                                        <span class="text-gray-900 font-medium">{{ $merged->phone ?: '—' }}</span>
                                    </div>
                                    <div class="flex justify-between text-xs py-1">
                                        <span class="text-gray-500">Gender</span>
                                        <span class="text-gray-900 font-medium">{{ $merged->gender ? ucfirst($merged->gender) : '—' }}</span>
                                    </div>
                                    <div class="flex justify-between text-xs py-1">
                                        <span class="text-gray-500">Contact ID</span>
                                        <span class="text-gray-900 font-medium">#{{ $merged->id }}</span>
                                    </div>
                                </div>

                                @if($merged->customFieldValues->count() > 0)
                                    <div class="mt-2 pt-2 border-t border-gray-200">
                                        <h6 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Custom Fields</h6>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-1">
                                            @foreach($merged->customFieldValues as $cfv)
                                                <div class="flex justify-between text-xs py-1">
                                                    <span class="text-gray-500">{{ $cfv->customField->name ?? 'Field' }}</span>
                                                    <span class="text-gray-900 font-medium">{{ $cfv->value ?: '—' }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- Right Column: Sidebar -->
    <div class="space-y-6">

        <!-- Files & Documents -->
        <div class="detail-card">
            <div class="detail-card-header">
                <h2 class="text-sm font-semibold text-gray-800 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Files & Documents
                </h2>
            </div>
            <div class="detail-card-body space-y-3">
                <div>
                    <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Profile Image</span>
                    @if($contact->profile_image)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $contact->profile_image) }}" alt="Profile" class="w-full h-40 object-cover rounded-lg border border-gray-200">
                        </div>
                    @else
                        <p class="mt-1 text-sm text-gray-400">No profile image uploaded</p>
                    @endif
                </div>
                <div>
                    <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Additional Document</span>
                    @if($contact->additional_file)
                        <a href="{{ asset('storage/' . $contact->additional_file) }}" target="_blank" class="mt-2 flex items-center p-3 bg-gray-50 rounded-lg border border-gray-200 hover:bg-indigo-50 hover:border-indigo-200 transition-colors group">
                            <svg class="w-8 h-8 text-gray-400 group-hover:text-indigo-500 transition-colors flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-700 group-hover:text-indigo-600">View Document</p>
                                <p class="text-xs text-gray-500">Click to open in new tab</p>
                            </div>
                        </a>
                    @else
                        <p class="mt-1 text-sm text-gray-400">No document uploaded</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Record Info -->
        <div class="detail-card">
            <div class="detail-card-header">
                <h2 class="text-sm font-semibold text-gray-800 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Record Info
                </h2>
            </div>
            <div class="detail-card-body text-sm">
                <div class="detail-row">
                    <div class="detail-label">Contact ID</div>
                    <div class="detail-value">#{{ $contact->id }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Created</div>
                    <div class="detail-value">{{ $contact->created_at->format('M d, Y h:i A') }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Last Updated</div>
                    <div class="detail-value">{{ $contact->updated_at->format('M d, Y h:i A') }}</div>
                </div>
                @if($contact->merged_into_id)
                <div class="detail-row">
                    <div class="detail-label">Merged Into</div>
                    <div class="detail-value">
                        <a href="{{ route('contacts.show', $contact->merged_into_id) }}" class="text-indigo-600 hover:underline font-medium flex items-center">
                            {{ $contact->mergedInto->name ?? 'Contact #' . $contact->merged_into_id }}
                            <svg class="w-3.5 h-3.5 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                    </div>
                </div>
                @endif
                <div class="detail-row">
                    <div class="detail-label">Merges Absorbed</div>
                    <div class="detail-value">{{ $contact->mergedContacts->count() }}</div>
                </div>
            </div>
        </div>

        <!-- Merge Summary -->
        @if($contact->mergedContacts->count() > 0)
        <div class="detail-card border-green-200">
            <div class="detail-card-header bg-green-50">
                <h2 class="text-sm font-semibold text-green-800 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Merge Timeline
                </h2>
            </div>
            <div class="detail-card-body">
                <div class="relative">
                    @if($contact->mergedContacts->count() > 1)
                        <div class="timeline-line"></div>
                    @endif
                    @foreach($contact->mergedContacts as $i => $merged)
                        <div class="relative pl-8 {{ $i < $contact->mergedContacts->count() - 1 ? 'pb-4' : '' }}">
                            <div class="timeline-dot bg-indigo-500"></div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $merged->name }}</p>
                                <p class="text-xs text-gray-500">{{ $merged->updated_at->format('M d, Y \a\t h:i A') }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">ID #{{ $merged->id }} → absorbed into #{{ $contact->id }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
