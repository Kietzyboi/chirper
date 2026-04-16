@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <a href="{{ route('assignments.index', $classroom) }}" class="text-blue-500 hover:underline mb-6 block">← Back to Assignments</a>

    <form method="POST" action="{{ route('assignments.store', $classroom) }}" class="bg-white rounded-lg shadow p-6 max-w-2xl">
        @csrf
        <h1 class="text-3xl font-bold mb-6">Create Assignment</h1>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Title *</label>
            <input type="text" name="title" class="w-full border border-gray-300 rounded px-3 py-2" required value="{{ old('title') }}">
            @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Description *</label>
            <textarea name="description" rows="5" class="w-full border border-gray-300 rounded px-3 py-2" required>{{ old('description') }}</textarea>
            @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 font-bold mb-2">Points *</label>
                <input type="number" name="points" class="w-full border border-gray-300 rounded px-3 py-2" required value="{{ old('points', 100) }}" min="1">
                @error('points') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-bold mb-2">Due Date *</label>
                <input type="datetime-local" name="due_date" class="w-full border border-gray-300 rounded px-3 py-2" required value="{{ old('due_date') }}">
                @error('due_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_published" class="mr-2" {{ old('is_published') ? 'checked' : '' }}>
                <span class="text-gray-700">Publish immediately</span>
            </label>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">Create</button>
            <a href="{{ route('assignments.index', $classroom) }}" class="bg-gray-300 text-gray-800 px-6 py-2 rounded hover:bg-gray-400">Cancel</a>
        </div>
    </form>
</div>
@endsection
