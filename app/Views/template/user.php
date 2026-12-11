<?php
/** @var string $accountName Nama pengguna dari sesi. */
/** @var \Closure(string): string $headAssetUrl Pembentuk URL aset. */
$avatarId = session()->get('user_id');
$avatarFile = 'blank.png';
if (is_string($avatarId) && preg_match('/\A[A-Za-z0-9_-]{1,64}\z/', $avatarId) && is_file(FCPATH . 'assets/media/avatars/' . $avatarId . '.jpg')) {
    $avatarFile = $avatarId . '.jpg';
}
$avatarUrl = $headAssetUrl('assets/media/avatars/' . $avatarFile);
?>
<div class="d-flex align-items-center ms-1 ms-lg-3" id="kt_header_user_menu_toggle">
    <button type="button" class="btn p-0 symbol symbol-30px symbol-md-40px" aria-label="Menu akun" data-kt-menu-trigger="click" data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
        <img src="<?= esc($avatarUrl, 'attr') ?>" alt="<?= esc($accountName, 'attr') ?>">
    </button>
    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-primary fw-bold py-4 fs-6 w-300px" data-kt-menu="true">
        <div class="menu-item px-3">
            <div class="menu-content d-flex align-items-center px-3">
                <div class="symbol symbol-50px me-5">
                    <img src="<?= esc($avatarUrl, 'attr') ?>" alt="">
                </div>
                <div class="d-flex flex-column">
                    <span class="fw-bolder fs-5"><?= esc($accountName) ?></span>
                    <span class="text-muted fs-7">Interoperabilitas SATUSEHAT</span>
                </div>
            </div>
        </div>
    </div>
</div>
