<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class companiesModel extends Model
{
    use HasFactory;

    protected $table = 'companies';

    protected $fillable = [
        'logo_path',
        'company_name',
        'category',
        'color_scheme',
        'created_by',
        'created_when',
    ];

    protected $casts = [
        'created_when' => 'datetime',
    ];

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
