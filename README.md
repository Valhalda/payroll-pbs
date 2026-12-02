# Employee Payroll Management System — PT. Putra Bangsa Sejati

Aplikasi manajemen penggajian berbasis **PHP Native (MVC Modular)** dan **MySQL (PDO)** untuk dijalankan pada **XAMPP Windows**.

## Persyaratan Lingkungan (XAMPP Windows)
- XAMPP dengan PHP `>= 8.1` (ekstensi `pdo_mysql`, `json`, `mbstring`, `fileinfo`, `gd` aktif).
- MySQL / MariaDB aktif.
- Apache `mod_rewrite` aktif (default aktif pada XAMPP).
- Composer (`phpoffice/phpspreadsheet` sudah digunakan untuk impor absensi Excel `.xlsx`; impor `.csv` tetap berjalan native walaupun tanpa Composer).

## Cara Menjalankan di XAMPP Windows

### A. Instalasi Baru (Belum Pernah Import Database Sebelumnya)
1. Salin folder `payroll-pbs` ke `C:\xampp\htdocs\payroll-pbs`.
2. Nyalakan modul **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`) atau MySQL CLI, lalu impor secara berurutan:
   - `database/schema.sql` (sudah tersinkronisasi penuh hingga Phase 5).
   - `database/seed.sql` (mengisi divisi, 3 akun uji, komponen gaji dasar, kebijakan awal, dan contoh periode).

### B. Update Database ke Phase 5 (Database `payroll_pbs` Sudah Ada)
Jika Anda sudah mengimpor database dari Phase 2, Phase 3, atau Phase 4, **jangan menjalankan ulang `schema.sql`** yang menimpa data, melainkan jalankan file migration yang belum dijalankan secara berurutan:
1. Backup database terlebih dahulu (disarankan).
2. Jika berasal dari Phase 2, jalankan lebih dulu `database/migrations/2026_12_phase3_employees.sql`.
3. Jika belum menjalankan migration Phase 4, jalankan `database/migrations/2026_12_phase4_salary_policies.sql`.
4. Untuk memperbarui dari Phase 4 ke **Phase 5**, jalankan `database/migrations/2026_12_phase5_operational.sql` melalui **phpMyAdmin -> pilih database `payroll_pbs` -> Import** atau melalui XAMPP Shell:
   ```bat
   mysql -u root payroll_pbs < C:\xampp\htdocs\payroll-pbs\database\migrations\2026_12_phase5_operational.sql
   ```
5. Seluruh migration bersifat **idempoten** (aman dijalankan ulang tanpa menimpa atau menghapus data lama).
6. Pastikan folder `storage/uploads/spd/` memiliki izin tulis untuk lampiran bukti SPD.

### C. Akses & Verifikasi
1. Periksa `config/database.php` (default host `127.0.0.1`, dbname `payroll_pbs`, username `root`, password kosong sesuai default XAMPP).
2. Jika ingin mengimpor absensi format `.xlsx`, jalankan `composer install` di `C:\xampp\htdocs\payroll-pbs` (untuk file `.csv` langsung berfungsi tanpa langkah ini).
3. Buka browser dan akses:
   - `http://localhost/payroll-pbs/public/`
4. Jalankan skrip verifikasi CLI di XAMPP Shell:
   ```bat
   cd C:\xampp\htdocs\payroll-pbs
   php tests\phase2_verify.php
   php tests\phase3_verify.php
   php tests\phase4_verify.php
   php tests\phase5_verify.php
   ```

## Modul yang Sudah Tersedia (Hingga Phase 5)
- **Phase 2:** Autentikasi, Role & Division Scope (`INTERIOR`, `EKSTERIOR`, `DIREKTUR`), CSRF, Audit Logs.
- **Phase 3:** Master Data Karyawan, Dokumen/Foto, Status Kontrak (`PKWT`/`PKWTT`), Pengarsipan Non-Destruktif, Rekening Bank Karyawan.
- **Phase 4:** Master Komponen Gaji Scoped (`GLOBAL` / `DIV_1` / `DIV_2`), Penetapan & Histori Versi Komponen Gaji Karyawan, Kebijakan Payroll + Histori Append-Only, Simulasi Gaji Non-Persisting.
- **Phase 5 (Operasional Payroll):**
  - **Periode Kerja (`/payroll-periods`):** Pembuatan periode, koreksi periode `OPEN` beralasan, validasi kesiapan penutupan (`CLOSED`), penguncian record, dan pembukaan ulang oleh Direktur.
  - **Absensi Karyawan (`/attendance`):** Pencatatan harian (`HADIR`, `IZIN`, `SAKIT`, `CUTI`, `TIDAK_HADIR`), sinkronisasi otomatis ke rekap periode `attendance`, koreksi dengan snapshot sebelum/sesudah, dan impor batch `.csv`/`.xlsx` yang atomik.
  - **Keterlambatan & Ketidakhadiran (`/late-absence`):** Pencegahan double-counting dengan Absensi Harian dan shift, alur `DRAFT -> SUBMITTED -> APPROVED/REJECTED`, tanpa menghitung potongan final di Phase 5.
  - **Lembur Karyawan (`/overtime`):** Lembur normal & lintas tengah malam (`is_overnight`), validasi overlap rentang datetime, estimasi referensi berbasis Kebijakan Phase 4.
  - **SPD — Perjalanan Dinas (`/spd`):** Pengajuan `REIMBURSE` / `ADVANCE` (`ADVANCE` dikunci ke saluran `SEPARATE`), pencairan uang muka, LPJ / Settlement (`SPD_GANTUNGAN` vs `SPD_REIMBURSE`), pembayaran terpisah & reversal/cancel non-destruktif, serta unduh bukti terotorisasi.
  - **Kasbon Karyawan (`/loans`):** Pengaturan & kontrol plafon per karyawan, pengajuan & jadwal angsuran lintas periode masa depan (`due_year`/`due_month` dengan `payroll_period_id` opsional), pencairan ke ledger append-only (`loan_ledger` + `payment_transactions`), serta pembayaran cicilan manual.

## Akun Uji Sementara (Lingkungan Lokal)

| Role | Divisi | Username | Password Sementara |
| :--- | :--- | :--- | :--- |
| `INTERIOR` | Divisi Interior | `interior_admin` | `Interior@2026` |
| `EKSTERIOR` | Divisi Eksterior | `eksterior_admin` | `Eksterior@2026` |
| `DIREKTUR` | Seluruh Perusahaan | `direktur_pbs` | `Direktur@2026` |

> **Catatan Keamanan:** Seluruh password pada `database/seed.sql` disimpan menggunakan hash Bcrypt (bukan teks biasa). Segera ubah password melalui menu **Profil & Password** sebelum penggunaan di lingkungan operasional.
