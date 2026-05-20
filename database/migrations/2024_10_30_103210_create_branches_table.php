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
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->integer('erp_id');
            $table->string('company_name');
            $table->string('name');
            $table->string('phone');
            $table->string('email');
            $table->string('image')->nullable();
            $table->string('region')->nullable();
            $table->string('ciity')->nullable();
            $table->string('zone')->nullable();
            $table->string('ward')->nullable();
            $table->text('coverage')->nullable();
            $table->text('address');
            $table->string('lat')->nullable();
            $table->string('lon')->nullable();
            $table->string('google_map')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
