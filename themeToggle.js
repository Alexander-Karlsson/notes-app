const toggle = document.getElementById('themeToggle');

toggle.addEventListener('click', () => {
    const next = document.documentElement.getAttribute('data-theme') == 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    localStorage.setItem('theme', next)
    console.log('saved:', localStorage.getItem('theme'));
});

window.addEventListener('pageshow', () => {
    const theme = localStorage.getItem('theme') ?? 'light';
    document.documentElement.setAttribute('data-theme', theme);
});