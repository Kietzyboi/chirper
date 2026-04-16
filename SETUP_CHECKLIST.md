# LMS Setup Checklist

Complete these steps to get your Learning Management System fully running.

## Phase 1: Initial Setup ✅

- [ ] **1. Verify Laravel Installation**
  ```bash
  php artisan --version
  # Should show Laravel 12.0+
  ```

- [ ] **2. Check Database Connection**
  ```bash
  php artisan tinker
  > exit
  ```

- [ ] **3. Review .env File**
  - [ ] `DB_CONNECTION` is set (sqlite or mysql)
  - [ ] `DB_DATABASE` points to correct database
  - [ ] `APP_NAME` is set to your app name
  - [ ] `APP_DEBUG` is set appropriately

- [ ] **4. Generate Application Key**
  ```bash
  php artisan key:generate
  ```

## Phase 2: Authentication Setup ⭐ REQUIRED

- [ ] **5. Install Laravel Breeze**
  ```bash
  composer require laravel/breeze --dev
  php artisan breeze:install blade
  npm install
  npm run build
  ```

- [ ] **6. Update Registration Controller**
  - Edit `app/Http/Controllers/Auth/RegisteredUserController.php`
  - Add `'role' => ['required', 'in:student,faculty']` validation
  - Add `'role' => $request->role` to User creation
  - Add redirect to `/classrooms` after login

- [ ] **7. Update Registration Blade**
  - Edit `resources/views/auth/register.blade.php`
  - Add role dropdown field
  - Options: "Student" and "Faculty/Teacher"

- [ ] **8. Update User Model**
  - Verify `$fillable` includes 'role'
  - Add to array: `'role'`

- [ ] **9. Update Users Table**
  - Migration `0001_01_01_000003_add_role_to_users.php` created
  - Adds `role` enum column to users

## Phase 3: Database Setup ⭐ CRITICAL

- [ ] **10. Run All Migrations**
  ```bash
  php artisan migrate
  # You should see 12 migrations applied
  ```

- [ ] **11. Verify Tables Created**
  ```bash
  php artisan tinker
  > DB::select('SHOW TABLES')
  # Check for: users, classrooms, assignments, submissions, grades, announcements, discussions, discussion_replies
  > exit
  ```

- [ ] **12. Check Column in Users Table**
  ```bash
  php artisan tinker
  > Schema::getColumns('users')
  # Should include 'role' column
  > exit
  ```

## Phase 4: Application Code ✅ DONE

- [ ] **13. Verify Models Exist**
  - [ ] `app/Models/Classroom.php`
  - [ ] `app/Models/Assignment.php`
  - [ ] `app/Models/Submission.php`
  - [ ] `app/Models/Grade.php`
  - [ ] `app/Models/Announcement.php`
  - [ ] `app/Models/Discussion.php`
  - [ ] `app/Models/DiscussionReply.php`

- [ ] **14. Verify Controllers Exist**
  - [ ] `app/Http/Controllers/ClassroomController.php`
  - [ ] `app/Http/Controllers/AssignmentController.php`
  - [ ] `app/Http/Controllers/SubmissionController.php`
  - [ ] `app/Http/Controllers/AnnouncementController.php`
  - [ ] `app/Http/Controllers/DiscussionController.php`

- [ ] **15. Verify Routes**
  ```bash
  php artisan route:list | grep classrooms
  # Should show 20+ LMS routes
  ```

- [ ] **16. Verify Views Exist**
  - [ ] `resources/views/layouts/app.blade.php`
  - [ ] `resources/views/classrooms/` (4 files)
  - [ ] `resources/views/assignments/` (5 files)
  - [ ] `resources/views/submissions/` (1 file)
  - [ ] `resources/views/discussions/` (2 files)

- [ ] **17. Verify Policy**
  - [ ] `app/Policies/ClassroomPolicy.php` exists
  - [ ] `app/Providers/AppServiceProvider.php` registers policy

## Phase 5: Testing & Validation

- [ ] **18. Clear Caches**
  ```bash
  php artisan cache:clear
  php artisan route:clear
  php artisan view:clear
  php artisan config:clear
  ```

- [ ] **19. Start Development Server**
  ```bash
  # Terminal 1
  php artisan serve
  # Should show: Laravel development server started at http://127.0.0.1:8000
  ```

- [ ] **20. Start Vite Dev Server**
  ```bash
  # Terminal 2
  npm run dev
  # Should show: VITE v7.x.x ready in xxx ms
  ```

- [ ] **21. Test Registration**
  - [ ] Go to `http://localhost:8000/register`
  - [ ] See role dropdown (Student / Faculty)
  - [ ] Create Faculty account
  - [ ] Verify email format check
  - [ ] Verify password confirmation

- [ ] **22. Test Faculty Features**
  - [ ] Login as faculty
  - [ ] Click "Create Class"
  - [ ] Fill in class details
  - [ ] Click "Create Class" button
  - [ ] Copy the class code
  - [ ] Click on class to view
  - [ ] See Stream/Assignments/Discussions/Grades tabs

- [ ] **23. Test Student Features**
  - [ ] Create student account
  - [ ] Login as student
  - [ ] Click "Join Class"
  - [ ] Paste class code
  - [ ] Click "Join"
  - [ ] See classroom with Stream/Assignments/Discussions tabs

