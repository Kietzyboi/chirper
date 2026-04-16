@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold mb-2">{{ auth()->user()->role === 'faculty' ? 'My Classes' : 'My Classes' }}</h1>
        <p class="text-gray-600">{{ auth()->user()->role === 'faculty' ? 'Manage and teach your classes' : 'Access your enrolled classes' }}</p>
    </div>

    <!-- Action Buttons -->
    <div class="flex gap-4 mb-8">
        @if(auth()->user()->role === 'faculty')
            <a href="{{ route('classrooms.create') }}" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600 transition">
                + Create New Class
            </a>
        @else
            <button type="button" onclick="document.getElementById('joinModal').classList.remove('hidden')" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition">
                + Join a Class
            </button>
        @endif
    </div>

    @if($classrooms->isEmpty())
        <div class="text-center py-16">
            <div class="text-6xl mb-4">📚</div>
            <p class="text-gray-500 text-lg mb-4">
                @if(auth()->user()->role === 'faculty')
                    No classes created yet. Create one to get started!
                @else
                    No classes yet. Join one using the code provided by your instructor.
                @endif
            </p>
        </div>
    @else
        <!-- Classrooms Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($classrooms as $classroom)
                <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition-all duration-300 cursor-pointer group overflow-hidden"
                     onclick="window.location.href='{{ route('classrooms.show', $classroom) }}'">
                    
                    <!-- Color Header Based on Subject -->
                    @php
                        $colors = ['from-blue-400 to-blue-600', 'from-purple-400 to-purple-600', 'from-pink-400 to-pink-600', 'from-green-400 to-green-600', 'from-yellow-400 to-yellow-600', 'from-red-400 to-red-600'];
                        $colorIndex = abs(crc32($classroom->subject ?? $classroom->name)) % count($colors);
                        $color = $colors[$colorIndex];
                    @endphp
                    
                    <div class="bg-gradient-to-r {{ $color }} h-32 group-hover:h-40 transition-all duration-300 relative">
                        <div class="absolute inset-0 flex items-center justify-center opacity-20">
                            <svg class="w-16 h-16" fill="white" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                            </svg>
                        </div>
                    </div>
                    
                    <!-- Classroom Info -->
                    <div class="p-5">
                        <div class="flex justify-between items-start gap-2">
                            <div class="flex-1 min-w-0">
                                <h3 class="text-xl font-bold text-gray-800 truncate">{{ $classroom->name }}</h3>
                                <p class="text-sm text-gray-600 mt-1">
                                    {{ $classroom->subject ?? 'General' }}
                                </p>
                            </div>
                        </div>
                        
                        <!-- Class Details -->
                        <div class="mt-4 space-y-2 text-sm">
                            @if(auth()->user()->role === 'faculty')
                                <div class="flex items-center text-gray-600">
                                    <span class="mr-2">👥</span>
                                    <span>{{ $classroom->students()->count() }} students</span>
                                </div>
                            @else
                                <div class="flex items-center text-gray-600">
                                    <span class="mr-2">👨‍🏫</span>
                                    <span>{{ $classroom->faculty->name }}</span>
                                </div>
                            @endif
                            
                            <div class="flex items-center text-gray-600">
                                <span class="mr-2">🔐</span>
                                <span class="font-mono text-xs bg-gray-100 px-2 py-1 rounded">{{ $classroom->code }}</span>
                            </div>
                        </div>
                        
                        @if($classroom->section)
                            <p class="text-xs text-gray-500 mt-3 truncate">Section: {{ $classroom->section }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Join Class Modal -->
<div id="joinModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-96">
        <h2 class="text-2xl font-bold mb-4">Join a Class</h2>
        <form method="POST" action="{{ route('classrooms.join-by-code') }}">
            @csrf
            <input type="text" name="code" placeholder="Class code" class="w-full border border-gray-300 rounded px-3 py-2 mb-4" required>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Join</button>
                <button type="button" onclick="document.getElementById('joinModal').classList.add('hidden')" class="flex-1 bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400">Cancel</button>
            </div>
        </form>
    </div>
</div>
@endsection
