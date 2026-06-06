<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'country_code',
        'phone',
        'gender',
        'profile_image',
        'additional_file',
        'status',
        'merged_into_id',
        'additional_data',
    ];

    protected $casts = [
        'additional_data' => 'array',
    ];

    public function customFieldValues()
    {
        return $this->hasMany(ContactCustomFieldValue::class);
    }

    public function mergedInto()
    {
        return $this->belongsTo(Contact::class, 'merged_into_id');
    }

    public function mergedContacts()
    {
        return $this->hasMany(Contact::class, 'merged_into_id');
    }
}
