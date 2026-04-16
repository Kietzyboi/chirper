@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <form method="POST" action="{{ route('classrooms.store') }}" class="bg-white rounded-lg shadow p-6 max-w-2xl">
        @csrf
        <h1 class="text-3xl font-bold mb-6">Create New Class</h1>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Class Name *</label>
            <input type="text" name="name" class="w-full border border-gray-300 rounded px-3 py-2" required value="{{ old('name') }}">
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Subject</label>
            <input type="text" name="subject" class="w-full border border-gray-300 rounded px-3 py-2" value="{{ old('subject') }}">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Section</label>
            <input type="text" name="section" class="w-full border border-gray-300 rounded px-3 py-2" value="{{ old('section') }}">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Room</label>
            <input type="text" name="room" class="w-full border border-gray-300 rounded px-3 py-2" value="{{ old('room') }}">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Description</label>
            <textarea name="description" rows="4" class="w-full border border-gray-300 rounded px-3 py-2">{{ old('description') }}</textarea>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">Create Class</button>
            <a href="{{ route('classrooms.index') }}" class="bg-gray-300 text-gray-800 px-6 py-2 rounded hover:bg-gray-400">Cancel</a>
        </div>
    </form>
</div>
@endsection
