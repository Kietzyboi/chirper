# LMS Troubleshooting & FAQ

## Common Issues & Solutions

### Authentication & Registration

#### Q: Where is the login page?
**A:** After installing Laravel Breeze, it's at `/login`
- Run: `php artisan breeze:install blade`
- Then go to `http://localhost:8000/login`

#### Q: Role dropdown not showing in registration
**A:** Need to update the registration view
1. Edit `resources/views/auth/register.blade.php`
2. Add role selector field
3. Clear view cache: `php artisan view:clear`

#### Q: User created but role is NULL
**A:** Registration controller not updated
1. Edit `app/Http/Controllers/Auth/RegisteredUserController.php`
2. Add `'role' => $request->role` in User::create()
3. Add validation: `'role' => ['required', 'in:student,faculty']`
4. Clear cache: `php artisan cache:clear`

#### Q: Cannot login after registration
**A:** Check email configuration
1. Verify user was created: `php artisan tinker` → `User::all()`
2. Check password is hashed (starts with `$2y$`)
3. Try resetting: `DB::table('users')->delete()`

### Database Issues

#### Q: Migrations won't run - "Column already exists"
**A:** Columns already exist from previous run
```bash
# Option 1: Fresh start
php artisan migrate:refresh

# Option 2: Check status
php artisan migrate:status

# Option 3: Rollback specific
php artisan migrate:rollback --path=/database/migrations/file_name.php
```

#### Q: Cannot connect to database
**A:** Check `.env` file
```bash
DB_CONNECTION=sqlite              # or mysql
DB_DATABASE=database/database.sqlite
```

For SQLite:
```bash
touch database/database.sqlite
```

For MySQL:
```bash
# Create database first
mysql -u root -p
> CREATE DATABASE lms;
> exit
```

#### Q: Tables not created
**A:** Run migrations
```bash
php artisan migrate
# Or fresh install
php artisan migrate:fresh
```

### Routes & Pages

#### Q: 404 on `/classrooms` page
**A:** Routes not registered
```bash
# Check routes exist
php artisan route:list | grep classrooms

# Clear route cache
php artisan route:clear
```

Verify `routes/web.php` has the classroom routes.

#### Q: Controllers not found
**A:** Check namespaces and imports
- Check `app/Http/Controllers/ClassroomController.php` exists
- Verify: `use App\Http\Controllers\ClassroomController;` in routes

#### Q: "Class not found" errors
**A:** Check imports in controllers
```php
use App\Models\Classroom;
use App\Models\Assignment;
// etc.
```

### Views & UI

#### Q: Styling looks broken/plain
**A:** Tailwind CSS not compiled
```bash
npm install
npm run build

# Or dev mode
npm run dev
```

#### Q: View not found error
**A:** Check file paths
```bash
# Correct structure:
resources/views/classrooms/index.blade.php
resources/views/assignments/create.blade.php
resources/views/layouts/app.blade.php
```

#### Q: Flash messages not showing
**A:** Check AppServiceProvider
- Session middleware should be enabled in `kernel.php`
- Clear cache: `php artisan cache:clear`

### Authorization Issues

#### Q: 403 Forbidden error
**A:** Authorization policy issue
1. Check ClassroomPolicy exists: `app/Policies/ClassroomPolicy.php`
2. Check it's registered in AppServiceProvider
3. Verify policy logic
4. Clear cache: `php artisan cache:clear`

#### Q: Faculty can't create class
**A:** Check role logic
```bash
php artisan tinker
> $user = User::find(1)
> $user->role
# Should show 'faculty' not null
```

#### Q: Student can access faculty features
**A:** Check authorization in controller
```php
// In controller method
$this->authorize('update', $classroom);
// OR
if (auth()->user()->role !== 'faculty') {
    abort(403);
}
```

### Data Issues

#### Q: Can't join class with code
**A:** Check code exists
```bash
php artisan tinker
> Classroom::where('code', 'ABC123')->first()
# Should return classroom, not null
```

#### Q: Assignment not showing for students
**A:** Check is_published flag
```bash
php artisan tinker
> Assignment::find(1)->is_published
# Should be true (1)
```

#### Q: Grades not saving
**A:** Check submission relationship
```bash
php artisan tinker
> Submission::find(1)->grade
# Should show grade if it exists
```

## Performance Issues

#### Q: Page loading is slow
**A:** Check database queries
```bash
# Use Debugbar
composer require barryvdh/laravel-debugbar --dev
# Check N+1 queries in views

# Optimize with with():
$classrooms = Classroom::with('faculty', 'students')->get();
```

#### Q: Too many database queries
**A:** Add eager loading
```php
// Bad
$classrooms = Classroom::all();
foreach ($classrooms as $c) {
    echo $c->faculty->name; // Extra query!
}

// Good
$classrooms = Classroom::with('faculty')->get();
```

## File/Upload Issues

#### Q: Can't upload files
**A:** File uploads not implemented yet
- Currently only text submissions
- Add file upload feature from "Quick Wins" guide

#### Q: Disk not configured
**A:** If adding file uploads, configure in `config/filesystems.php`
```php
'disks' => [
    'local' => [
        'driver' => 'local',
        'root' => storage_path('app'),
    ],
]
```

## Email Issues (If Added)

#### Q: Emails not sending
**A:** Check mail configuration in `.env`
```bash
MAIL_DRIVER=log      # For testing
# OR
MAIL_DRIVER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=587
MAIL_USERNAME=your_key
MAIL_PASSWORD=your_password
```

