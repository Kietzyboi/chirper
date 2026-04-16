<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\Grade;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function store(Request $request, Classroom $classroom, Assignment $assignment)
    {
        $this->authorize('view', $classroom);

        if (auth()->user()->role !== 'student') {
            return back()->with('error', 'Only students can submit assignments');
        }

        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $submission = Submission::updateOrCreate(
            [
                'assignment_id' => $assignment->id,
                'user_id' => auth()->id(),
            ],
            array_merge($validated, ['status' => 'submitted'])
        );

        return back()->with('success', 'Assignment submitted successfully');
    }

    public function show(Classroom $classroom, Assignment $assignment, Submission $submission)
    {
        $this->authorize('view', $classroom);

        if (auth()->user()->role === 'student' && $submission->user_id !== auth()->id()) {
            return back()->with('error', 'Unauthorized');
        }

        return view('submissions.show', compact('classroom', 'assignment', 'submission'));
    }

    public function grade(Request $request, Classroom $classroom, Assignment $assignment, Submission $submission)
    {
        $this->authorize('update', $classroom);

        $validated = $request->validate([
            'points' => 'required|integer|min:0|max:' . $assignment->points,
            'feedback' => 'nullable|string',
        ]);

        Grade::updateOrCreate(
            ['submission_id' => $submission->id],
            array_merge($validated, ['submission_id' => $submission->id])
        );

        $submission->update(['status' => 'graded']);

        return back()->with('success', 'Submission graded successfully');
    }
}
