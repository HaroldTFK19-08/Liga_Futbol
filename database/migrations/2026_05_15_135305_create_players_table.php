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
        Schema::create('players', function (Blueprint $table) {
            $table->id()->unique();
            $table->string('name_player');
            $table->string('position_player',3);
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
        Schema::dropIfExists('players');
    }
};
