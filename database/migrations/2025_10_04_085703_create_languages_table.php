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
        Schema::create('languages', function (Blueprint $table) {
            $table->id();
            $table->string('uid')->uniqid();
            $table->unsignedBigInteger('generated_by')->nullable();
            $table->string('name')->nullable();
            $table->string('code', 5)->nullable();
            $table->enum('is_default', [0, 1])->default(0)->comment('default : 1,Not default : 0');
            $table->enum('status', [0, 1])->default(0)->comment('Active : 1,Inactive : 0');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('languages');
    }
};
