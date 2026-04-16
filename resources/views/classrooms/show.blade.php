@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-400 to-blue-600 text-white p-6 rounded-lg mb-6">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-4xl font-bold">{{ $classroom->name }}</h1>
                <p class="text-blue-100 mt-2">{{ $classroom->subject }} • {{ $classroom->section }}</p>
                <p class="text-blue-100 text-sm">Code: {{ $classroom->code }}</p>
            </div>
            @if(auth()->user()->role === 'faculty' && auth()->user()->id === $classroom->faculty_id)
                <div class="flex gap-2">
                    <a href="{{ route('classrooms.edit', $classroom) }}" class="bg-blue-500 hover:bg-blue-700 px-4 py-2 rounded">Edit</a>
                </div>
            @endif
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="border-b border-gray-200 mb-6">
        <div class="flex gap-4">
            <a href="#stream" onclick="showTab('stream')" class="tab-link active pb-2 border-b-2 border-blue-500 text-blue-600 font-bold">Stream</a>
            <a href="#assignments" onclick="showTab('assignments')" class="tab-link pb-2 border-b-2 border-transparent text-gray-600 font-bold hover:text-blue-600">Assignments</a>
            <a href="#discussions" onclick="showTab('discussions')" class="tab-link pb-2 border-b-2 border-transparent text-gray-600 font-bold hover:text-blue-600">Discussions</a>
            @if(auth()->user()->role === 'faculty')
                <a href="#grades" onclick="showTab('grades')" class="tab-link pb-2 border-b-2 border-transparent text-gray-600 font-bold hover:text-blue-600">Grades</a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="col-span-2">
            <!-- Stream Tab -->
            <div id="stream" class="tab-content">
                @if(auth()->user()->role === 'faculty')
                    <div class="bg-white rounded-lg shadow p-6 mb-6">
                        <h3 class="text-lg font-bold mb-4">Post Announcement</h3>
                        <form method="POST" action="{{ route('announcements.store', $classroom) }}">
                            @csrf
                            <input type="text" name="title" placeholder="Announcement title" class="w-full border border-gray-300 rounded px-3 py-2 mb-2" required>
                            <textarea name="content" placeholder="What's on your mind?" rows="4" class="w-full border border-gray-300 rounded px-3 py-2 mb-2" required></textarea>
                            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Post</button>
                        </form>
                    </div>
                @endif

                <div class="space-y-4">
                    @forelse($announcements as $announcement)
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="text-lg font-bold">{{ $announcement->title }}</h3>
                                    <p class="text-gray-500 text-sm">{{ $announcement->user->name }} • {{ $announcement->created_at->diffForHumans() }}</p>
                                </div>
                                @if(auth()->user()->id === $announcement->user_id)
                                    <form method="POST" action="{{ route('announcements.destroy', $announcement) }}" onsubmit="return confirm('Delete?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700">Delete</button>
                                    </form>
                                @endif
                            </div>
                            <p class="text-gray-700 mt-2">{{ $announcement->content }}</p>
                        </div>
                    @empty
                        <p class="text-gray-500">No announcements yet</p>
                    @endforelse
                </div>
            </div>

            <!-- Assignments Tab -->
            <div id="assignments" class="tab-content hidden">
                @if(auth()->user()->role === 'faculty')
                    <div class="mb-6">
                        <a href="{{ route('assignments.create', ['classroom' => $classroom->id]) }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Create Assignment</a>
                    </div>
                @endif

                <div class="space-y-4">
                    @forelse($assignments as $assignment)
                        <div class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition" onclick="window.location.href='{{ route('assignments.show', $assignment) }}'">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h3 class="text-lg font-bold">{{ $assignment->title }}</h3>
                                    <p class="text-gray-600 text-sm mt-1">{{ Str::limit($assignment->description, 150) }}</p>
                                    <div class="flex gap-4 mt-3 text-sm text-gray-500">
                                        <span>📌 {{ $assignment->points }} points</span>
                                        <span>📅 Due: {{ $assignment->due_date->format('M d, Y H:i') }}</span>
                                    </div>
                                </div>
                                @if(auth()->user()->role === 'faculty')
                                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded">Published</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500">No assignments yet</p>
                    @endforelse
                </div>
            </div>

            <!-- Discussions Tab -->
            <div id="discussions" class="tab-content hidden">
                <div class="mb-6">
                    <form method="POST" action="{{ route('discussions.store', $classroom) }}">
                        @csrf
                        <input type="text" name="title" placeholder="Topic title" class="w-full border border-gray-300 rounded px-3 py-2 mb-2" required>
                        <textarea name="content" placeholder="Share your thoughts..." rows="3" class="w-full border border-gray-300 rounded px-3 py-2 mb-2" required></textarea>
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Post</button>
                    </form>
                </div>

                <div class="space-y-4">
                    @forelse($classroom->discussions()->latest()->limit(10)->get() as $discussion)
                        <div class="bg-white rounded-lg shadow p-6 cursor-pointer hover:shadow-lg transition" onclick="window.location.href='{{ route('discussions.show', [$classroom, $discussion]) }}'">
                            <h3 class="text-lg font-bold">{{ $discussion->title }}</h3>
                            <p class="text-gray-500 text-sm">{{ $discussion->user->name }} • {{ $discussion->created_at->diffForHumans() }}</p>
                            <p class="text-gray-600 mt-2">{{ Str::limit($discussion->content, 200) }}</p>
                            <p class="text-blue-500 text-sm mt-2">{{ $discussion->replies()->count() }} replies</p>
                        </div>
                    @empty
                        <p class="text-gray-500">No discussions yet</p>
                    @endforelse
                </div>
            </div>

            <!-- Grades Tab -->
            <div id="grades" class="tab-content hidden">
                @if(auth()->user()->role === 'faculty')
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-bold mb-4">Student Submissions</h3>
                        @forelse($classroom->assignments()->with('submissions')->get() as $assignment)
                            <div class="mb-6 pb-6 border-b">
                                <h4 class="font-bold text-blue-600">{{ $assignment->title }}</h4>
                                <a href="{{ route('assignments.submissions', $assignment) }}" class="text-blue-500 hover:underline text-sm">View {{ $assignment->submissions()->count() }} submissions →</a>
                            </div>
                        @empty
                            <p class="text-gray-500">No assignments yet</p>
                        @endforelse
                    </div>
                @else
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-bold mb-4">Your Grades</h3>
                        <div class="space-y-4">
                            @forelse($classroom->assignments()->whereHas('submissions', function($q) { $q->where('user_id', auth()->id()); })->get() as $assignment)
                                @php $submission = $assignment->submissions()->where('user_id', auth()->id())->first(); @endphp
                                <div class="border-b pb-4">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-bold">{{ $assignment->title }}</h4>
                                            <p class="text-gray-500 text-sm">{{ $assignment->points }} points</p>
                                        </div>
                                        @if($submission->grade)
                                            <span class="text-lg font-bold text-green-600">{{ $submission->grade->points }}/{{ $assignment->points }}</span>
                                        @else
                                            <span class="text-gray-400">Not graded</span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500">No submissions yet</p>
                            @endforelse
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-span-1">
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-lg font-bold mb-4">Class Info</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-gray-500">Teacher</p>
                        <p class="font-semibold">{{ $classroom->faculty->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Section</p>
                        <p class="font-semibold">{{ $classroom->section ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Room</p>
                        <p class="font-semibold">{{ $classroom->room ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Students</p>
                        <p class="font-semibold">{{ $classroom->students()->count() }}</p>
                    </div>
                </div>
            </div>

            @if(auth()->user()->role === 'faculty')
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-bold mb-4">Pending Work</h3>
                    <div class="space-y-2 text-sm">
                        @forelse($classroom->assignments()->with(['submissions' => function($q) { $q->where('status', 'submitted'); }])->get() as $assignment)
                            @if($assignment->submissions()->where('status', 'submitted')->count() > 0)
                                <p class="text-blue-600">{{ $assignment->submissions()->where('status', 'submitted')->count() }} for {{ $assignment->title }}</p>
                            @endif
                        @empty
                            <p class="text-gray-500">No pending work</p>
                        @endforelse
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function showTab(tabName) {
    const tabs = document.querySelectorAll('.tab-content');
    const links = document.querySelectorAll('.tab-link');
    
    tabs.forEach(tab => tab.classList.add('hidden'));
    links.forEach(link => {
        link.classList.remove('active', 'border-blue-500', 'text-blue-600');
        link.classList.add('border-transparent', 'text-gray-600');
    });
    
    document.getElementById(tabName).classList.remove('hidden');
    event.target.classList.add('active', 'border-blue-500', 'text-blue-600');
    event.target.classList.remove('border-transparent', 'text-gray-600');
}
</script>
@endsection
