<?php

namespace App\Models;

class Category extends Model
{
    protected $fillable = ['name'];

    public function toppings()
    {
        return $this->hasMany(Topping::class);
    }
}
