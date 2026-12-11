<?php
/** @var string $username */
/** @var string $error */
?>
<main class="auth-layout">
    <section class="auth-workspace" aria-labelledby="login-title">
        <div class="auth-card">
            <a class="auth-brand" href="<?= esc(base_url(), 'attr') ?>">
                <img src="<?= esc(base_url('rsudpm.png'), 'attr') ?>" width="46" height="46" alt="">
                <span><strong>Interoperabilitas</strong><small>RSUD Pasar Minggu</small></span>
            </a>
            <div class="auth-heading">
                <h1 id="login-title">Masuk ke aplikasi</h1>
                <p>Gunakan akun Anda untuk mengakses Interoperabilitas SATUSEHAT.</p>
            </div>
            <?php if ($error !== '') { ?>
                <p class="auth-notice" role="alert"><i class="bi bi-exclamation-circle" aria-hidden="true"></i> <?= esc($error) ?></p>
            <?php } ?>
            <form method="post" class="auth-form">
                <?= csrf_field() ?>
                <div>
                    <label for="username">Nama pengguna</label>
                    <div class="auth-input">
                        <i class="bi bi-person" aria-hidden="true"></i>
                        <input id="username" name="username" value="<?= esc($username, 'attr') ?>" autocomplete="username" autocapitalize="none" spellcheck="false" required>
                    </div>
                </div>
                <div>
                    <label for="password">Kata sandi</label>
                    <div class="auth-input auth-password">
                        <i class="bi bi-lock" aria-hidden="true"></i>
                        <input id="password" name="password" type="password" autocomplete="current-password" required>
                        <button type="button" class="auth-password-toggle" aria-controls="password" aria-label="Tampilkan kata sandi" aria-pressed="false" hidden><i class="bi bi-eye" aria-hidden="true"></i></button>
                    </div>
                </div>
                <button type="submit" class="auth-submit"><span>Masuk</span><i class="bi bi-arrow-right" aria-hidden="true"></i></button>
            </form>
            <a class="auth-home" href="<?= esc(base_url(), 'attr') ?>"><i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali ke beranda</a>
        </div>
    </section>
    <section class="auth-showcase" aria-labelledby="showcase-title">
        <div class="auth-showcase-content">
            <p class="auth-eyebrow">Interoperabilitas SATUSEHAT</p>
            <h2 id="showcase-title">Data kesehatan yang terhubung</h2>
            <p>Hubungkan data layanan kesehatan dengan SATUSEHAT melalui pemetaan terminologi dan penyusunan resource HL7 FHIR.</p>
            <ol class="auth-flow" aria-label="Alur integrasi">
                <li><i class="bi bi-hospital" aria-hidden="true"></i><span><strong>Fasyankes</strong><small>Rumah sakit, puskesmas, dan klinik</small></span></li>
                <li><i class="bi bi-diagram-3" aria-hidden="true"></i><span><strong>LOINC dan SNOMED CT</strong><small>Pemetaan terminologi</small></span></li>
                <li><i class="bi bi-braces" aria-hidden="true"></i><span><strong>HL7 FHIR</strong><small>Penyusunan resource</small></span></li>
                <li><i class="bi bi-cloud-check" aria-hidden="true"></i><span><strong>SATUSEHAT</strong><small>Pertukaran data kesehatan</small></span></li>
            </ol>
            <span class="auth-monitoring"><i class="bi bi-activity" aria-hidden="true"></i> Monitoring pengiriman dan aktivitas API</span>
        </div>
    </section>
</main>
