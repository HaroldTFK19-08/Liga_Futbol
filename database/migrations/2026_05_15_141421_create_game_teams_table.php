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
        Schema::create('game_teams', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('game_id')->nullable();
            $table->foreign('game_id')
                ->references('id')
                ->on('games')
                ->nullOnDelete()
                ->nullOnUpdate()
                ;
            $table->unsignedBigInteger('id_team')->nullable();
            $table->foreign('id_team')
                ->references('id')
                ->on('teams')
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
        Schema::dropIfExists('game_teams');
    }
};
