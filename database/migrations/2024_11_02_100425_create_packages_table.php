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
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default(1);
            $table->integer('erp_id');
            $table->string('srvname');
            $table->string('descr');
            $table->integer('baseprice');
            $table->string('name');
            $table->string('speed')->nullable();
            $table->string('price')->nullable();
            $table->string('image')->nullable();
            $table->string('ip_adress')->nullable();
            $table->string('connection_media')->nullable();
            $table->string('connection_charge')->nullable();
            $table->string('availablity')->nullable();
            $table->tinyInteger('popular')->default(0);
            $table->tinyInteger('speed_mode')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
