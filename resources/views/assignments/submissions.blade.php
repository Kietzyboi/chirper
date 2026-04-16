@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <a href="{{ route('classrooms.assignments.show', [$classroom, $assignment]) }}" class="text-blue-500 hover:underline mb-6 block">← Back to Assignment</a>

    <h1 class="text-3xl font-bold mb-6">Student Submissions - {{ $assignment->title }}</h1>

    <div class="space-y-6">
        @forelse($submissions as $submission)
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-lg font-bold">{{ $submission->student->name }}</h3>
                        <p class="text-gray-500 text-sm">Submitted {{ $submission->created_at->diffForHumans() }}</p>
                    </div>
                    <a href="{{ route('classrooms.assignments.show', [$classroom, $assignment]) }}" onclick="event.preventDefault(); window.location.href='{{ route('submissions.show', [$classroom, $assignment, $submission]) }}'" class="text-blue-500 hover:underline">Grade</a>
                </div>

                <div class="bg-gray-50 p-4 rounded mb-4 max-h-48 overflow-y-auto">
                    <p class="text-gray-700 whitespace-pre-wrap">{{ $submission->content }}</p>
                </div>

                @if($submission->grade)
                    <div class="bg-green-50 border border-green-200 p-4 rounded">
                        <p class="font-bold text-green-600">{{ $submission->grade->points }}/{{ $assignment->points }} points</p>
                        @if($submission->grade->feedback)
                            <p class="mt-2 text-gray-700">{{ $submission->grade->feedback }}</p>
                        @endif
                    </div>
                @else
                    <div class="bg-yellow-50 border border-yellow-200 p-4 rounded">
                        <p class="text-yellow-700">Not graded yet</p>
                    </div>
                @endif
            </div>
        @empty
            <p class="text-gray-500">No submissions yet</p>
        @endforelse
    </div>

    {{ $submissions->links() }}
</div>
@endsection
