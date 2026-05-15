<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;

class TeamController extends Controller
{
    public function consulta3(){
        $teams = Team::all();
        return $teams;
    }
    public function consulta4(){
        $players = Team::with('players')->get();
        return $players;
    }
}
