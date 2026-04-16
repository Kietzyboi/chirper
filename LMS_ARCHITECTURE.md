# LMS Architecture & Flow Diagrams

## User Workflow Diagram

```
┌─────────────────────────────────────────────────────────────┐
│                      USER LOGIN                              │
└─────────────────┬──────────────────────────┬────────────────┘
                  │                          │
          ┌───────▼────────┐         ┌──────▼──────────┐
          │   FACULTY USER │         │  STUDENT USER   │
          └───────┬────────┘         └──────┬──────────┘
                  │                         │
        ┌─────────▼────────────┐    ┌──────▼──────────┐
        │ CREATE CLASSROOM     │    │  JOIN CLASSROOM │
        │ Get unique code      │    │  Enter code     │
        └─────────┬────────────┘    └──────┬──────────┘
                  │                         │
        ┌─────────▼────────────┐    ┌──────▼──────────────┐
        │ MANAGE CLASSROOM     │    │ VIEW CLASSROOM      │
        │ - Assignments        │    │ - Assignments       │
        │ - Announcements      │    │ - Announcements     │
        │ - Discussions        │    │ - Discussions       │
        └─────────┬────────────┘    └──────┬──────────────┘
                  │                         │
        ┌─────────▼────────────┐    ┌──────▼──────────────┐
        │ ASSIGNMENT WORKFLOW  │    │ SUBMISSION WORKFLOW │
        │ 1. Create            │    │ 1. Submit work      │
        │ 2. Set due date      │    │ 2. Wait for grade   │
        │ 3. Set points        │    │ 3. View feedback    │
        │ 4. Publish           │    │ 4. Resubmit if ok   │
        └─────────┬────────────┘    └──────┬──────────────┘
                  │                         │
        ┌─────────▼────────────┐    ┌──────▼──────────────┐
        │ GRADING WORKFLOW     │    │ PARTICIPATE        │
        │ 1. View submissions  │    │ - Discussions       │
        │ 2. Review work       │    │ - Announcements     │
        │ 3. Assign points     │    │ - View grades       │
        │ 4. Add feedback      │    │ - Track progress    │
        └──────────────────────┘    └─────────────────────┘
```

## Database Relationship Diagram

```
┌──────────────┐
│    USERS     │
├──────────────┤
│ id           │
│ name         │
│ email        │
│ password     │
│ role         │◄─────┐
└──────────────┘      │
       ▲              │
       │ 1:Many       │
       │ (faculty)    │
       │              │
┌──────┴────────────────────────────────┐
│                                       │
│     ┌──────────────────┐              │
│     │   CLASSROOMS     │              │
│     ├──────────────────┤              │
│     │ id               │              │
│     │ name             │              │
│     │ code             │              │
│     │ description      │              │
│     │ faculty_id       │──────────────┘
│     │ subject          │
│     │ section          │
│     │ room             │
│     └──────────────────┘
│            │
│            │ Many:Many
│            │
│     ┌──────▼──────────┐
│     │ CLASSROOM_USER  │
│     ├─────────────────┤
│     │ classroom_id    │
│     │ user_id         │
│     └─────────────────┘
│            │
└────────────┼──────────────────────────────┐
             │                              │
    ┌────────▼──────────┐                   │
    │  ASSIGNMENTS      │                   │
    ├───────────────────┤                   │
    │ id                │                   │
    │ classroom_id      │                   │
    │ user_id (faculty) │                   │
    │ title             │                   │
    │ description       │                   │
    │ points            │                   │
    │ due_date          │                   │
    │ is_published      │                   │
    └────────┬──────────┘                   │
             │ 1:Many                       │
             │                              │
    ┌────────▼──────────┐          ┌────────▼──────────┐
    │  SUBMISSIONS      │          │ ANNOUNCEMENTS     │
    ├───────────────────┤          ├───────────────────┤
    │ id                │          │ id                │
    │ assignment_id     │          │ classroom_id      │
    │ user_id(student)  │          │ user_id(faculty)  │
    │ content           │          │ title             │
    │ status            │          │ content           │
    └────────┬──────────┘          └───────────────────┘
             │ 1:1
             │
    ┌────────▼──────────┐
    │   GRADES          │
    ├───────────────────┤
    │ id                │
    │ submission_id     │
    │ points            │
    │ feedback          │
    └───────────────────┘

    ┌──────────────────┐
    │  DISCUSSIONS     │
    ├──────────────────┤
    │ id               │
    │ classroom_id     │
    │ user_id          │
    │ title            │
    │ content          │
    └────────┬─────────┘
             │ 1:Many
             │
    ┌────────▼──────────────┐
    │ DISCUSSION_REPLIES    │
    ├───────────────────────┤
    │ id                    │
    │ discussion_id         │
    │ user_id               │
    │ content               │
    └───────────────────────┘
```

## Request/Response Flow

```
HTTP REQUEST
    │
    ▼
Route (routes/web.php)
    │
    ├─► Middleware (auth)
    │       │
    │       ▼
    │   Policy Authorization
    │       │
    │       ├─► Deny ──► 403 Error
    │       │
    │       └─► Allow
    │              │
    │              ▼
    │        Controller
    │              │
    │              ├─► Model Query
    │              │      │
    │              │      ▼
    │              │   Database
    │              │      │
    │              │      ▼
    │              │   Data Processing
    │              │      │
    │              │      ▼
    │              │   Validation
    │              │      │
    │              ├─► Fail ──► Redirect with Errors
    │              │
    │              ├─► Pass
    │                     │
    │                     ▼
    │                  Save/Update
    │                     │
    │                     ▼
    ▼              Render View/JSON
HTTP RESPONSE
```

## Assignment Lifecycle

