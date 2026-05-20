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
            $table->string('title');
            $table->string('slug');
            $table->text('summery')->nullable();
            $table->longText('specification');
            $table->longText('description');
            $table->integer('category_id');
            $table->integer('subcategory_id')->nullable();
            $table->char('feature_image', 225)->nullable();
            $table->decimal('purchase_price')->default(0);
            $table->decimal('selling_price')->default(0);
            $table->string('discount',5)->nullable();
            $table->string('discount_type',5)->nullable();
            $table->string('stock', 15)->nullable();
            $table->integer('total_stock')->default(0);
            $table->string('sku', 75)->nullable();
            $table->integer('views')->default(0);
            $table->tinyInteger('featured')->nullable();
            $table->tinyInteger('cash_on_delivery')->nullable();
            $table->tinyInteger('free_shipping')->nullable();
            $table->integer('sales')->default(0);
            $table->double('avg_ratting')->default(0);
            $table->string('meta_title')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('status')->default('1')->comment('pending,active,reject');
            $table->integer('updated_by')->nullable();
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
