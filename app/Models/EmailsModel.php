<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailsModel extends Model
{
    protected $table = 'emails';

    protected $fillable = [
        'created_by',
        'created_when',
        'email_name',
        'email',
        'companies_id',
    ];

    protected $casts = [
        'created_when' => 'datetime',
    ];
}