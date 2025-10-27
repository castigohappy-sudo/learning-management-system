// Student Management System - Node.js Mock API
// ----------------------------------------------------
// This simulates PHP endpoints like register.php, student_list.php, etc.
// To run:  node server.js
// Dependencies:  npm install express cors

const express = require('express');
const cors = require('cors');
const app = express();
app.use(cors());
app.use(express.json());

// Use port 4000 (you can change if needed)
const PORT = process.env.PORT || 4000;

// Mock database (replace with MySQL in production)
let students = [
  {
    id: 1,
    full_name: "Alice Johnson",
    student_id: "S1001",
    email: "alice@example.com",
    dob: "2001-03-15",
    course: "Computer Science",
    courseinfor: "AI and Data Analytics",
    enrollment_date: "2024-02-01",
    status: "Active"
  },
  {
    id: 2,
    full_name: "Benjamin Khoza",
    student_id: "S1002",
    email: "benjamin@example.com",
    dob: "2000-06-25",
    course: "Information Systems",
    courseinfor: "Cybersecurity",
    enrollment_date: "2023-08-15",
    status: "Pending"
  }
];

// ----------------------------------------------------
// Root route
app.get('/', (req, res) => {
  res.json({
    message: "✅ Student Management System Mock API is running",
    endpoints: {
      list: "GET /api/students",
      single: "GET /api/students/:id",
      register: "POST /api/students",
      update: "PUT /api/students/:id",
      delete: "DELETE /api/students/:id"
    }
  });
});

// ----------------------------------------------------
// Get all students (like student_list.php)
app.get('/api/students', (req, res) => {
  res.status(200).json(students);
});

// ----------------------------------------------------
// Get a specific student (like student_profile.php?id=)
app.get('/api/students/:id', (req, res) => {
  const id = parseInt(req.params.id);
  const student = students.find(s => s.id === id);
  if (!student) return res.status(404).json({ error: "Student not found" });
  res.json(student);
});

// ----------------------------------------------------
// Register new student (like register.php)
app.post('/api/students', (req, res) => {
  const { full_name, student_id, email, dob, course, courseinfor, enrollment_date, status } = req.body;

  if (!full_name || !student_id || !email || !dob || !course) {
    return res.status(400).json({ error: "Missing required fields" });
  }

  const newStudent = {
    id: students.length ? Math.max(...students.map(s => s.id)) + 1 : 1,
    full_name,
    student_id,
    email,
    dob,
    course,
    courseinfor: courseinfor || "N/A",
    enrollment_date: enrollment_date || new Date().toISOString().split('T')[0],
    status: status || "Pending"
  };

  students.push(newStudent);
  res.status(201).json({ success: true, message: "Student registered successfully", student: newStudent });
});

// ----------------------------------------------------
// Update student (like update_student.php)
app.put('/api/students/:id', (req, res) => {
  const id = parseInt(req.params.id);
  const index = students.findIndex(s => s.id === id);
  if (index === -1) return res.status(404).json({ error: "Student not found" });

  students[index] = { ...students[index], ...req.body };
  res.json({ success: true, message: "Student updated successfully", student: students[index] });
});

// ----------------------------------------------------
// Delete student (like delete_student.php)
app.delete('/api/students/:id', (req, res) => {
  const id = parseInt(req.params.id);
  const before = students.length;
  students = students.filter(s => s.id !== id);
  if (students.length === before) return res.status(404).json({ error: "Student not found" });

  res.json({ success: true, message: `Student ID ${id} deleted` });
});

// ----------------------------------------------------
// Start server
app.listen(PORT, () => {
  console.log(`🚀 Student Management Mock API running at http://localhost:${PORT}`);
});
