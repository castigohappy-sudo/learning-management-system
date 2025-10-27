import React, { useEffect, useState } from 'react';

export default function Dashboard() {
  const [students, setStudents] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetch('http://localhost:4000/api/students')
      .then(res => res.json())
      .then(data => {
        setStudents(data);
        setLoading(false);
      })
      .catch(err => {
        console.error(err);
        setLoading(false);
      });
  }, []);

  if (loading) return <p>Loading...</p>;

  return (
    <div style={{ marginTop: 12 }}>
      <table style={{ width: '100%', borderCollapse: 'collapse' }}>
        <thead>
          <tr style={{ textAlign: 'left' }}>
            <th>#</th><th>Name</th><th>Student ID</th><th>Email</th><th>Course</th><th>Status</th>
          </tr>
        </thead>
        <tbody>
          {students.map((s, i) => (
            <tr key={s.id} style={{ borderBottom: '1px solid #eee' }}>
              <td>{i+1}</td>
              <td>{s.full_name}</td>
              <td>{s.student_number}</td>
              <td>{s.email}</td>
              <td>{s.course}</td>
              <td>{s.status}</td>
            </tr>
          ))}
        </tbody>
      </table>
      <p style={{ marginTop: 12 }}>This is a mock dashboard demonstrating React fetching from a Node.js mock API. Use the PHP app for the real DB-backed interface.</p>
    </div>
  )
}
