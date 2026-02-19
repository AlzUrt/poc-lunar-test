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

    public function attributeData(): MorphMany
    {
        return $this->attributeValues();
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
     * Scope to filter products by product type name
     */
    public function scopeProductType(Builder $query, string $typeName): Builder
    {
        return $query->whereHas('productType', function ($q) use ($typeName) {
            $q->where('name', $typeName);
        });
    }

    /**
     * Scope to filter products by expired license date
     */
    public function scopeExpiredLicenseBefore(Builder $query, string $date): Builder
    {
        // On récupère l'ID de l'attribut date_fin_de_licence
        $attribute = \App\Models\Attribute::where('handle', 'date_fin_de_licence')
            ->where('attribute_type', 'product')
            ->first();

        if (!$attribute) {
            // Si l'attribut n'existe pas, retourner aucun résultat
            return $query->whereRaw('1 = 0');
        }

        // Récupérer tous les IDs des attribute_values avec date < $date
        $expiredProductIds = \App\Models\AttributeValue::where('attribute_id', $attribute->id)
            ->where('attributable_type', self::class)
            ->get()
            ->filter(function ($attrValue) use ($date) {
                $data = unserialize($attrValue->getRawOriginal('value'));
                $licenseDate = $data['value'] ?? null;
                return $licenseDate && $licenseDate < $date;
            })
            ->pluck('attributable_id')
            ->toArray();

        // Si aucun produit ne correspond, retourner une query vide
        if (empty($expiredProductIds)) {
            return $query->whereRaw('1 = 0');
        }

        // Retourner seulement les produits qui ont l'attribut ET dont la date est expirée
        return $query->whereIn('id', $expiredProductIds);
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
