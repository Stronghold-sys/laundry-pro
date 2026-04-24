<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index()
    {
        $feedbacks = Feedback::latest()->paginate(10);
        return view('admin.feedbacks.index', compact('feedbacks'));
    }

    public function reply(Request $request, $id)
    {
        $request->validate([
            'admin_reply' => 'required|string'
        ]);

        $feedback = Feedback::findOrFail($id);
        $feedback->update([
            'admin_reply' => $request->admin_reply,
            'status' => 'resolved'
        ]);

        return back()->with('success', 'Tanggapan berhasil disimpan dan status menjadi resolved.');
    }

    public function destroy($id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->delete();

        return back()->with('success', 'Feedback berhasil dihapus.');
    }
}
