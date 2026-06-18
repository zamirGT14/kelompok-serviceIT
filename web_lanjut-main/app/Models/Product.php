<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_category_id',
        'sku',
        'name',
        'slug',
        'description',
        'price',
        'cost_price',
        'stock',
        'stock_min_threshold',
        'weight_gram',
        'is_active',
    ];

    protected $casts = [
        'price' => 'float',
        'cost_price' => 'float',
        'stock' => 'integer',
        'stock_min_threshold' => 'integer',
        'weight_gram' => 'integer',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function stockLogs()
    {
        return $this->hasMany(StockLog::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
