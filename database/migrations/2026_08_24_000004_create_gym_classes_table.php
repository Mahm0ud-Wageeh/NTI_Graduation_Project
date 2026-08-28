<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('gym_classes', function (Blueprint $table) {
            $table->id();
            $table->string('name');             

            $table->foreignId('trainer_id')->constrained('trainers')->cascadeOnDelete();
            $table->string('day');              
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('capacity');        
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gym_classes');
    }
};
