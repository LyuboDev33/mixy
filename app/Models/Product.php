<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'sku',
        'slug',
        'description',
        'stock',
        'purchase_price',
        'retailer_price',
        'discount',
        'price',
        'video_link',
        'category_id',
        'main_image',
        'gallery',
    ];

    protected $casts = [
        'gallery'        => 'array',
        'stock'          => 'integer',
        'purchase_price' => 'decimal:2',
        'retailer_price' => 'decimal:2',
        'price'          => 'decimal:2',
    ];

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            Category::class,
            'product_category'
        );
    }

    public function attributeValues(): BelongsToMany
    {
        return $this->belongsToMany(
            AttributeValue::class,
            'product_attribute_value'
        )->withTimestamps();
    }

    public function variants(): BelongsToMany
    {
        return $this->belongsToMany(
            Product::class,
            'product_variants',
            'parent_product_id',
            'variant_product_id'
        );
    }

    public function variantParent(): BelongsToMany
    {
        return $this->belongsToMany(
            Product::class,
            'product_variants',
            'variant_product_id',
            'parent_product_id'
        );
    }
}
