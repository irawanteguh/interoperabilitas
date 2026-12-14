<?php
/** @var string $accountName Nama pengguna yang sudah masuk. */
$accountName = $accountName ?? '';
?>
<main class="py-4">
    <section class="app-banner" aria-labelledby="welcome-title">
        <h1 class="app-banner-title" id="welcome-title">Selamat datang<?= $accountName !== '' ? ', ' . esc($accountName) : '' ?></h1>
        <p class="app-banner-description">Kelola integrasi data layanan kesehatan melalui Interoperabilitas SATUSEHAT.</p>
    </section>
</main>
