**LAPORAN PRAKTIKUM III**

**PEMROGRAMAN WEB**

**Gilbransyah 223 280 058**

**LABORATORIUM TEKNIK INFORMATIKA**

**FAKULTAS TEKNIK**

**UNIVERSITAS MUHAMMADIYAH PAREPARE**

**2025**

# PROJEK DOKUMEN

## BAB 1 PENDAHULUAN

### TUJUAN PRAKTIKUM

Setelah menyelesaikan modul ini diharapkan mahasiswa akan mampu:

1.  Membuat aplikasi website menggunakan Laravel 11.
2.  Membuat Routing dan View.
3.  Mengelola tampilan dengan Layout dan Komponen.
4.  Manajemen logic menggunakan Controller.
5.  Membuat Model untuk sistem database.
6.  Mengimplementasikan CRUD.
7.  Mengimplementasikan autentifikasi sistem login dengan role-based access.

### DESKRIPSI PROJEK

**Lab Praktikum UMPAR** adalah Sistem Informasi Laboratorium Praktikum berbasis web yang dirancang untuk mengelola seluruh aktivitas praktikum di Universitas Muhammadiyah Parepare.

**Latar Belakang:**
Pengelolaan praktikum di laboratorium kampus seringkali menghadapi tantangan dalam hal administrasi pendaftaran mahasiswa, penjadwalan, pencatatan kehadiran, dan pengelolaan nilai yang masih dilakukan secara manual. Hal ini menyebabkan ketidakefisienan waktu dan potensi kesalahan data.

**Permasalahan:**
1. Proses pendaftaran praktikum yang rumit dan memakan waktu
2. Kesulitan dalam pengelolaan jadwal praktikum
3. Pencatatan absensi manual yang rentan kesalahan
4. Penyimpanan dan distribusi modul yang tidak terintegrasi
5. Monitoring nilai praktikum yang tidak real-time

**Tujuan:**
1. Memudahkan mahasiswa dalam mendaftar praktikum secara online
2. Mengotomatisasi pengelolaan jadwal dan ruangan laboratorium
3. Menyediakan sistem absensi digital yang akurat
4. Memfasilitasi instruktur dalam mengelola kelas dan penilaian
5. Memberikan transparansi nilai dan progress praktikum kepada mahasiswa

**Penyelesaian Masalah:**
Aplikasi berbasis web dengan arsitektur MVC menggunakan framework Laravel, dilengkapi sistem autentikasi multi-role (Admin, Instruktur, Mahasiswa), fitur CRUD untuk seluruh entitas, dan dashboard terpisah untuk setiap role.

### TEKNOLOGI PENGEMBANGAN

| Layer | Teknologi |
| --- | --- |
| Sistem Operasi | Windows 11 |
| Bahasa Pemrograman | PHP 8.2+ |
| DBMS | SQLite / MySQL 8.0+ |
| Framework | Laravel 11.x |
| Frontend | Blade Templates + Vanilla CSS |
| Build Tool | Vite 5.x |
| Icons | Font Awesome 6.x |
| Fonts | Inter (Google Fonts) |

## BAB 2 RANCANGAN APLIKASI

### KONFIGURASI

| **PROPERTI** | **VALUE** |
| --- | --- |
| APP_NAME | Lab Praktikum UMPAR |
| DB_CONNECTION | sqlite |
| SESSION_DRIVER | database |
| CACHE_STORE | database |
| QUEUE_CONNECTION | database |

### FITUR

Aplikasi ini menggunakan tiga jenis user yaitu Admin, Instruktur, dan Mahasiswa, dengan pembagian fitur-fitur sebagai berikut:

**Fitur Admin:**
1. Melihat statistik dashboard (total peserta, instruktur, jadwal, dll)
2. Mengelola data peserta (CRUD + Import/Export Excel/PDF)
3. Mengelola data instruktur (CRUD)
4. Mengelola data praktikum (CRUD)
5. Mengelola data kelas (CRUD)
6. Mengelola data ruangan (CRUD)
7. Mengelola periode pendaftaran (CRUD)
8. Mengelola jadwal praktikum (CRUD + Export PDF)
9. Verifikasi pendaftaran mahasiswa (Approve/Reject)
10. Melihat laporan absensi (Export)
11. Generate dan cetak sertifikat

**Fitur Instruktur:**
1. Melihat dashboard statistik kelas yang diampu
2. Mengelola absensi per sesi praktikum
3. Melihat statistik kehadiran mahasiswa
4. Menginput dan mengedit nilai praktikum
5. Upload dan mengelola modul praktikum (PDF)

**Fitur Mahasiswa:**
1. Melihat dashboard status praktikum
2. Mendaftar praktikum (upload KRS)
3. Melihat riwayat pendaftaran
4. Melihat jadwal praktikum yang diikuti (Export PDF)
5. Download modul praktikum
6. Melihat dan mencetak kartu kontrol (Export PDF)
7. Melihat nilai praktikum
8. Melihat dan mencetak sertifikat kelulusan

### DESAIN ROUTE

**Route Authentication:**

| **URI** | **METODE** | **NAMA** | **DESKRIPSI** |
| --- | --- | --- | --- |
| / | GET | home | Landing page |
| /login | GET | login | Halaman login |
| /login | POST | login | Proses login |
| /register | GET | register | Halaman registrasi mahasiswa |
| /register | POST | register | Proses registrasi |
| /logout | POST | logout | Proses logout |
| /verifikasi/sertifikat/{kode} | GET | verifikasi.check | Verifikasi sertifikat publik |

**Route Admin (`/admin`):**

