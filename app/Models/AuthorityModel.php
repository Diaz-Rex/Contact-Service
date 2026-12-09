<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuthorityModel extends Model
{
    protected $table = 'authority';

    public $timestamps = false;

    protected $fillable = ['user_id', 'linkName_id'];
}
