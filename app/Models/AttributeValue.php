<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AttributeValue extends Model
{
    protected $guarded = [];

    public function attributable(): MorphTo
    {
        return $this->morphTo();
    }

    public function attribute(): BelongsTo
    {
        return $this->belongsTo(Attribute::class);
    }

    /**
     * Get the unserialized value
     */
    public function getValueAttribute($value): mixed
    {
        if ($value === null) {
            return null;
        }
        
        return unserialize($value);
    }

    /**
     * Set the serialized value
     */
    public function setValueAttribute($value): void
    {
        $this->attributes['value'] = serialize($value);
    }
}
