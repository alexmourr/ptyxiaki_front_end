<?php

namespace App\Http\Controllers;

use App\Models\Score;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScoreController extends Controller
{
    public function userScores()
    {
        return Score::where('user_id', Auth::id())->get();
    }
}
