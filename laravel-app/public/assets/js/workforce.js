(() => {
    const normalize = (value) => value.toLocaleLowerCase('vi').normalize('NFD')
        .replace(/\p{M}/gu, '').replaceAll('đ', 'd');

    function initAssignment(container) {
        const form = container.querySelector('[data-assignment]');
        if (!form) return;
        const employees = form.elements.employee_id;
        const shifts = form.elements.shift_id;
        const search = form.querySelector('[data-employee-search]');
        function filterShifts() {
            const store = employees.selectedOptions[0]?.dataset.store;
            for (const option of shifts.options) {
                if (option.value) option.hidden = option.disabled = option.dataset.store !== store;
            }
            if (shifts.selectedOptions[0]?.disabled) shifts.value = '';
            shifts.disabled = !store;
            form.querySelector('button:not([form])').disabled = !store;
        }
        employees.addEventListener('change', filterShifts);
        search.addEventListener('input', () => {
            const keyword = normalize(search.value.trim());
            for (const option of employees.options) {
                if (option.value && !option.selected) option.hidden = !normalize(option.textContent).includes(keyword);
            }
        });
        filterShifts();
    }

    initAssignment(document);
    document.addEventListener('record:opened', (event) => initAssignment(event.detail));
    document.querySelector('[data-schedule-filters] select[name=store_id]')?.addEventListener('change', (event) => {
        event.currentTarget.form.elements.employee_id.value = '';
        event.currentTarget.form.requestSubmit();
    });
    document.querySelector('[data-schedule-filters] select[name=employee_id]')?.addEventListener('change', (event) => {
        event.currentTarget.form.requestSubmit();
    });

    // Đặt các ca cùng giờ cạnh nhau trong lịch tuần/ngày.
    for (const column of document.querySelectorAll('[data-time-column]')) {
        const events = Array.from(column.children).sort((left, right) => Number(left.dataset.from) - Number(right.dataset.from));
        let lanes = [];
        let group = [];
        function sizeGroup() {
            for (const event of group) event.style.setProperty('--lane-count', lanes.length);
        }
        for (const event of events) {
            const start = Number(event.dataset.from);
            if (lanes.every((end) => end <= start)) {
                sizeGroup();
                lanes = [];
                group = [];
            }
            let lane = lanes.findIndex((end) => end <= start);
            if (lane < 0) lane = lanes.length;
            lanes[lane] = Number(event.dataset.to);
            event.style.setProperty('--lane', lane);
            group.push(event);
        }
        sizeGroup();
    }
    const timeGrid = document.querySelector('.wf-time-scroll');
    if (timeGrid) timeGrid.scrollTop = Math.max(0, (timeGrid.querySelector('.wf-event')?.offsetTop ?? 320) - 80);

    const confirmation = document.getElementById('workforce-confirm');
    let pending;
    let accepted = false;
    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (accepted || !form.matches('[data-workforce-confirm]')) return;
        event.preventDefault();
        pending = form;
        confirmation.querySelector('h2').textContent = form.dataset.workforceConfirm;
        confirmation.querySelector('p').textContent = form.dataset.confirmDescription || 'Lịch làm việc được giữ lại với trạng thái đã hủy.';
        confirmation.querySelector('[data-confirm]').textContent = form.dataset.confirmLabel;
        confirmation.showModal();
    });
    confirmation.querySelector('[data-dismiss-confirm]').addEventListener('click', () => confirmation.close());
    confirmation.querySelector('[data-confirm]').addEventListener('click', () => {
        accepted = true;
        pending.requestSubmit();
        accepted = false;
    });
})();
