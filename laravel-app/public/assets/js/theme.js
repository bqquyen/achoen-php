(() => {
    let theme = 'light';
    try {
        theme = localStorage.getItem('theme') || 'light';
    } catch {
        // Vẫn dùng giao diện sáng khi trình duyệt chặn localStorage.
    }
    const system = window.matchMedia('(prefers-color-scheme: dark)');
    const apply = () => {
        const dark = theme === 'dark' || (theme === 'system' && system.matches);
        document.documentElement.classList.toggle('dark', dark);
        document.documentElement.style.colorScheme = dark ? 'dark' : 'light';
    };
    apply();
    if (theme === 'system') system.addEventListener('change', apply);
})();
