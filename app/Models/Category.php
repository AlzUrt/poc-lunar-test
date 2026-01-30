<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kalnoy\Nestedset\NodeTrait;
use Kalnoy\Nestedset\QueryBuilder;


class Category extends Model
{
    use HasFactory;
    use NodeTrait;
    use SoftDeletes;

    protected $table = 'categories';

    protected $guarded = [];

    protected $casts = [
        'attribute_data' => 'array',
    ];


    public function getScopeAttributes()
    {
        return ['category_group_id'];
    }

    /**
     * Return the group relationship.
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(CategoryGroup::class, 'category_group_id');
    }

    public function scopeInGroup(Builder $builder, int $id): Builder
    {
        return $builder->where('category_group_id', $id);
    }

    /**
     * Return the products relationship.
     */
    public function products(): BelongsToMany
    {
        

        return $this->belongsToMany(
            Product::class,
            "category_product"
        )->withPivot([
            'position',
        ])->withTimestamps()->orderByPivot('position');
    }

    /**
     * Get the translated name of ancestor categories.
     */
    public function getBreadcrumbAttribute(): \Illuminate\Support\Collection
    {
        return $this->ancestors->map(function ($ancestor) {
            return $ancestor->translateAttribute('name');
        });
    }


    public function newEloquentBuilder($query): QueryBuilder
    {
        return new QueryBuilder($query);
    }

    public function getThumbnailImage(): string
    {
        return $this->thumbnail?->getUrl('small') ?? '';
    }

    /**
     * Return the mapped attributes relationship.
     */
    public function mappedAttributes(): MorphToMany
    {
        return $this->morphToMany(
            Attribute::class,
            'attributable',
            'attributables'
        )->withTimestamps();
    }
}
