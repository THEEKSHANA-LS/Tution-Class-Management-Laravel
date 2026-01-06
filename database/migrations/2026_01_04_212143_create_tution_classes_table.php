<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
   {
      Schema::create('classes', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('subject');
        $table->string('teacher_name');
        $table->string('day_of_week'); 
        $table->time('start_time');
        $table->time('end_time');
        $table->text('description')->nullable();
        $table->timestamps();
      });  
    }

    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
