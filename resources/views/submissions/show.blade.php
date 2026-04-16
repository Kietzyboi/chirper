@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <a href="{{ route('classrooms.assignments.show', [$classroom, $assignment]) }}" class="text-blue-500 hover:underline mb-6 block">← Back to Assignment</a>

    <div class="grid grid-cols-3 gap-6">
        <div class="col-span-2">
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h1 class="text-3xl font-bold">{{ $submission->student->name }}'s Submission</h1>
                        <p class="text-gray-500 text-sm">{{ $assignment->title }}</p>
                    </div>
                    <p class="text-gray-500 text-sm">Submitted {{ $submission->created_at->diffForHumans() }}</p>
                </div>

                <div class="bg-gray-50 p-6 rounded-lg">
                    <p class="text-gray-700 whitespace-pre-wrap">{{ $submission->content }}</p>
                </div>
            </div>

            @if(auth()->user()->role === 'faculty' && !$submission->grade)
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-bold mb-4">Grade Submission</h3>
                    <form method="POST" action="{{ route('submissions.grade', [$classroom, $assignment, $submission]) }}">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Points (out of {{ $assignment->points }})</label>
                            <input type="number" name="points" class="w-full border border-gray-300 rounded px-3 py-2" max="{{ $assignment->points }}" min="0" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Feedback</label>
                            <textarea name="feedback" rows="4" class="w-full border border-gray-300 rounded px-3 py-2" placeholder="Provide feedback..."></textarea>
                        </div>

                        <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600">Submit Grade</button>
                    </form>
                </div>
            @elseif($submission->grade)
                <div class="bg-green-50 border border-green-200 rounded-lg shadow p-6">
                    <h3 class="text-lg font-bold mb-4 text-green-700">Grade</h3>
                    <div class="mb-4">
                        <p class="text-4xl font-bold text-green-600">{{ $submission->grade->points }}/{{ $assignment->points }}</p>
                    </div>
                    @if($submission->grade->feedback)
                        <div>
                            <p class="font-bold text-gray-700 mb-2">Feedback:</p>
                            <p class="text-gray-700 whitespace-pre-wrap">{{ $submission->grade->feedback }}</p>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <div class="col-span-1">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold mb-4">Assignment Info</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-gray-500">Title</p>
                        <p class="font-semibold">{{ $assignment->title }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Points</p>
                        <p class="font-semibold">{{ $assignment->points }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Due Date</p>
                        <p class="font-semibold">{{ $assignment->due_date->format('M d, Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Student</p>
                        <p class="font-semibold">{{ $submission->student->name }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
