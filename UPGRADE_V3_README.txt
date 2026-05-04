SMART STUDENT MANAGEMENT SYSTEM - ACTIVITY SUBMISSION UPGRADE
File Upload + Teacher Checking System

NEW FEATURES:
1. Students can upload real activity files.
   Allowed files: PDF, DOC, DOCX, JPG, PNG, ZIP.
   Maximum size: 10MB.

2. Students can add a comment/message during submission.

3. Automatic submission status:
   - Not Submitted
   - Submitted
   - Late
   - Checked

4. Late submission detector:
   If the student submits after the deadline, the system marks it as Late.

5. Teacher can view/download submitted files.

6. Teacher can give score, max score, and feedback.

7. Student can view score and feedback from the Activities page.

8. Admin can monitor all submissions.

9. Teacher and Admin have a new Submissions sidebar menu.

HOW TO INSTALL ON EXISTING SYSTEM:
1. Copy and replace the upgraded project folder in:
   C:\xampp\htdocs\smart_student_system

2. Open phpMyAdmin:
   http://localhost/phpmyadmin

3. Select the database:
   smart_student_system

4. Option A: Go to Import and import this file:
   database/upgrade_v3_submissions.sql

   Option B: Login as admin, then open:
   http://localhost/smart_student_system/admin/database_update.php

5. Open your system:
   http://localhost/smart_student_system

6. Press Ctrl + F5 to refresh.

FOR FRESH INSTALL:
Import database/smart_student_system.sql only.
No need to import upgrade_v3_submissions.sql if you used the fresh full SQL.

DEFAULT ACCOUNTS:
Admin: admin@gmail.com / admin123
Teacher: teacher@gmail.com / teacher123
Student: student@gmail.com / student123
