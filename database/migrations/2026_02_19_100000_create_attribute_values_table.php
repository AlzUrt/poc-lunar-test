<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attribute_values', function (Blueprint $table) {
            $table->id();
            $table->morphs('attributable');
            $table->foreignId('attribute_id')->constrained('attributes');
            $table->text('value')->nullable();
            $table->timestamps();
            
            $table->unique(['attributable_type', 'attributable_id', 'attribute_id'], 'attribute_values_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attribute_values');
    }
};
