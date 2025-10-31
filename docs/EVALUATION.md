# Evaluation Criteria

This file maps the assignment evaluation criteria to the implemented project features.

- Code quality and MVC structure
  - Controllers: CourseController, StudentController, AdminController follow controller responsibilities.
  - Models: Course, Student, StudentAddress with relations and accessors (villages_list, addresses_list).

- Database design (normalized and relational)
  - Tables: courses, students, student_addresses.
  - students.course_id is a foreign key to courses.
  - student_addresses.student_id is a foreign key to students.

- AJAX and front-end logic
  - AJAX endpoints:
    - GET /courses/{course}/details -> returns course duration & fees.
    - GET /students/filter -> returns filtered student JSON.
    - POST /admin/students/{student}/approve and /reject -> status updates via AJAX.
  - Views include jQuery logic for dynamic addresses and filters.

- Validation and usability
  - Server-side validation in controllers for required fields and arrays (village[], address[]).
  - Basic front-end HTML validation and UX helpers (add/remove address rows, confirmation dialogs).

- Clean UI/UX
  - Bootstrap-based layout for quick readable UI and responsive forms/tables.

- Proper handling of multiple address/village entries
  - Addresses are stored as multiple rows in student_addresses; registration form uses name="village[]" and name="address[]".

- Bonus: Approval/Reject logic with remarks and timestamps
  - AdminController handles approve & reject; rejects store remark and remark_at timestamp and the list view shows remark + timestamp.

Notes:
- To populate the DB for testing:
  - In local environment either run: php artisan db:seed
  - Or visit /run-seeders (available only when APP_ENV=local or APP_DEBUG=true)
- The seeders create sample courses and ~50 students with 1-3 addresses each.
