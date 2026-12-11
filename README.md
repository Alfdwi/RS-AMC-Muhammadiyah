# RS-AMC-Muhammadiyah
Test RS AMC Muhammadiyah CRUD Sederhana CI4

## Set Up Project
Lakukan langkah di bawah ini untuk melakukan setup project, langkah ini dilakukan setelah anda melakukan clone dari repository github atau setelah melakukan unzip dari file rar
1. salin `.env_example` dan buat file `.env`
2. sesuaikan database name pada file `.env` dengan nama database yang sudah dibuat di phpmyadmin
3. jalankan `php spark migrate` untuk membuat tabel assets


## cara menjalankan project
1. jalankan server CI4 dengan perintah `php spark serve`
2. buka browser dan akses url `http://localhost:8080`
3. halaman Manajemen Aset sudah bisa diakses
