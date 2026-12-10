(() => {
    function init(container) {
        const form = container.querySelector('[data-payroll-draft]');
        if (!form) return;
        const basis = form.elements.pay_basis;
        const fixed = form.querySelector('[data-fixed-amount]');
        function showFixed() {
            fixed.hidden = basis.value !== 'fixed';
            fixed.querySelector('input').disabled = fixed.hidden;
        }
        basis.addEventListener('change', showFixed);
        showFixed();
        const normalize = (value) => value.toLocaleLowerCase('vi').normalize('NFD')
            .replace(/\p{M}/gu, '').replaceAll('đ', 'd');
        for (const search of form.querySelectorAll('[data-filter-options]')) {
            const select = form.elements[search.dataset.filterOptions];
            search.addEventListener('input', () => {
                for (const option of select.options) {
                    if (option.value) option.hidden = !option.selected && !normalize(option.textContent).includes(normalize(search.value.trim()));
                }
            });
        }
    }
    init(document);
    document.addEventListener('record:opened', (event) => init(event.detail));
    document.addEventListener('change', (event) => {
        const form = event.target.form;
        if (form?.matches('[data-auto-submit]')) form.requestSubmit();
        if (form?.matches('[data-source-picker]') && event.target.value) form.requestSubmit();
        if (form?.matches('[data-decision]') && event.target.name === 'action') {
            form.elements.reason.required = ['approve', 'reject', 'decline'].includes(event.target.value);
        }
    });

    const dialog = document.getElementById('yeu-cau-luong-confirm');
    let pending;
    let confirmed = false;
    document.addEventListener('submit', async (event) => {
        const form = event.target;
        const record = form.closest('#record-dialog');
        if (!record?.open || !form.matches('[data-source-picker]')) return;
        event.preventDefault();
        const destination = new URL(form.action);
        destination.search = new URLSearchParams(new FormData(form));
        try {
            const response = await fetch(destination);
            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            const content = page.querySelector('[data-record-content]');
            if (!response.ok || response.redirected || !content) throw new Error();
            history.replaceState(null, '', destination);
            record.replaceChildren(content);
            content.querySelector('select[name=target_schedule_id]')?.focus();
        } catch {
            location.assign(destination);
        }
    });
    document.addEventListener('submit', (event) => {
        if (confirmed || !event.target.matches('[data-yeu-cau-luong-confirm]')) return;
        event.preventDefault();
        pending = event.target;
        dialog.querySelector('h2').textContent = pending.dataset.yeuCauLuongConfirm;
        dialog.showModal();
    });
    dialog.querySelector('[data-confirm-close]').addEventListener('click', () => dialog.close());
    dialog.querySelector('[data-confirm-submit]').addEventListener('click', () => {
        confirmed = true;
        pending.requestSubmit();
        confirmed = false;
    });
    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-print-payslip]')) window.print();
    });
})();