#### Q: Test email sending
```bash
php artisan tinker
> Mail::raw('Test', function($message) { $message->to('test@test.com'); })
```

## Testing & Debugging

#### Q: How to test with sample data
```bash
php artisan tinker

# Create faculty
$faculty = User::create(['name' => 'Dr. Smith', 'email' => 'dr@test.com', 'password' => Hash::make('password'), 'role' => 'faculty']);

# Create student
$student = User::create(['name' => 'John', 'email' => 'john@test.com', 'password' => Hash::make('password'), 'role' => 'student']);

# Create classroom
$class = Classroom::create(['name' => 'Math 101', 'code' => 'MATH01', 'faculty_id' => $faculty->id]);

# Enroll student
$class->students()->attach($student->id);

# Create assignment
$assign = Assignment::create(['classroom_id' => $class->id, 'user_id' => $faculty->id, 'title' => 'HW 1', 'description' => 'Problems 1-10', 'points' => 50, 'due_date' => now()->addDays(7), 'is_published' => true]);

# Submit work
$sub = Submission::create(['assignment_id' => $assign->id, 'user_id' => $student->id, 'content' => 'My answers']);

# Grade
Grade::create(['submission_id' => $sub->id, 'points' => 45, 'feedback' => 'Good!']);
```

#### Q: How to check database contents
```bash
php artisan tinker

> User::count()
> Classroom::count()
> Assignment::count()
> Submission::count()
> Grade::count()
```

#### Q: How to reset everything
```bash
# CAUTION: This deletes all data!
php artisan migrate:fresh

# Then re-create sample data using commands above
```

## Common Error Messages

### "SQLSTATE[HY000]: General error: 1 no such table"
**Solution:**
```bash
php artisan migrate
```

### "Class not found: App\Models\Classroom"
**Solution:** Check file exists and namespace is correct
```bash
ls app/Models/Classroom.php
# Should exist
```

### "Target class [ClassroomController] does not exist"
**Solution:** Check controller file and imports in routes
```bash
ls app/Http/Controllers/ClassroomController.php
# Should exist

# In routes/web.php, add:
use App\Http\Controllers\ClassroomController;
```

### "Undefined variable: classrooms"
**Solution:** Controller not passing variable to view
```php
// In controller
return view('classrooms.index', ['classrooms' => $classrooms]);
// OR
return view('classrooms.index', compact('classrooms'));
```

### "Method [authorize] does not exist"
**Solution:** Check if using base Controller
```php
// In controller, must extend Controller
namespace App\Http\Controllers;
class MyController extends Controller { ... }
```

## Getting Help

### Check These First
1. **Database:** Are migrations run? `php artisan migrate:status`
2. **Routes:** Do routes exist? `php artisan route:list`
3. **Views:** Are files in right location? `ls resources/views/`
4. **Models:** Do models exist? `ls app/Models/`
5. **Controllers:** Do controllers exist? `ls app/Http/Controllers/`

### Clear All Caches
```bash
php artisan cache:clear
php artisan route:clear
php artisan view:clear
php artisan config:clear
```

### Enable Debug Mode
In `.env`:
```bash
APP_DEBUG=true
```

This shows detailed error messages (development only!).

### Check Logs
```bash
tail -f storage/logs/laravel.log
```

### Use Tinker
```bash
php artisan tinker
# Run PHP in Laravel context
> User::count()
> exit
```

## FAQ

**Q: Can I use this in production?**
A: Yes, after adding authentication and setting `APP_DEBUG=false`

**Q: How many users can it support?**
A: Depends on server. Start with standard hosting for 100-1000 users.

**Q: Can I add more features?**
A: Yes! It's fully extensible.

**Q: Can I customize the styling?**
A: Yes! Edit Tailwind classes in blade files.

**Q: Is my data private?**
A: Yes, you control all data. It's on your server.

**Q: Can I export data?**
A: Yes, it's a MySQL database. Use standard tools.

**Q: How do I backup?**
A: Database backup tools for your database type.

**Q: Can students upload files?**
A: Not yet, but can be added easily.

**Q: Can I integrate with other apps?**
A: Yes, build an API and integrate.

## Getting Support

1. **Check Documentation:**
   - LMS_SETUP.md
   - LMS_QUICKSTART.md
   - SETUP_CHECKLIST.md

2. **Search Issues:**
   - Exact error message in Google
   - Stack Overflow
   - Laravel forums

3. **Check Code:**
   - Look at model relationships
   - Check controller methods
   - Verify route definitions

4. **Try Solutions:**
   - Clear caches
   - Restart servers
   - Fresh migrations
   - Check logs

## Quick Debug Checklist

- [ ] `php artisan serve` running?
- [ ] `npm run dev` running?
- [ ] Database migrated? `php artisan migrate:status`
- [ ] All imports correct in PHP files?
- [ ] All views in right folders?
- [ ] Authentication installed?
- [ ] User has role set?
- [ ] No console errors? (F12)
- [ ] No Laravel errors? (logs)
- [ ] Routes cleared? `php artisan route:clear`

## Need More Help?

Check the comprehensive guides:
- **SETUP_CHECKLIST.md** - Step-by-step setup
- **LMS_ARCHITECTURE.md** - System design
- **AUTH_SETUP.md** - Authentication details
- **README_LMS.md** - Feature overview

Good luck! 🎓
