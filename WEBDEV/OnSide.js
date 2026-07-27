
  const toggle = document.getElementById('darkModeToggle');

  // Load previously saved preference
  const isDark = localStorage.getItem('darkMode') === 'true';
  if (isDark) document.body.classList.add('dark-mode');

  // If the toggle exists (only on profile/settings page), sync it
  if (toggle) {
    toggle.checked = isDark;
    toggle.addEventListener('change', () => {
      const enabled = toggle.checked;
      document.body.classList.toggle('dark-mode', enabled);
      localStorage.setItem('darkMode', enabled);
    });
  }

