# Pola HMVC dari Analisadata

Referensi baca: `E:/xampp/htdocs/dataanalyst/analisadata/application/modules/hrd/controllers/Shift.php`, `hrd/models/Modelshift.php`, `outpatient/controllers/Kunjungan.php`, `hrd/views/v_shift.php`, dan `assets/js/hrd/shift.js`.

Aturan ini hanya untuk fitur HMVC. Jangan menerapkannya untuk mengganti pola query, constructor, payload, penamaan, atau respons REST API SATUSEHAT.

## Panduan per bagian

[Controllers](controllers.md) | [Models](models.md) | [Views](views.md) | [Script](script.md) | [AJAX](ajax.md) | [CSS](css.md)

```text
app/Modules/<Modul>/
├── Controllers/<Controller>.php
├── Models/Model<Controller>.php
└── Views/v_<Controller>.php

public/assets/js/<package>/
└── <halaman>.js
```

## Penyesuaian CI3 ke CI4

| Referensi Analisadata | Interoperabilitas |
| --- | --- |
| CI_Controller / MX_Controller | BaseController |
| load->model(..., 'md') | properti model bertipe `$md` |
| input->post / input->get | request->getPost / request->getGet |
| result / row | getResult / getRow |
| template->load | view layout bersama dengan contents |
| echo json_encode | response->setJSON |

Jangan membawa API CI3, SQL tidak aman, identitas proyek lama, font tambahan, atau gaya UI lama. Referensi yang diadopsi adalah alur HMVC dan gaya penulisan query/script.
