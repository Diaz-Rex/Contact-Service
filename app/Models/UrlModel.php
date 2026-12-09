<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UrlModel extends Model
{
    public const SIDEBAR_LINKS = ['dashboard', 'superadmin', 'authority', 'user_management', 'guest_admin'];

    protected $table = 'table_urls';

    public $timestamps = false;

    protected $fillable = ['linkName'];
}
