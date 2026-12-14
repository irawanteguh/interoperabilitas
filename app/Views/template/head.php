<?php
    // Tentukan URL dasar aset. Jika index.php berada di subdirektori, gunakan direktori tersebut.
    $headRequest    = service('request');
    $headScriptName = $headRequest->getServer('SCRIPT_NAME');
    $headAssetRoot  = base_url();

    if (is_string($headScriptName) && preg_match('~\A/(?:[A-Za-z0-9._-]+/)*index\.php\z~', $headScriptName)) {
        $headAssetRoot = rtrim(dirname($headScriptName), '/') . '/';
    }

    // Gunakan pembentuk URL aset dari pemanggil jika tersedia.
    $headAssetUrl    = $assetUrl ?? static fn (string $path): string => $headAssetRoot . $path;

    // Siapkan judul dan deskripsi untuk metadata halaman.
    $headTitle       = $documentTitle ?? 'Interoperabilitas SATUSEHAT';
    $headDescription = 'Integrasi dan pemantauan pengiriman data layanan kesehatan ke SATUSEHAT.';

    // Daftar stylesheet yang digunakan oleh semua halaman dengan template ini.
    $sharedStyles    = [
        'assets/plugins/bootstrap-icons/bootstrap-icons.css',
        'assets/plugins/animate.css/animate.min.css',
        'assets/plugins/fontawesome-6.5.1/css/all.min.css',
        'assets/routingsystem/custom/fullcalendar/fullcalendar.bundle.css',
        'assets/routingsystem/global/plugins.bundle.css',
        'assets/routingsystem/css/style.bundle.css',
    ];

    // Muat tema umum sebelum CSS komponen, lalu file langsung di root jika tersedia.
    foreach (['general/', 'components/', ''] as $sharedStyleFolder) {
        foreach (glob(FCPATH . 'assets/css/root/' . $sharedStyleFolder . '*.css') ?: [] as $sharedStyleFile) {
            if (is_file($sharedStyleFile)) {
                $sharedStyles[] = 'assets/css/root/' . $sharedStyleFolder . rawurlencode(basename($sharedStyleFile));
            }
        }
    }

    // Bentuk path CSS dari dua segmen rute, misalnya auth/login menjadi auth/login.css.
    $routeSegments   = $headRequest->getUri()->getSegments();
    $styleFolder     = $routeSegments[0] ?? '';
    $styleName       = $routeSegments[1] ?? '';
    $routeStyle      = "assets/css/{$styleFolder}/{$styleName}.css";
?>

<?php // Atur pengodean karakter, tampilan responsif, judul tab, dan deskripsi halaman. ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($headTitle) ?></title>
<meta name="description" content="<?= esc($headDescription, 'attr') ?>" />

<?php // Tentukan metadata pratinjau saat tautan dibagikan. ?>
<meta property="og:locale" content="id_ID" />
<meta property="og:type" content="website" />
<meta property="og:title" content="<?= esc($headTitle, 'attr') ?>" />
<meta property="og:description" content="<?= esc($headDescription, 'attr') ?>" />
<meta property="og:url" content="<?= esc(base_url(), 'attr') ?>" />
<meta property="og:site_name" content="Interoperabilitas SATUSEHAT" />

<?php // Muat font Poppins dan ikon tab browser. ?>
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
<link rel="icon" type="image/png" href="<?= esc($headAssetUrl('rsudpm.png'), 'attr') ?>" />

<?php // Muat CSS bersama terlebih dahulu, lalu CSS tambahan dari pemanggil layout. ?>
<?php foreach (array_merge($sharedStyles, $pageStyles ?? []) as $stylesheet): ?>
    <?php $stylesheetVersion = is_file(FCPATH . $stylesheet) ? '?v=' . filemtime(FCPATH . $stylesheet) : ''; ?>
    <link rel="stylesheet" href="<?= esc($headAssetUrl($stylesheet) . $stylesheetVersion, 'attr') ?>" />
<?php endforeach; ?>

<?php // Muat CSS rute jika kedua segmen valid dan file tersedia di direktori public. ?>
<?php if (preg_match('/\A[a-z0-9_-]+\z/', $styleFolder) && preg_match('/\A[a-z0-9_-]+\z/', $styleName) && is_file(FCPATH . $routeStyle)) { ?>
    <link rel="stylesheet" href="<?= esc($headAssetUrl($routeStyle) . '?v=' . filemtime(FCPATH . $routeStyle), 'attr') ?>" />
<?php } ?>

<?php // Sediakan URL dasar aplikasi untuk JavaScript. ?>
<script>
    var url = <?= json_encode(base_url(), JSON_HEX_TAG | JSON_INVALID_UTF8_SUBSTITUTE) ?>;
</script>
