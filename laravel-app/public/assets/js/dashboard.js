(() => {
    for (const button of document.querySelectorAll('[data-dialog]')) {
        const dialog = document.getElementById(button.dataset.dialog);
        button.addEventListener('click', () => dialog.showModal());
        dialog.querySelector('[data-close]').addEventListener('click', () => dialog.close());
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) dialog.close();
        });
    }
    window.matchMedia('(min-width: 64rem)').addEventListener('change', (event) => {
        if (event.matches) document.getElementById('mobile-sidebar').close();
    });

    const desktopToggle = document.querySelector('.desktop-toggle');
    desktopToggle.addEventListener('click', () => {
        const compact = document.getElementById('desktop-sidebar').classList.toggle('compact');
        desktopToggle.setAttribute('aria-expanded', String(!compact));
        desktopToggle.setAttribute('aria-label', compact ? 'Mở rộng thanh bên' : 'Thu gọn thanh bên');
    });

    document.getElementById('theme-toggle').addEventListener('click', () => {
        window.setHrmTheme(document.documentElement.classList.contains('dark') ? 'light' : 'dark');
    });

    for (const button of document.querySelectorAll('[data-theme-choice]')) {
        button.addEventListener('click', () => window.setHrmTheme(button.dataset.themeChoice));
    }

    const search = document.getElementById('search-input');
    const searchItems = document.querySelectorAll('[data-search-item]');
    const empty = document.querySelector('[data-search-empty]');
    const normalize = (value) => value.toLocaleLowerCase('vi').normalize('NFD').replace(/\p{M}/gu, '').replaceAll('đ', 'd');
    search.addEventListener('input', () => {
        const term = normalize(search.value.trim());
        for (const item of searchItems) {
            item.hidden = !normalize(item.textContent).includes(term);
        }
        empty.hidden = Array.from(searchItems).some((item) => !item.hidden);
    });
    search.closest('dialog').addEventListener('close', () => {
        search.value = '';
        search.dispatchEvent(new Event('input'));
    });
})();