| **URI** | **METODE** | **NAMA** | **DESKRIPSI** |
| --- | --- | --- | --- |
| /dashboard | GET | admin.dashboard | Dashboard admin |
| /peserta | GET | admin.peserta.index | List peserta |
| /peserta/export | GET | admin.peserta.export | Export Excel peserta |
| /peserta/export-pdf | GET | admin.peserta.export-pdf | Export PDF peserta |
| /peserta/create | GET | admin.peserta.create | Form tambah peserta |
| /peserta | POST | admin.peserta.store | Simpan peserta baru |
| /peserta/{id} | GET | admin.peserta.show | Detail peserta |
| /peserta/{id}/edit | GET | admin.peserta.edit | Form edit peserta |
| /peserta/{id} | PUT | admin.peserta.update | Update peserta |
| /peserta/{id} | DELETE | admin.peserta.destroy | Hapus peserta |
| /instruktur | RESOURCE | admin.instruktur.* | CRUD Instruktur |
| /praktikum | RESOURCE | admin.praktikum.* | CRUD Praktikum |
| /kelas | RESOURCE | admin.kelas.* | CRUD Kelas |
| /ruangan | RESOURCE | admin.ruangan.* | CRUD Ruangan |
| /periode | RESOURCE | admin.periode.* | CRUD Periode |
| /jadwal | RESOURCE | admin.jadwal.* | CRUD Jadwal |
| /jadwal/export-pdf | GET | admin.jadwal.export-pdf | Export PDF jadwal |
| /pendaftaran | GET | admin.pendaftaran.index | List pendaftaran |
| /pendaftaran/{id} | GET | admin.pendaftaran.show | Detail pendaftaran |
| /pendaftaran/{id}/status | PATCH | admin.pendaftaran.status | Update status pendaftaran |
| /absensi | GET | admin.absensi.index | Laporan absensi |
| /absensi/sesi/{sesi} | GET | admin.absensi.show | Detail absensi sesi |
| /absensi/export | GET | admin.absensi.export | Export absensi |
| /sertifikat/{id}/print | GET | admin.sertifikat.print | Cetak sertifikat |

**Route Instruktur (`/instruktur`):**

| **URI** | **METODE** | **NAMA** | **DESKRIPSI** |
| --- | --- | --- | --- |
| /dashboard | GET | instruktur.dashboard | Dashboard instruktur |
| /absensi | GET | instruktur.absensi.index | List jadwal absensi |
| /absensi/jadwal/{jadwal} | GET | instruktur.absensi.sesi | List sesi absensi |
| /absensi/jadwal/{jadwal}/create | GET | instruktur.absensi.create-sesi | Form buat sesi baru |
| /absensi/jadwal/{jadwal}/store | POST | instruktur.absensi.store-sesi | Simpan sesi baru |
| /absensi/sesi/{sesi}/absen | GET | instruktur.absensi.absen | Form input absensi |
| /absensi/sesi/{sesi}/absen | POST | instruktur.absensi.store-absen | Simpan absensi |
| /absensi/jadwal/{jadwal}/statistik | GET | instruktur.absensi.statistik | Statistik kehadiran |
| /nilai | GET | instruktur.nilai.index | List jadwal nilai |
| /nilai/jadwal/{jadwal} | GET | instruktur.nilai.show | Detail nilai kelas |
| /nilai/jadwal/{jadwal}/edit | GET | instruktur.nilai.edit | Form edit nilai |
| /nilai/jadwal/{jadwal} | PUT | instruktur.nilai.update | Update nilai |
| /modul | GET | instruktur.modul.index | List modul |
| /modul/jadwal/{jadwal} | GET | instruktur.modul.show | Detail modul jadwal |
| /modul/jadwal/{jadwal}/create | GET | instruktur.modul.create | Form upload modul |
| /modul/jadwal/{jadwal} | POST | instruktur.modul.store | Simpan modul |
| /modul/{modul}/download | GET | instruktur.modul.download | Download modul |
| /modul/{modul} | DELETE | instruktur.modul.destroy | Hapus modul |

**Route Mahasiswa (`/mahasiswa`):**

| **URI** | **METODE** | **NAMA** | **DESKRIPSI** |
| --- | --- | --- | --- |
| /dashboard | GET | mahasiswa.dashboard | Dashboard mahasiswa |
| /pendaftaran | GET | mahasiswa.pendaftaran.index | Riwayat pendaftaran |
| /pendaftaran/create | GET | mahasiswa.pendaftaran.create | Form daftar praktikum |
| /pendaftaran | POST | mahasiswa.pendaftaran.store | Submit pendaftaran |
| /pendaftaran/{pendaftaran} | GET | mahasiswa.pendaftaran.show | Detail pendaftaran |
| /jadwal | GET | mahasiswa.jadwal.index | Jadwal praktikum |
| /jadwal/{jadwal} | GET | mahasiswa.jadwal.show | Detail jadwal |
| /jadwal/export-pdf | GET | mahasiswa.jadwal.export-pdf | Export PDF jadwal |
| /modul/{modul}/download | GET | mahasiswa.modul.download | Download modul |
| /kartu-kontrol | GET | mahasiswa.kartu-kontrol.index | List kartu kontrol |
| /kartu-kontrol/{pendaftaran}/{jadwal?} | GET | mahasiswa.kartu-kontrol.show | Detail kartu kontrol |
| /kartu-kontrol/{pendaftaran}/{jadwal}/pdf | GET | mahasiswa.kartu-kontrol.pdf | Export PDF kartu kontrol |
| /sertifikat | GET | mahasiswa.sertifikat.index | List sertifikat |
| /sertifikat/{id}/print | GET | mahasiswa.sertifikat.print | Cetak sertifikat |

