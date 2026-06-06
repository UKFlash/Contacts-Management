<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomField extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type', 'options', 'is_active', 'show_in_table', 'is_required'];

    protected $casts = [
        'options'       => 'array',
        'is_active'     => 'boolean',
        'show_in_table' => 'boolean',
        'is_required'   => 'boolean',
    ];

    public function contactValues()
    {
        return $this->hasMany(ContactCustomFieldValue::class);
    }

    /**
     * Types that require user-defined options (choices).
     */
    public static function optionBasedTypes(): array
    {
        return ['select', 'multiselect', 'checkboxgroup', 'radio'];
    }
}
