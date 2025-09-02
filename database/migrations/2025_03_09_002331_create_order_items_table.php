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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->integer('CustomerId');
            $table->float('bill');
            $table->string('status');
            $table->string('phone');
            $table->string('address');
            $table->string('fullName');
            //nwewoo

            $table->string("product_category")->nullable();
            $table->string("user_name")->nullable();
            $table->string("product_type")->nullable();
            $table->unsignedBigInteger("product_id")->nullable();
            $table->string("product_name")->nullable();
            $table->string("product_prize")->nullable();
            $table->integer("product_quantity")->default(1);
            $table->string("product_size")->nullable();
            $table->string("product_color")->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
