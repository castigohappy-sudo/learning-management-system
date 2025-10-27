import React from 'react';
import Dashboard from './components/Dashboard';

export default function App() {
  return (
    <div style={{
      padding: '20px',
      fontFamily: 'Segoe UI, Roboto, Arial, sans-serif',
      backgroundColor: '#f4f4f9',
      minHeight: '100vh'
    }}>
      <header style={{
        marginBottom: '20px',
        textAlign: 'center',
        color: '#005f73'
      }}>
        <h1>React Student Dashboard (Mock)</h1>
        <p>Manage and view student records in a modern React interface</p>
      </header>

      <main>
        <Dashboard />
      </main>
    </div>
  );
}

