<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'order_code' => 'nullable|string|max:50',
            'message' => 'required|string',
        ]);

        Feedback::create([
            'name' => $request->name,
            'email' => $request->email,
            'order_code' => $request->order_code,
            'message' => $request->message,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Pesan Anda berhasil dikirim! Kami akan segera menindaklanjutinya.');
    }
}
