<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactsModel extends Model
{
    protected $table = 'contacts';

    protected $fillable = [
        'contact',
        'contact_nane',
        'created_by',
        'companies_id',
        'created_when',
    ];

    protected $casts = [
        'created_when' => 'datetime',
    ];
}