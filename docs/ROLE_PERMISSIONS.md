# Role Permissions

This document describes the permissions for each account role in the Online Examination System.

## Role Summary

| Role | Purpose | Access |
|---|---|---|
| Admin | Manage the academic system and users | Full administrative access |
| Teacher | Create and manage examinations | Teacher portal and assigned examination data |
| Student | Join subjects and take examinations | Student portal and own records |

The default role for a new account is `Student`. Public registration allows only `Teacher` and `Student`. The `Admin` role must be assigned directly in Supabase.

## Admin

### Allowed

- View the administration dashboard and system totals.
- Create, view, and delete departments.
- Create, view, and delete majors.
- Create, view, and delete subjects.
- Generate subject access codes automatically or enter a custom code.
- View registered teachers and their profile details.
- View registered students and their profile details.
- View legacy course records and add legacy courses.
- Sign out of the application.

### Restricted

- Cannot register as an Admin through the public registration page.
- Cannot create examinations.
- Cannot submit examinations or view student answers as a student.
- Cannot edit a user’s password or role from the current interface.

### Routes

- `/Admin/page/dashboard.php`
- `/Admin/page/departments.php`
- `/Admin/page/majors.php`
- `/Admin/page/subjects.php`
- `/Admin/page/teacher.php`
- `/Admin/page/students.php`
- `/Admin/page/course.php`
- `/Admin/page/deleted_course.php`

## Teacher

### Allowed

- View the teacher dashboard and examination statistics.
- View subjects, departments, majors, and access codes.
- Create examinations for a department, major, and subject.
- Set an examination title, description, date, shift, and duration.
- Add true/false, multiple-choice, and short-answer questions.
- Set question scores and correct answers.
- View and delete questions belonging to their examinations.
- Change an examination status between `Draft`, `Published`, and `Closed`.
- Delete their own examinations.
- View students enrolled in subjects.
- View submitted attempts and scores for their examinations.
- Sign out of the application.

### Restricted

- Cannot access Admin management pages.
- Cannot manage departments, majors, or subjects.
- Cannot edit or delete another teacher’s examinations.
- Cannot view or modify another teacher’s questions.
- Cannot submit an examination as a student.
- Cannot change a student’s account or enrollment directly.

### Routes

- `/teacher/page/t_homepage.php`
- `/teacher/page/subjects.php`
- `/teacher/page/exam.php`
- `/teacher/page/questions.php`
- `/teacher/page/manageExamer.php`
- `/teacher/page/results.php`

## Student

### Allowed

- View the student dashboard.
- Register a student account through the public registration page.
- Join a subject using a valid access code.
- View joined subjects and their details.
- View published examinations for joined subjects.
- Start or continue an examination attempt.
- Answer true/false, multiple-choice, and short-answer questions.
- Submit an examination once.
- View submitted scores and attempt status.
- Sign out of the application.

### Restricted

- Cannot access Admin or Teacher pages.
- Cannot join a subject with an invalid access code.
- Cannot view unpublished or closed examinations.
- Cannot modify examination questions or answers after submission.
- Cannot view another student’s attempts or results.
- Cannot create examinations or manage subjects.
- Cannot change their role through the application.

### Routes

- `/student/page/s_homepage.php`
- `/student/page/subjects.php`
- `/student/page/exams.php`
- `/student/page/take_exam.php`
- `/student/page/results.php`

## Authentication and Authorization

The application stores the role in `tbl_register.role`. Authentication reads the role from the database and stores it in the PHP session. Protected pages call `require_role(...)` before displaying data or processing actions.

Valid database roles are:

- `Admin`
- `Teacher`
- `Student`

The database rejects any other role value.

## Database Role Default

The database default is `Student`:

```sql
ALTER TABLE tbl_register
ALTER COLUMN role SET DEFAULT 'Student';
```

Because of this default:

- A public registration without an explicit role becomes a Student.
- A Teacher account must explicitly use `role = 'Teacher'`.
- An Admin account must explicitly use `role = 'Admin'`.

Example:

```sql
INSERT INTO tbl_register (name, email, pwd, role)
VALUES ('Example Teacher', 'teacher@example.com', 'PASSWORD_HASH', 'Teacher');
```

## Security Notes

- Do not expose the database password or password hashes in source code.
- Use a strong, uniquely generated password for each Admin account.
- Keep role checks on every protected page and mutation.
- Use HTTPS in production.
- Add CSRF protection before allowing real student data in production.
- Enable RLS only when using Supabase browser/API clients; the PHP application currently uses direct PostgreSQL access.
