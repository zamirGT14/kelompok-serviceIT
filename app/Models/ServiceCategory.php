<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'price_estimate_min',
        'price_estimate_max',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price_estimate_min' => 'float',
        'price_estimate_max' => 'float',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function services()
    {
        return $this->hasMany(Service::class, 'category_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