### DESAIN HALAMAN

1. **Welcome/Landing Page** - Halaman utama dengan animasi gradient background dan glassmorphism UI
2. **Login** - Halaman login untuk semua role
3. **Register** - Halaman registrasi khusus mahasiswa
4. **Admin Dashboard** - Statistik overview dan quick actions
5. **Admin - Manajemen Peserta** - Tabel peserta dengan filter, search, export
6. **Admin - Manajemen Instruktur** - CRUD data instruktur
7. **Admin - Manajemen Praktikum** - CRUD mata praktikum
8. **Admin - Manajemen Kelas** - CRUD kelas praktikum
9. **Admin - Manajemen Ruangan** - CRUD ruangan/laboratorium
10. **Admin - Manajemen Periode** - CRUD periode pendaftaran
11. **Admin - Manajemen Jadwal** - CRUD jadwal praktikum
12. **Admin - Verifikasi Pendaftaran** - Approve/reject pendaftaran
13. **Admin - Laporan Absensi** - Monitoring kehadiran
14. **Instruktur Dashboard** - Overview kelas yang diampu
15. **Instruktur - Input Absensi** - Form input kehadiran per sesi
16. **Instruktur - Input Nilai** - Form input/edit nilai
17. **Instruktur - Upload Modul** - Form upload materi PDF
18. **Mahasiswa Dashboard** - Status pendaftaran dan statistik
19. **Mahasiswa - Pendaftaran** - Form daftar praktikum dengan upload KRS
20. **Mahasiswa - Jadwal** - Jadwal praktikum yang diikuti
21. **Mahasiswa - Kartu Kontrol** - Kartu kontrol digital dengan export PDF
22. **Mahasiswa - Sertifikat** - List dan cetak sertifikat
23. **Verifikasi Sertifikat** - Halaman publik verifikasi QR code sertifikat

### DESAIN CONTROLLER

**Authentication Controllers:**

| **URI** | **METODE** | **CONTROLLER** | **FUNCTION** |
| --- | --- | --- | --- |
| /login | GET | Auth\LoginController | showLoginForm |
| /login | POST | Auth\LoginController | login |
| /logout | POST | Auth\LoginController | logout |
| /register | GET | Auth\RegisterController | showRegistrationForm |
| /register | POST | Auth\RegisterController | register |

**Admin Controllers:**

