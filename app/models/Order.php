<?php

namespace App\Models;

class Order extends Model
{
    protected $fillable = ['user_id', 'bread_id', 'length_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bread()
    {
        return $this->belongsTo(Bread::class);
    }

    public function length()
    {
        return $this->belongsTo(Length::class);
    }

    public function toppings()
    {
        return $this->belongsToMany(Topping::class, 'order_topping');
    }
}
