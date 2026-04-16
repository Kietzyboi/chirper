<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ClassroomController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'faculty') {
            $classrooms = Classroom::where('faculty_id', $user->id)->with('students')->get();
        } else {
            $classrooms = $user->classrooms()->with('faculty')->get();
        }

        return view('classrooms.index', compact('classrooms'));
    }

    public function create()
    {
        return view('classrooms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'subject' => 'nullable|string|max:255',
            'section' => 'nullable|string|max:255',
            'room' => 'nullable|string|max:255',
        ]);

        $validated['faculty_id'] = Auth::id();
        $validated['code'] = strtoupper(Str::random(6));

        Classroom::create($validated);

        return redirect()->route('classrooms.index')->with('success', 'Classroom created successfully');
    }

    public function show(Classroom $classroom)
    {
        $this->authorize('view', $classroom);

        $user = Auth::user();
        // Eager load relationships to avoid N+1
        $classroom->load(['faculty', 'students', 'announcements.user', 'assignments.submissions', 'discussions.user', 'discussions.replies']);

        $announcements = $classroom->announcements()->latest()->limit(5)->get();
        $assignments = $classroom->assignments()->where('is_published', true)->latest()->get();

        $ungraded = null;
        if ($user->role === 'faculty' && $user->id === $classroom->faculty_id) {
            // Get assignments with ungraded submissions
            $ungraded = $classroom->assignments()->with(['submissions' => function ($q) {
                $q->whereNull('grade');
            }])->get();
        }

        return view('classrooms.show', compact('classroom', 'announcements', 'assignments', 'ungraded'));
    }

    public function edit(Classroom $classroom)
    {
        $this->authorize('update', $classroom);
        return view('classrooms.edit', compact('classroom'));
    }

    public function update(Request $request, Classroom $classroom)
    {
        $this->authorize('update', $classroom);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'subject' => 'nullable|string|max:255',
            'section' => 'nullable|string|max:255',
            'room' => 'nullable|string|max:255',
        ]);

        $classroom->update($validated);

        return redirect()->route('classrooms.show', $classroom)->with('success', 'Classroom updated');
    }

    public function joinClass(Request $request)
    {
        $request->validate(['code' => 'required|exists:classrooms,code']);

        $classroom = Classroom::where('code', $request->code)->first();
        $user = Auth::user();

        if ($classroom->students()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'You are already enrolled in this class');
        }

        $classroom->students()->attach($user->id);

        return redirect()->route('classrooms.show', $classroom)->with('success', 'Enrolled successfully');
    }

    public function joinByCode(Request $request)
    {
        $request->validate(['code' => 'required|exists:classrooms,code']);

        $classroom = Classroom::where('code', $request->code)->first();
        $user = Auth::user();

        if ($classroom->students()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'You are already enrolled in this class');
        }

        $classroom->students()->attach($user->id);

        return redirect()->route('classrooms.show', $classroom)->with('success', 'Enrolled successfully');
    }
}
