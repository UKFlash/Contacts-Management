<?php

namespace App\Http\Controllers;

use App\Models\CustomField;
use Illuminate\Http\Request;

class CustomFieldController extends Controller
{
    public function index()
    {
        $customFields = CustomField::orderByDesc('is_active')->orderBy('name')->get();
        return view('custom_fields.index', compact('customFields'));
    }

    public function store(Request $request)
    {
        $optionBased = CustomField::optionBasedTypes();

        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'type'      => 'required|string|in:text,textarea,number,date,select,multiselect,checkbox,checkboxgroup,radio',
            'options'   => [in_array($request->type, $optionBased) ? 'required' : 'nullable', 'array', 'min:1'],
            'options.*' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
            'show_in_table' => 'nullable|boolean',
            'is_required' => 'nullable|boolean',
        ]);

        $validated['options']   = in_array($validated['type'], $optionBased) ? ($validated['options'] ?? null) : null;
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['show_in_table'] = $request->boolean('show_in_table', false);
        $validated['is_required'] = $request->boolean('is_required', false);

        $customField = CustomField::create($validated);

        return response()->json([
            'success'      => true,
            'message'      => 'Custom field added.',
            'custom_field' => $customField,
        ]);
    }

    public function update(Request $request, CustomField $customField)
    {
        $optionBased = CustomField::optionBasedTypes();

        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'type'      => 'required|string|in:text,textarea,number,date,select,multiselect,checkbox,checkboxgroup,radio',
            'options'   => [in_array($request->type, $optionBased) ? 'required' : 'nullable', 'array', 'min:1'],
            'options.*' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
            'show_in_table' => 'nullable|boolean',
            'is_required' => 'nullable|boolean',
        ]);

        $validated['options']   = in_array($validated['type'], $optionBased) ? ($validated['options'] ?? null) : null;
        $validated['is_active'] = $request->boolean('is_active', $customField->is_active);
        $validated['show_in_table'] = $request->boolean('show_in_table', $customField->show_in_table);
        $validated['is_required'] = $request->boolean('is_required', $customField->is_required);

        $customField->update($validated);

        return response()->json([
            'success'      => true,
            'message'      => 'Custom field updated.',
            'custom_field' => $customField->fresh(),
        ]);
    }

    public function toggleActive(CustomField $customField)
    {
        $customField->update(['is_active' => !$customField->is_active]);

        return response()->json([
            'success'   => true,
            'is_active' => $customField->is_active,
            'message'   => 'Custom field ' . ($customField->is_active ? 'activated' : 'deactivated') . '.',
        ]);
    }

    public function toggleShowInTable(CustomField $customField)
    {
        $customField->update(['show_in_table' => !$customField->show_in_table]);

        return response()->json([
            'success'       => true,
            'show_in_table' => $customField->show_in_table,
            'message'       => 'Custom field ' . ($customField->show_in_table ? 'shown in datatable' : 'hidden from datatable') . '.',
        ]);
    }

    public function toggleRequired(CustomField $customField)
    {
        $customField->update(['is_required' => !$customField->is_required]);

        return response()->json([
            'success'     => true,
            'is_required' => $customField->is_required,
            'message'     => 'Custom field marked as ' . ($customField->is_required ? 'required' : 'optional') . '.',
        ]);
    }

    public function destroy(CustomField $customField)
    {
        $customField->delete();
        return response()->json(['success' => true, 'message' => 'Custom field deleted.']);
    }
}
