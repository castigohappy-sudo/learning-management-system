import React, { useEffect, useState } from 'react';

export default function Dashboard() {
  const [students, setStudents] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  // Fetch students from PHP backend
  useEffect(() => {
    fetch('http://localhost/student_management_system_full_ready/student_management_system/php/fatch_student.php')
      .then((res) => {
        if (!res.ok) throw new Error('Failed to fetch students');
        return res.json();
      })
      .then((data) => {
        // If backend returns a single student object, convert to array
        const studentList = Array.isArray(data) ? data : [data];
        setStudents(studentList);
        setLoading(false);
      })
      .catch((err) => {
        setError(err.message);
        setLoading(false);
      });
  }, []);

  const handleDelete = (id) => {
    if (window.confirm('Are you sure you want to delete this student?')) {
      fetch(`http://localhost/student_management_system_full_ready/student_management_system/php/delete_student.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id=${id}`
      })
        .then(() => setStudents(students.filter((s) => s.id !== id)))
        .catch((err) => alert('Delete failed: ' + err));
    }
  };

  const handlePrint = (id) => {
    window.open(
      `http://localhost/student_management_system_full_ready/student_management_system/php/profile_report.php?id=${id}`,
      '_blank'
    );
  };

  if (loading) return <p>Loading students...</p>;
  if (error) return <p style={{ color: 'red' }}>Error: {error}</p>;

  return (
    <div style={{ overflowX: 'auto' }}>
      <table style={{ width: '100%', borderCollapse: 'collapse', background: '#fff', boxShadow: '0 0 10px rgba(0,0,0,0.1)' }}>
        <thead style={{ background: '#005f73', color: '#fff' }}>
          <tr>
            <th style={{ padding: '8px', border: '1px solid #ddd' }}>#</th>
            <th style={{ padding: '8px', border: '1px solid #ddd' }}>Full Name</th>
            <th style={{ padding: '8px', border: '1px solid #ddd' }}>Student ID</th>
            <th style={{ padding: '8px', border: '1px solid #ddd' }}>Email</th>
            <th style={{ padding: '8px', border: '1px solid #ddd' }}>Course</th>
            <th style={{ padding: '8px', border: '1px solid #ddd' }}>Enrollment</th>
            <th style={{ padding: '8px', border: '1px solid #ddd' }}>Actions</th>
          </tr>
        </thead>
        <tbody>
          {students.map((s, index) => (
            <tr key={s.id} style={{ textAlign: 'left' }}>
              <td style={{ padding: '8px', border: '1px solid #ddd' }}>{index + 1}</td>
              <td style={{ padding: '8px', border: '1px solid #ddd' }}>{s.full_name}</td>
              <td style={{ padding: '8px', border: '1px solid #ddd' }}>{s.student_number}</td>
              <td style={{ padding: '8px', border: '1px solid #ddd' }}>{s.email}</td>
              <td style={{ padding: '8px', border: '1px solid #ddd' }}>{s.course}</td>
              <td style={{ padding: '8px', border: '1px solid #ddd' }}>{s.enrollment_date}</td>
              <td style={{ padding: '8px', border: '1px solid #ddd' }}>
                <a
                  href={`http://localhost/student_management_system_full_ready/student_management_system/php/student_profile.php?id=${s.id}`}
                  target="_blank"
                  rel="noopener noreferrer"
                  style={{ marginRight: 8 }}
                >
                  View
                </a>
                <a
                  href={`http://localhost/student_management_system_full_ready/student_management_system/php/update_student.php?id=${s.id}`}
                  target="_blank"
                  rel="noopener noreferrer"
                  style={{ marginRight: 8 }}
                >
                  Update
                </a>
                <button onClick={() => handleDelete(s.id)} style={{ marginRight: 8, cursor: 'pointer' }}>Delete</button>
                <button onClick={() => handlePrint(s.id)} style={{ cursor: 'pointer' }}>Print</button>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}
