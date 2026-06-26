<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'brand_id',
        'supplier_id',

        'code',
        'name',

        'import_price',
        'selling_price',
        'stock_quantity',

        'unit',
        'image',
        'product_images',
        'product_attributes',

        'status',
        'note',
        'description',
        'weight',

        'location',
        'product_type',
        'has_warranty',
        'is_direct_sale',
        'is_channel_linked',
    ];

    protected $casts = [
        'status' => 'boolean',
        'import_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'weight' => 'decimal:2',
        'product_images' => 'array',
        'product_attributes' => 'array',
        'has_warranty' => 'boolean',
        'is_direct_sale' => 'boolean',
        'is_channel_linked' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function getMainImageUrlAttribute(): ?string
    {
        if (!empty($this->image)) {
            return asset('storage/' . $this->image);
        }

        $firstImage = $this->images()->orderBy('sort_order')->first();

        if ($firstImage && !empty($firstImage->image_path)) {
            return asset('storage/' . $firstImage->image_path);
        }

        $images = $this->product_images ?? [];

        if (is_array($images) && !empty($images[0])) {
            return asset('storage/' . $images[0]);
        }

        return null;
    }
}