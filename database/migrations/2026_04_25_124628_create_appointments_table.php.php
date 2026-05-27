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
    Schema::create('appointments', function (Blueprint $table) {
              $table->id();
              $table->foreignId('service_id')->constrained()->onDelete('cascade'); // para ni siya ma connect unsa tong serive na nag pa appoinment
              $table->string('customers_name'); // base unsay info gina pangayo sa project
              $table->string('customers_contact');
              $table->date('appointment_date');
              $table->time('appointment_time');
              $table->timestamps();
      });

}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
