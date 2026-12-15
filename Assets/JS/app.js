const sidebarToggle = document.getElementById('sidebar-toggle');
const sidebar = document.getElementById('portal-sidebar');

sidebarToggle?.addEventListener('click', () => {
  sidebar?.classList.toggle('open');
});

document.addEventListener('click', (event) => {
  if (
    window.innerWidth <= 820
    && sidebar?.classList.contains('open')
    && !sidebar.contains(event.target)
    && !sidebarToggle?.contains(event.target)
  ) {
    sidebar.classList.remove('open');
  }
});

const departmentSelect = document.getElementById('department');
const majorSelect = document.getElementById('major');
const subjectSelect = document.getElementById('subject');

function filterOptions(select, attribute, value) {
  if (!select) return;

  Array.from(select.options).forEach((option) => {
    if (!option.value) {
      option.hidden = false;
      return;
    }
    option.hidden = option.dataset[attribute] !== value;
  });
}

departmentSelect?.addEventListener('change', () => {
  majorSelect.value = '';
  subjectSelect.value = '';
  filterOptions(majorSelect, 'department', departmentSelect.value);
  filterOptions(subjectSelect, 'major', '');
});

majorSelect?.addEventListener('change', () => {
  subjectSelect.value = '';
  filterOptions(subjectSelect, 'major', majorSelect.value);
});
