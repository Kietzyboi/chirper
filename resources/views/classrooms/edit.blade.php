@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <form method="POST" action="{{ route('classrooms.update', $classroom) }}" class="bg-white rounded-lg shadow p-6 max-w-2xl">
        @csrf
        @method('PUT')
        <h1 class="text-3xl font-bold mb-6">Edit Class</h1>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Class Name *</label>
            <input type="text" name="name" class="w-full border border-gray-300 rounded px-3 py-2" required value="{{ $classroom->name }}">
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Subject</label>
            <input type="text" name="subject" class="w-full border border-gray-300 rounded px-3 py-2" value="{{ $classroom->subject }}">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Section</label>
            <input type="text" name="section" class="w-full border border-gray-300 rounded px-3 py-2" value="{{ $classroom->section }}">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Room</label>
            <input type="text" name="room" class="w-full border border-gray-300 rounded px-3 py-2" value="{{ $classroom->room }}">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Description</label>
            <textarea name="description" rows="4" class="w-full border border-gray-300 rounded px-3 py-2">{{ $classroom->description }}</textarea>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Class Code</label>
            <div class="flex gap-2">
                <input type="text" value="{{ $classroom->code }}" class="flex-1 border border-gray-300 rounded px-3 py-2 bg-gray-50" disabled>
                <button type="button" onclick="copyCode('{{ $classroom->code }}')" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Copy Code</button>
            </div>
            <p class="text-gray-500 text-sm mt-2">Share this code with students to let them join</p>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">Update Class</button>
            <a href="{{ route('classrooms.show', $classroom) }}" class="bg-gray-300 text-gray-800 px-6 py-2 rounded hover:bg-gray-400">Cancel</a>
        </div>
    </form>
</div>

<script>
function copyCode(code) {
    navigator.clipboard.writeText(code).then(() => {
        alert('Class code copied to clipboard!');
    });
}
</script>
@endsection
