<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Classroom;

class ClassroomPolicy
{
    public function view(User $user, Classroom $classroom): bool
    {
        // Faculty can view their own classrooms
        if ($user->role === 'faculty' && $user->id === $classroom->faculty_id) {
            return true;
        }

        // Students can view classrooms they're enrolled in
        if ($user->role === 'student') {
            return $classroom->students()->where('user_id', $user->id)->exists();
        }

        return false;
    }

    public function update(User $user, Classroom $classroom): bool
    {
        return $user->role === 'faculty' && $user->id === $classroom->faculty_id;
    }
}
