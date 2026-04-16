<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    public const TYPES = ['plant', 'pot', 'soil', 'vitamin', 'accessory'];

    public $timestamps = false;

    protected $fillable = [
        'category_id', 'name', 'slug', 'sku', 'scientific_name',
        'description', 'price', 'compare_at_price', 'type',
        'rating_avg', 'is_active', 'created_at', 'updated_at',
    ];

    protected function casts(): array
    {
        return [
            'price'           => 'decimal:2',
            'compare_at_price'=> 'decimal:2',
            'rating_avg'      => 'decimal:2',
            'is_active'       => 'boolean',
            'created_at'      => 'datetime',
            'updated_at'      => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }
}
