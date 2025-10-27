CREATE DATABASE IF NOT EXISTS student_management;
USE student_management;

CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  student_number VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(150) NOT NULL,
  dob DATE NOT NULL,
  course VARCHAR(150) NOT NULL,
  enrollment_date DATE NOT NULL,
  status VARCHAR(50) DEFAULT 'Active',
  registration_timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
💡 Explanation
Column	Type	Purpose
id	INT (AUTO_INCREMENT, PRIMARY KEY)	Unique ID for each student
full_name	VARCHAR(150)	Student’s full name
student_number	VARCHAR(50), UNIQUE	Student’s unique number or ID
email	VARCHAR(150)	Student email address
dob	DATE	Date of birth
course	VARCHAR(150)	Course of study
enrollment_date	DATE	When student enrolled
status	VARCHAR(50)	“Active”, “Pending”, etc.
registration_timestamp	TIMESTAMP	Auto-fills on registration

✅ After creating the table:
Open phpMyAdmin

Click on Structure under students

Verify you see:

id column with a key icon

“A_I” (Auto Increment) next to it

Go back to your form page

arduino
Copy code
http://localhost/student_management_system/php/register.php
Try adding a student again.
You should now get:

✅ Student registered successfully!
and a new row should appear in the database.

Would you like me to now generate your student_list.php file that fetches, displays, and allows delete/update for all students — perfectly matching this database?








