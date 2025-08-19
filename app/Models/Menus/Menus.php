<?php

namespace App\Models\Menus;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Menus extends Model
{
    protected $table = 'menus';

    protected $primaryKey = 'id';

    protected $casts = [
        'parent_id' => 'integer',
    ];

    protected $fillable = [
        'name',
        'icon',
        'route_name',
        'parent_id',
        'created_by',
        'updated_by',
        // 'order', // Uncomment if you want to use order
    ];

    public function children()
    {
        return $this->hasMany(Menus::class, 'parent_id', 'id');
    }

    public function user()
    {
        return $this->belongsToMany(User::class, 'user_menu');
    }
}
