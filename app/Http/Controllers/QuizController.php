<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Question;
use App\Models\Answer;
use App\Models\Result;
use DB;

class QuizController extends Controller
{
    public function welcome()
    {
        return view('quiz.index', [
            'continue' => session()->has('user_id')
        ]);
    }

    public function start(Request $request)
    {
        if (session()->has('user_id')) {
            return response()->json(['success' => true]);
        }

        $request->validate(['name' => 'required|string|max:255']);
        $user = User::create(['name' => $request->name]);
        session(['user_id' => $user->id]);

        return response()->json(['success' => true]);
    }

    public function quiz()
    {
        if (!session()->has('user_id')) {
            return redirect('/');
        }

        return view('quiz.index');
    }
    public function getQuestion()
    {
        $userId = session('user_id');
        if (!$userId) {
            return response()->json(['done' => true, 'redirect' => url('/')]);
        }

        // Already answered
        $answered = Result::where('user_id', $userId)->pluck('question_id');

        // Remaining questions
        $remaining = Question::whereNotIn('id', $answered)->get();

        // If no more questions → redirect to results
        if ($remaining->isEmpty()) {
            return response()->json([
                'done' => true,
                'redirect' => url("/results/$userId")
            ]);
        }

        // Pick one random question
        $question = $remaining->random();

        // ✅ Check if this is the last question
        $isLast = $remaining->count() === 1;

        $answers = $question->answers()->get();

        // Pass $isLast to the view
        $html = view('quiz.partials.question', [
            'question' => $question,
            'answers'  => $answers,
            'is_last'  => $isLast
        ])->render();

        return response()->json(['done' => false, 'html' => $html]);
    }


    public function submitAnswer(Request $request)
    {
        $userId = session('user_id');
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'No user']);
        }
        Result::create([
            'user_id'    => $userId,
            'question_id'=> $request->question_id,
            'answer_id'  => $request->answer_id,
            'is_correct' => $request->answer_id
                ? Answer::find($request->answer_id)->is_correct
                : false,
        ]);

        return response()->json(['success' => true]);
    }

    public function results(User $user)
    {
        $stats = DB::table('results')
            ->where('user_id', $user->id)
            ->selectRaw('
            COUNT(*) as total,
            SUM(CASE WHEN is_correct = 1 THEN 1 ELSE 0 END) as correct,
            SUM(CASE WHEN is_correct = 0 THEN 1 ELSE 0 END) as wrong
        ')
            ->first();

        $results = $user->results()
            ->with(['question:id,title', 'answer:id,answer'])
            ->get()
            ->map(function ($r) {
                return [
                    'question'   => $r->question->title,
                    'answer'     => $r->answer->answer ?? null,
                    'is_correct' => (bool) $r->is_correct,
                ];
            });

        return response()->json([
            'user'    => ['id' => $user->id, 'name' => $user->name],
            'correct' => (int) ($stats->correct ?? 0),
            'wrong'   => (int) ($stats->wrong ?? 0),
            'results' => $results,
        ]);
    }

    public function retake(Request $request)
    {
        $userId = session('user_id');

        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'No user found']);
        }

        Result::where('user_id', $userId)->delete();

        return response()->json(['success' => true]);
    }
}
