<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Player;

class PlayerController extends Controller
{
    //
    public function consulta8(){
        $players = Player::all();
        return $players;
    }
    public function consulta9(){
        $goals = Player::with('goals')->get();
        return $goals;
    }
}
