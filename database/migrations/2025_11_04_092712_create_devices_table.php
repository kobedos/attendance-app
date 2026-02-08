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
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->string('serial')->unique(); // unique device identifier
            $table->string('key')->unique();    // authentication key for syncing
            $table->string('model')->nullable();
            $table->string('location')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('status')->default('offline'); // online/offline
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
