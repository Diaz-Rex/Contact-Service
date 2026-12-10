<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConnectCompaniesModel extends Model
{
    protected $table = 'connect_companies';

    protected $fillable = [
        'type',
        'link',
        'companies_id',
        'created_by',
        'created_when',
    ];
}
