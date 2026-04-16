# Learning Management System (LMS)

A Google Classroom-like learning management system built with Laravel and Tailwind CSS.

## Features

### For Faculty (Teachers)
- ✅ Create and manage multiple classrooms
- ✅ Add students to classes via unique class codes
- ✅ Post announcements to classes
- ✅ Create and publish assignments with due dates and point values
- ✅ View student submissions and grade them
- ✅ Leave feedback on student work
- ✅ Monitor class progress and pending work
- ✅ View class statistics and participation

### For Students
- ✅ Join classes using class codes
- ✅ View announcements from teachers
- ✅ See all assignments for each class
- ✅ Submit assignments and track submission status
- ✅ View grades and feedback from teachers
- ✅ Participate in class discussions
- ✅ Reply to discussion threads

### Core Features
- 📚 **Classrooms**: Create and manage classes with unique codes
- 📝 **Assignments**: Create assignments with due dates and point values
- ✏️ **Submissions**: Students submit work, teachers grade it
- 📣 **Announcements**: Teachers post important information
- 💬 **Discussions**: Class-wide discussion forums with threaded replies
- 🎓 **Grading**: Detailed grading system with feedback

## Database Schema

### Tables
- **users**: Authentication and user profiles (role: student/faculty)
- **classrooms**: Class information with faculty ownership
- **classroom_user**: Many-to-many relationship between students and classes
- **announcements**: Posts from faculty to classes
- **assignments**: Assignments created by faculty
- **submissions**: Student work submissions
- **grades**: Grades and feedback for submissions
- **discussions**: Discussion threads in classes
- **discussion_replies**: Replies to discussions

## Setup Instructions

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Setup
```bash
php artisan migrate
```

### 4. Run the Application
```bash
# In separate terminals:
php artisan serve
npm run dev
```

Visit `http://localhost:8000` in your browser.

## Usage

### Creating an Account
1. Navigate to the register page
2. Create account as Student or Faculty (role can be set in registration)
3. Login with your credentials

### Faculty Workflow
1. **Create a Class**: Go to "My Classrooms" → "Create Class"
2. **Share the Code**: Give students the class code to join
3. **Post Announcements**: Click on a class, post in the Stream tab
4. **Create Assignments**: Click on a class, go to Assignments tab → Create
5. **Grade Work**: View submissions and grade them with feedback

### Student Workflow
1. **Join a Class**: Click "Join Class" and enter the class code
2. **View Materials**: See announcements and assignments in the class
3. **Submit Work**: Click an assignment and submit your work
4. **Track Grades**: View your grades and teacher feedback in the Grades tab

## Routes

### Classroom Routes
- `GET /classrooms` - List all classrooms
- `POST /classrooms` - Create new classroom
- `GET /classrooms/{id}` - View classroom

### Assignment Routes
- `GET /classrooms/{id}/assignments` - List assignments
- `POST /classrooms/{id}/assignments` - Create assignment
- `GET /classrooms/{id}/assignments/{id}` - View assignment

### Submission Routes
- `POST /classrooms/{id}/assignments/{id}/submit` - Submit assignment
- `POST /classrooms/{id}/assignments/{id}/submissions/{id}/grade` - Grade submission

### Discussion Routes
- `GET /classrooms/{id}/discussions` - List discussions
- `POST /classrooms/{id}/discussions/{id}/replies` - Reply to discussion

## Models & Relationships

### User
```
- role: 'student' or 'faculty'
- classrooms (as faculty): hasMany Classroom
- classrooms (as student): belongsToMany Classroom
- submissions: hasMany Submission
- grades: hasMany Grade (through submissions)
```

### Classroom
```
- faculty: belongsTo User
- students: belongsToMany User
- announcements: hasMany Announcement
- assignments: hasMany Assignment
- discussions: hasMany Discussion
```

### Assignment
```
- classroom: belongsTo Classroom
- faculty: belongsTo User
- submissions: hasMany Submission
```

### Submission
```
- assignment: belongsTo Assignment
- student: belongsTo User
- grade: hasOne Grade
```

### Discussion
```
- classroom: belongsTo Classroom
- user: belongsTo User
- replies: hasMany DiscussionReply
```

## Policies

### ClassroomPolicy
- Faculty can view and update their own classrooms
- Students can view classrooms they're enrolled in
- Only faculty can update classroom details

## Browser Compatibility
- Chrome/Edge (latest)
- Firefox (latest)
- Safari (latest)

## Future Enhancements
- File attachments for assignments
- Rubric-based grading
- Email notifications
- Class calendar
- Grade book/analytics dashboard
- Student groups/teams
- Real-time notifications
- Mobile app

## License
MIT License - feel free to use this project for educational purposes.
