<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'emoji',
        'spice_label',
        'description',
        'image_url',
        'price',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'price'  => 'integer',
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
