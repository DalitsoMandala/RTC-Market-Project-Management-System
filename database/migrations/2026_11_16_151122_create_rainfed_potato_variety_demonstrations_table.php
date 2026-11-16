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
            $table->string('district');
            $table->string('epa');
            $table->string('section');
            $table->string('ta');
            $table->string('village');
            $table->string('name_of_aedo');
            $table->string('contact_of_aedo');
            $table->string('name_of_farmer');
            $table->string('gender');
            $table->string('age_below_35');
            $table->string('age_above_35');
            $table->string('disability');
            $table->string('contact');
            $table->string('organisation_or_group');
            $table->date('year_of_activity');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rainfed_potato_variety_demonstrations');
    }
};
