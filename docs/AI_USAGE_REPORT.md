# LAPORAN PENGGUNAAN ARTIFICIAL INTELLIGENCE (AI)
## PENGEMBANGAN SISTEM SANIATRACE (GLOBAL SHIPMENT VISIBILITY & TRACKING)
**Mata Kuliah:** Pemrograman Web 2 — Ujian Akhir Semester (UAS)  
**Kelompok Studi Kasus:** Kelompok A (Rute Asia Tenggara &rarr; Eropa, Ambang Batas Delay 12 Jam)  
**Tautan Live Deployment:** [https://saniatrace-production.up.railway.app](https://saniatrace-production.up.railway.app)  
**Repositori GitHub:** [https://github.com/saniaa28/saniatrace](https://github.com/saniaa28/saniatrace)  

---

### 1. Ringkasan Eksekutif & Pernyataan Integritas Akademik
Dalam rangka memenuhi prinsip transparansi akademik dan keterbukaan metodologi pengembangan perangkat lunak modern, laporan ini mendokumentasikan pemanfaatan teknologi **Artificial Intelligence (AI)** selama proses perancangan, pengembangan, pengujian, hingga tahap *deployment* aplikasi **SaniaTrace**.

Pemanfaatan AI dalam proyek ini diposisikan sebagai **Intelligent Pair Programmer & Architectural Co-Pilot** di bawah kendali penuh mahasiswa (*Human-in-the-Loop*). Seluruh rancangan arsitektur, pemilihan dependensi, validasi logika bisnis kelogistikan, serta penyelesaian masalah (*troubleshooting*) ditinjau, diuji, dan divalidasi langsung oleh pengembang.

---

### 2. Alat AI yang Digunakan (*Tools & Platforms*)

| Nama Alat AI | Pengembang / Penyedia | Model / Lingkungan | Peran Utama dalam Proyek |
| :--- | :--- | :--- | :--- |
| **Google Antigravity** | Google DeepMind | Advanced Agentic Coding Assistant | - Eksekusi & navigasi basis kode Laravel 11<br>- Manajemen migrasi database & seeders kompleks<br>- Otomatisasi pengujian (*Automated Testing*: 80 tests)<br>- Orkestrasi *Docker & Cloud Deployment* (Railway)<br>- *Debugging* runtime lingkungan lokal & cloud |
| **Google Gemini** | Google | Multimodal Large Language Model | - Riset domain bisnis logistik maritim internasional<br>- Penentuan koordinat rute maritim (Selat Malaka &rarr; Suez &rarr; Rotterdam)<br>- Perancangan struktur tata kelola peran (*Role-Based Access Control*)<br>- Konsultasi sintaks Tailwind CSS & interaktivitas Alpine.js |

---

### 3. Matriks Pemanfaatan AI Berdasarkan Fase Pengembangan

```mermaid
flowchart TD
    A["1. Inisiasi & Riset Domain<br>(Google Gemini)"] --> B["2. Perancangan Skema & Arsitektur<br>(Gemini + Antigravity)"]
    B --> C["3. Implementasi Kode Backend & Frontend<br>(Antigravity Agent)"]
    C --> D["4. Pengujian Otomatis & QA<br>(Antigravity Testing Suite)"]
    D --> E["5. Dockerizing & Cloud Deployment<br>(Antigravity + Railway)"]
    E --> F["6. Validasi & Pengawasan Manusia<br>(Mahasiswa / Human-in-the-Loop)"]
```

#### A. Fase Perencanaan & Analisis Kebutuhan
* **AI yang Digunakan:** Google Gemini
* **Aktivitas:**
  * Merumuskan spesifikasi teknis untuk studi kasus logistik **Kelompok A (Asia Tenggara &rarr; Eropa)**.
  * Menetapkan aturan bisnis ambang batas keterlambatan (*Delay Threshold*) sebesar **12 jam** sesuai pedoman UAS.
  * Menyusun skema titik pelabuhan dan bandara dunia (*Tanjung Priok, Port of Singapore, Port of Rotterdam, Hamburg, Frankfurt Airport, Soekarno-Hatta*).
* **Kontribusi Mahasiswa:** Mengarahkan kebutuhan spesifik tugas dosen, memvalidasi aturan SLA 12 jam, dan menentukan identitas merek sistem (SaniaTrace).

#### B. Fase Rekayasa Backend & Basis Data
* **AI yang Digunakan:** Google Antigravity & Google Gemini
* **Aktivitas:**
  * Membantu penulisan migrasi skema database relasional (MySQL 8.0) yang mencakup 9 tabel inti (`users`, `carriers`, `locations`, `warehouses`, `shipments`, `shipment_items`, `tracking_events`, `shipment_exceptions`, `notifications`, `audit_logs`).
  * Mengonstruksi pola *Service Repository / Service Classes* (`ShipmentService`, `TrackingService`, `ExceptionService`, `NotificationService`, `AuditService`) untuk memastikan kode bersih (*Clean Architecture*).
* **Kontribusi Mahasiswa:** Melakukan pengujian alur relasi Eloquent ORM, menentukan hak akses per-role (*Admin, Operator, Customer*), dan memastikan integritas data.

#### C. Fase Antarmuka Pengguna (UI/UX)
* **AI yang Digunakan:** Google Antigravity & Google Gemini
* **Aktivitas:**
  * Membantu pembuatan komponen Blade modern dengan Tailwind CSS versi korporat (palet warna *Midnight Slate, Royal Blue, Emerald Green, Coral Red*).
  * Membantu integrasi pustaka pemetaan Leaflet.js untuk visualisasi rute interaktif kapal kargo dan penerbangan udara.
* **Kontribusi Mahasiswa:** Mengatur tata letak halaman agar intuitif dan mudah dipresentasikan, merapikan tampilan kartu login terpusat, dan menyederhanakan formulir input bagi operator.

#### D. Fase Otomatisasi Pengujian (*Testing & QA*)
* **AI yang Digunakan:** Google Antigravity
* **Aktivitas:**
  * Mengotomatisasi eksekusi pengujian PHPUnit (`php artisan test`).
  * Memastikan seluruh 80 pengujian fitur dan unit (*Feature & Unit Tests*) dengan 800 assertions berjalan **100% lolos (Green)** tanpa kegagalan.
* **Kontribusi Mahasiswa:** Memverifikasi skenario pengujian otorisasi privasi pelanggan (Customer tidak dapat melihat atau mengedit kargo milik customer lain).

#### E. Fase Deployment & Pemecahan Masalah Cloud (*Troubleshooting*)
* **AI yang Digunakan:** Google Antigravity
* **Aktivitas & Studi Kasus Masalah Nyata yang Dipecahkan:**
  1. **Solusi Error 502 Bad Gateway:** Mendiagnosis container Docker di Railway yang awalnya menjalankan `php-fpm` di port 9000, lalu mengonversinya menjadi `php artisan serve --port=8080` pada Alpine Linux CLI image yang stabil.
  2. **Solusi Mixed-Content SSL (CSS/JS Unstyled):** Menganalisis terminasi SSL reverse proxy cloud Railway dan menambahkan konfigurasi `$middleware->trustProxies(at: '*')` serta `URL::forceScheme('https')` di `AppServiceProvider.php` agar seluruh aset CSS Tailwind termuat aman via HTTPS.
  3. **Solusi Sinkronisasi Event Notifikasi:** Mengidentifikasi hubungan isolasi data peran akun pelanggan (*Customer-Centric*) pada pengujian simulasi notifikasi cuaca buruk.

---

### 4. Batasan AI & Peran Sentral Mahasiswa (*Human Oversight*)
1. **Verifikasi Kritis Kode:** Kode yang dihasilkan AI tidak pernah diterima secara mentah; setiap baris kode diuji dan disesuaikan dengan standar kurikulum Pemrograman Web 2.
2. **Kepatuhan Regulasi Tugas:** Aturan 12 jam toleransi keterlambatan Kelompok A dijaga secara ketat oleh mahasiswa melalui pengawasan konfigurasi `.env` dan logika model.
3. **Penyelarasan Pengalaman Pengguna:** Mahasiswa secara langsung menguji fungsionalitas tombol, navigasi menu, dan responsivitas layar pada berbagai ukuran resolusi browser.

---

### 5. Kesimpulan
Integrasi Google Antigravity dan Google Gemini membuktikan bahwa pemanfaatan AI yang bertanggung jawab mampu meningkatkan efisiensi pengembangan perangkat lunak tingkat korporat secara terukur, mempercepat deteksi *bug*, serta membantu perancangan arsitektur sistem logistik yang tangguh, modular, dan siap digunakan (*production-ready*).
