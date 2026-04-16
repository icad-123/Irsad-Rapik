
Buatkan sebuah project Laravel terbaru (Laravel 11) dengan judul 
"Perpustakaan" berdasarkan flowchart berikut:

1. SISTEM LOGIN
- Sistem memiliki 2 role:
  a. Admin
  b. Siswa

- Saat login:
  - User memilih login sebagai Admin atau Siswa
  - User memasukkan username dan password
  - Sistem melakukan validasi login
  - Jika gagal, kembali ke halaman login
  - Jika berhasil:
    - Admin diarahkan ke Dashboard Admin
    - Siswa diarahkan ke Dashboard Siswa

2. FITUR ADMIN
Admin memiliki Dashboard dengan menu:
- Kelola Data Buku
- Kelola Data Anggota (Siswa)
- Transaksi

Detail fitur admin:
a. Kelola Data Buku
   - CRUD buku (Create, Read, Update, Delete)
   - Data buku: kode_buku, judul, pengarang, penerbit, tahun, stok

b. Kelola Data Anggota
   - CRUD anggota/siswa
   - Data anggota: NIS, nama, kelas, username, password

c. Transaksi
   - Melihat seluruh transaksi peminjaman dan pengembalian
   - Status buku (dipinjam / tersedia)

3. FITUR SISWA
Siswa memiliki Dashboard dengan menu:
- Peminjaman Buku
- Pengembalian Buku

Detail fitur siswa:
a. Peminjaman Buku
   - Melihat daftar buku yang tersedia
   - Melakukan peminjaman buku
   - Sistem otomatis mengurangi stok buku

b. Pengembalian Buku
   - Melihat buku yang sedang dipinjam
   - Melakukan pengembalian buku
   - Sistem otomatis menambah stok buku

4. ATURAN SISTEM
- Gunakan authentication Laravel (Breeze / Fortify / manual auth)
- Gunakan middleware role (admin & siswa)
- Gunakan relasi database (Eloquent ORM)
- Gunakan migration, model, controller, dan blade template
- Validasi form input
- Gunakan flash message (success / error)

5. STRUKTUR DATABASE
Buatkan tabel:
- users (id, name, username, password, role)
- books
- students (atau relasi ke users)
- transactions (peminjaman & pengembalian)
- transaction_details (opsional)

6. OUTPUT YANG DIHARAPKAN
- Struktur folder Laravel
- Migration
- Model dan relasi
- Controller (Admin & Siswa)
- Route (web.php)
- Middleware role
- Contoh Blade view
- Alur kerja sesuai flowchart