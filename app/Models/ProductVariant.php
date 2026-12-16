<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $fillable = ['product_id', 'name', 'sku', 'price', 'sale_price', 'stock_quantity', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'sale_price' => 'decimal:2', 'is_active' => 'boolean'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getEffectivePriceAttribute(): float
    {
        $base = $this->price !== null ? (float) $this->price : (float) $this->product->price;
        $sale = $this->price !== null ? $this->sale_price : $this->product->sale_price;

        return ($sale !== null && $sale > 0 && $sale < $base) ? (float) $sale : $base;
    }

    public function getRegularPriceAttribute(): float
    {
        return $this->price !== null ? (float) $this->price : (float) $this->product->price;
    }
}
