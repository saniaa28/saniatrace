# Laporan Penggunaan AI dalam Pengerjaan Projek SaniaTrace
**Mata Kuliah:** Pemrograman Web 2 (UAS)  
**Kelompok Kasus:** Kelompok A (Rute Kargo Asia Tenggara – Eropa, Threshold Delay: 12 Jam)  
**Tautan Projek:** https://saniatrace-production.up.railway.app  
**Repositori GitHub:** https://github.com/saniaa28/saniatrace  

---

### 1. Pendahuluan
Dalam menyelesaikan tugas akhir mata kuliah Pemrograman Web 2 ini, saya membangun aplikasi pelacakan pengiriman kontainer dan kargo internasional bernama **SaniaTrace**. 

Dalam proses pengerjaannya dari awal sampai aplikasi ini berhasil online di internet, saya memanfaatkan dua tools AI, yaitu **Google Gemini** dan **Google Antigravity**, dengan pembagian fungsi yang jelas: Gemini untuk merancang alur dan menyusun prompt, sedangkan Antigravity untuk seluruh proses teknis pengerjaannya.

---

### 2. Pembagian Peran AI yang Saya Gunakan

#### 🔹 1. Google Gemini (Perancang Alur & Pembuat Prompt)
Peran Gemini difokuskan pada tahap konseptual awal:
* **Mencari Alur Sistem:** Membantu saya memahami alur logistik pelayaran internasional (dari pembuatan pesanan, kargo naik ke kapal, kemungkinan kendala di pelabuhan seperti *customs hold* atau badai laut, hingga kargo tiba di tujuan).
* **Menyusun Prompt:** Membantu saya merangkai kata-kata instruksi (*prompt*) yang runut dan jelas sebelum saya masukkan ke Antigravity, agar pengerjaan teknisnya terarah dan tidak salah paham.

#### 🔹 2. Google Antigravity (Pengerjaan Teknis Seluruh Projek)
Google Antigravity saya gunakan untuk hampir semua aspek teknis pengembangan sistem, antara lain:
* **Membuat Kode Projek:** Membantu pembuatan struktur backend Laravel 12, tabel-tabel migrasi database relasional khusus pelayaran laut (Ocean Freight), Controller, Service classes, dan tampilan antarmuka (UI) menggunakan Tailwind CSS, Dark Smoked Liquid Glass, dan Leaflet.js.
* **Memperbaiki Eror (*Troubleshooting*):** Memperbaiki berbagai kendala teknis saat proses koding dan deploy, seperti menyelesaikan eror *502 Bad Gateway* di Railway, memperbaiki tampilan CSS yang sempat tidak terbaca akibat masalah SSL HTTPS, dan sinkronisasi notifikasi.
* **Konfigurasi Lingkungan & Cloud Deployment:** Membantu penulisan file *Dockerfile*, setup variabel *environment* di Railway, menghubungkan repositori GitHub, hingga aplikasi bisa diakses secara publik.
* **Menjalankan Pengujian (*Testing*):** Membantu menjalankan pengujian otomatis (*automated tests*) untuk memastikan tidak ada fitur atau logika yang patah.

---

### 3. Alur Pengerjaan Praktis yang Saya Jalankan

```text
Kebutuhan Tugas UAS dari Dosen
             ⬇️
1. Konsultasi Alur & Susun Prompt di Google Gemini
             ⬇️
2. Berikan Prompt ke Google Antigravity untuk Mengerjakan
   (Membuat kode, memperbaiki eror, setup database, styling UI, hingga deploy)
             ⬇️
3. Uji Coba Manual & Pengecekan Hasil oleh Saya Sendiri di Browser
```

---

### 4. Peran dan Pengawasan Saya sebagai Mahasiswa
Walaupun pengerjaan teknis sangat dibantu oleh Antigravity dan Gemini:
1. **Pengarah dan Pengambil Keputusan:** Saya yang menentukan batasan tugas, seperti memastikan kriteria khusus Kelompok A (ambang batas keterlambatan 12 jam) diterapkan dengan benar.
2. **Pengujian Nyata di Browser:** Saya menguji langsung semua alur di web yang sudah online (mencoba fitur lacak kargo publik, login sebagai Admin, membuat kendala kargo sebagai Operator, dan mengecek kotak masuk notifikasi di akun Customer).
3. **Pemahaman Sistem:** Saya mempelajari bagaimana sistem bekerja sehingga siap mendemokan dan menjawab pertanyaan dosen saat presentasi.

---

### 5. Kesimpulan
Dengan memanfaatkan Google Gemini untuk merumuskan alur serta prompt, dan Google Antigravity untuk mengeksekusi seluruh pembuatan kode, perbaikan eror, dan deployment, saya dapat menyelesaikan projek web full-stack yang cukup kompleks ini hingga benar-benar online dan berfungsi dengan baik.
