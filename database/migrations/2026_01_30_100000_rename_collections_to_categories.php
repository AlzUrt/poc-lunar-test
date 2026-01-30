<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Rename collection_groups to category_groups
        Schema::rename('collection_groups', 'category_groups');

        // Rename collections to categories
        Schema::rename('collections', 'categories');

        // Rename collection_product to category_product
        Schema::rename('collection_product', 'category_product');

        // Rename foreign key columns in categories table
        Schema::table('categories', function (Blueprint $table) {
            $table->renameColumn('collection_group_id', 'category_group_id');
        });

        // Rename foreign key columns in category_product table
        Schema::table('category_product', function (Blueprint $table) {
            $table->renameColumn('collection_id', 'category_id');
        });

        // Update morph types in attributables table
        DB::table('attributables')
            ->where('attributable_type', 'App\\Models\\Collection')
            ->update(['attributable_type' => 'App\\Models\\Category']);
    }

    public function down(): void
    {
        // Revert morph types in attributables table
        DB::table('attributables')
            ->where('attributable_type', 'App\\Models\\Category')
            ->update(['attributable_type' => 'App\\Models\\Collection']);

        // Rename columns back
        Schema::table('category_product', function (Blueprint $table) {
            $table->renameColumn('category_id', 'collection_id');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->renameColumn('category_group_id', 'collection_group_id');
        });

        // Rename tables back
        Schema::rename('category_product', 'collection_product');
        Schema::rename('categories', 'collections');
        Schema::rename('category_groups', 'collection_groups');
    }
};
