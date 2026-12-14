<?php
/** @var string|null $contents HTML hasil render view modul. */
/** @var string|null $toolbarPath Path partial toolbar dari controller. */
$contents = $contents ?? '';
$toolbarPath = $toolbarPath ?? '';
$hasToolbar = $toolbarPath !== '';
?>
<!doctype html>
<html lang="id">
<head>
    <?php require __DIR__ . '/head.php'; ?>
</head>
<body id="kt_body" class="header-fixed header-tablet-and-mobile-fixed aside-enabled aside-fixed<?= $hasToolbar ? ' toolbar-enabled toolbar-fixed' : '' ?>"<?= $hasToolbar ? ' style="--kt-toolbar-height:55px;--kt-toolbar-height-tablet-and-mobile:55px"' : '' ?>>
    <div class="d-flex flex-column flex-root">
        <div class="page d-flex flex-row flex-column-fluid">
            <aside id="kt_aside" class="aside aside-light aside-hoverable" data-kt-drawer="true" data-kt-drawer-name="aside" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="250px" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_aside_mobile_toggle">
                <?php require __DIR__ . '/aside.php'; ?>
            </aside>
            <div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper">
                <?php require __DIR__ . '/header.php'; ?>
                <div id="kt_content" class="content d-flex flex-column flex-column-fluid">
                    <?php if ($hasToolbar) { ?>
                        <?php require __DIR__ . '/toolbar.php'; ?>
                    <?php } ?>
                    <div class="post d-flex flex-column-fluid" id="kt_post">
                        <div id="kt_content_container" class="container-fluid"><?= $contents ?></div>
                    </div>
                </div>
                <?php require __DIR__ . '/footer.php'; ?>
            </div>
        </div>
    </div>
    <?php
        // Muat modal sesuai package dan halaman, misalnya developer/modules menjadi Developer/Modal/Modules.php.
        $modalSegments = service('request')->getUri()->getSegments();
        $modalPackage  = $modalSegments[0] ?? '';
        $modalPage     = $modalSegments[1] ?? '';

        if (preg_match('/\A[a-zA-Z0-9_-]+\z/', $modalPackage) && preg_match('/\A[a-zA-Z0-9_-]+\z/', $modalPage)) {
            $modalPath = APPPATH . 'Modules/' . ucfirst($modalPackage) . '/Modal/' . ucfirst($modalPage) . '.php';
            if (is_file($modalPath)) {
                require $modalPath;
            }
        }
    ?>
    <?php require __DIR__ . '/script.php'; ?>
</body>
</html>

