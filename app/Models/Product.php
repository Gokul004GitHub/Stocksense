<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

/**
 * @method static Builder inStock()
 * @method static Builder lowStock()
 * @method static Builder outOfStock()
 * @method static Builder search(string $term)
 * @method static int    count()
 * @method static mixed  sum(\Illuminate\Database\Query\Expression|string $expr)
 * @method static Builder with(array|string $relations)
 * @method static Builder where(string|\Closure $column, mixed $operator = null, mixed $value = null, string $boolean = 'and')
 * @method static Builder latest(string $column = 'created_at')
 * @method static \Illuminate\Pagination\LengthAwarePaginator paginate(int $perPage = 15, array $columns = ['*'], string $pageName = 'page', int|null $page = null)
 * @method static Product|null find(int|string $id)
 * @method static Product create(array $attributes = [])
 * @method static Builder query()
 * @method static Builder orWhere(string|\Closure $column, mixed $operator = null, mixed $value = null)
 */
class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'sku', 'description', 'price', 'cost_price',
        'stock_quantity', 'reorder_point', 'category_id',
        'image_url', 'barcode', 'is_active', 'sales_count',
    ];

    protected $casts = [
        'price'          => 'decimal:2',
        'cost_price'     => 'decimal:2',
        'is_active'      => 'boolean',
        'stock_quantity' => 'integer',
        'reorder_point'  => 'integer',
        'sales_count'    => 'integer',
    ];

    // ── Relationships ─────────────────────────────────────────────────────────

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // ── Scopes ────────────────────────────────────────────────────────────────

    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('stock_quantity', '>', 0)
                     ->whereColumn('stock_quantity', '>', 'reorder_point');
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->where('stock_quantity', '>', 0)
                     ->whereColumn('stock_quantity', '<=', 'reorder_point');
    }

    public function scopeOutOfStock(Builder $query): Builder
    {
        return $query->where('stock_quantity', 0);
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function (Builder $q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('sku', 'like', "%{$term}%")
              ->orWhere('barcode', 'like', "%{$term}%")
              ->orWhere('description', 'like', "%{$term}%");
        });
    }

    // ── Accessors ─────────────────────────────────────────────────────────────

    public function getStockStatusAttribute(): string
    {
        if ($this->stock_quantity === 0) return 'Out of Stock';
        if ($this->stock_quantity <= $this->reorder_point) return 'Low Stock';
        return 'In Stock';
    }

    public function getStockStatusColorAttribute(): string
    {
        return match ($this->stock_status) {
            'Out of Stock' => 'red',
            'Low Stock'    => 'yellow',
            default        => 'green',
        };
    }

    public function getProfitMarginAttribute(): float
    {
        if ($this->cost_price <= 0) return 0;
        return round((($this->price - $this->cost_price) / $this->price) * 100, 1);
    }
}
