<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('product_images')) {
            Schema::create('product_images', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->index()->constrained('products')->onDelete('cascade');
                $table->string('image');
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('product_variations') && !Schema::hasColumn('product_variations', 'image')) {
            Schema::table('product_variations', function (Blueprint $table) {
                $table->string('image')->nullable()->after('variation_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('product_variations') && Schema::hasColumn('product_variations', 'image')) {
            Schema::table('product_variations', function (Blueprint $table) {
                $table->dropColumn('image');
            });
        }

        Schema::dropIfExists('product_images');
    }
};
