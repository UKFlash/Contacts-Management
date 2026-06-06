<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\CustomField;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $contacts = Contact::with('customFieldValues.customField')
                ->where('status', 'active')
                ->select('contacts.*');

            // Only active custom fields in the filter/display

            if ($request->filled('filter_keyword')) {
                $keyword = $request->filter_keyword;
                $contacts->where(function($q) use ($keyword) {
                    $q->where('name', 'like', '%' . $keyword . '%')
                        ->orWhere('email', 'like', '%' . $keyword . '%')
                        ->orWhere('phone', 'like', '%' . $keyword . '%');
                });
            }
            if ($request->filled('filter_gender')) {
                $contacts->where('gender', $request->filter_gender);
            }
            if ($request->has('filter_custom') && is_array($request->filter_custom)) {
                foreach ($request->filter_custom as $cfId => $cfVal) {
                    if (!empty($cfVal)) {
                        $contacts->whereHas('customFieldValues', function ($q) use ($cfId, $cfVal) {
                            $q->where('custom_field_id', $cfId)
                              ->where('value', 'like', '%' . $cfVal . '%');
                        });
                    }
                }
            }

            $tableCustomFields = CustomField::where('is_active', true)->where('show_in_table', true)->orderBy('name')->get();

            $dt = DataTables::of($contacts)
                ->editColumn('name', function ($row) {
                    if ($row->profile_image) {
                        $url = asset('storage/' . $row->profile_image);
                        $profileHtml = '<img class="h-10 w-10 rounded-full object-cover shadow-sm border border-gray-200" src="'.$url.'" alt="profile">';
                    } else {
                        $initial = strtoupper(substr($row->name, 0, 1));
                        $profileHtml = '<div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-500 font-bold">'.$initial.'</div>';
                    }
                    return '<div class="flex items-center space-x-4">
                                <div class="flex-shrink-0">'.$profileHtml.'</div>
                                <div class="font-medium text-gray-900">'.$row->name.'</div>
                            </div>';
                })
                ->addColumn('contact_info', function ($row) {
                    // $phone = $row->phone ?: 'No phone';
                    $phone = ($row->country_code ? $row->country_code : '') . " " . $row->phone;
                    return '<div class="text-gray-900">'.$row->email.'</div><div class="text-gray-500">'.$phone.'</div>';
                })
                ->addColumn('gender_label', function ($row) {
                    if ($row->gender) {
                        return '<span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800">'.ucfirst($row->gender).'</span>';
                    }
                    return '<span class="text-gray-400">-</span>';
                });

            foreach ($tableCustomFields as $field) {
                $dt->addColumn('cf_' . $field->id, function ($row) use ($field) {
                    $val = $row->customFieldValues->where('custom_field_id', $field->id)->first();
                    return $val && $val->value ? $val->value : '-';
                });
            }

            $dt->addColumn('action', function($row){
                $actionBtn = '<div class="flex items-center justify-end"><div class="action-btn-group">';
                if ($row->additional_file) {
                    $url = asset('storage/' . $row->additional_file);
                    $actionBtn .= '<a href="'.$url.'" target="_blank" class="action-btn doc-btn" title="View Document">
                                        <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                        </svg>
                                    </a>';
                }
                $actionBtn .= '<a href="'.route('contacts.show', $row->id).'" class="action-btn view-btn" title="View Details">
                                    <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                                <button onclick="openMergeModal('.$row->id.')" class="action-btn merge-btn" title="Merge">
                                    <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                    </svg>
                                </button>
                                <button onclick="editContact('.$row->id.')" class="action-btn edit-btn" title="Edit">
                                    <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <button onclick="deleteContact('.$row->id.')" class="action-btn delete-btn" title="Delete">
                                    <svg class="h-4 w-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button></div></div>';
                return $actionBtn;
            });

            $rawCols = ['name', 'contact_info', 'gender_label', 'action'];
            return $dt->rawColumns($rawCols)->make(true);
        }

        $customFields = CustomField::where('is_active', true)->orderBy('name')->get();
        $tableCustomFields = $customFields->where('show_in_table', true);
        return view('contacts.index', compact('customFields', 'tableCustomFields'));
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'country_code' => 'nullable|string|max:10',
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|string|in:male,female,other',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'additional_file' => 'nullable|file|max:5120',
        ];

        $customFields = CustomField::where('is_active', true)->get();
        foreach ($customFields as $field) {
            if ($field->is_required) {
                $rules['custom_field_' . $field->id] = 'required';
            }
        }

        $validated = $request->validate($rules);

        $validated['country_code'] = $request->country_code;
        $validated['phone'] = $request->contact_no;

        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request->file('profile_image')->store('contacts', 'public');
        }

        if ($request->hasFile('additional_file')) {
            $validated['additional_file'] = $request->file('additional_file')->store('contacts', 'public');
        }

        $contact = Contact::create($validated);

        // Handle custom fields
        $customFields = CustomField::where('is_active', true)->get();
        foreach ($customFields as $field) {
            $fieldName = 'custom_field_' . $field->id;
            if ($request->has($fieldName)) {
                $val = $request->input($fieldName);
                if (is_array($val)) {
                    $val = implode(', ', $val);
                }
                $contact->customFieldValues()->create([
                    'custom_field_id' => $field->id,
                    'value' => $val,
                ]);
            }
        }

        return response()->json(['success' => true, 'message' => 'Contact created successfully.', 'contact' => $contact->load('customFieldValues')]);
    }

    public function show(Contact $contact)
    {
        $contact->load(['customFieldValues.customField', 'mergedContacts.customFieldValues.customField', 'mergedInto']);
        $customFields = CustomField::where('is_active', true)->orderBy('name')->get();
        return view('contacts.show', compact('contact', 'customFields'));
    }

    public function edit(Contact $contact)
    {
        $contact->load('customFieldValues');

        $data = $contact->toArray();
        $data['profile_image_url']    = $contact->profile_image    ? asset('storage/' . $contact->profile_image)    : null;
        $data['additional_file_url']  = $contact->additional_file  ? asset('storage/' . $contact->additional_file)  : null;

        return response()->json($data);
    }

    public function update(Request $request, Contact $contact)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'country_code' => 'nullable|string|max:10',
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|string|in:male,female,other',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'additional_file' => 'nullable|file|max:5120',
        ];

        $customFields = CustomField::where('is_active', true)->get();
        foreach ($customFields as $field) {
            if ($field->is_required) {
                $rules['custom_field_' . $field->id] = 'required';
            }
        }

        $validated = $request->validate($rules);

        if ($request->hasFile('profile_image')) {
            if ($contact->profile_image) {
                Storage::disk('public')->delete($contact->profile_image);
            }
            $validated['profile_image'] = $request->file('profile_image')->store('contacts', 'public');
        }

        if ($request->hasFile('additional_file')) {
            if ($contact->additional_file) {
                Storage::disk('public')->delete($contact->additional_file);
            }
            $validated['additional_file'] = $request->file('additional_file')->store('contacts', 'public');
        }

        $validated['country_code'] = $request->country_code;
        $validated['phone'] = $request->contact_no;

        $contact->update($validated);

        // Update custom fields
        $customFields = CustomField::where('is_active', true)->get();
        foreach ($customFields as $field) {
            $fieldName = 'custom_field_' . $field->id;
            if ($request->has($fieldName)) {
                $val = $request->input($fieldName);
                if (is_array($val)) {
                    $val = implode(', ', $val);
                }
                $contact->customFieldValues()->updateOrCreate(
                    ['custom_field_id' => $field->id],
                    ['value' => $val]
                );
            } else {
                if ($field->type === 'checkboxgroup' || $field->type === 'checkbox' || $field->type === 'multiselect') {
                    $contact->customFieldValues()->updateOrCreate(
                        ['custom_field_id' => $field->id],
                        ['value' => null]
                    );
                }
            }
        }

        return response()->json(['success' => true, 'message' => 'Contact updated successfully.', 'contact' => $contact->load('customFieldValues')]);
    }

    public function destroy(Contact $contact)
    {
        if ($contact->profile_image) {
            Storage::disk('public')->delete($contact->profile_image);
        }
        if ($contact->additional_file) {
            Storage::disk('public')->delete($contact->additional_file);
        }

        // Delete associated custom field values first
        $contact->customFieldValues()->delete();

        $contact->delete();

        return response()->json(['success' => true, 'message' => 'Contact deleted successfully']);
    }

    public function search(Request $request)
    {
        $query = Contact::where('status', 'active');
        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%");
            });
        }
        if ($request->filled('exclude_id')) {
            $query->where('id', '!=', $request->exclude_id);
        }
        $contacts = $query->limit(15)->get();
        $results = $contacts->map(function($contact) {
            return [
                'id' => $contact->id,
                'text' => $contact->name . ' (' . ($contact->email ?: 'No email') . ')'
            ];
        });
        return response()->json(['results' => $results]);
    }

    public function merge(Request $request)
    {
        $request->validate([
            'master_id' => 'required|exists:contacts,id',
            'secondary_id' => 'required|exists:contacts,id|different:master_id',
        ]);

        $master = Contact::with('customFieldValues.customField')->findOrFail($request->master_id);
        $secondary = Contact::with('customFieldValues.customField')->findOrFail($request->secondary_id);

        $additionalData = $master->additional_data ?? [];

        // Merge standard fields
        if (empty($master->email) && !empty($secondary->email)) {
            $master->email = $secondary->email;
        } elseif (!empty($master->email) && !empty($secondary->email) && $master->email !== $secondary->email) {
            $additionalData['merged_emails'][] = $secondary->email;
        }

        if (empty($master->phone) && !empty($secondary->phone)) {
            $master->phone = $secondary->phone;
            $master->country_code = $secondary->country_code;
        } elseif (!empty($master->phone) && !empty($secondary->phone) && $master->phone !== $secondary->phone) {
            $additionalData['merged_phones'][] = ($secondary->country_code ? '' . $secondary->country_code . ' ' : '') . $secondary->phone;
        }

        if (empty($master->gender) && !empty($secondary->gender)) {
            $master->gender = $secondary->gender;
        }

        if (empty($master->profile_image) && !empty($secondary->profile_image)) {
            $master->profile_image = $secondary->profile_image;
        }

        // Merge Custom Fields
        $masterCfValues = $master->customFieldValues->keyBy('custom_field_id');
        $secondaryCfValues = $secondary->customFieldValues->keyBy('custom_field_id');

        foreach ($secondaryCfValues as $cfId => $secondaryVal) {
            if (!$masterCfValues->has($cfId)) {
                // Master lacks this custom field, reassign it
                $secondaryVal->contact_id = $master->id;
                $secondaryVal->save();
            } else {
                // Both have it, compare values
                $masterVal = $masterCfValues->get($cfId);
                if ($masterVal->value !== $secondaryVal->value && !empty($secondaryVal->value)) {
                    $cfName = $secondaryVal->customField->name ?? 'Field_' . $cfId;
                    $additionalData['merged_custom_fields'][$cfName][] = $secondaryVal->value;
                }
            }
        }

        $master->additional_data = $additionalData;
        $master->save();

        // Update secondary contact
        $secondary->status = 'merged';
        $secondary->merged_into_id = $master->id;
        $secondary->save();

        return response()->json(['message' => 'Contacts merged successfully!']);
    }
}
