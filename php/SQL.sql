CREATE TABLE students (
  ID INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  student_number VARCHAR(20) NOT NULL,
  email VARCHAR(100) NOT NULL,
  dob DATE NOT NULL,
  course VARCHAR(50) NOT NULL,
  enrollment_date DATE NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'Active'
);


