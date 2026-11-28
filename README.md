# UTS Pem Web

## Galeri demo

Avatar berikut hanya ilustrasi generik untuk pratinjau di GitHub, bukan foto anggota.

<p>
  <img src="docs/images/avatar-demo-1.svg" alt="Avatar demo 1" width="180">
  <img src="docs/images/avatar-demo-2.svg" alt="Avatar demo 2" width="180">
</p>

GitHub menampilkan file dan galeri statis ini, tetapi tidak menjalankan aplikasi Laravel atau databasenya. Untuk menjalankan aplikasi, gunakan XAMPP secara lokal.

Struktur database MySQL tersedia di [database/uts_web.sql](database/uts_web.sql).

## Menjalankan aplikasi dari GitHub Desktop

1. Pasang PHP 8.3 atau lebih baru, Composer, dan XAMPP.
2. Clone repository ini dengan GitHub Desktop, lalu buka folder repository di VS Code.
3. Nyalakan MySQL dari XAMPP. Di phpMyAdmin, buat database kosong bernama `uts_web`.
4. Buka terminal di folder proyek dan jalankan:

   ```powershell
   composer install
   Copy-Item .env.example .env
   php artisan key:generate
   php artisan migrate
   php artisan storage:link
   php artisan serve
   ```

5. Buka `http://127.0.0.1:8000`. Halaman biodata masih kosong; tambahkan anggota melalui tombol **+**.

Jika username atau password MySQL lokal berbeda, sesuaikan nilai `DB_*` di `.env`. Jangan unggah `.env` ke GitHub. Jika memilih menjalankan `php artisan migrate`, jangan impor `database/uts_web.sql` ke database yang sama. Foto lokal tidak ikut ter-clone; unggah foto sendiri melalui aplikasi.
