# Product Requirements Document (PRD)
**Project Name:** Sistem Manajemen Basecamp Pendakian  
**Platform:** Web Application (Laravel 11, Blade, Alpine.js, Tailwind CSS)  
**Target Users:** Admin & Penjaga Basecamp  

## 1. Objective
Membangun sistem *Point of Sales* (POS) untuk pencatatan registrasi pendaki, pengelolaan barang bawaan (sampah), dan proses *check-out* yang terintegrasi dengan sistem denda. Sistem beroperasi di lingkungan meja jaga (*basecamp*) dengan interaktivitas tinggi menggunakan Alpine.js tanpa *page reload*.

## 2. User Roles & Permissions
- **Admin:** Memiliki kendali penuh. Mengatur master data form dinamis, master barang, mengelola data terhapus (Trash & Restore), dan memantau riwayat aktivitas (Activity Log).
- **Penjaga:** Eksekutor lapangan. Mendaftarkan pendaki, mengecek barang bawaan (termasuk barang tambahan di luar master), dan memproses pendaki turun beserta verifikasi denda jika terjadi pelanggaran logistik.

## 3. Core Features
### 3.1. Custom Authentication & UI
- Login menggunakan Laravel Breeze, namun UI/UX dirombak total secara kustom (modern dan mobile-responsive). Tampilan Admin Panel dibuat elegan dan responsif.

### 3.2. Dynamic Registration & Auto-Complete (Alpine.js)
- Penjaga mengisi nomor telepon pendaki. Jika data nomor telepon sudah ada di database, sistem otomatis mengisi (*auto-complete*) data yang pernah tersimpan menggunakan *fetch/axios*.
- Penambahan baris (*row*) rombongan dilakukan secara dinamis dengan Alpine.js. Form di-*generate* berdasarkan master `kolom_pendaki`.

### 3.3. Logistics & Custom Equipments
- Penjaga mendata barang bawaan berdasarkan `master_barang_bawaan`.
- Tersedia fitur untuk menambah "Barang Tambahan" (custom) secara dinamis menggunakan Alpine.js jika pendaki membawa logistik di luar daftar master.

### 3.4. Check-out & Fines (Sistem Denda)
- Saat pendaki melapor turun, penjaga memvalidasi kesesuaian anggota kelompok dan kesesuaian `jumlah_bawa` vs `jumlah_turun` pada logistik.
- Jika terdapat ketidaksesuaian barang bawaan, sistem mewajibkan penjaga mengisi `nominal_denda` dan mengunggah lampiran `foto_bukti_denda`.

### 3.5. System Integrity & Security
- **Soft Deletes:** Semua data inti bisa dipulihkan atau dihapus permanen oleh Admin dari menu *Trash*.
- **Activity Log:** Setiap tindakan pengguna dicatat secara otomatis, mendetail, dan aman menggunakan package `spatie/laravel-activitylog`.
- **Database Transactions:** Semua proses *submit* data kompleks dibungkus dalam `DB::transaction()` untuk mencegah kebocoran/kerusakan data.