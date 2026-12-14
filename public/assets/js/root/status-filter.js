(() => {
    document.querySelectorAll('[data-status-filter]').forEach(group => {
        group.addEventListener('click', event => {
            const button = event.target.closest('button');
            if (!button || !group.contains(button)) return;
            group.querySelectorAll('button').forEach(item => item.setAttribute('aria-pressed', String(item === button)));
            const status = document.getElementById(button.getAttribute('aria-controls'));
            status.textContent = button.textContent === 'Semua'
                ? 'Menampilkan semua data contoh.'
                : 'Menampilkan data contoh berstatus ' + button.textContent.toLowerCase() + '.';
        });
    });
})();
