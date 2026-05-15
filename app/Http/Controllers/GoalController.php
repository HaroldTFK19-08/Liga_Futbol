<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Goal;

class GoalController extends Controller
{
    //
    public function consulta10(){
        $goals = Goal::all();
        return $goals;
    }
    public function consulta11(){
        $games = Goal::with('game')->get();
        return $games;
    }
}
