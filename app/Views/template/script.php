<?php
    // Gunakan URL aset yang disiapkan oleh head.php agar path subdirektori konsisten.
    $scriptAssetUrl = $headAssetUrl ?? $assetUrl ?? 'base_url';

    // Muat pustaka bersama sesuai urutan dependensinya.
    $sharedScripts = [
        'assets/routingsystem/global/plugins.bundle.js',
        'assets/routingsystem/custom/datatables/datatables.bundle.js',
        'assets/routingsystem/scripts.bundle.js',
        'https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js',
        'assets/plugins/amcharts_5.21.2/index.js',
        'assets/plugins/amcharts_5.21.2/themes/Animated.js',
        'assets/plugins/amcharts_5.21.2/wc.js',
    ];

    // Muat JavaScript bersama dari folder root dalam urutan nama file.
    foreach (glob(FCPATH . 'assets/js/root/*.js') ?: [] as $sharedScriptFile) {
        if (is_file($sharedScriptFile)) {
            $sharedScripts[] = 'assets/js/root/' . rawurlencode(basename($sharedScriptFile));
        }
    }

    // Bentuk path JavaScript dari dua segmen rute, misalnya auth/login menjadi auth/login.js.
    $scriptSegments = $routeSegments ?? service('request')->getUri()->getSegments();
    $scriptFolder = $scriptSegments[0] ?? '';
    $scriptName = $scriptSegments[1] ?? '';
    $routeScript = "assets/js/{$scriptFolder}/{$scriptName}.js";
?>

<?php // Sediakan URL logout untuk JavaScript template. ?>
<script>
    const logoutUrl = <?= json_encode(site_url('auth/logout'), JSON_HEX_TAG | JSON_INVALID_UTF8_SUBSTITUTE) ?>;
</script>

<?php foreach ($sharedScripts as $script): ?>
    <script src="<?= esc(strpos($script, 'https://') === 0 ? $script : $scriptAssetUrl($script), 'attr') ?>"></script>
<?php endforeach; ?>

<?php // Muat JavaScript rute jika kedua segmen valid dan file tersedia di direktori public. ?>
<?php if (preg_match('/\A[a-z0-9_-]+\z/', $scriptFolder) && preg_match('/\A[a-z0-9_-]+\z/', $scriptName) && is_file(FCPATH . $routeScript)) { ?>
    <script defer src="<?= esc($scriptAssetUrl($routeScript) . '?v=' . filemtime(FCPATH . $routeScript), 'attr') ?>"></script>
<?php } ?>
