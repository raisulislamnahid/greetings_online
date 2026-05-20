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
        Schema::create('erp_users', function (Blueprint $table) {
            $table->id();
            $table->string('client_id');
            $table->string('user_id');
            $table->string('user_name');
            $table->string('name');
            $table->string('package');
            $table->string('com_id');
            $table->string('remember_token');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('erp_users');
    }
};
