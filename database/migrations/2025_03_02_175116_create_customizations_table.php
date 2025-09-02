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
        Schema::create('customizations', function (Blueprint $table) {
            $table->id();
            $table->string('jacket_style')->require();
            $table->string('latherType')->require();
            $table->string('size')->require();
            $table->string('fiting')->require();
            $table->string('sleeves')->require();
            $table->string('color')->require();
            $table->string('zipperType')->require();
            $table->string('collarStyle')->require();
            $table->string('cuffStyle')->require();
            $table->string('pocketStyle')->nullable();
            $table->string('innerPocket')->nullable();
            $table->string('logo')->nullable();
            $table->string('logoImage')->nullable();
            $table->string('initialEngraving')->nullable();
            $table->string('removeableHood')->nullable();
            $table->string('delieveryAdress')->require();
            $table->integer('quantity')->require();
            $table->string('order_status')->default('Pending');
            $table->string('order_type')->default('custom');
            $table->string('user_name')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customizations');
    }
};
