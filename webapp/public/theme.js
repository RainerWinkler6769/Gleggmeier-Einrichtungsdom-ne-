const themeToggleBtn = document.getElementById('themeToggleBtn');
const savedTheme = localStorage.getItem('theme');

function updateThemeButton() {
  if (!themeToggleBtn) return;
  const isDark = document.documentElement.classList.contains('theme-dark');
  themeToggleBtn.textContent = isDark ? 'Light Mode' : 'Dark Mode';
}

function applyTheme(theme) {
  if (theme === 'dark') {
    document.documentElement.classList.add('theme-dark');
  } else {
    document.documentElement.classList.remove('theme-dark');
  }
  localStorage.setItem('theme', theme);
  updateThemeButton();
}

if (savedTheme === 'dark') {
  applyTheme('dark');
} else {
  applyTheme('light');
}

if (themeToggleBtn) {
  themeToggleBtn.addEventListener('click', () => {
    const isDark = document.documentElement.classList.toggle('theme-dark');
    applyTheme(isDark ? 'dark' : 'light');
  });
}
