window.showDataLoading = function (title = 'Menyiapkan data', description = 'Mohon tunggu hingga data tersedia.') {
    Swal.fire({
        titleText: title,
        html: '<div class="report-progress" role="status" aria-live="polite">' +
            '<p class="app-loading-description"></p>' +
            '<div class="progress report-progress-meter app-loading-meter" role="progressbar" aria-label="Data sedang dimuat"><div class="progress-bar"></div></div>' +
            '<p class="app-loading-caption">Sedang memproses data…</p></div>',
        customClass: {popup: 'report-progress-popup app-loading-popup'},
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        willOpen: popup => {
            popup.querySelector('.app-loading-description').textContent = description;
        }
    });
    return Swal.getPopup();
};
