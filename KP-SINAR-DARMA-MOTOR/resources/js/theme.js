const themeKey = 'sinar-darma-theme';

function applyTheme(theme) {
    const selectedTheme = theme === 'dark' ? 'dark' : 'light';
    const html = document.documentElement;

    html.setAttribute('data-theme', selectedTheme);
    html.style.colorScheme = selectedTheme;
}

function toggleTheme() {
    const currentTheme =
        document.documentElement.getAttribute('data-theme') || 'light';

    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

    try {
        localStorage.setItem(themeKey, newTheme);
    } catch (error) {
        console.error('Gagal menyimpan tema:', error);
    }

    applyTheme(newTheme);
}

// Pastikan tema sesuai dengan penyimpanan browser
(function initializeTheme() {
    let savedTheme = 'light';

    try {
        savedTheme = localStorage.getItem(themeKey) || 'light';
    } catch (error) {
        console.error('Gagal membaca tema:', error);
    }

    applyTheme(savedTheme);
})();

window.applyTheme = applyTheme;
window.toggleTheme = toggleTheme;