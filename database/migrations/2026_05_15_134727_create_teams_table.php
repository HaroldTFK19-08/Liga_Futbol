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
        Schema::create('teams', function (Blueprint $table) {
            $table->id()->unique();
            $table->string('name_team');
            $table->string('city_team');
            $table->string('stadium_team');
            $table->integer('capacity_team');
            $table->year('year_of_fundation');
            $table->unsignedBigInteger('president_id')->nullable();
            $table->foreign('president_id')
                ->references('id')
                ->on('presidents')
                ->nullOnDelete()
                ->nullOnUpdate()
                ;
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
