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
        Schema::create('narutos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('aldeia')->nullable();
            $table->string('rank')->nullable();
            $table->string('natureza_chakra')->nullable();
            $table->string('cla')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('narutos');
    }
};
