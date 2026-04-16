<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Discussion;
use App\Models\DiscussionReply;
use Illuminate\Http\Request;

class DiscussionController extends Controller
{
    public function index(Classroom $classroom)
    {
        $this->authorize('view', $classroom);

        $discussions = $classroom->discussions()->with('user', 'replies')->latest()->paginate(15);

        return view('discussions.index', compact('classroom', 'discussions'));
    }

    public function store(Request $request, Classroom $classroom)
    {
        $this->authorize('view', $classroom);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $classroom->discussions()->create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'content' => $validated['content'],
        ]);

        return back()->with('success', 'Discussion posted');
    }

    public function show(Classroom $classroom, Discussion $discussion)
    {
        $this->authorize('view', $classroom);

        $replies = $discussion->replies()->with('user')->latest()->paginate(10);

        return view('discussions.show', compact('classroom', 'discussion', 'replies'));
    }

    public function replyStore(Request $request, Classroom $classroom, Discussion $discussion)
    {
        $this->authorize('view', $classroom);

        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $discussion->replies()->create([
            'user_id' => auth()->id(),
            'content' => $validated['content'],
        ]);

        return back()->with('success', 'Reply posted');
    }
}
