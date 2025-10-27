// main.js - client-side search / sort and delete confirm
function filterTable() {
  const input = document.getElementById('searchInput').value.toLowerCase();
  const table = document.getElementById('studentsTable');
  const trs = table.querySelectorAll('tbody tr');
  trs.forEach(tr => {
    const text = tr.textContent.toLowerCase();
    tr.style.display = text.indexOf(input) > -1 ? '' : 'none';
  });
}

function sortTable() {
  const select = document.getElementById('sortSelect');
  const key = select.value;
  const table = document.getElementById('studentsTable');
  const tbody = table.querySelector('tbody');
  const rows = Array.from(tbody.querySelectorAll('tr'));

  rows.sort((a, b) => {
    const aText = a.querySelectorAll('td')[ getIndexForKey(key) ].textContent.trim().toLowerCase();
    const bText = b.querySelectorAll('td')[ getIndexForKey(key) ].textContent.trim().toLowerCase();
    return aText.localeCompare(bText);
  });

  rows.forEach(r => tbody.appendChild(r));
}

function getIndexForKey(key) {
  // mapping of table columns: 0=#, 1=full_name, 2=student_number, 3=email, 4=course, 5=enrollment_date
  if (key === 'full_name') return 1;
  if (key === 'student_number') return 2;
  return 5; // created_at not in table; fallback to enrollment date
}

function confirmDelete(id, name) {
  if (confirm('Delete "' + name + '"? This action cannot be undone.')) {
    const form = document.getElementById('deleteForm');
    document.getElementById('deleteId').value = id;
    form.submit();
  }
}
