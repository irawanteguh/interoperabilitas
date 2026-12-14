(() => {
    const form = document.getElementById('example-filter-form');
    if (!form) return;
    const serviceSelect = $(form.querySelector('select'));
    serviceSelect.select2({ width: '100%', minimumResultsForSearch: Infinity, dropdownCssClass: 'app-filter-select-dropdown', selectionCssClass: 'app-filter-select-selection' });
    const start = form.querySelector('#example-filter-start');
    const end = form.querySelector('#example-filter-end');
    const status = document.getElementById('example-filter-status');
    const calendars = [start, end].map(input => flatpickr(input, {
        dateFormat: 'Y-m-d',
        disableMobile: true,
        onReady: (dates, value, instance) => instance.calendarContainer.classList.add('app-filter-calendar'),
    }));
    form.addEventListener('submit', event => {
        event.preventDefault();
        if (start.value && end.value && end.value < start.value) {
            status.textContent = 'Tanggal akhir harus sama atau setelah tanggal awal.';
            return;
        }
        const service = form.querySelector('select');
        const selectedStatus = form.querySelector('[data-status-filter] button[aria-pressed="true"]').textContent;
        status.textContent = service.selectedOptions[0].textContent + ' · Status: ' + selectedStatus + ' · ' + (start.value || 'Awal periode') + ' sampai ' + (end.value || 'Akhir periode') + '. Filter contoh diterapkan.';
    });
    form.addEventListener('reset', () => {
        form.querySelectorAll('[data-status-filter] button').forEach((button, index) => button.setAttribute('aria-pressed', String(index === 0)));
        calendars.forEach(calendar => calendar.clear());
        setTimeout(() => serviceSelect.trigger('change'), 0);
        status.textContent = 'Rentang tanggal mencakup seluruh bulan yang bersinggungan.';
    });
})();
