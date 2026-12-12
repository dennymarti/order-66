<?php

namespace App\Models;

class User extends Model
{
    protected $fillable = ['firstname', 'name', 'username', 'password'];

    protected $hidden = ['password', 'remember_token'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
