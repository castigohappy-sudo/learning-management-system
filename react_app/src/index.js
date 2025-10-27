import React from 'react';
import { createRoot } from 'react-dom/client';
import App from './App';
import './index.css'; // Optional: global CSS

// Create root using React 18 createRoot API
const container = document.getElementById('root');
const root = createRoot(container);

// Render the App component inside React.StrictMode for development
root.render(
  <React.StrictMode>
    <App />
  </React.StrictMode>
);
