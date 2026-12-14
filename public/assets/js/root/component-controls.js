(() => {
    const page = document.querySelector('.app-component-demo');
    if (!page) return;
    const select = page.querySelector('[data-component-select]');
    $(select).select2({ width: '100%', placeholder: 'Pilih layanan', allowClear: true });
    $(select).on('change', () => {
        page.querySelector('#component-select-status').textContent = select.value
            ? 'Layanan dipilih: ' + select.selectedOptions[0].textContent + '.'
            : 'Belum ada layanan dipilih.';
    });
    flatpickr(page.querySelector('[data-component-datetime]'), {
        enableTime: true,
        time_24hr: true,
        dateFormat: 'd-m-Y H:i',
        disableMobile: true,
        locale: {
            firstDayOfWeek: 1,
            weekdays: { shorthand: ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'], longhand: ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] },
            months: { shorthand: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'], longhand: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] },
        },
        onChange: (dates, value) => {
            page.querySelector('#component-datetime-status').textContent = value
                ? 'Tanggal dan waktu dipilih: ' + value + '.'
                : 'Belum ada tanggal dan waktu dipilih.';
        },
    });
})();

(() => {
    const search = document.getElementById('component-card-search');
    if (!search) return;
    const items = [...document.querySelectorAll('#component-card-list [data-card-item]')];
    search.addEventListener('input', () => {
        const query = search.value.trim().toLocaleLowerCase('id');
        let count = 0;
        items.forEach(item => {
            item.hidden = !item.textContent.toLocaleLowerCase('id').includes(query);
            if (!item.hidden) count++;
        });
        document.getElementById('component-card-result').textContent = count
            ? count + ' layanan contoh.'
            : 'Tidak ada layanan yang cocok. Ubah kata pencarian.';
    });
})();
