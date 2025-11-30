<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function submit(Request $request)
    {
        $data = $request->validate([
            'question_id' => 'required|exists:questions,id',
            'user_answer' => 'required'
        ]);

        $question = Question::find($data['question_id']);

        $isCorrect = strtolower(trim($data['user_answer'])) == strtolower(trim($question->correct_answer));

        return response()->json([
            'correct' => $isCorrect,
            'correct_answer' => $question->correct_answer,
            'explanation' => $isCorrect ? null : 'Study this topic again!'
        ]);
    }
}
