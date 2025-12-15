<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemAdmin extends Model
{
    protected $table = 'system_admins';
    protected $primaryKey = 'admin_id';
    public $timestamps = true;

    protected $fillable = [
        'name',
        'email',
        'role',
        'last_login',
    ];
}
