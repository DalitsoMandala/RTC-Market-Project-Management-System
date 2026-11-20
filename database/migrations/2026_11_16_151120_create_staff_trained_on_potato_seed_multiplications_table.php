<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff_trained_on_potato_seed_multiplications', function (Blueprint $table) {
            $table->id();
            $table->string('district')->nullable();
            $table->string('epa')->nullable();
            $table->string('name')->nullable();
            $table->string('gender')->nullable();
            $table->string('disability')->nullable();
            $table->integer('age_below_35')->nullable();
            $table->integer('age_above_35')->nullable();
            $table->string('contact')->nullable();
            $table->string('organisation')->nullable();
            $table->string('designation')->nullable();
            $table->date('year_of_activity')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_trained_on_potato_seed_multiplications');
    }
};
