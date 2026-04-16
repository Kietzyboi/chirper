@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <a href="{{ route('discussions.index', $classroom) }}" class="text-blue-500 hover:underline mb-6 block">← Back to Discussions</a>

    <div class="grid grid-cols-3 gap-6">
        <div class="col-span-2">
            <!-- Original Post -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h1 class="text-3xl font-bold">{{ $discussion->title }}</h1>
                        <p class="text-gray-500 text-sm">Started by {{ $discussion->user->name }} • {{ $discussion->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                <p class="text-gray-700 whitespace-pre-wrap">{{ $discussion->content }}</p>
            </div>

            <!-- Replies -->
            <div class="space-y-4 mb-6">
                <h3 class="text-lg font-bold">Replies ({{ $replies->total() }})</h3>
                
                @forelse($replies as $reply)
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex gap-4">
                            <div class="flex-1">
                                <p class="font-bold">{{ $reply->user->name }}</p>
                                <p class="text-gray-500 text-sm">{{ $reply->created_at->diffForHumans() }}</p>
                                <p class="text-gray-700 mt-2 whitespace-pre-wrap">{{ $reply->content }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">No replies yet</p>
                @endforelse
            </div>

            {{ $replies->links() }}

            <!-- Add Reply -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold mb-4">Reply</h3>
                <form method="POST" action="{{ route('discussions.reply', [$classroom, $discussion]) }}">
                    @csrf
                    <textarea name="content" placeholder="Write a reply..." rows="3" class="w-full border border-gray-300 rounded px-3 py-2 mb-2" required></textarea>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Post Reply</button>
                </form>
            </div>
        </div>

        <div class="col-span-1">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold mb-4">Discussion Info</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-gray-500">Started by</p>
                        <p class="font-semibold">{{ $discussion->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Created</p>
                        <p class="font-semibold">{{ $discussion->created_at->format('M d, Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Replies</p>
                        <p class="font-semibold">{{ $discussion->replies()->count() }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
