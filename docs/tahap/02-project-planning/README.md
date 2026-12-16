# Tahap 02 — Project Planning

Artefak perencanaan utama proyek **Sistem Informasi dan Statistik UMKM Ayamo** dikelola secara terpusat melalui **Lark Base** serta dilengkapi dokumen perencanaan dan spesifikasi teknis di repositori ini.

## 1. Project Control Utama (Lark Base)

Seluruh jadwal WBS, papan sprint, alokasi sumber daya, estimasi biaya, dan manajemen risiko dikelola pada tautan berikut:

- **Lark Base Proyek Ayamo:** [Buka Lark Base Proyek Ayamo](https://zjpwcuecoylf.jp.larksuite.com/base/Zl4qbsdyeaYoJwsvF6zjJ24Cp5b?from=from_copylink)

| Tabel / View di Lark Base | Isi & Fungsi |
| --- | --- |
| **Master Schedule** | Aktivitas WBS (`1.1`–`9.3`), tanggal mulai/selesai, dependensi, milestone, PIC, dan status |
| **Sprint 1 sampai Sprint 10** | Pembagian pekerjaan mingguan (24 September – 2 Desember 2026) |
| **Sprint Board** | Papan Kanban (*Backlog*, *To Do*, *In Progress*, *Review*, *Blocked*, dan *Done*) |
| **Resource and Effort** | Pembagian peran 4 anggota tim serta alokasi manday (total `134,50` manday) |
| **Project Cost** | Rekapitulasi estimasi biaya tenaga kerja, layanan, operasional, dan cadangan |
| **Risk Register** | Daftar risiko proyek, skor (*likelihood × impact*), strategi mitigasi, dan pemilik risiko |

---

## 2. Dokumen & Artefak Perencanaan di Repositori

| Dokumen / Berkas | Lokasi | Ringkasan Isi |
| --- | --- | --- |
| **Rencana Pengelolaan Proyek** | [`docs/project-management-output.md`](../../project-management-output.md) | Kalender 10 minggu, daftar aktivitas WBS, milestone, RACI, estimasi biaya, dan risk register |
| **Gantt Chart Penjadwalan** | [`docs/gantt_chart_proyek_ayamo.png`](../../gantt_chart_proyek_ayamo.png) | Visualisasi jadwal 10 sprint dan 34 aktivitas WBS |
| **Roadmap 10 Minggu** | [`plan/roadmap-umkm-ayamo.md`](../../../plan/roadmap-umkm-ayamo.md) | Sasaran tiap sprint, *exit criteria*, milestone, dan aturan pelaksanaan sprint |
| **Spesifikasi Fitur & Modul** | [`docs/requirements/features-and-modules.md`](../../requirements/features-and-modules.md) | Cakupan kebutuhan fungsional pelanggan, kasir POS, produk/stok, dan laporan |
| **Perancangan Basis Data** | [`docs/requirements/database.md`](../../requirements/database.md) | ERD, struktur tabel, relasi aplikasi, dan integritas stok atomik |
| **Arsitektur & Konvensi** | [`docs/requirements/architecture.md`](../../requirements/architecture.md) · [`standards-and-conventions.md`](../../requirements/standards-and-conventions.md) | Rancangan arsitektur sistem, keamanan, serta standar pengembangan |
