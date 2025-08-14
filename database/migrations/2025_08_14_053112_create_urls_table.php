<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('urls', function (Blueprint $table) {
            $table->id();
            $table->string('original_url', 2048);
            $table->string('code', 64)->unique();   // short code / custom alias
            $table->unsignedBigInteger('clicks')->default(0);
            $table->timestamp('last_accessed_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->string('created_ip', 64)->nullable();
            $table->string('created_ua', 512)->nullable();
            $table->timestamps();

            $table->index('expires_at');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('urls');
    }
};
