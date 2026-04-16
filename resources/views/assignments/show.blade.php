@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <a href="{{ route('classrooms.assignments.index', $classroom) }}" class="text-blue-500 hover:underline mb-6 block">← Back to Assignments</a>

    <div class="grid grid-cols-3 gap-6">
        <div class="col-span-2">
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h1 class="text-3xl font-bold mb-2">{{ $assignment->title }}</h1>
                <p class="text-gray-500 text-sm">{{ $assignment->faculty->name }} • {{ $assignment->created_at->format('M d, Y') }}</p>
                
                <div class="flex gap-4 mt-4 text-sm">
                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded">{{ $assignment->points }} points</span>
                    <span class="bg-red-100 text-red-800 px-3 py-1 rounded">Due: {{ $assignment->due_date->format('M d, Y H:i') }}</span>
                </div>

                <div class="mt-6 text-gray-700 whitespace-pre-wrap">
                    {{ $assignment->description }}
                </div>
            </div>

            @if(auth()->user()->role === 'student')
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-bold mb-4">Your Work</h3>
                    
                    @if($submission)
                        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded">
                            <p class="text-sm text-gray-600">Submitted on {{ $submission->created_at->format('M d, Y H:i') }}</p>
                            <div class="mt-4 p-3 bg-white rounded border">
                                {!! nl2br($submission->content) !!}
                            </div>
                            @if($submission->grade)
                                <div class="mt-4 p-4 bg-green-50 border border-green-200 rounded">
                                    <p class="text-lg font-bold text-green-600">{{ $submission->grade->points }}/{{ $assignment->points }} points</p>
                                    @if($submission->grade->feedback)
                                        <p class="mt-2 text-gray-700">{{ $submission->grade->feedback }}</p>
                                    @endif
                                </div>
                            @else
                                <p class="mt-4 text-gray-500">Not graded yet</p>
                            @endif
                        </div>
                    @endif

                    <form method="POST" action="{{ route('submissions.store', [$classroom, $assignment]) }}">
                        @csrf
                        <textarea name="content" placeholder="Your submission..." rows="6" class="w-full border border-gray-300 rounded px-3 py-2 mb-4" required>{{ $submission ? $submission->content : '' }}</textarea>
                        <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">Submit Assignment</button>
                    </form>
                </div>
            @else
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold">Submissions</h3>
                        <a href="{{ route('classrooms.assignments.submissions', [$classroom, $assignment]) }}" class="text-blue-500 hover:underline">View All</a>
                    </div>
                    <p class="text-gray-600">{{ $assignment->submissions()->count() }} students submitted</p>
                </div>
            @endif
        </div>

        <div class="col-span-1">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold mb-4">Details</h3>
                <div class="space-y-4 text-sm">
                    <div>
                        <p class="text-gray-500">Points</p>
                        <p class="font-semibold">{{ $assignment->points }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Due Date</p>
                        <p class="font-semibold">{{ $assignment->due_date->format('M d, Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Status</p>
                        <p class="font-semibold">{{ $assignment->is_published ? 'Published' : 'Draft' }}</p>
                    </div>
                    @if(auth()->user()->role === 'faculty')
                        <div>
                            <p class="text-gray-500">Submissions</p>
                            <p class="font-semibold">{{ $assignment->submissions()->count() }}</p>
                        </div>
                        <div class="pt-4 border-t">
                            <a href="{{ route('classrooms.assignments.edit', [$classroom, $assignment]) }}" class="text-blue-500 hover:underline block mb-2">Edit Assignment</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
