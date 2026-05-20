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
        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();
            $table->char('name', 50);
            $table->char('slug', 50);
            $table->unsignedBigInteger('parent_id')->nullable(); //unsignedBigInteger use bcz primary key use bigIncreaments
            $table->char('image', 75)->nullable();
            $table->string('notes')->nullable();
            $table->tinyInteger('popular')->default(0);
            $table->integer('updated_by')->nullable();
            $table->softDeletes();
            $table->tinyInteger('status')->default(1);
            $table->foreign('parent_id')->references('id')->on('product_categories')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_categories');
    }
};
