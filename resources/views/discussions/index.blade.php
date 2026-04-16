@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <a href="{{ route('classrooms.show', $classroom) }}" class="text-blue-500 hover:underline mb-6 block">← {{ $classroom->name }}</a>

    <h1 class="text-3xl font-bold mb-6">Class Discussions</h1>

    <!-- Post New Discussion -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h3 class="text-lg font-bold mb-4">Start a Discussion</h3>
        <form method="POST" action="{{ route('discussions.store', $classroom) }}">
            @csrf
            <input type="text" name="title" placeholder="Topic title" class="w-full border border-gray-300 rounded px-3 py-2 mb-2" required>
            <textarea name="content" placeholder="Share your thoughts..." rows="3" class="w-full border border-gray-300 rounded px-3 py-2 mb-2" required></textarea>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Post Discussion</button>
        </form>
    </div>

    <!-- Discussions List -->
    <div class="space-y-4">
        @forelse($discussions as $discussion)
            <div class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition" onclick="window.location.href='{{ route('discussions.show', [$classroom, $discussion]) }}'">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <h3 class="text-lg font-bold">{{ $discussion->title }}</h3>
                        <p class="text-gray-500 text-sm">{{ $discussion->user->name }} • {{ $discussion->created_at->diffForHumans() }}</p>
                        <p class="text-gray-600 mt-2">{{ Str::limit($discussion->content, 250) }}</p>
                        <p class="text-blue-500 text-sm mt-2 font-semibold">{{ $discussion->replies()->count() }} replies</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-12">
                <p class="text-gray-500">No discussions yet. Be the first to start one!</p>
            </div>
        @endforelse
    </div>

    {{ $discussions->links() }}
</div>
@endsection