- [ ] **24. Test Assignments**
  - [ ] Faculty: Go to Assignments tab
  - [ ] Faculty: Click "Create Assignment"
  - [ ] Faculty: Fill form and create
  - [ ] Faculty: Publish the assignment
  - [ ] Student: Go to Assignments tab
  - [ ] Student: See the assignment
  - [ ] Student: Click assignment to view details

- [ ] **25. Test Submission**
  - [ ] Student: Enter submission text
  - [ ] Student: Click "Submit Assignment"
  - [ ] Faculty: Go to Assignments → View submissions
  - [ ] Faculty: See student submission
  - [ ] Faculty: Click to view submission
  - [ ] Faculty: Enter grade (0-100)
  - [ ] Faculty: Add feedback
  - [ ] Faculty: Submit grade
  - [ ] Student: Refresh and see grade

- [ ] **26. Test Announcements**
  - [ ] Faculty: Go to Stream tab
  - [ ] Faculty: Post announcement
  - [ ] Student: See announcement on Stream
  - [ ] Faculty: Delete announcement

- [ ] **27. Test Discussions**
  - [ ] Both: Go to Discussions tab
  - [ ] Student: Create discussion topic
  - [ ] Faculty: Reply to discussion
  - [ ] Student: Reply to faculty's response

## Phase 6: Troubleshooting

### If Routes Not Found
```bash
php artisan route:list
# Check LMS routes are listed
php artisan cache:clear
php artisan route:clear
```

### If Database Errors
```bash
php artisan migrate:status
# Check which migrations are pending
php artisan migrate:rollback
php artisan migrate
```

### If Views Not Found
```bash
php artisan view:clear
# Check file paths are correct
ls resources/views/classrooms/
```

### If Authorization Errors
```bash
php artisan tinker
> Auth::loginUsingId(1)
> Auth::user()
# Verify user has role set
> exit
```

### If Registration Fails
- Check role field is in form
- Check RegisteredUserController has validation
- Check User model $fillable includes 'role'
- Clear cache: `php artisan cache:clear`

## Phase 7: Deployment Prep

- [ ] **28. Run Tests** (Optional)
  ```bash
  php artisan test
  ```

- [ ] **29. Check Errors**
  ```bash
  php artisan tinker
  > User::count()
  > Classroom::count()
  > exit
  ```

- [ ] **30. Production Checklist**
  - [ ] Set `APP_DEBUG=false` in production
  - [ ] Set strong `APP_KEY`
  - [ ] Configure database backups
  - [ ] Set up email for notifications
  - [ ] Enable HTTPS/SSL
  - [ ] Configure storage for file uploads
  - [ ] Set up error logging
  - [ ] Create database indexes if needed
  - [ ] Set up caching
  - [ ] Configure queue if needed

## Documentation Reference

- **LMS_IMPLEMENTATION_COMPLETE.md** - What was built
- **LMS_SETUP.md** - Full feature documentation
- **LMS_QUICKSTART.md** - Quick start guide
- **AUTH_SETUP.md** - Authentication setup details
- **LMS_ARCHITECTURE.md** - System diagrams and flows

## Success Criteria

Your LMS is ready when:

✅ You can create a faculty account
✅ You can create a student account
✅ Faculty can create a classroom
✅ Faculty gets a unique code
✅ Student can join with code
✅ Faculty can create assignments
✅ Student can submit work
✅ Faculty can grade submissions
✅ Student can see grades
✅ Everyone can discuss

## Quick Test Script

```php
// Run in php artisan tinker

// Create faculty
$faculty = User::create([
    'name' => 'Prof. Smith',
    'email' => 'smith@test.com',
    'password' => Hash::make('password'),
    'role' => 'faculty'
]);

// Create classroom
$class = Classroom::create([
    'name' => 'Math 101',
    'code' => 'ABC123',
    'faculty_id' => $faculty->id,
    'subject' => 'Mathematics',
]);

// Create student
$student = User::create([
    'name' => 'John Doe',
    'email' => 'john@test.com',
    'password' => Hash::make('password'),
    'role' => 'student'
]);

// Enroll student
$class->students()->attach($student->id);

// Create assignment
$assignment = Assignment::create([
    'classroom_id' => $class->id,
    'user_id' => $faculty->id,
    'title' => 'Chapter 1 Problems',
    'description' => 'Complete problems 1-20',
    'points' => 50,
    'due_date' => now()->addDays(7),
    'is_published' => true
]);

// Student submits
$submission = Submission::create([
    'assignment_id' => $assignment->id,
    'user_id' => $student->id,
    'content' => 'My answers...'
]);

// Faculty grades
Grade::create([
    'submission_id' => $submission->id,
    'points' => 45,
    'feedback' => 'Great work! -5 for Q15.'
]);

// Verify
echo "Faculty: " . $faculty->name;
echo "Student in class: " . $class->students()->count();
echo "Grade: " . $submission->grade->points . "/" . $assignment->points;
```

## Next Steps After Checklist

1. **Add Real Data**
   - Create multiple classes
   - Enroll multiple students
   - Create multiple assignments
   - Test with real data

2. **Customize**
   - Adjust Tailwind colors
   - Add your school logo
   - Change app name
   - Customize welcome page

3. **Extend Features**
   - Add file attachments
   - Enable email notifications
   - Create admin dashboard
   - Add student groups

4. **Monitor**
   - Check error logs
   - Monitor database size
   - Track user activity
   - Optimize queries

Good luck! 🎓
