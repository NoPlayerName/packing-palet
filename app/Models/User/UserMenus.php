<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Model;

class UserMenus extends Model
{
    protected $table = 'user_menu';

    protected $fillable = [
        'user_id',
        'menu_id',
        'created_by',
        'updated_by',
    ];
}
