<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seed_entity_growers', function (Blueprint $table) {
            $table->id();
            $table->string('district');
            $table->string('epa');
            $table->string('name_of_seed_grower');
            $table->string('gender');
            $table->string('disability');
            $table->integer('age_below_35');
            $table->integer('age_above_35');
            $table->string('contact');
            $table->string('organisation');
            $table->string('designation');
            $table->date('year_of_activity');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seed_entity_growers');
    }
};
