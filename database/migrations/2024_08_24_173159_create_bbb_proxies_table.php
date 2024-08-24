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
        Schema::create('bbb_proxies', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address');
            $table->string('login')->default(null);
            $table->string('password')->default(null);
            $table->integer('count')->default(0);
            $table->integer('duration')->default(1);
            $table->integer('duration_done')->default(1);
            $table->boolean('failed')->default(false);
            $table->text('failed_message');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bbb_proxies');
    }
};
