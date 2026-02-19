<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;



class Product extends Model
{
    use HasFactory;

    /**
     * Get the morph name for the model.
     */
    public static function morphName(): string
    {
        return 'product';
    }

    /**
     * Define which attributes should be
     * fillable during mass assignment.
     *
     * @var array
     */
    protected $fillable = [
        'product_type_id',
        'status',
        'brand_id',
    ];

    /**
     * Default attribute values.
     *
     * @var array
     */
    protected $attributes = [];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [];

    /**
     * Record's title
     */
    protected function recordTitle(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value) => $this->translateAttribute('name'),
        );
    }

    public function mappedAttributes(): EloquentCollection
    {
        return $this->productType->mappedAttributes;
    }

    public function productType(): BelongsTo
    {
        return $this->belongsTo(ProductType::class);
    }

    public function attributeValues(): MorphMany
    {
        return $this->morphMany(
            \App\Models\AttributeValue::class,
            'attributable'
        );
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            \App\Models\Category::class,
            'category_product'
        )->withPivot(['position'])->orderByPivot('position')->withTimestamps();
    }


    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->whereStatus($status);
    }

    /**
     * Get the value of a product attribute by its handle
     */
    public function getProductAttributeValue(string $handle): mixed
    {
        $attribute = \App\Models\Attribute::where('handle', $handle)
            ->where('attribute_type', 'product')
            ->first();

        if (!$attribute) {
            return null;
        }

        $attributeValue = $this->attributeValues()
            ->where('attribute_id', $attribute->id)
            ->first();

        return $attributeValue ? $attributeValue->value : null;
    }

    /**
     * Set the value of a product attribute by its handle
     */
    public function setProductAttributeValue(string $handle, mixed $value): void
    {
        $attribute = \App\Models\Attribute::where('handle', $handle)
            ->where('attribute_type', 'product')
            ->first();

        if ($attribute) {
            $this->attributeValues()->updateOrCreate(
                ['attribute_id' => $attribute->id],
                ['value' => $value]
            );
        }
    }

}
