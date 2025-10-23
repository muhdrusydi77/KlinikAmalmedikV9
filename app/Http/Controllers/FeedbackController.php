<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        Feedback::create([
            'message' => $request->message,
        ]);

        return response()->json(['message' => 'Maklum balas anda telah dihantar!']);
    }
    public function index()
    {
        // Retrieve all feedback messages, sorted by creation date (newest first)
        $feedbacks = Feedback::orderBy('created_at', 'desc')->get();

        // Pass data to the 'feedback.index' view
        return view('admin.index', compact('feedbacks'));
    }
}
