<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRole extends Model
{
    protected $fillable = [
        'role_name',
        'can_manage_annonce',
        'can_manage_any_annonce',
        'can_manage_agenda',
        'can_manage_website',
    ];
}
