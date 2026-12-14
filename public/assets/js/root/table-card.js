(() => {
    const element = document.getElementById('claim-example-table');
    if (!element) return;
    const empty = (title, text) => '<div class="app-data-empty" role="status"><i class="bi bi-file-earmark-text" aria-hidden="true"></i><strong>' + title + '</strong><span>' + text + '</span></div>';
    const table = $(element).DataTable({
        ordering: false,
        columnDefs: [
            { targets: 0, className: 'ps-3' },
            { targets: -1, className: 'text-end pe-3' },
        ],
        drawCallback: function () {
            $(this.api().table().body()).find('tr').each(function () {
                $(this).children(':first-child').addClass('ps-3');
                $(this).children(':last-child').addClass('pe-3');
            });
        },
        autoWidth: false,
        pageLength: 10,
        pagingType: 'simple_numbers',
        dom: '<"app-data-scroll"t><"app-data-footer"<"app-data-meta"li>p>',
        language: {
            lengthMenu: '_MENU_',
            info: 'Showing _START_ to _END_ of _TOTAL_ records',
            infoEmpty: 'Showing 0 to 0 of 0 records',
            infoFiltered: '(filtered from _MAX_ total records)',
            paginate: { previous: 'Sebelumnya', next: 'Berikutnya' },
            emptyTable: empty('Belum ada data tersedia', 'Ubah periode atau filter untuk melihat data yang tersedia.'),
            zeroRecords: empty('Tidak ada data yang sesuai', 'Ubah kata pencarian untuk melihat data yang tersedia.'),
        },
    });
    document.getElementById('claim-example-search').addEventListener('input', event => table.search(event.target.value).draw());
})();
