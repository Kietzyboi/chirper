<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function store(Request $request, Classroom $classroom)
    {
        $this->authorize('update', $classroom);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $classroom->announcements()->create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'content' => $validated['content'],
        ]);

        return back()->with('success', 'Announcement posted');
    }

    public function destroy(Classroom $classroom, Announcement $announcement)
    {
        $this->authorize('update', $classroom);

        $announcement->delete();

        return back()->with('success', 'Announcement deleted');
    }
}
