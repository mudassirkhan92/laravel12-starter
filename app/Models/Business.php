<?php

namespace App\Models;

use Laratrust\Models\Team as LaratrustTeam;

class Business extends LaratrustTeam
{
    public $guarded = [];

    protected $casts = ['is_active' => 'boolean'];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
