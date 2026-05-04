SMART STUDENT MANAGEMENT SYSTEM - XAMPP SETUP

1. Copy the whole smart_student_system folder into:
   C:\xampp\htdocs\

2. Start XAMPP Control Panel.
   Start Apache and MySQL.

3. Open phpMyAdmin:
   http://localhost/phpmyadmin

4. Import the database:
   - Click Import
   - Choose smart_student_system/database/smart_student_system.sql
   - Click Go

5. Open the system:
   http://localhost/smart_student_system

6. Default login accounts:
   Admin:   admin@gmail.com   password: admin123
   Teacher: teacher@gmail.com password: teacher123
   Student: student@gmail.com password: student123

7. If you rename the folder, open db.php and change:
   define('APP_URL', '/smart_student_system');
   to your new folder name.

Note: Bootstrap, Font Awesome, Chart.js, and SweetAlert use CDN links. Internet is needed for those UI libraries unless you download them locally.
