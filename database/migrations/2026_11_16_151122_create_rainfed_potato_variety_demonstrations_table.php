<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rainfed_potato_variety_demonstrations', function (Blueprint $table) {
            $table->id();
            $table->string('district')->nullable();
            $table->string('epa')->nullable();
            $table->string('section')->nullable();
            $table->string('ta')->nullable();
            $table->string('village')->nullable();
            $table->string('name_of_aedo')->nullable();
            $table->string('contact_of_aedo')->nullable();
            $table->string('name_of_farmer')->nullable();
            $table->string('gender')->nullable();
            $table->string('age_below_35')->nullable();
            $table->string('age_above_35')->nullable();
            $table->string('disability')->nullable();
            $table->string('contact')->nullable();
            $table->string('organisation_or_group')->nullable();
            $table->date('year_of_activity')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rainfed_potato_variety_demonstrations');
    }
};
