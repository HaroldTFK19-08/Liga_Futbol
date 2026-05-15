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
        Schema::create('goals', function (Blueprint $table) {
            $table->id();
            $table->string('name_goal');
            $table->string('description_goal',100);
            $table->unsignedBigInteger('player_id')->nullable();
            $table->foreign('player_id')
                ->references('id')
                ->on('players')
                ->nullOnDelete()
                ->nullOnUpdate()
                ;
            $table->unsignedBigInteger('game_id')->nullable();
            $table->foreign('game_id')
                ->references('id')
                ->on('games')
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
        Schema::dropIfExists('goals');
    }
};
