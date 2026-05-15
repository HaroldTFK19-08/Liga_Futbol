<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
class GameController extends Controller
{
    //
    public function consulta5(){
        $games = Game::all();
        return $games;
    }
    public function consulta6(){
        $goals = Game::with('goals')->get();
        return $goals;
    }
    public function consulta7(){
        $teams = Game::with('teams')->get();
        return $teams;
    }
}
