// Ambil tema dari localStorage
const savedTheme = localStorage.getItem('theme') || 'light';

// Terapkan tema ke seluruh halaman
document.documentElement.setAttribute('data-theme', savedTheme);

// Fungsi mengganti tema
function toggleTheme() {
    const currentTheme = document.documentElement.getAttribute('data-theme');

    const newTheme = currentTheme === 'light' ? 'dark' : 'light';

    document.documentElement.setAttribute('data-theme', newTheme);

    localStorage.setItem('theme', newTheme);
}

// Jalankan event setelah DOM siap
document.addEventListener('DOMContentLoaded', () => {
    const themeToggle = document.querySelectorAll('.theme-toggle');

    themeToggle.forEach(toggle => {
        toggle.checked = savedTheme === 'dark';

        toggle.addEventListener('change', toggleTheme);
    });
});