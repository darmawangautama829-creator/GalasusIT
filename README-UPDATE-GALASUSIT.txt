UPDATE GALASUSIT - BAGIAN ADMIN PROJECT & USERS

Perubahan yang ditambahkan:
- CRUD Users melalui halaman admin (create/edit/delete) dengan validasi Laravel.
- Hash password saat membuat/mengubah user.
- Field phone, address, role melalui migration tambahan.
- Dashboard ringkasan user, project, dan project berstatus Aktif.
- Admin route untuk users dan export PDF project disatukan di dalam middleware admin.
- Memperbaiki markup template admin dan menampilkan pesan validasi.

PENERAPAN:
1. Extract ZIP ini ke folder project (misalnya C:\laragon\www\GalasusIT), gabungkan/replace file.
2. Pastikan file .env milik Anda tetap ada dan konfigurasi database sesuai.
3. Dari terminal di folder project jalankan:
   composer install
   php artisan optimize:clear
   php artisan migrate
   php artisan route:list
4. Jalankan aplikasi:
   php artisan serve

CATATAN:
- ZIP ini sengaja tidak menyertakan .env, .git, vendor, atau node_modules.
- Jangan menjalankan migrate:fresh pada database yang berisi data penting karena akan menghapus semua tabel/data.
- Route CRUD user tersedia pada /admin/users (akses setelah login).
- Login harus menggunakan akun yang sudah tersedia di tabel users.
- Data role admin/user ditampilkan untuk pengelolaan akun; middleware saat ini memverifikasi login session (bukan membatasi role).
