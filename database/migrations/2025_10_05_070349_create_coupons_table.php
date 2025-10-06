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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('uid')->uniqid();
            $table->string('name')->nullable();
            $table->string('type')->nullable();
            $table->string('code')->nullable();
            $table->string('coupon_bearer')->nullable();
            $table->string('vendor')->nullable();
            $table->string('customer')->nullable();
            $table->string('limit')->nullable()->comment('Limit for Same User');
            $table->string('discount_type')->nullable();
            $table->string('discount_amount')->nullable();
            $table->string('minimum_purchase')->nullable();
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->tinyInteger('status')->default(1)->comment('Enable : 1, Disable : 2');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
