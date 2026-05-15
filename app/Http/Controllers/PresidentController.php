<?php

namespace App\Http\Controllers;

use App\Models\President;
use Illuminate\Http\Request;

class PresidentController extends Controller
{
    //
    public function consulta1(){
        $presidents = President::all();
        return $presidents;
    }
    public function consulta2(){
        $teams = President::with('team')->get();
        return $teams;
    }
}
