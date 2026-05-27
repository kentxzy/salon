<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up():void
{
    Schema::create('services', function (Blueprint $table) {
              $table->id();
              $table->string('name'); // para ni siya unsa tong mga products
              $table->decimal('price', 8, 2); // para ni siya sa presyo sa mga products
              $table->string('duration'); // para ni siya sa duration sa mga products
              $table->text('description')->nullable(); // nullable means dli required
              $table->timestamps();
      });

}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
