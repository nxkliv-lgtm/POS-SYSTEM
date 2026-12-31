const themeToggle = document.getElementById('themeToggle');

if (themeToggle) {
    const updateLabel = () => {
        const isDarkMode = document.documentElement.classList.contains('dark');

        themeToggle.textContent = isDarkMode ? 'Light Mode' : 'Dark Mode';
        themeToggle.setAttribute('aria-pressed', String(isDarkMode));
    };

    updateLabel();

    themeToggle.addEventListener('click', () => {
        const isDarkMode = document.documentElement.classList.toggle('dark');

        localStorage.setItem('theme', isDarkMode ? 'dark' : 'light');
        updateLabel();
    });
}