```
FACULTY CREATES ASSIGNMENT
    │
    ├─► Set Title
    ├─► Set Description
    ├─► Set Points Value
    ├─► Set Due Date/Time
    ├─► Save as Draft OR Publish
    │
    ▼ (if published)
STUDENTS SEE ASSIGNMENT
    │
    ├─► View Details
    ├─► Read Description
    ├─► See Points & Due Date
    │
    ▼
STUDENT SUBMITS WORK
    │
    ├─► Write/Paste Content
    ├─► Click Submit
    │
    ▼ (faculty side)
FACULTY REVIEWS SUBMISSION
    │
    ├─► View Student Work
    ├─► Check Submission Time
    ├─► Write Grade
    ├─► Add Feedback
    │
    ▼
FACULTY SUBMITS GRADE
    │
    ├─► Status: "graded"
    │
    ▼ (student side)
STUDENT SEES GRADE
    │
    ├─► Views Points (e.g., 85/100)
    ├─► Reads Feedback
    ├─► Views in Grades Tab
    │
    └─► Assignment Complete
```

## Tab Navigation in Classroom View

```
┌─────────────────────────────────────────────┐
│        CLASSROOM PAGE (classrooms/show)      │
└─────────────────────────────────────────────┘

┌──────────────────────────────────────────────────────┐
│ [STREAM] [ASSIGNMENTS] [DISCUSSIONS] [GRADES]       │
└──────────────────────────────────────────────────────┘

         │
         ├─► STREAM
         │   ├─► Faculty: Post Announcement Form
         │   ├─► Everyone: See Announcements
         │   └─► Faculty: Delete Own Announcements
         │
         ├─► ASSIGNMENTS
         │   ├─► Faculty: Create Assignment Button
         │   ├─► Everyone: List of Published Assignments
         │   └─► Faculty: Edit/View Submissions Links
         │
         ├─► DISCUSSIONS
         │   ├─► Everyone: Create Discussion Form
         │   ├─► Everyone: List of Discussions
         │   └─► Everyone: Link to View Thread
         │
         └─► GRADES
             ├─► Faculty: Ungraded Submissions Summary
             └─► Student: Their Assignment Grades
```

## File Upload Flow (Future)

```
Student Selects File
    │
    ▼
Validate File Type/Size
    │
    ├─► Invalid ──► Show Error
    │
    ├─► Valid
    │    │
    │    ▼
    │  Store in Storage
    │    │
    │    ▼
    │  Save File Path to Submission
    │    │
    │    ▼
    │  Faculty Downloads for Review
    │    │
    │    ▼
    │  Grade Submission
    │    │
    │    └─► Grade with Feedback

    (Optional: Delete file after grade period)
```

## Classroom Student Enrollment Flow

```
FACULTY CREATES CLASS
    │
    ├─► Generate Unique Code (6 chars)
    ├─► Save in Database
    │
    ▼
FACULTY SHARES CODE
    │
    ├─► Verbally
    ├─► Email
    ├─► Announcements
    │
    ▼
STUDENT JOINS
    │
    ├─► Click "Join Class"
    ├─► Enter Code
    ├─► Submit Form
    │
    ▼
SYSTEM VALIDATES
    │
    ├─► Code Exists? No ──► Error
    │
    ├─► Code Exists? Yes
    │    │
    │    ▼
    │  Student Already Enrolled? Yes ──► Error
    │    │
    │    └─► No
    │         │
    │         ▼
    │    Add to classroom_user Table
    │         │
    │         ▼
    │    Redirect to Classroom View
    │
    ▼
STUDENT CAN NOW
    ├─► View Announcements
    ├─► See Assignments
    ├─► Join Discussions
    └─► Submit Work
```

## Key Controller Actions

```
ClassroomController
├─ index()        → List all user's classrooms
├─ create()       → Show create form (faculty only)
├─ store()        → Save new classroom (faculty only)
├─ show()         → View classroom details
├─ edit()         → Show edit form (faculty only)
├─ update()       → Update classroom (faculty only)
└─ joinClass()    → Add student to classroom

AssignmentController
├─ index()        → List assignments
├─ create()       → Show create form (faculty only)
├─ store()        → Save assignment (faculty only)
├─ show()         → View assignment
├─ edit()         → Show edit form (faculty only)
├─ update()       → Update assignment (faculty only)
└─ submissions()  → View all submissions (faculty only)

SubmissionController
├─ store()        → Create/update submission (student)
├─ show()         → View submission details
└─ grade()        → Grade submission (faculty only)

AnnouncementController
├─ store()        → Create announcement (faculty only)
└─ destroy()      → Delete announcement (faculty only)

DiscussionController
├─ index()        → List discussions
├─ store()        → Create discussion
├─ show()         → View discussion thread
└─ replyStore()   → Add reply
```

## Authorization Check Points

```
Every Route/Method Checks:

1. Is User Logged In?
   ├─ No ──► Redirect to Login
   └─ Yes ──► Continue

2. Does User Have Permission?
   
   For CLASSROOMS:
   ├─ Faculty: Can update own classrooms
   ├─ Faculty: Can view own classrooms
   ├─ Students: Can view enrolled classrooms
   └─ Others: 403 Forbidden

   For ASSIGNMENTS:
   ├─ Faculty: Can create/edit in own classrooms
   ├─ Students: Can view published assignments
   └─ Others: 403 Forbidden

   For GRADING:
   ├─ Faculty: Can grade submissions in own classrooms
   └─ Others: 403 Forbidden
```

This architecture provides:
- **Security**: Authorization at every step
- **Scalability**: Relationships handle many students/classes
- **Flexibility**: Can be extended with more features
- **Clarity**: Clear flow from request to response
