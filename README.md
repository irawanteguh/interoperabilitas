# CodeIgniter 4 Application Starter

## What is CodeIgniter?

CodeIgniter is a PHP full-stack web framework that is light, fast, flexible and secure.
More information can be found at the [official site](https://codeigniter.com).

This repository holds a composer-installable app starter.
It has been built from the
[development repository](https://github.com/codeigniter4/CodeIgniter4).

More information about the plans for version 4 can be found in [CodeIgniter 4](https://forum.codeigniter.com/forumdisplay.php?fid=28) on the forums.

You can read the [user guide](https://codeigniter.com/user_guide/)
corresponding to the latest version of the framework.

## Installation & updates

`composer create-project codeigniter4/appstarter` then `composer update` whenever
there is a new release of the framework.

When updating, check the release notes to see if there are any changes you might need to apply
to your `app` folder. The affected files can be copied or merged from
`vendor/codeigniter4/framework/app`.

## Setup

Copy `env` to `.env` and tailor for your app, specifically the baseURL
and any database settings.

### Konfigurasi SATUSEHAT

CodeIgniter membaca `.env` dari direktori utama proyek, termasuk saat dijalankan
melalui `php spark`. Ubah `CI_ENVIRONMENT` di `.env` untuk memilih profil SATUSEHAT.

| `CI_ENVIRONMENT` | Awalan variabel | Lingkungan SATUSEHAT |
| --- | --- | --- |
| `development` | `SATUSEHAT_DEV_` | Sandbox |
| `production` | `SATUSEHAT_PROD_` | Production |

Untuk setiap profil, gunakan awalan di atas pada `OAUTH_BASE_URL`, `FHIR_BASE_URL`,
`ORGANIZATION_ID`, `CLIENT_ID`, dan `CLIENT_SECRET`. Backend dapat membaca profil
aktif melalui `new \Config\Satusehat()`. Setelah mengganti profil, mulai ulang
proses worker yang berjalan terus-menerus agar membaca konfigurasi terbaru.

#### Pemicu sinkronisasi pasien

Runner terpisah memakai fungsi bersama di `nodejs/lib/service.js`. Patient, Practitioner, dan Encounter masing-masing berjalan dalam proses sendiri. Setiap runner berjalan lagi satu menit setelah job selesai. Runner Patient memanggil `POST /restapi/satusehat/patient`
tanpa body saat dimulai dan setiap dua menit. Dari direktori utama proyek, jalankan dengan Node.js
yang mendukung `process.loadEnvFile` (Node.js 20.12+ atau 21.7+):

```powershell
node nodejs/patient.js
node nodejs/practitioner.js
node nodejs/encounter.js
```

Runner dan CodeIgniter memakai `SATUSEHAT_TOKEN` dari `.env`. Atur
`PATIENT_SYNC_URL` jika URL endpoint berbeda dari URL XAMPP lokal bawaan
`http://localhost/dataanalyst/interoperabilitas/public/index.php/restapi/satusehat/patient`.

## Important Change with index.php

`index.php` is no longer in the root of the project! It has been moved inside the *public* folder,
for better security and separation of components.

This means that you should configure your web server to "point" to your project's *public* folder, and
not to the project root. A better practice would be to configure a virtual host to point there. A poor practice would be to point your web server to the project root and expect to enter *public/...*, as the rest of your logic and the
framework are exposed.

**Please** read the user guide for a better explanation of how CI4 works!

## Repository Management

We use GitHub issues, in our main repository, to track **BUGS** and to track approved **DEVELOPMENT** work packages.
We use our [forum](http://forum.codeigniter.com) to provide SUPPORT and to discuss
FEATURE REQUESTS.

This repository is a "distribution" one, built by our release preparation script.
Problems with it can be raised on our forum, or as issues in the main repository.

## Server Requirements

PHP version 7.4 or higher is required, with the following extensions installed:

- [intl](http://php.net/manual/en/intl.requirements.php)
- [mbstring](http://php.net/manual/en/mbstring.installation.php)

> [!WARNING]
> The end of life date for PHP 7.4 was November 28, 2022.
> The end of life date for PHP 8.0 was November 26, 2023.
> If you are still using PHP 7.4 or 8.0, you should upgrade immediately.
> The end of life date for PHP 8.1 will be November 25, 2024.

Additionally, make sure that the following extensions are enabled in your PHP:

- json (enabled by default - don't turn it off)
- [mysqlnd](http://php.net/manual/en/mysqlnd.install.php) if you plan to use MySQL
- [libcurl](http://php.net/manual/en/curl.requirements.php) if you plan to use the HTTP\CURLRequest library
# interoperabilitas