| **URI** | **METODE** | **CONTROLLER** | **FUNCTION** |
| --- | --- | --- | --- |
| /admin/dashboard | GET | Admin\DashboardController | index |
| /admin/peserta | GET | Admin\PesertaController | index |
| /admin/peserta/export | GET | Admin\PesertaController | export |
| /admin/peserta/export-pdf | GET | Admin\PesertaController | exportPdf |
| /admin/peserta/create | GET | Admin\PesertaController | create |
| /admin/peserta | POST | Admin\PesertaController | store |
| /admin/peserta/{id} | GET | Admin\PesertaController | show |
| /admin/peserta/{id}/edit | GET | Admin\PesertaController | edit |
| /admin/peserta/{id} | PUT | Admin\PesertaController | update |
| /admin/peserta/{id} | DELETE | Admin\PesertaController | destroy |
| /admin/instruktur/* | RESOURCE | Admin\InstrukturController | index, create, store, show, edit, update, destroy |
| /admin/praktikum/* | RESOURCE | Admin\PraktikumController | index, create, store, show, edit, update, destroy |
| /admin/kelas/* | RESOURCE | Admin\KelasController | index, create, store, edit, update, destroy |
| /admin/ruangan/* | RESOURCE | Admin\RuanganController | index, create, store, edit, update, destroy |
| /admin/periode/* | RESOURCE | Admin\PeriodeController | index, create, store, edit, update, destroy |
| /admin/jadwal/* | RESOURCE | Admin\JadwalController | index, create, store, show, edit, update, destroy, exportPdf |
| /admin/pendaftaran | GET | Admin\PendaftaranController | index |
| /admin/pendaftaran/{id} | GET | Admin\PendaftaranController | show |
| /admin/pendaftaran/{id}/status | PATCH | Admin\PendaftaranController | updateStatus |
| /admin/absensi | GET | Admin\AbsensiController | index |
| /admin/absensi/sesi/{sesi} | GET | Admin\AbsensiController | show |
| /admin/absensi/laporan | GET | Admin\AbsensiController | laporan |
| /admin/absensi/export | GET | Admin\AbsensiController | export |
| /admin/sertifikat/{id}/print | GET | Admin\CertificateController | print |

**Instruktur Controllers:**

| **URI** | **METODE** | **CONTROLLER** | **FUNCTION** |
| --- | --- | --- | --- |
| /instruktur/dashboard | GET | Instruktur\DashboardController | index |
| /instruktur/absensi | GET | Instruktur\AbsensiController | index |
| /instruktur/absensi/jadwal/{jadwal} | GET | Instruktur\AbsensiController | sesi |
| /instruktur/absensi/jadwal/{jadwal}/create | GET | Instruktur\AbsensiController | createSesi |
| /instruktur/absensi/jadwal/{jadwal}/store | POST | Instruktur\AbsensiController | storeSesi |
| /instruktur/absensi/sesi/{sesi}/absen | GET | Instruktur\AbsensiController | absen |
| /instruktur/absensi/sesi/{sesi}/absen | POST | Instruktur\AbsensiController | storeAbsen |
| /instruktur/nilai | GET | Instruktur\NilaiController | index |
| /instruktur/nilai/jadwal/{jadwal} | GET | Instruktur\NilaiController | show |
| /instruktur/nilai/jadwal/{jadwal}/edit | GET | Instruktur\NilaiController | edit |
| /instruktur/nilai/jadwal/{jadwal} | PUT | Instruktur\NilaiController | update |
| /instruktur/modul | GET | Instruktur\ModulController | index |
| /instruktur/modul/jadwal/{jadwal} | GET | Instruktur\ModulController | show |
| /instruktur/modul/jadwal/{jadwal}/create | GET | Instruktur\ModulController | create |
| /instruktur/modul/jadwal/{jadwal} | POST | Instruktur\ModulController | store |
| /instruktur/modul/{modul}/download | GET | Instruktur\ModulController | download |
| /instruktur/modul/{modul} | DELETE | Instruktur\ModulController | destroy |

**Mahasiswa Controllers:**

| **URI** | **METODE** | **CONTROLLER** | **FUNCTION** |
| --- | --- | --- | --- |
| /mahasiswa/dashboard | GET | Mahasiswa\DashboardController | index |
| /mahasiswa/pendaftaran | GET | Mahasiswa\PendaftaranController | index |
| /mahasiswa/pendaftaran/create | GET | Mahasiswa\PendaftaranController | create |
| /mahasiswa/pendaftaran | POST | Mahasiswa\PendaftaranController | store |
| /mahasiswa/pendaftaran/{pendaftaran} | GET | Mahasiswa\PendaftaranController | show |
| /mahasiswa/jadwal | GET | Mahasiswa\JadwalController | index |
| /mahasiswa/jadwal/{jadwal} | GET | Mahasiswa\JadwalController | show |
| /mahasiswa/jadwal/export-pdf | GET | Mahasiswa\JadwalController | exportPdf |
| /mahasiswa/modul/{modul}/download | GET | Mahasiswa\ModulController | download |
| /mahasiswa/kartu-kontrol | GET | Mahasiswa\KartuKontrolController | index |
| /mahasiswa/kartu-kontrol/{pendaftaran}/{jadwal?} | GET | Mahasiswa\KartuKontrolController | show |
| /mahasiswa/kartu-kontrol/{pendaftaran}/{jadwal}/pdf | GET | Mahasiswa\KartuKontrolController | exportPdf |
| /mahasiswa/sertifikat | GET | Mahasiswa\SertifikatController | index |
| /mahasiswa/sertifikat/{id}/print | GET | Mahasiswa\SertifikatController | print |

### DESAIN MIDDLEWARE

| **MIDDLEWARE** | **DESKRIPSI** | **DITERAPKAN PADA** |
| --- | --- | --- |
| auth | Autentikasi user login | Semua route kecuali login, register, home, verifikasi |
| AdminMiddleware | Cek role admin | Semua route `/admin/*` |
| InstrukturMiddleware | Cek role instruktur | Semua route `/instruktur/*` |
| MahasiswaMiddleware | Cek role mahasiswa | Semua route `/mahasiswa/*` |
| guest | User belum login | Route login dan register |

### DESAIN DATABASE

**1. Tabel users**

| **TIPE DATA** | **NAMA KOLOM** | **PANJANG DATA** | **KEY** | **NULL** | **RELASI** |
| --- | --- | --- | --- | --- | --- |
| bigint | id | - | PRIMARY | NO | - |
| string | username | 255 | - | YES | - |
| string | nim | 15 | UNIQUE | YES | - |
| string | nama | 255 | - | NO | - |
| string | email | 255 | UNIQUE | NO | - |
| string | password | 255 | - | NO | - |
| string | no_hp_wa | 20 | - | YES | - |
| enum | role | - | - | NO | 'admin', 'instruktur', 'mahasiswa' |
| timestamp | email_verified_at | - | - | YES | - |
| string | remember_token | 100 | - | YES | - |
| timestamps | created_at, updated_at | - | - | NO | - |

**2. Tabel peserta**

| **TIPE DATA** | **NAMA KOLOM** | **PANJANG DATA** | **KEY** | **NULL** | **RELASI** |
| --- | --- | --- | --- | --- | --- |
| bigint | id | - | PRIMARY | NO | - |
| bigint | user_id | - | FOREIGN | YES | users.id |
| string | nim | 15 | UNIQUE | NO | - |
| string | nama | 255 | - | NO | - |
| string | no_hp_wa | 20 | - | YES | - |
| bigint | kelas_id | - | FOREIGN | YES | kelas.id |
| timestamps | created_at, updated_at | - | - | NO | - |

**3. Tabel praktikum**

| **TIPE DATA** | **NAMA KOLOM** | **PANJANG DATA** | **KEY** | **NULL** | **RELASI** |
| --- | --- | --- | --- | --- | --- |
| bigint | id | - | PRIMARY | NO | - |
| integer | praktikum_ke | - | - | NO | - |
| string | nama_praktikum | 255 | - | NO | - |
| timestamps | created_at, updated_at | - | - | NO | - |

**4. Tabel kelas**

| **TIPE DATA** | **NAMA KOLOM** | **PANJANG DATA** | **KEY** | **NULL** | **RELASI** |
| --- | --- | --- | --- | --- | --- |
| bigint | id | - | PRIMARY | NO | - |
| string | nama_kelas | 255 | - | NO | - |
| timestamps | created_at, updated_at | - | - | NO | - |

**5. Tabel ruangan**

| **TIPE DATA** | **NAMA KOLOM** | **PANJANG DATA** | **KEY** | **NULL** | **RELASI** |
| --- | --- | --- | --- | --- | --- |
| bigint | id | - | PRIMARY | NO | - |
| string | nama_ruangan | 255 | - | NO | - |
| integer | kapasitas | - | - | YES | - |
| timestamps | created_at, updated_at | - | - | NO | - |

**6. Tabel periode_pendaftaran**

| **TIPE DATA** | **NAMA KOLOM** | **PANJANG DATA** | **KEY** | **NULL** | **RELASI** |
| --- | --- | --- | --- | --- | --- |
| bigint | id | - | PRIMARY | NO | - |
| string | nama_periode | 255 | - | NO | - |
| date | tanggal_mulai | - | - | NO | - |
| date | tanggal_selesai | - | - | NO | - |
| integer | praktikum_ke | - | - | YES | - |
| timestamps | created_at, updated_at | - | - | NO | - |

**7. Tabel pendaftaran_praktikum**

| **TIPE DATA** | **NAMA KOLOM** | **PANJANG DATA** | **KEY** | **NULL** | **RELASI** |
| --- | --- | --- | --- | --- | --- |
| bigint | id | - | PRIMARY | NO | - |
| bigint | user_id | - | FOREIGN | YES | users.id |
| bigint | peserta_id | - | FOREIGN | YES | peserta.id |
| bigint | kelas_id | - | FOREIGN | YES | kelas.id |
| bigint | praktikum_id | - | FOREIGN | YES | praktikum.id |
| bigint | periode_id | - | FOREIGN | YES | periode_pendaftaran.id |
| date | tanggal_daftar | - | - | NO | - |
| string | kartu_kontrol_path | 255 | - | YES | - |
| string | krs_path | 255 | - | YES | - |
| string | berkas_path | 255 | - | YES | - |
| enum | status | - | - | NO | 'pending', 'approved', 'rejected' |
| timestamps | created_at, updated_at | - | - | NO | - |

**8. Tabel jadwal**

| **TIPE DATA** | **NAMA KOLOM** | **PANJANG DATA** | **KEY** | **NULL** | **RELASI** |
| --- | --- | --- | --- | --- | --- |
| bigint | id | - | PRIMARY | NO | - |
| bigint | periode_id | - | FOREIGN | YES | periode_pendaftaran.id |
| bigint | kelas_id | - | FOREIGN | NO | kelas.id |
| bigint | ruangan_id | - | FOREIGN | NO | ruangan.id |
| bigint | instruktur_id | - | FOREIGN | NO | users.id |
| bigint | praktikum_id | - | FOREIGN | YES | praktikum.id |
| string | mata_kuliah | 255 | - | YES | - |
| string | hari | 20 | - | NO | - |
| time | jam_mulai | - | - | NO | - |
| time | jam_selesai | - | - | NO | - |
| timestamps | created_at, updated_at | - | - | NO | - |

**9. Tabel jadwal_sesi**

| **TIPE DATA** | **NAMA KOLOM** | **PANJANG DATA** | **KEY** | **NULL** | **RELASI** |
| --- | --- | --- | --- | --- | --- |
| bigint | id | - | PRIMARY | NO | - |
| bigint | jadwal_id | - | FOREIGN | NO | jadwal.id |
| integer | sesi_ke | - | - | NO | - |
| date | tanggal | - | - | NO | - |
| string | materi | 255 | - | YES | - |
| timestamps | created_at, updated_at | - | - | NO | - |

**10. Tabel absensi**

| **TIPE DATA** | **NAMA KOLOM** | **PANJANG DATA** | **KEY** | **NULL** | **RELASI** |
| --- | --- | --- | --- | --- | --- |
| bigint | id | - | PRIMARY | NO | - |
| bigint | sesi_id | - | FOREIGN | NO | jadwal_sesi.id |
| bigint | pendaftaran_id | - | FOREIGN | NO | pendaftaran_praktikum.id |
| enum | status | - | - | NO | 'hadir', 'izin', 'sakit', 'alpha' |
| datetime | waktu_absen | - | - | YES | - |
| text | keterangan | - | - | YES | - |
| timestamps | created_at, updated_at | - | - | NO | - |

**11. Tabel nilai**

| **TIPE DATA** | **NAMA KOLOM** | **PANJANG DATA** | **KEY** | **NULL** | **RELASI** |
| --- | --- | --- | --- | --- | --- |
| bigint | id | - | PRIMARY | NO | - |
| bigint | pendaftaran_id | - | FOREIGN | NO | pendaftaran_praktikum.id |
| bigint | praktikum_id | - | FOREIGN | YES | praktikum.id |
| decimal | nilai_akhir | 5,2 | - | YES | - |
| text | catatan | - | - | YES | - |
| timestamps | created_at, updated_at | - | - | NO | - |

**12. Tabel modul**

| **TIPE DATA** | **NAMA KOLOM** | **PANJANG DATA** | **KEY** | **NULL** | **RELASI** |
| --- | --- | --- | --- | --- | --- |
| bigint | id | - | PRIMARY | NO | - |
| bigint | jadwal_id | - | FOREIGN | NO | jadwal.id |
| string | judul | 255 | - | NO | - |
| text | deskripsi | - | - | YES | - |
| string | file_path | 255 | - | NO | - |
| timestamps | created_at, updated_at | - | - | NO | - |

**13. Tabel sertifikat**

| **TIPE DATA** | **NAMA KOLOM** | **PANJANG DATA** | **KEY** | **NULL** | **RELASI** |
| --- | --- | --- | --- | --- | --- |
| bigint | id | - | PRIMARY | NO | - |
| bigint | pendaftaran_id | - | FOREIGN | NO | pendaftaran_praktikum.id |
| string | kode_sertifikat | 50 | UNIQUE | NO | - |
| date | tanggal_terbit | - | - | NO | - |
| timestamps | created_at, updated_at | - | - | NO | - |

### FLOW DIAGRAM

**Flow Halaman Utama:**

| **ASAL** | | **TARGET** | | **DESKRIPSI** |
| --- | --- | --- | --- | --- |
| **URI** | **NAMA** | **URI** | **NAMA** | |
| / | home | /login | login | Klik tombol login |
| / | home | /register | register | Klik tombol daftar |
| /login | login | /register | register | Klik link daftar |
| /login | login | /admin/dashboard | admin.dashboard | Login berhasil (role: admin) |
| /login | login | /instruktur/dashboard | instruktur.dashboard | Login berhasil (role: instruktur) |
| /login | login | /mahasiswa/dashboard | mahasiswa.dashboard | Login berhasil (role: mahasiswa) |
| /register | register | /login | login | Registrasi berhasil |

**Flow Admin:**

| **ASAL** | | **TARGET** | | **DESKRIPSI** |
| --- | --- | --- | --- | --- |
| /admin/dashboard | dashboard | /admin/peserta | peserta.index | Klik menu peserta |
| /admin/peserta | peserta.index | /admin/peserta/create | peserta.create | Klik tambah peserta |
| /admin/peserta | peserta.index | /admin/peserta/{id}/edit | peserta.edit | Klik edit peserta |
| /admin/dashboard | dashboard | /admin/pendaftaran | pendaftaran.index | Klik menu pendaftaran |
| /admin/pendaftaran | pendaftaran.index | /admin/pendaftaran/{id} | pendaftaran.show | Klik detail pendaftaran |

**Flow Mahasiswa:**

| **ASAL** | | **TARGET** | | **DESKRIPSI** |
| --- | --- | --- | --- | --- |
| /mahasiswa/dashboard | dashboard | /mahasiswa/pendaftaran | pendaftaran.index | Klik menu pendaftaran |
| /mahasiswa/pendaftaran | pendaftaran.index | /mahasiswa/pendaftaran/create | pendaftaran.create | Klik daftar praktikum |
| /mahasiswa/dashboard | dashboard | /mahasiswa/jadwal | jadwal.index | Klik menu jadwal |
| /mahasiswa/jadwal | jadwal.index | /mahasiswa/jadwal/{id} | jadwal.show | Klik detail jadwal |
| /mahasiswa/dashboard | dashboard | /mahasiswa/kartu-kontrol | kartu-kontrol.index | Klik menu kartu kontrol |

## BAB 3 PENGEMBANGAN

### ROUTE

**File: routes/web.php**
```php
<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\InstrukturMiddleware;
use App\Http\Middleware\MahasiswaMiddleware;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Public Verification Route
Route::get('/verifikasi/sertifikat/{kode}', [App\Http\Controllers\VerifikasiController::class, 'check'])->name('verifikasi.check');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth', AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(base_path('routes/admin.php'));

// Instruktur Routes
Route::middleware(['auth', InstrukturMiddleware::class])
    ->prefix('instruktur')
    ->name('instruktur.')
    ->group(base_path('routes/instruktur.php'));

// Mahasiswa Routes
Route::middleware(['auth', MahasiswaMiddleware::class])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(base_path('routes/mahasiswa.php'));
```

**File: routes/admin.php**
```php
<?php

use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

// Master Data
Route::get('/peserta/export', [Admin\PesertaController::class, 'export'])->name('peserta.export');
Route::get('/peserta/export-pdf', [Admin\PesertaController::class, 'exportPdf'])->name('peserta.export-pdf');
Route::resource('peserta', Admin\PesertaController::class);
Route::resource('instruktur', Admin\InstrukturController::class);
Route::resource('praktikum', Admin\PraktikumController::class);
Route::resource('kelas', Admin\KelasController::class);
Route::resource('ruangan', Admin\RuanganController::class);

// Akademik
Route::resource('periode', Admin\PeriodeController::class);
Route::get('/jadwal/export-pdf', [Admin\JadwalController::class, 'exportPdf'])->name('jadwal.export-pdf');
Route::resource('jadwal', Admin\JadwalController::class);

// Pendaftaran
Route::get('/pendaftaran', [Admin\PendaftaranController::class, 'index'])->name('pendaftaran.index');
Route::get('/pendaftaran/{pendaftaran}', [Admin\PendaftaranController::class, 'show'])->name('pendaftaran.show');
Route::patch('/pendaftaran/{pendaftaran}/status', [Admin\PendaftaranController::class, 'updateStatus'])->name('pendaftaran.status');

// Absensi & Laporan
Route::get('/absensi', [Admin\AbsensiController::class, 'index'])->name('absensi.index');
Route::get('/absensi/sesi/{sesi}', [Admin\AbsensiController::class, 'show'])->name('absensi.show');
Route::get('/absensi/export', [Admin\AbsensiController::class, 'export'])->name('absensi.export');

// Sertifikat
Route::post('/pendaftaran/{id}/generate-sertifikat', [Admin\CertificateController::class, 'generate'])->name('pendaftaran.generate-sertifikat');
Route::get('/sertifikat/{id}/print', [Admin\CertificateController::class, 'print'])->name('sertifikat.print');
```

**File: routes/instruktur.php**
```php
<?php

use App\Http\Controllers\Instruktur;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [Instruktur\DashboardController::class, 'index'])->name('dashboard');

// Absensi
Route::get('/absensi', [Instruktur\AbsensiController::class, 'index'])->name('absensi.index');
Route::get('/absensi/jadwal/{jadwal}', [Instruktur\AbsensiController::class, 'sesi'])->name('absensi.sesi');
Route::get('/absensi/jadwal/{jadwal}/create', [Instruktur\AbsensiController::class, 'createSesi'])->name('absensi.create-sesi');
Route::post('/absensi/jadwal/{jadwal}/store', [Instruktur\AbsensiController::class, 'storeSesi'])->name('absensi.store-sesi');
Route::get('/absensi/sesi/{sesi}/absen', [Instruktur\AbsensiController::class, 'absen'])->name('absensi.absen');
Route::post('/absensi/sesi/{sesi}/absen', [Instruktur\AbsensiController::class, 'storeAbsen'])->name('absensi.store-absen');
Route::get('/absensi/jadwal/{jadwal}/statistik', [Instruktur\AbsensiController::class, 'statistik'])->name('absensi.statistik');

// Nilai
Route::get('/nilai', [Instruktur\NilaiController::class, 'index'])->name('nilai.index');
Route::get('/nilai/jadwal/{jadwal}', [Instruktur\NilaiController::class, 'show'])->name('nilai.show');
Route::get('/nilai/jadwal/{jadwal}/edit', [Instruktur\NilaiController::class, 'edit'])->name('nilai.edit');
Route::put('/nilai/jadwal/{jadwal}', [Instruktur\NilaiController::class, 'update'])->name('nilai.update');

// Modul
Route::get('/modul', [Instruktur\ModulController::class, 'index'])->name('modul.index');
Route::get('/modul/jadwal/{jadwal}', [Instruktur\ModulController::class, 'show'])->name('modul.show');
Route::get('/modul/jadwal/{jadwal}/create', [Instruktur\ModulController::class, 'create'])->name('modul.create');
Route::post('/modul/jadwal/{jadwal}', [Instruktur\ModulController::class, 'store'])->name('modul.store');
Route::get('/modul/{modul}/download', [Instruktur\ModulController::class, 'download'])->name('modul.download');
Route::delete('/modul/{modul}', [Instruktur\ModulController::class, 'destroy'])->name('modul.destroy');
```

**File: routes/mahasiswa.php**
```php
<?php

use App\Http\Controllers\Mahasiswa;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [Mahasiswa\DashboardController::class, 'index'])->name('dashboard');

// Pendaftaran Praktikum
Route::get('/pendaftaran', [Mahasiswa\PendaftaranController::class, 'index'])->name('pendaftaran.index');
Route::get('/pendaftaran/create', [Mahasiswa\PendaftaranController::class, 'create'])->name('pendaftaran.create');
Route::post('/pendaftaran', [Mahasiswa\PendaftaranController::class, 'store'])->name('pendaftaran.store');
Route::get('/pendaftaran/{pendaftaran}', [Mahasiswa\PendaftaranController::class, 'show'])->name('pendaftaran.show');

// Jadwal
Route::get('/jadwal/export-pdf', [Mahasiswa\JadwalController::class, 'exportPdf'])->name('jadwal.export-pdf');
Route::get('/jadwal', [Mahasiswa\JadwalController::class, 'index'])->name('jadwal.index');
Route::get('/jadwal/{jadwal}', [Mahasiswa\JadwalController::class, 'show'])->name('jadwal.show');

// Modul Download
Route::get('/modul/{modul}/download', [Mahasiswa\ModulController::class, 'download'])->name('modul.download');

// Kartu Kontrol
Route::get('/kartu-kontrol', [Mahasiswa\KartuKontrolController::class, 'index'])->name('kartu-kontrol.index');
Route::get('/kartu-kontrol/{pendaftaran}/{jadwal?}', [Mahasiswa\KartuKontrolController::class, 'show'])->name('kartu-kontrol.show');
Route::get('/kartu-kontrol/{pendaftaran}/{jadwal}/pdf', [Mahasiswa\KartuKontrolController::class, 'exportPdf'])->name('kartu-kontrol.pdf');

// Sertifikat
Route::get('/sertifikat', [Mahasiswa\SertifikatController::class, 'index'])->name('sertifikat.index');
Route::get('/sertifikat/{id}/print', [Mahasiswa\SertifikatController::class, 'print'])->name('sertifikat.print');
```

### CONTROLLER

**File: app/Http/Controllers/Admin/DashboardController.php**
```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\PendaftaranPraktikum;
use App\Models\Peserta;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalPeserta' => Peserta::count(),
            'totalInstruktur' => User::where('role', 'instruktur')->count(),
            'totalJadwal' => Jadwal::count(),
            'pendaftaranPending' => PendaftaranPraktikum::where('status', 'pending')->count(),
        ];

        return view('admin.dashboard', $data);
    }
}
```

**File: app/Http/Controllers/Mahasiswa/DashboardController.php**
```php
<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $pendaftaran = $user->pendaftaran()->with(['kelas', 'periode', 'nilai'])->get();
        
        $data = [
            'user' => $user,
            'pendaftaran' => $pendaftaran,
            'totalPraktikum' => $pendaftaran->count(),
            'praktikumAktif' => $pendaftaran->where('status', 'approved')->count(),
        ];

        return view('mahasiswa.dashboard', $data);
    }
}
```

### VIEW

**File: resources/views/layouts/admin.blade.php**
```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Lab Praktikum</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>Lab Praktikum</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a href="{{ route('admin.peserta.index') }}">Peserta</a>
                <a href="{{ route('admin.instruktur.index') }}">Instruktur</a>
                <a href="{{ route('admin.praktikum.index') }}">Praktikum</a>
                <a href="{{ route('admin.kelas.index') }}">Kelas</a>
                <a href="{{ route('admin.ruangan.index') }}">Ruangan</a>
                <a href="{{ route('admin.periode.index') }}">Periode</a>
                <a href="{{ route('admin.jadwal.index') }}">Jadwal</a>
                <a href="{{ route('admin.pendaftaran.index') }}">Pendaftaran</a>
                <a href="{{ route('admin.absensi.index') }}">Absensi</a>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            @yield('content')
        </main>
    </div>
</body>
</html>
```

**File: resources/views/admin/dashboard.blade.php** (partial)
```blade
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard">
    <h1>Dashboard Admin</h1>
    
    <div class="stats-grid">
        <div class="stat-card">
            <h3>{{ $totalPeserta }}</h3>
            <p>Total Peserta</p>
        </div>
        <div class="stat-card">
            <h3>{{ $totalInstruktur }}</h3>
            <p>Total Instruktur</p>
        </div>
        <div class="stat-card">
            <h3>{{ $totalJadwal }}</h3>
            <p>Total Jadwal</p>
        </div>
        <div class="stat-card">
            <h3>{{ $pendaftaranPending }}</h3>
            <p>Pendaftaran Pending</p>
        </div>
    </div>
</div>
@endsection
```

### PUBLIC

**File: public/css/app.css** (styling tambahan)
- File CSS untuk styling aplikasi menggunakan Vanilla CSS dengan design modern
- Implementasi glassmorphism dan animated gradient background
- Responsive design untuk mobile devices

### MODEL

**File: app/Models/User.php**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username', 'nim', 'nama', 'email', 'password', 'no_hp_wa', 'role',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isInstruktur(): bool { return $this->role === 'instruktur'; }
    public function isMahasiswa(): bool { return $this->role === 'mahasiswa'; }

    public function peserta() { return $this->hasOne(Peserta::class); }
    public function pendaftaran() { return $this->hasMany(PendaftaranPraktikum::class); }
    public function jadwal() { return $this->hasMany(Jadwal::class, 'instruktur_id'); }
}
```

**File: app/Models/PendaftaranPraktikum.php**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendaftaranPraktikum extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran_praktikum';

    protected $fillable = [
        'user_id', 'peserta_id', 'kelas_id', 'praktikum_id', 'periode_id',
        'tanggal_daftar', 'kartu_kontrol_path', 'krs_path', 'berkas_path', 'status',
    ];

    protected $casts = ['tanggal_daftar' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
    public function peserta() { return $this->belongsTo(Peserta::class); }
    public function kelas() { return $this->belongsTo(Kelas::class); }
    public function praktikum() { return $this->belongsTo(Praktikum::class); }
    public function periode() { return $this->belongsTo(PeriodePendaftaran::class, 'periode_id'); }
    public function absensi() { return $this->hasMany(Absensi::class, 'pendaftaran_id'); }
    public function nilai() { return $this->hasOne(Nilai::class, 'pendaftaran_id'); }
    public function sertifikat() { return $this->hasOne(Sertifikat::class, 'pendaftaran_id'); }
}
```

**File: app/Models/Jadwal.php**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwal';

    protected $fillable = [
        'periode_id', 'kelas_id', 'ruangan_id', 'instruktur_id',
        'praktikum_id', 'mata_kuliah', 'hari', 'jam_mulai', 'jam_selesai',
    ];

    public function periode() { return $this->belongsTo(PeriodePendaftaran::class, 'periode_id'); }
    public function kelas() { return $this->belongsTo(Kelas::class); }
    public function ruangan() { return $this->belongsTo(Ruangan::class); }
    public function instruktur() { return $this->belongsTo(User::class, 'instruktur_id'); }
    public function praktikum() { return $this->belongsTo(Praktikum::class); }
    public function sesi() { return $this->hasMany(JadwalSesi::class); }
    public function modul() { return $this->hasMany(Modul::class); }
}
```

## BAB 4 PENUTUP

### KESIMPULAN

Sistem Informasi Laboratorium Praktikum UMPAR telah berhasil dikembangkan menggunakan framework Laravel 11 dengan menerapkan arsitektur MVC (Model-View-Controller) yang baik. Aplikasi ini berhasil mengimplementasikan:

1. **Sistem Multi-Role Authentication** - Autentikasi dengan 3 role (Admin, Instruktur, Mahasiswa) yang masing-masing memiliki dashboard dan fitur berbeda.

2. **Fitur CRUD Lengkap** - Implementasi Create, Read, Update, Delete pada seluruh entitas sistem (Peserta, Instruktur, Praktikum, Kelas, Ruangan, Periode, Jadwal, dll).

3. **Manajemen Praktikum Terintegrasi** - Alur pendaftaran, penjadwalan, absensi, penilaian, dan sertifikasi yang saling terhubung.

4. **Export PDF & Excel** - Kemampuan export data ke format PDF dan Excel untuk keperluan dokumentasi dan laporan.

5. **Verifikasi Sertifikat Digital** - Fitur QR code untuk verifikasi keaslian sertifikat secara publik.

**Kekurangan:**
- Belum ada fitur notifikasi real-time (push notification)
- Belum ada integrasi dengan sistem akademik kampus
- Belum ada fitur backup otomatis database

### SARAN

1. **Notifikasi Real-time** - Implementasi WebSocket atau Laravel Echo untuk notifikasi instan ke mahasiswa dan instruktur.

2. **Integrasi SIAKAD** - Integrasi dengan Sistem Informasi Akademik untuk sinkronisasi data mahasiswa.

3. **Mobile App** - Pengembangan aplikasi mobile menggunakan Flutter atau React Native untuk akses lebih mudah.

4. **Dashboard Analytics** - Penambahan grafik dan visualisasi data yang lebih komprehensif.

5. **Backup Otomatis** - Implementasi scheduled backup database dan file modul.

6. **Multi-Bahasa** - Dukungan internationalization untuk bahasa Indonesia dan Inggris.

7. **Dark Mode** - Penambahan opsi tema gelap untuk kenyamanan pengguna.