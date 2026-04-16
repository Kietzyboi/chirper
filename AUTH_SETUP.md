# Adding Authentication & Role Selection

Your LMS needs a working authentication system. Here's how to set it up:

## Option 1: Using Laravel Breeze (Recommended)

Laravel Breeze provides simple authentication scaffolding.

### Step 1: Install Breeze
```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install && npm run build
php artisan migrate
```

### Step 2: Modify Registration for Roles

Edit `app/Http/Controllers/Auth/RegisteredUserController.php`:

```php
public function store(Request $request): RedirectResponse
{
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
        'role' => ['required', 'in:student,faculty'],
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role,
    ]);

    event(new Registered($user));

    Auth::login($user);

    return redirect(route('classrooms.index', absolute: false));
}
```

### Step 3: Update Registration View

Edit `resources/views/auth/register.blade.php` and add this field after password confirmation:

```blade
<!-- Role Selection -->
<div class="mt-4">
    <x-input-label for="role" :value="__('I am a')" />
    
    <select id="role" name="role" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
        <option value="">-- Select Role --</option>
        <option value="student">Student</option>
        <option value="faculty">Faculty/Teacher</option>
    </select>
    
    <x-input-error :messages="$errors->get('role')" class="mt-2" />
</div>
```

## Option 2: Manual Authentication (Advanced)

If you prefer to build auth from scratch:

### Create Auth Migration
```bash
php artisan make:migration create_auth_tables
```

### Create Login/Register Views
Create `resources/views/auth/login.blade.php` and `resources/views/auth/register.blade.php`

### Create Auth Controller
```bash
php artisan make:controller AuthController
```

## Testing the Setup

### After Setup:

1. **Create Faculty Account**
   - Register with role: "Faculty/Teacher"
   - Navigate to `/classrooms`
   - Click "Create Class"
   - Get a unique class code

2. **Create Student Accounts**
   - Register with role: "Student"
   - Navigate to `/classrooms`
   - Click "Join Class"
   - Enter a class code

3. **Test Workflow**
   - Faculty: Create assignment with due date
   - Student: Submit assignment
   - Faculty: Grade submission with feedback
   - Student: See grade and feedback

## Updating User Model

Make sure your User model includes the role attribute:

```php
// app/Models/User.php

protected $fillable = [
    'name',
    'email',
    'password',
    'role',
];

// Optional: Add role casting
protected $casts = [
    'email_verified_at' => 'datetime',
    'password' => 'hashed',
    'role' => 'string',
];
```

## Common Issues

### Role Not Saving
- Check migration added role column: `php artisan migrate:status`
- Verify $fillable includes 'role' in User model
- Check form includes role input with name="role"

### Redirection Issues
- After login, users should go to `/classrooms`
- Check auth middleware in routes
- Verify login route exists and is named 'login'

### Views Not Found
- Run `php artisan view:clear` to clear cache
- Check blade syntax in registration view
- Ensure files are in correct directory

## Environment Variables

Your `.env` should have:
```
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
# Or MySQL:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lms
DB_USERNAME=root
DB_PASSWORD=
```

## Login URLs

After setup:
- Register: `/register`
- Login: `/login`
- Logout: Post to `/logout`
- Classrooms: `/classrooms`

## Next Steps

1. Set up authentication using Option 1 (Breeze)
2. Test login/register with both roles
3. Create a class as faculty
4. Join class as student
5. Create and submit assignments

Your LMS will be fully functional once auth is working! 🎓
