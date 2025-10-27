<!DOCTYPE html>
<html>
<head>
  <title>Student Profile Summary</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <style>
    body { font-family: Arial; margin: 40px; }
    input, button { padding: 8px; margin: 10px 0; }
    .report { margin-top: 20px; border: 1px solid #ccc; padding: 20px; width: 400px; }
  </style>
</head>
<body>

<h2>Student Profile Summary</h2>
<form onsubmit="fetchProfile(event)">
  <label for="studentId">Enter Student ID:</label><br>
  <input type="number" id="studentId" required>
  <button type="submit">View Summary</button>
</form>

<div id="report" class="report" style="display:none;"></div>
<button id="downloadBtn" onclick="downloadPDF()" style="display:none;">Download PDF</button>

<script>
  async function fetchProfile(event) {
    event.preventDefault();
    const id = document.getElementById('studentId').value;
    const response = await fetch(fetch_student.php?id=${id});
    const data = await response.json();

    const reportDiv = document.getElementById('report');
    const downloadBtn = document.getElementById('downloadBtn');

    if (data.error) {
      reportDiv.innerHTML = <p style="color:red;">${data.error}</p>;
      reportDiv.style.display = 'block';
      downloadBtn.style.display = 'none';
      return;
    }

    reportDiv.innerHTML = `
      <h3>Profile Summary</h3>
      <p><strong>Full Name:</strong> ${data.full_name}</p>
      <p><strong>Email:</strong> ${data.email}</p>
      <p><strong>Date of Birth:</strong> ${data.dob}</p>
      <p><strong>Course:</strong> ${data.course}</p>
      <p><strong>Enrollment Date:</strong> ${data.enrollment_date}</p>
    `;
    reportDiv.style.display = 'block';
    downloadBtn.style.display = 'inline-block';
  }

  function downloadPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    const content = document.getElementById("report").innerText;
    doc.text(content, 20, 20);
    doc.save("profile_summary.pdf");
  }
</script>

</body>
</html>