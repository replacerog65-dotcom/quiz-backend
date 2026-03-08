<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Attempt;

class QuizController extends Controller
{
    // ✅ 1. Create Quiz (With Image Upload)
    public function createQuiz(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'questions' => 'required|array|min:1'
        ]);

        $pin = rand(100000, 999999);

        $quiz = Quiz::create([
            'title' => $request->title,
            'pin' => $pin
        ]);

        foreach ($request->questions as $index => $q) {

            $imagePath = null;

            // ✅ Check if image exists for this question
            if ($request->hasFile("questions.$index.image")) {
                $imagePath = $request->file("questions.$index.image")
                                     ->store("questions", "public");
            }

            Question::create([
                'quiz_id' => $quiz->id,
                'question_type' => $q['question_type'] ?? 'multiple',
                'question_text' => $q['question_text'] ?? '',
                'image' => $imagePath,   // ✅ Save image path
                'option_a' => $q['option_a'] ?? null,
                'option_b' => $q['option_b'] ?? null,
                'option_c' => $q['option_c'] ?? null,
                'option_d' => $q['option_d'] ?? null,
                'correct_answer' => $q['correct_answer'] ?? null,
            ]);
        }

        return response()->json([
            'message' => 'Quiz created successfully',
            'pin' => $pin
        ]);
    }


    // ✅ 2. Get Quiz By PIN (Include Image)
    public function getQuizByPin($pin)
    {
        $quiz = Quiz::where('pin', $pin)->first();

        if (!$quiz) {
            return response()->json([
                'message' => 'Quiz not found'
            ], 404);
        }

        $questions = Question::where('quiz_id', $quiz->id)
            ->select(
                'id',
                'question_type',
                'question_text',
                'image', // ✅ include image
                'option_a',
                'option_b',
                'option_c',
                'option_d',
                'correct_answer'
            )
            ->get();

        return response()->json([
            'quiz_id' => $quiz->id,
            'title' => $quiz->title,
            'questions' => $questions
        ]);
    }


    // ✅ 3. Submit Quiz
    public function submitQuiz(Request $request)
    {
        $score = 0;

        foreach ($request->answers as $answer) {

            $question = Question::find($answer['question_id']);

            if (!$question) continue;

            // Skip scoring for poll
            if ($question->question_type === 'poll') continue;

            if ($question->correct_answer === $answer['selected']) {

                $basePoints = 10;
                $maxTime = 20;
                $timeTaken = $answer['time_taken'] ?? 20;

                $speedBonus = max(0, $maxTime - $timeTaken);

                $score += $basePoints + $speedBonus;
            }
        }

        // Badge Logic
        $badge = "Beginner";

        if ($score >= 80) {
            $badge = "Quiz Master";
        } elseif ($score >= 50) {
            $badge = "Advanced Player";
        } elseif ($score >= 30) {
            $badge = "Rising Star";
        }

        Attempt::create([
            'quiz_id' => $request->quiz_id,
            'student_name' => $request->student_name,
            'score' => $score,
            'badge' => $badge
        ]);

        return response()->json([
            'message' => 'Quiz submitted successfully',
            'score' => $score,
            'badge' => $badge
        ]);
    }


    // ✅ 4. Leaderboard
    public function leaderboard($quiz_id)
    {
        $attempts = Attempt::where('quiz_id', $quiz_id)
            ->orderByDesc('score')
            ->get();

        $rank = 1;

        foreach ($attempts as $attempt) {
            $attempt->rank = $rank++;
        }

        return response()->json($attempts);
    }


    // ✅ 5. Get All Quizzes
    public function getAllQuizzes()
    {
        $quizzes = Quiz::withCount(['questions', 'attempts'])->get();
        return response()->json($quizzes);
    }


    // ✅ 6. Delete Quiz
    public function deleteQuiz($id)
    {
        $quiz = Quiz::find($id);

        if (!$quiz) {
            return response()->json(['message' => 'Quiz not found'], 404);
        }

        $quiz->delete();

        return response()->json(['message' => 'Quiz deleted successfully']);
    }


    // ✅ 7. Update Quiz Title
    public function updateQuiz(Request $request, $id)
    {
        $quiz = Quiz::find($id);

        if (!$quiz) {
            return response()->json(['message' => 'Quiz not found'], 404);
        }

        $quiz->update([
            'title' => $request->title
        ]);

        return response()->json(['message' => 'Quiz updated successfully']);
    }
}