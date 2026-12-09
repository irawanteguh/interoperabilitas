<script> var url = '<?php echo base_url();?>'; </script>

<title><?= esc($documentTitle ?? 'INFINITE | Integrated Healthcare Data Analytics Platform') ?></title>
<meta name="description" content="INFINITE is an integrated healthcare data analytics platform for hospital performance monitoring, clinical analytics, financial analysis, operational reporting, and business intelligence." />
<meta name="keywords" content="INFINITE, Healthcare Analytics, Hospital Data Analytics, Healthcare Business Intelligence, Hospital Dashboard, Medical Analytics, Clinical Analytics, Financial Analytics, Patient Analytics, Hospital Information System, INA-CBG, BPJS" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<meta charset="utf-8" />
<meta property="og:locale" content="en_US" />
<meta property="og:type" content="website" />
<meta property="og:title" content="INFINITE | Integrated Healthcare Data Analytics Platform" />
<meta property="og:description" content="Integrated healthcare data analytics platform for hospital performance, clinical analytics, financial analysis, operational monitoring, and executive reporting." />
<meta property="og:url" content="<?= base_url() ?>" />
<meta property="og:site_name" content="INFINITE" />


<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
<link rel="shortcut icon" href="<?= esc(($assetUrl ?? 'base_url')('assets/favicon/favicon.ico'), 'attr') ?>" />

<link href="<?= esc(($assetUrl ?? 'base_url')('assets/plugins/bootstrap-icons/bootstrap-icons.css'), 'attr') ?>" rel="stylesheet" type="text/css" />
<link href="<?= esc(($assetUrl ?? 'base_url')('assets/plugins/animate.css/animate.min.css'), 'attr') ?>" rel="stylesheet" type="text/css" />
<link href="<?= esc(($assetUrl ?? 'base_url')('assets/plugins/fontawesome-6.5.1/css/all.min.css'), 'attr') ?>" rel="stylesheet" type="text/css" />

<link href="<?= esc(($assetUrl ?? 'base_url')('assets/routingsystem/custom/fullcalendar/fullcalendar.bundle.css'), 'attr') ?>" rel="stylesheet" type="text/css" />
<link href="<?= esc(($assetUrl ?? 'base_url')('assets/routingsystem/global/plugins.bundle.css'), 'attr') ?>" rel="stylesheet" type="text/css" />
<link href="<?= esc(($assetUrl ?? 'base_url')('assets/routingsystem/css/style.bundle.css'), 'attr') ?>" rel="stylesheet" type="text/css" />
<?php foreach ($pageStyles ?? [] as $pageStyle): ?>
    <link href="<?= esc(($assetUrl ?? 'base_url')($pageStyle), 'attr') ?>" rel="stylesheet" />
<?php endforeach; ?>
