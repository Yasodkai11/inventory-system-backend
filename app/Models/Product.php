<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'quantity',
        'low_stock_threshold',
        'category_id',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    // Helper methods
    public function isLowStock()
    {
        return $this->quantity <= $this->low_stock_threshold;
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function reduceStock($quantity)
    {
        if ($this->quantity < $quantity) {
            return false;
        }
        $this->quantity -= $quantity;
        $this->save();
        return true;
    }
}