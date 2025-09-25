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
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('uid')->uniqid();
            $table->unsignedBigInteger('generated_by')->nullable();
            $table->integer('serial')->nullable();
            $table->text('name')->nullable();
            $table->string('slug')->unique();
            $table->string('logo',120)->nullable();
            $table->string('logo_alt_text',120)->nullable();
            $table->tinyInteger('status')->default(1)->comment('Active : 1, Inactive : 2')->nullable();
            $table->tinyInteger('top')->default(1)->comment('No : 1, Yes : 2')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};
