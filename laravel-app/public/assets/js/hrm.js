(() => {
    const recordDialog = document.getElementById('record-dialog');
    const inlineEditor = document.querySelector('#position-editor, [data-workforce-editor]');
    let recordTrigger;
    let listUrl;

    function closeEditor() {
        if (listUrl) history.replaceState(null, '', listUrl);
        listUrl = null;
        if (inlineEditor) {
            inlineEditor.hidden = true;
            inlineEditor.replaceChildren();
        }
        recordDialog.replaceChildren();
        recordTrigger?.focus();
    }

    for (const link of document.querySelectorAll('[data-record-dialog], [data-record-inline]')) {
        link.addEventListener('click', async (event) => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            try {
                const response = await fetch(link.href);
                if (!response.ok || response.redirected) throw new Error();
                const page = new DOMParser().parseFromString(await response.text(), 'text/html');
                const form = page.querySelector('[data-record-content]');
                if (!form) throw new Error();

                recordTrigger = link;
                listUrl ||= location.href;
                // Khi POST lỗi, Laravel trả người dùng về URL của biểu mẫu đang mở.
                history.replaceState(null, '', link.href);
                if (link.hasAttribute('data-record-inline') && inlineEditor) {
                    inlineEditor.replaceChildren(form);
                    inlineEditor.hidden = false;
                    form.querySelector('input:not([type="hidden"])')?.focus();
                } else {
                    recordDialog.replaceChildren(form);
                    recordDialog.showModal();
                }
                document.dispatchEvent(new CustomEvent('record:opened', {detail: form}));
            } catch {
                location.assign(link.href);
            }
        });
    }

    document.addEventListener('click', (event) => {
        const close = event.target.closest('[data-record-close]');
        if (!close || !listUrl) return;
        event.preventDefault();
        if (recordDialog.open) recordDialog.close();
        else closeEditor();
    });
    recordDialog.addEventListener('close', closeEditor);

    const confirmDialog = document.getElementById('delete-dialog');
    let confirmForm;
    let confirmed = false;
    for (const form of document.querySelectorAll('[data-confirm-delete]')) {
        form.addEventListener('submit', (event) => {
            if (confirmed) return;
            event.preventDefault();
            confirmForm = form;
            confirmDialog.querySelector('h2').textContent = 'Xác nhận xóa '+form.dataset.confirmDelete;
            confirmDialog.showModal();
        });
    }
    confirmDialog.querySelector('[data-dialog-close]').addEventListener('click', () => confirmDialog.close());
    document.getElementById('confirm-delete').addEventListener('click', () => {
        confirmed = true;
        confirmForm.requestSubmit();
        confirmed = false;
    });

    for (const form of document.querySelectorAll('[data-hrm-filters]')) {
        const search = form.querySelector('input[type="search"]');
        let timer;
        search.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => form.requestSubmit(), 550);
        });
        form.addEventListener('change', (event) => {
            if (event.target.matches('select')) form.requestSubmit();
        });
        form.addEventListener('submit', () => clearTimeout(timer));
    }

    document.querySelector('[data-dismiss]')?.addEventListener('click', (event) => event.currentTarget.parentElement.remove());
})();
