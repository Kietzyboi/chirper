@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('classrooms.show', $classroom) }}" class="text-blue-500 hover:underline">← {{ $classroom->name }}</a>
        @if(auth()->user()->role === 'faculty')
            <a href="{{ route('assignments.create', $classroom) }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Create Assignment</a>
        @endif
    </div>

    <h1 class="text-3xl font-bold mb-6">Assignments</h1>

    <div class="space-y-4">
        @forelse($assignments as $assignment)
            <div class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition" onclick="window.location.href='{{ route('assignments.show', $assignment) }}'">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <h3 class="text-xl font-bold">{{ $assignment->title }}</h3>
                        <p class="text-gray-600 text-sm mt-1">{{ Str::limit($assignment->description, 150) }}</p>
                        <div class="flex gap-4 mt-3 text-sm text-gray-500">
                            <span>📌 {{ $assignment->points }} points</span>
                            <span>📅 Due: {{ $assignment->due_date->format('M d, Y H:i') }}</span>
                            @if(auth()->user()->role === 'faculty')
                                <span>{{ $assignment->submissions()->count() }} submissions</span>
                            @endif
                        </div>
                    </div>
                    @if(auth()->user()->role === 'faculty')
                        <div class="flex gap-2">
                            <a href="{{ route('assignments.edit', $assignment) }}" class="text-blue-500 hover:underline">Edit</a>
                            @if($assignment->submissions()->count() > 0)
                                <a href="{{ route('assignments.submissions', $assignment) }}" class="text-green-500 hover:underline">Review</a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-12">
                <p class="text-gray-500">No assignments yet</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
