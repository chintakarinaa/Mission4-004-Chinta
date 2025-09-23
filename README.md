# Mission4 – Course Management App

## Fitur Utama
1. Login & Logout

User dapat login dengan username dan password.

Autentikasi menggunakan password_verify() dan session.

Data session yang disimpan: user_id, username, role, dan isLoggedIn.

Proteksi halaman dengan AuthFilter (cek login) dan RoleFilter (cek role).

Logout otomatis menghapus session dan mengarahkan kembali ke halaman login.

2. Courses (Admin)

View Courses: Admin melihat daftar mata kuliah dalam tabel, lengkap dengan statistik jumlah course, mahasiswa, dan total SKS.

Create: Tambah course baru melalui form dinamis (DOM Manipulation). Data divalidasi lalu disimpan ke array & localStorage.

Update: Edit data course via modal form, data otomatis diperbarui di tabel & statistik.

Delete: Hapus course dengan dialog konfirmasi. Enrollment terkait ikut terhapus.

Read/Details: Lihat detail course (nama, SKS, kapasitas, mahasiswa terdaftar).

Search: Cari course berdasarkan keyword, tabel otomatis terfilter.

Validasi: Input kosong, kapasitas penuh, atau data invalid akan memunculkan pesan error.

3. My Enrolled Courses (Student)

View Courses: Mahasiswa melihat daftar mata kuliah dalam bentuk card list (judul, SKS, kapasitas, status).

Select & Enroll: Pilih course lalu klik Enroll Courses. Total SKS dihitung otomatis (dibatasi max 24 SKS).

Unenroll: Batalkan enrollment dengan dialog konfirmasi. Kapasitas course otomatis diperbarui.

Search & Filter: Cari mata kuliah dengan keyword atau filter berdasarkan jumlah SKS.

Refresh Data: Reload data course & enrollment dari localStorage dengan simulasi loading async.

Validasi: Sistem menolak enrollment jika >24 SKS atau data tidak valid.

4. Teknologi & Konsep yang Dipakai

Array & Object: Menyimpan data course & mahasiswa dalam struktur sederhana.

DOM Selector & Manipulation: Menghubungkan data dengan UI (tabel, form, card).

Event Handling: Interaksi klik, submit, validasi input, perhitungan SKS, dll.

Common Use Cases: Menu aktif, form validation, delete confirmation dialog.

Sync vs Async: Simulasi loading menggunakan setTimeout agar terasa realistis.


## Lesson Learned

Pentingnya autentikasi & proteksi role agar akses sesuai hak pengguna.

Validasi & error handling harus jelas agar user paham kesalahan input.

localStorage bisa jadi simulasi database sederhana.

DOM Manipulation & Event Handling sangat krusial untuk membuat UI interaktif.

Simulasi async membantu meniru pengalaman aplikasi nyata yang berhubungan dengan server.