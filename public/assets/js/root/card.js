(() => {
    const search = document.getElementById('example-card-search');
    if (!search) return;
    const rows = [...document.querySelectorAll('#example-card-content > li')];
    search.addEventListener('input', () => {
        const query = search.value.trim().toLocaleLowerCase('id');
        let count = 0;
        rows.forEach(row => {
            row.hidden = !row.textContent.toLocaleLowerCase('id').includes(query);
            if (!row.hidden) count++;
        });
        document.getElementById('example-card-result').textContent = count
            ? count + ' layanan contoh.' : 'Tidak ada layanan yang sesuai. Ubah kata pencarian.';
    });
})();
