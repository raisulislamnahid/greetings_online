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
        Schema::create('connection_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('erp_code');
            $table->string('package_id');
            $table->string('package_name');
            $table->integer('category_id')->nullable();
            $table->string('package_price');
            $table->string('package_speed');
            $table->string('connection_fee');
            $table->tinyInteger('view')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->string('district');
            $table->string('thana');
            $table->string('address');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('connection_requests');
    }
};
