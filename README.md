<div align="center">

<img src="assets/banner.svg" alt="Ayamo Management System — Eat. Chill. Repeat." width="100%">

<br>

[![Tentang](https://img.shields.io/badge/TENTANG-7C2D12?style=for-the-badge)](#-tentang-proyek)
[![Tech Stack](https://img.shields.io/badge/TECH%20STACK-C2410C?style=for-the-badge)](#%EF%B8%8F-technology-stack)
[![Lark](https://img.shields.io/badge/LARK-3370FF?style=for-the-badge&logo=lark&logoColor=white)](https://zjpwcuecoylf.jp.larksuite.com/base/Zl4qbsdyeaYoJwsvF6zjJ24Cp5b?from=from_copylink)
[![Figma](https://img.shields.io/badge/FIGMA%20MOCKUP-F24E1E?style=for-the-badge&logo=figma&logoColor=white)](https://www.figma.com/design/1eqVfEPtoZpmDb4cUy9i60/Ayamo?node-id=6-2&t=FBl8vIPqf5UpQQzH-1)
[![Tim](https://img.shields.io/badge/TIM%20PENGEMBANG-EA580C?style=for-the-badge)](#-tim-pengembang)
[![Level](https://img.shields.io/badge/PETA%20LEVEL-D97706?style=for-the-badge)](#%EF%B8%8F-peta-level-proyek)
[![Dokumen](https://img.shields.io/badge/DOKUMEN-B45309?style=for-the-badge)](#-dokumen-proyek)
[![Cara Main](https://img.shields.io/badge/CARA%20MAIN-9A3412?style=for-the-badge)](#%EF%B8%8F-cara-main-alur-kerja-tim)

<br>

![Status](https://img.shields.io/badge/Status-Selesai%20(10%20dari%2010%20Minggu)-16A34A?style=flat-square&logo=gitbook&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-MVC%20Template-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![Tailwind](https://img.shields.io/badge/TailwindCSS-v4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/Database-MySQL%208.4-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Cloudflare%20Tunnel-2496ED?style=flat-square&logo=docker&logoColor=white)
![Matkul](https://img.shields.io/badge/MPPL-Manajemen%20Proyek%20Perangkat%20Lunak-7C2D12?style=flat-square)

**Ekosistem digital terintegrasi untuk UMKM Kuliner Ayamo: katalog menu responsif (Web & Mobile), Point of Sale kasir, manajemen stok produk atomik, dan laporan performa penjualan.**

</div>

<img src="assets/divider.svg" width="100%" alt="Divider">

<a id="tentang-proyek"></a>

## 🎮 Tentang Proyek

> 🎯 **MISI:** Membangun platform digital UMKM Ayamo untuk mempercepat transaksi kasir, mengelola katalog produk secara terpusat, memantau pergerakan stok harian, dan menghasilkan laporan analitik penjualan secara real-time.
> 🕹️ **STUDI KASUS:** UMKM Kuliner Ayamo (_Eat Chill Repeat_).
> 🏁 **STATUS PROYEK:** **Selesai (10 dari 10 Minggu · 24 September – 2 Desember 2026)**. Seluruh **34/34 aktivitas WBS** pada Sprint 1–10 telah selesai, termasuk pengujian *Black-Box*, UAT (10 responden, skor **95,07%**), penyusunan laporan akhir, presentasi final, serta deployment Docker & Cloudflare Tunnel.

**Ayamo** adalah UMKM kuliner ayam goreng crispy dengan bumbu rahasia khas yang selalu digoreng hangat saat dipesan. Sistem ini mendukung pemesanan pelanggan tanpa login lewat Web maupun Mobile Web, sekaligus panel admin terpadu untuk kasir POS, pengelolaan stok, dan rekap penjualan harian.

| Kondisi Saat Ini                                          | Kebutuhan Utama                                           | Solusi Digital Ayamo                                              |
| --------------------------------------------------------- | --------------------------------------------------------- | ----------------------------------------------------------------- |
| Pemesanan masih manual & pelanggan antre di outlet        | Pemesanan online cepat tanpa wajib membuat akun           | Storefront Web & Mobile Tanpa Login + Reservasi Stok Atomik       |
| Pencatatan pesanan & verifikasi transfer belum seragam    | Alur status pesanan jelas & opsi transfer/QRIS terstruktur| Kasir POS Manual Multi-Item + Alur Pesanan 4-Tahap & 2 Tab Bayar  |
| Pembaruan harga, foto, & status toko masih manual         | Kontrol katalog, stok cepat, & buka/tutup toko fleksibel  | Panel Produk (Upload/Preview Gambar + Quick Stock) & Override Toko|
| Rekap omzet harian memakan waktu                          | Laporan transaksi instan dan export spreadsheet aman      | Dashboard Laporan UMKM + Buku Kas & Export CSV Anti Formula Injection |

<details>
<summary><b>🧺 Katalog Default Produk Ayamo — 8 Varian Menu (Klik untuk membuka)</b></summary>

<br>

| Kategori | Item Produk                                                        |
| -------- | ------------------------------------------------------------------ |
| Ayam     | Dada Ayam, Sayap Ayam, Paha Atas, Paha Bawah, Ceker Ayam, Hati Ayam, Leher Ayam |
| Camilan  | Bakso Goreng                                                       |

</details>

<img src="assets/divider.svg" width="100%" alt="Divider">

<a id="technology-stack"></a>

## 🛠️ Technology Stack

<div align="center">

<img src="https://skillicons.dev/icons?i=php,laravel,tailwind,mysql,vite,html,css,js,git,github,vscode,docker,postman" />

<br><br>

| Lapisan Arsitektur       | Teknologi                                                                 | Keterangan & Peran                                                         |
| ------------------------ | ------------------------------------------------------------------------- | -------------------------------------------------------------------------- |
| **Backend Framework**    | [Laravel v12](https://laravel.com/) (MVC)                                 | Routing, controller, validasi, reservasi stok atomik, & keamanan admin     |
| **Runtime Engine**       | PHP 8.4+                                                                  | Typed properties, performa tinggi, dan dukungan ekstensi modern            |
| **View & Rendering**     | Blade Template                                                            | Rendering halaman Web, Mobile, Admin, & komponen modal/toast terstruktur   |
| **Styling Engine**       | [Tailwind CSS v4](https://tailwindcss.com/) & Vite 6                      | Utility-first CSS engine responsif dan terkompilasi cepat                  |
| **Client Interactivity** | Vanilla JavaScript                                                        | Keranjang lokal (`localStorage`), dialog konfirmasi, salin rekening, & QRIS|
| **Database**             | MySQL 8.4 (InnoDB)                                                        | Penyimpanan data relasional transaksional dengan `lockForUpdate()`         |
| **Deployment & Hosting** | Docker, Nginx, & Cloudflare Tunnel                                        | Container produksi konsisten & eksposur HTTPS aman                         |
| **Dev & Collab Tools**   | Git, GitHub, VSCode, Lark Base, Figma                                     | Version control, project control, dan desain UI/UX                         |

</div>

<img src="assets/divider.svg" width="100%" alt="Divider">

<a id="lark-base"></a>

## 📋 Manajemen Proyek dengan Lark Base

Lark Base menjadi **single source of truth** untuk jadwal, sprint, PIC, effort, biaya, risiko, dan progres proyek. Dengan satu pusat data, tim tidak perlu memperbarui status yang sama pada beberapa aplikasi.

<div align="center">

[![Buka Lark Base](https://img.shields.io/badge/Buka%20Project%20Control-Lark%20Base-3370FF?style=for-the-badge&logo=lark&logoColor=white)](https://zjpwcuecoylf.jp.larksuite.com/base/Zl4qbsdyeaYoJwsvF6zjJ24Cp5b?from=from_copylink)

</div>

| Tabel atau View Lark Base | Fungsi                                                                             |
| ------------------------- | ---------------------------------------------------------------------------------- |
| **Master Schedule**       | Aktivitas WBS, sprint, tanggal, dependensi, PIC, dan status                        |
| **Resource and Effort**   | Peran anggota, alokasi manday, dan beban kerja                                     |
| **Project Cost**          | Biaya tenaga kerja, layanan, operasional, dan cadangan                             |
| **Risk Register**         | Probabilitas, dampak, mitigasi, pemilik, dan indikator risiko                      |
| **Sprint Board**          | Tampilan Kanban berdasarkan Backlog, To Do, In Progress, Review, Blocked, dan Done |

Baseline proyek berlangsung selama **10 minggu, 24 September-2 Desember 2026**. Setiap sprint berdurasi satu minggu dan ditutup dengan review. Rincian aktivitas, milestone, manday, biaya, dan risiko tersedia pada [Rencana Pengelolaan Proyek](/docs/project-management-output.md), sedangkan pembagian sprint tersedia pada [Roadmap 10 Minggu](/plan/roadmap-umkm-ayamo.md).

Seluruh data operasional tersebut dikelola pada [Lark Base Proyek Ayamo](https://zjpwcuecoylf.jp.larksuite.com/base/Zl4qbsdyeaYoJwsvF6zjJ24Cp5b?from=from_copylink).

<img src="assets/divider.svg" width="100%" alt="Divider">

<a id="tim-pengembang"></a>

## 👥 Tim Pengembang & Manajemen Proyek

<div align="center">

<img src="assets/team.svg" alt="Header Tim Pengembang" width="100%">

<br><br>

<img src="assets/tim.jpeg" alt="Foto Tim Kelompok" width="80%" onerror="this.src='https://placehold.co/800x400/292524/FEF08A?text=Foto+Bersama+Tim+Pengembang+Ayamo'">

<br><br>

</div>

| No  | Nama Lengkap                     |     NIM     | GitHub                                                           | Peran Utama & Tanggung Jawab                                                                                                              |
| :-: | -------------------------------- | :---------: | ---------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- |
|  1  | **Ruhmita**                      | `230504012` | [`@rumiyeoon`](https://github.com/rumiyeoon)                     | **Project Manager & Business Analyst**<br>Inisiasi proyek, analisis kebutuhan UMKM, pemetaan menu katalog, dan pemetaan arsitektur sistem |
|  2  | **Fazah Fatahillah**             | `230504014` | [`@rizput1009`](https://github.com/rizput1009)                   | **Frontend & UI/UX Specialist**<br>Perancangan antarmuka, design system, komponen frontend, responsivitas, dan implementasi UI/UX         |
|  3  | **Muhammad Rifki Aulia Pratama** | `230504089` | [`@mrifkiauliap`](https://github.com/mrifkiauliap)               | **Backend Lead & DevOps**<br> Perancangan sistem, perancangan database, dan pengelolaan hosting dan keamanan                              |
|  4  | **Rafi Alamsyah**                | `230504024` | [`@rafialamsyah720-eng`](https://github.com/rafialamsyah720-eng) | **Frontend Developer & QA Tester**<br>Implementasi frontend bersama Fazah, skenario uji, pengujian integrasi/regresi, dan validasi rilis  |

Dokumentasi teknis tidak dibebankan kepada satu peran khusus. Setiap anggota bertanggung jawab memperbarui dokumentasi untuk requirement, desain, kode, pengujian, atau proses manajemen yang dikerjakannya.

<img src="assets/divider.svg" width="100%" alt="Divider">

<a id="peta-level-proyek"></a>

## 🗺️ Peta Level Proyek (Tahapan MPPL)

<div align="center">
<img src="assets/levels.svg" alt="Peta level proyek: seluruh Level 1-7 dan 34/34 aktivitas WBS telah selesai pada Minggu 10 dari 10" width="100%">
</div>

Klik pada masing-masing level untuk meninjau rincian pekerjaan sesuai status WBS di [Lark Base](https://zjpwcuecoylf.jp.larksuite.com/base/Zl4qbsdyeaYoJwsvF6zjJ24Cp5b?from=from_copylink):

<details>
<summary><b>⭐ LEVEL 1 — Inisiasi & Pengendalian Proyek</b> &nbsp; ✅ Selesai (`1.1`–`1.4`)</summary>

<br>

- **1.1** ✅ `Selesai` (*Ruhmita*) — Kickoff, pembagian peran, dan aturan kerja.
- **1.2** ✅ `Selesai` (*Ruhmita*) — Survei, wawancara, dan dokumentasi UMKM.
- **1.3** ✅ `Selesai` (*Ruhmita*) — Project Charter, Stakeholder Register, dan WBS.
- **1.4** ✅ `Selesai` (*Ruhmita*, Minggu 1–10) — Pengendalian jadwal, scope, risiko, dan evaluasi sprint.

📄 Terkait: [Project Charter Ayamo](/docs/tahap/01-project-initiation-concept/Project_Charter_Ayamo%20%282%29.docx)

</details>

<details>
<summary><b>⭐ LEVEL 2 — Perencanaan & Setup Repositori</b> &nbsp; ✅ Selesai</summary>

<br>

- **2.3** ✅ `Selesai` (*Muhammad Rifki Aulia Pratama*) — Workspace, repository, dan inisialisasi Laravel 12 + Blade + Tailwind CSS v4.
- **2.4** ✅ `Selesai` (*Ruhmita*) — Review dan persetujuan baseline ruang lingkup.

📄 Terkait: [Rencana Pengelolaan Proyek](/docs/project-management-output.md) · [Roadmap 10 Minggu](/plan/roadmap-umkm-ayamo.md)

</details>

<details>
<summary><b>⭐ LEVEL 3 — Analisis Kebutuhan Sistem</b> &nbsp; ✅ Selesai</summary>

<br>

- **2.1** ✅ `Selesai` (*Ruhmita*) — Analisis kebutuhan fungsional dan nonfungsional.
- **2.2** ✅ `Selesai` (*Ruhmita*) — Pemodelan alur bisnis, use case, dan acceptance criteria.

📄 Terkait: [`docs/requirements/features-and-modules.md`](/docs/requirements/features-and-modules.md)

</details>

<details>
<summary><b>⭐ LEVEL 4 — Perancangan (Design & Architecture)</b> &nbsp; ✅ Selesai</summary>

<br>

- **3.1** ✅ `Selesai` (*Fazah Rizki Fatahillah*) — Desain UI/UX customer mobile (17 screen mockup di Figma).
- **3.2** ✅ `Selesai` (*Rafi Alamsyah*) — Desain UI/UX web dan panel admin.
- **3.3** ✅ `Selesai` (*Muhammad Rifki Aulia Pratama*) — ERD, struktur database, dan revisi skema.
- **3.4** ✅ `Selesai` (*Muhammad Rifki Aulia Pratama*) — Arsitektur, keamanan, dan standar pengembangan.

📄 Terkait: [`docs/requirements/architecture.md`](/docs/requirements/architecture.md) · [`docs/requirements/database.md`](/docs/requirements/database.md) · [`docs/requirements/standards-and-conventions.md`](/docs/requirements/standards-and-conventions.md) · [`docs/mockup/mobile/README.md`](/docs/mockup/mobile/README.md) · [🎨 Figma Mockup Mobile](https://www.figma.com/design/1eqVfEPtoZpmDb4cUy9i60/Ayamo?node-id=6-2&t=FBl8vIPqf5UpQQzH-1)

</details>

<details>
<summary><b>⭐ LEVEL 5 — Pengembangan Aplikasi (Implementation)</b> &nbsp; ✅ Selesai (`4.1`–`7.3`)</summary>

<br>

- **4.1** ✅ `Selesai` (*Muhammad Rifki Aulia Pratama*) — Migration, model, seeder ([`UmkmTestingSeeder`](/app/database/seeders/UmkmTestingSeeder.php)), dan koneksi database.
- **4.2** ✅ `Selesai` (*Muhammad Rifki Aulia Pratama*) — Autentikasi, session, dan dashboard admin awal.
- **4.3** ✅ `Selesai` (*Muhammad Rifki Aulia Pratama*) — Manajemen produk, kategori, dan stok produk.
- **4.4** ✅ `Selesai` (*Rafi Alamsyah, Fazah Rizki Fatahillah*) — Katalog, detail produk, dan customer web.
- **5.1** ✅ `Selesai` (*Rafi Alamsyah, Fazah Rizki Fatahillah*) — Customer mobile dan responsivitas.
- **5.2** ✅ `Selesai` (*Rafi Alamsyah*) — Keranjang, kalkulasi total, dan checkout.
- **5.3** ✅ `Selesai` (*Muhammad Rifki Aulia Pratama*) — Metode pembayaran tunai, transfer multi-rekening, dan QRIS manual (dengan opsi unduh gambar QRIS).
- **5.4** ✅ `Selesai` (*Muhammad Rifki Aulia Pratama*) — Konfirmasi order 4-tahap dan pembaruan stok atomik (`lockForUpdate`).
- **6.1** ✅ `Selesai` (*Muhammad Rifki Aulia Pratama*) — Pencatatan transaksi dan penjualan manual (Kasir POS).
- **6.2** ✅ `Selesai` (*Rafi Alamsyah*) — Riwayat dan detail transaksi.
- **6.3** ✅ `Selesai` (*Muhammad Rifki Aulia Pratama*) — Statistik omzet, transaksi, dan produk terlaris.
- **6.4** ✅ `Selesai` (*Muhammad Rifki Aulia Pratama*) — Inventori dasar dan peringatan stok.
- **7.1** ✅ `Selesai` (*Muhammad Rifki Aulia Pratama*) — Integrasi customer, admin, order, transaksi, laporan CSV, pengaturan override toko, serta Docker production.
- **7.2** ✅ `Selesai` (*Rafi Alamsyah, Fazah Rizki Fatahillah*) — UI/UX polishing dan aksesibilitas dasar.
- **7.3** ✅ `Selesai` (*Muhammad Rifki Aulia Pratama*) — Hardening keamanan dan optimasi performa.

</details>

<details>
<summary><b>⭐ LEVEL 6 — Pengujian Sistem (Testing & QA)</b> &nbsp; ✅ Selesai (`8.1`–`8.4`)</summary>

<br>

- **8.1** ✅ `Selesai` (*Rafi Alamsyah*) — Penyusunan dan pelaksanaan unit/feature test.
- **8.2** ✅ `Selesai` (*Rafi Alamsyah*) — Integration, regression, dan cross-device testing.
- **8.3** ✅ `Selesai` (*Ruhmita*) — UAT bersama pemilik UMKM & responden (skor **95,07%**).
- **8.4** ✅ `Selesai` (*Muhammad Rifki Aulia Pratama*) — Perbaikan defect dan penyesuaian UAT.

</details>

<details>
<summary><b>⭐ LEVEL 7 — Dokumentasi Akhir & Rilis</b> &nbsp; ✅ Selesai (`9.1`–`9.3`)</summary>

<br>

- **9.1** ✅ `Selesai` (*Seluruh tim*) — Laporan akhir, diagram BAB IV, user guide, dan dokumentasi teknis.
- **9.2** ✅ `Selesai` (*Muhammad Rifki Aulia Pratama*) — Deployment, seed demo, dan persiapan presentasi.
- **9.3** ✅ `Selesai` (*Ruhmita*) — Presentasi, demonstrasi, dan serah terima.

</details>

### 📊 Ringkasan Progres Proyek

- [x] **Level 1 — Inisiasi (`1.1`–`1.4`):** Selesai (*Ruhmita*), termasuk pengendalian jadwal, scope, risiko, dan evaluasi 10 minggu (`Selesai`)
- [x] **Level 2 — Perencanaan & Setup (`2.3`–`2.4`):** Workspace, repository, Laravel starter, dan persetujuan baseline scope (`Selesai`)
- [x] **Level 3 — Analisis Kebutuhan (`2.1`–`2.2`):** Analisis FR/NFR, alur bisnis, use case, dan acceptance criteria (`Selesai`)
- [x] **Level 4 — Perancangan (`3.1`–`3.4`):** UI/UX mobile & web/admin, ERD final, arsitektur, dan standar pengembangan (`Selesai`)
- [x] **Level 5 — Pengembangan (`4.1`–`7.3`):** Seluruh modul inti, UI/UX polishing, & hardening keamanan/performa (`Selesai`)
- [x] **Level 6 — Pengujian (`8.1`–`8.4`):** Unit/feature test, regresi lintas perangkat, UAT (95,07%), & perbaikan defect (`Selesai`)
- [x] **Level 7 — Dokumentasi & Rilis (`9.1`–`9.3`):** Laporan akhir, PPT final, deployment demo, dan serah terima (`Selesai`)

<img src="assets/divider.svg" width="100%" alt="Divider">

<a id="dokumen-proyek"></a>

## 🎒 Dokumen & Spesifikasi Proyek

Seluruh dokumentasi teknis, manajemen proyek, dan log eksperimen disusun secara terstruktur:

| No  | Dokumen                        | Lokasi Berkas                                                                                                     | Fokus Pembahasan                                            | Status |
| :-: | ------------------------------ | ----------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------- | :----: |
|  1  | **Rencana Pengelolaan Proyek** | [`docs/project-management-output.md`](/docs/project-management-output.md)                                         | Jadwal, WBS, resource, manday, biaya, dan risiko            |   ✅   |
|  2  | **Indeks Dokumentasi Teknis**  | [`docs/requirements/README.md`](/docs/requirements/README.md)                                                     | Indeks dokumen spesifikasi sistem & alur pembaruan          |   ✅   |
|  3  | **Arsitektur Sistem & Docker** | [`docs/requirements/architecture.md`](/docs/requirements/architecture.md)                                         | Arsitektur Laravel 12, middleware, model, & setup Docker    |   ✅   |
|  4  | **Skema Basis Data**           | [`docs/requirements/database.md`](/docs/requirements/database.md)                                                 | ERD, skema migrasi aktif, reservasi stok, & `UmkmTestingSeeder`|   ✅   |
|  5  | **Standar & Konvensi**         | [`docs/requirements/standards-and-conventions.md`](/docs/requirements/standards-and-conventions.md)               | Konvensi modal/toast, SVG tanpa emoji, Tailwind CSS v4, & kode|   ✅   |
|  6  | **Spesifikasi Modul & Fitur**  | [`docs/requirements/features-and-modules.md`](/docs/requirements/features-and-modules.md)                         | Rincian storefront, POS 4-tahap, pembayaran, stok, & laporan|   ✅   |
|  7  | **Roadmap Pengembangan**       | [`plan/roadmap-umkm-ayamo.md`](/plan/roadmap-umkm-ayamo.md)                                                       | Roadmap 10 sprint, milestone, & status pelaksanaan          |   ✅   |
|  8  | **Panduan Aset Mockup**        | [`docs/mockup/README.md`](/docs/mockup/README.md) · [`docs/mockup/mobile/README.md`](/docs/mockup/mobile/README.md)| 17 screen mockup mobile view (Figma) & aset web view        |   ✅   |
|  9  | **Diagram Sistem & Gantt**     | [`docs/diagrams/`](/docs/diagrams) · [`docs/gantt_chart_proyek_ayamo.png`](/docs/gantt_chart_proyek_ayamo.png)   | ERD, Flowchart, Use Case, Activity, Sequence, & Gantt Final |   ✅   |
| 10  | **Deliverable Penutupan**      | [`Laporan Akhir.docx`](/docs/tahap/05-project-closure/Laporan%20Akhir.docx) · [`PPT Final`](/docs/tahap/05-project-closure/PPT%20Finalisasi%20Proyek%20Ayamo.pptx) · [`Data UAT`](/docs/tahap/05-project-closure/AYAMO%20UAT%20Testing.xlsx) | Laporan akhir, presentasi final, & hasil rekap UAT          |   ✅   |
| 11  | **Project Charter**            | [`Project_Charter_Ayamo (2).docx`](/docs/tahap/01-project-initiation-concept/Project_Charter_Ayamo%20%282%29.docx)| Dokumen charter inisiasi proyek MPPL                        |   ✅   |
| 12  | **Project Control Lark Base**  | [Buka Lark Base Ayamo](https://zjpwcuecoylf.jp.larksuite.com/base/Zl4qbsdyeaYoJwsvF6zjJ24Cp5b?from=from_copylink) | Jadwal, PIC, effort, biaya, dan risk register               |   ✅   |

<details>
<summary><b>📁 Struktur Direktori Repositori</b></summary>

```text
Kelompok-17/
├── Dockerfile                      # Multi-stage Docker build produksi (Composer + Vite + PHP 8.4 + Nginx)
├── docker-compose.yml              # Orkestrasi app, mysql:8.4 (healthcheck), & profil tunnel cloudflared
├── .dockerignore                   # Eksklusi vendor, node_modules, .env, & berkas sementara
├── .env.example                    # Template environment produksi Docker Compose
├── pembelajaran.md                 # Log eksperimen, debugging, & keputusan teknis
├── README.md                       # Dokumentasi utama repositori
├── docker/                         # Konfigurasi pendukung container
│   ├── Dockerfile                  # Salinan Dockerfile konfigurasi produksi
│   ├── entrypoint.sh               # Auto APP_KEY fallback, wait MySQL, storage:link, migrate, optimize
│   ├── nginx/default.conf          # Konfigurasi web server Nginx (port 8000)
│   └── php/php-prod.ini            # Tuning PHP-FPM & OPcache produksi
├── app/                            # Direktori aplikasi Laravel 12
│   ├── .env.example                # Template environment pengembangan lokal
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/        # Modular Admin/* & Customer/* controllers
│   │   │   └── Middleware/         # AdminSession & SecurityHeaders
│   │   └── Models/                 # Product, Order, Transaction, Settings, LoginAttempt, User
│   ├── database/
│   │   ├── migrations/             # Skema tabel, stock_reserved, & settings.value TEXT
│   │   └── seeders/                # DatabaseSeeder & UmkmTestingSeeder
│   ├── public/                     # Aset publik, multi-res favicon.ico, img/logo.webp
│   ├── resources/                  # Blade views, components (<x-modal-*>), CSS & JS
│   └── routes/                     # web.php (Web, Mobile, Admin)
├── assets/                         # Aset visual dokumentasi (banner, divider, footer, levels.svg)
├── docs/                           # Dokumentasi sistem, diagram BAB IV, mockup, & tahap MPPL
│   ├── diagrams/                   # ERD, Flowchart, Use Case, Activity, & Sequence Diagram
│   ├── mockup/                     # Mockup UI/UX mobile/ & web/
│   ├── requirements/               # architecture.md, database.md, features-and-modules.md, standards
│   ├── survey/                     # Dokumentasi foto survei UMKM
│   ├── tahap/                      # Deliverable per tahap (Initiation, Monitoring, Closure)
│   ├── gantt_chart_proyek_ayamo.png
│   └── project-management-output.md
└── plan/                           # Rencana kerja sprint backlog
    └── roadmap-umkm-ayamo.md
```

</details>

<img src="assets/divider.svg" width="100%" alt="Divider">

<a id="cara-main-alur-kerja-tim"></a>

## 🕹️ Cara Main (Alur Kerja Tim di Repositori Ini)

Untuk menjaga kebersihan riwayat git dan mencegah konflik kode, seluruh anggota tim mengikuti alur kerja standar berikut:

<details>
<summary><b>🔧 Prosedur Kerja Git & Pull Request (Klik untuk membaca)</b></summary>

<br>

1. **Sinkronisasi Terlebih Dahulu**:
   ```bash
   git checkout main
   git pull origin main
   ```
2. **Buat Branch Khusus untuk Tugas/Fitur Baru**:
   Gunakan format penamaan `fitur/nama-fitur` atau `docs/nama-dokumen`:
   ```bash
   git checkout -b fitur/kasir-pos-order
   ```
3. **Kerjakan & Commit dengan Pesan yang Jelas**:
   ```bash
   git add .
   git commit -m "feat(pos): tambah komponen keranjang belanja dan kalkulasi total"
   ```
4. **Kirim Perubahan ke GitHub**:
   ```bash
   git push -u origin fitur/kasir-pos-order
   ```
5. **Buka Pull Request (PR)** di GitHub menuju branch `main`. Diskusikan dan lakukan peninjauan kode (_code review_) sebelum digabungkan.

</details>

<details>
<summary><b>📜 Tabel Contekan Perintah Git yang Sering Digunakan</b></summary>

<br>

| Perintah Git               | Fungsi & Kegunaan                                             |
| -------------------------- | ------------------------------------------------------------- |
| `git clone <url>`          | Mengunduh repositori proyek ke lokal                          |
| `git status`               | Memeriksa berkas yang telah diubah atau belum terdeteksi      |
| `git add .`                | Menandai seluruh perubahan untuk disimpan ke staging          |
| `git commit -m "pesan"`    | Menyimpan riwayat perubahan dengan deskripsi ringkas          |
| `git pull origin main`     | Mengambil dan menggabungkan pembaruan terbaru dari server     |
| `git push origin <branch>` | Mengunggah branch lokal ke repositori GitHub                  |
| `git checkout -b <branch>` | Membuat branch baru dan langsung berpindah ke branch tersebut |
| `git log --oneline -n 5`   | Melihat riwayat 5 commit terakhir secara ringkas              |

</details>

<img src="assets/divider.svg" width="100%" alt="Divider">

<a id="panduan-instalasi"></a>

## ⚙️ Panduan Instalasi & Menjalankan Aplikasi

### A. Menjalankan Secara Lokal (Development)

#### 1. Prasyarat Sistem

- **PHP** `>= 8.2` (Sangat disarankan **PHP 8.4+**)
- **Composer** `>= 2.7`
- **Node.js** `>= 20.x` & **NPM**
- **MySQL** / **MariaDB** Server (atau SQLite untuk uji lokal)

#### 2. Persiapan Environment (`app/`)

```bash
cd app
cp .env.example .env
```

Sesuaikan kredensial basis data & panel admin pada `app/.env`:

```env
APP_NAME="Ayamo - Eat Chill Repeat"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ayamo_db
DB_USERNAME=root
DB_PASSWORD=
```

#### 3. Instalasi Dependensi, Migrasi, & Seeder Pengujian

```bash
composer install
npm install
php artisan key:generate
php artisan migrate

# Opsional: isi data testing UMKM lengkap (kecuali tabel products)
php artisan db:seed --class=UmkmTestingSeeder
```

#### 4. Menjalankan Server Pengembangan

Jalankan seluruh service lokal (Server Laravel, Queue, Pail log, dan Vite):

```bash
composer run dev
```

Akses melalui browser:
- **Web Storefront**: `http://127.0.0.1:8000`
- **Mobile Web View**: `http://127.0.0.1:8000/mobile`
- **Admin Dashboard**: `http://127.0.0.1:8000/admin`

> **Akun Dummy Admin (Demo):**
> - **Username:** `adminrafi`
> - **Password:** `admin123`

---

### B. Menjalankan dengan Docker Compose (Production-Ready)

Konfigurasi kontainer produksi berada di root repositori ([`Dockerfile`](/Dockerfile), [`docker-compose.yml`](/docker-compose.yml), [`.env.example`](/.env.example)) yang memaketkan PHP 8.4-FPM, Nginx (port `8000`), asset Vite terkompilasi, serta `mysql:8.4`.

1. Salin file `.env.example` di **root repositori** dan sesuaikan `APP_KEY`, password MySQL, dan `ADMIN_PASSWORD_HASH`:
   ```bash
   cp .env.example .env
   ```
2. Bangun image dan jalankan service di latar belakang:
   ```bash
   docker compose up -d --build
   ```
3. (Opsional) Jika menggunakan Cloudflare Tunnel dengan variabel `CLOUDFLARED_TUNNEL_TOKEN`:
   ```bash
   docker compose --profile tunnel up -d
   ```

Aplikasi otomatis menjalankan `storage:link`, migrasi (`AUTORUN_MIGRATIONS=true`), dan caching Laravel saat container menyala, serta menyediakan endpoint healthcheck `/up`.

<div align="center">

<img src="assets/footer.svg" alt="Footer Banner" width="100%">

**🍗 AYAMO — EAT • CHILL • REPEAT**
Tugas Manajemen Proyek Perangkat Lunak (MPPL) · 2026

</div>
