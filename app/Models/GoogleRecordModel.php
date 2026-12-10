<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GoogleRecordModel extends Model
{
    protected $table = 'google_records';

    protected $fillable = [
        'created_by',
        'companies_id',
        'latitude',
        'longitude',
        'address',
        'google_place_id',
        'created_when',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'created_when' => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(companiesModel::class, 'companies_id');
    }
}
