<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizCategory;
use App\Models\QuizQuestion;
use App\Models\QuizResult;
use Illuminate\Http\Request;

class QuizApiController extends Controller
{
    // GET /api/quiz/categories
    public function categories()
    {
        return response()->json(
            QuizCategory::select('id', 'name', 'icon')->get()
        );
    }

    // GET /api/quiz/by-category/{id}
    public function byCategory($id)
    {
        return response()->json(
            Quiz::where('quiz_category_id', $id)
                ->select('id', 'title', 'xp_reward')
                ->get()
        );
    }
    public function question($quizId)
    {
        $question = QuizQuestion::with('answers')
            ->where('quiz_id', $quizId)
            ->inRandomOrder()
            ->first();

        if (!$question) {
            return response()->json([
                'message' => 'Question not found'
            ], 404);
        }

        return response()->json([
            'id' => $question->id,
            'question' => $question->question,
            'answers' => $question->answers->map(fn($a) => [
                'id' => $a->id,
                'text' => $a->answer,
                'correct' => (bool) $a->is_correct
            ])
        ]);
    }
    public function submitResult(Request $request)
    {
        $validated = $request->validate([
            'quiz_id' => 'required|exists:quizzes,id',
            'total_questions' => 'required|integer',
            'correct_answers' => 'required|integer',
            'score' => 'required|integer',
            'xp_earned' => 'required|integer'
        ]);

        $result = QuizResult::create([
            'user_id' => 1, // HARDCODE DULU
            'quiz_id' => $validated['quiz_id'],
            'total_questions' => $validated['total_questions'],
            'correct_answers' => $validated['correct_answers'],
            'score' => $validated['score'],
            'xp_earned' => $validated['xp_earned']
        ]);

        return response()->json([
            'message' => 'Quiz completed!',
            'result' => $result
        ], 201);
    }
    // GET /api/quiz/{id}/all-questions
    public function allQuestions($quizId)
    {
        $questions = QuizQuestion::with('answers')
            ->where('quiz_id', $quizId)
            ->get();

        if ($questions->isEmpty()) {
            return response()->json([
                'message' => 'No questions found'
            ], 404);
        }

        return response()->json([
            'questions' => $questions->map(fn($q) => [
                'id' => $q->id,
                'question' => $q->question,
                'answers' => $q->answers->map(fn($a) => [
                    'id' => $a->id,
                    'text' => $a->answer,
                    'correct' => (bool) $a->is_correct
                ])
            ])
        ]);
    }
}
