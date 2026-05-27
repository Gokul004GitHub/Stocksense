<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @method static Builder where(string|\Closure $column, mixed $operator = null, mixed $value = null, string $boolean = 'and')
 * @method static Builder withCount(array|string $relations)
 * @method static \Illuminate\Database\Eloquent\Collection all(array|string $columns = ['*'])
 * @method static Category create(array $attributes = [])
 * @method static Category|null find(int|string $id)
 * @method static Builder query()
 */
class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description', 'icon', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
