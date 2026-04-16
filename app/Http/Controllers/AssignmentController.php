<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Assignment;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index(Classroom $classroom)
    {
        $this->authorize('view', $classroom);
        $assignments = $classroom->assignments()->orderBy('due_date')->get();

        return view('assignments.index', compact('classroom', 'assignments'));
    }

    public function create(Classroom $classroom)
    {
        $this->authorize('update', $classroom);
        return view('assignments.create', compact('classroom'));
    }

    public function store(Request $request, Classroom $classroom)
    {
        $this->authorize('update', $classroom);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'points' => 'required|integer|min:1',
            'due_date' => 'required|date_format:Y-m-d\TH:i',
            'is_published' => 'boolean',
        ]);

        $validated['classroom_id'] = $classroom->id;
        $validated['user_id'] = auth()->id();
        $validated['is_published'] = $request->has('is_published');

        Assignment::create($validated);

        return redirect()->route('assignments.index', $classroom)->with('success', 'Assignment created');
    }

    public function show(Classroom $classroom, Assignment $assignment)
    {
        $this->authorize('view', $classroom);

        $user = auth()->user();
        $submission = null;

        if ($user->role === 'student') {
            $submission = $assignment->submissions()->where('user_id', $user->id)->first();
        }

        return view('assignments.show', compact('classroom', 'assignment', 'submission'));
    }

    public function edit(Classroom $classroom, Assignment $assignment)
    {
        $this->authorize('update', $classroom);
        return view('assignments.edit', compact('classroom', 'assignment'));
    }

    public function update(Request $request, Classroom $classroom, Assignment $assignment)
    {
        $this->authorize('update', $classroom);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'points' => 'required|integer|min:1',
            'due_date' => 'required|date_format:Y-m-d\TH:i',
            'is_published' => 'boolean',
        ]);

        $validated['is_published'] = $request->has('is_published');
        $assignment->update($validated);

        return redirect()->route('classrooms.assignments.show', [$classroom, $assignment])->with('success', 'Assignment updated');
    }

    public function submissions(Classroom $classroom, Assignment $assignment)
    {
        $this->authorize('update', $classroom);

        $submissions = $assignment->submissions()
            ->with('student', 'grade')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('assignments.submissions', compact('classroom', 'assignment', 'submissions'));
    }
}
