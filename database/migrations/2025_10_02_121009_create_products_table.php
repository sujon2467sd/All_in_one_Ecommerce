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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('uid', 100)->index()->nullable();
            $table->integer('product_type')->nullable()->comment('Digital Product : 101, Physical Product : 102');
            $table->unsignedInteger('seller_id')->nullable();
            $table->unsignedInteger('brand_id')->nullable();
            $table->unsignedInteger('category_id')->nullable();
            $table->unsignedInteger('sub_category_id')->nullable();
            $table->unsignedInteger('sub_sub_category_id')->nullable();
            $table->json('name')->nullable();
            $table->string('sku')->nullable()->unique();
            $table->string('barcode')->nullable()->unique();
            $table->string('slug')->nullable();
            $table->decimal('price', 18, 8)->default(0);
            $table->decimal('discount', 18, 8)->nullable();
            $table->decimal('discount_percentage', 18, 8)->nullable();
            $table->decimal('tax_percentage', 18, 8)->nullable();
            $table->decimal('tax_calculation', 18, 8)->nullable();
            $table->string('featured_image')->nullable();
            $table->string('video_link')->nullable();
            $table->json('short_description')->nullable();
            $table->json('description')->nullable();
            $table->text('shipping_country')->nullable();
            $table->decimal('shipping_cost')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_image')->nullable();
            $table->text('meta_description')->nullable();
            $table->integer('minimum_purchase_qty')->nullable();
            $table->integer('maximum_purchase_qty')->nullable();
            $table->tinyInteger('top_status')->default(1)->comment('No : 1, Yes : 2');
            $table->tinyInteger('featured_status')->default(1)->comment('No : 1, Yes : 2');
            $table->tinyInteger('best_selling_item_status')->default(1)->comment('No : 1, Yes : 2');
            $table->tinyInteger('index')->default(1)->comment('No : 1, Yes : 2');
            $table->tinyInteger('follow')->default(1)->comment('No : 1, Yes : 2');
            $table->tinyInteger('image_index')->default(1)->comment('No : 1, Yes : 2');
            $table->tinyInteger('image_preview')->default(1)->comment('No : 1, Yes : 2');
            $table->tinyInteger('video_preview')->default(1)->comment('No : 1, Yes : 2');
            $table->tinyInteger('status')->default(0)->comment('New : 0, Published : 1, Inactive : 2');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
