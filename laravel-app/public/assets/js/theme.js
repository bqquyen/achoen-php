(() => {
    const preferences = ['light', 'dark', 'system'];
    const system = window.matchMedia('(prefers-color-scheme: dark)');
    let theme = 'light';
    try {
        const saved = localStorage.getItem('theme');
        if (preferences.includes(saved)) theme = saved;
    } catch {}

    function render() {
        const dark = theme === 'dark' || (theme === 'system' && system.matches);
        document.documentElement.classList.toggle('dark', dark);
        document.documentElement.style.colorScheme = dark ? 'dark' : 'light';
        for (const button of document.querySelectorAll('[data-theme-choice]')) {
            button.setAttribute('aria-pressed', String(button.dataset.themeChoice === theme));
        }
    }
    window.setHrmTheme = (choice) => {
        if (!preferences.includes(choice)) return;
        theme = choice;
        try { localStorage.setItem('theme', theme); } catch {}
        render();
    };
    document.addEventListener('DOMContentLoaded', render);
    system.addEventListener('change', render);
    render();
})();
