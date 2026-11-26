# MODUL DATA MAHASISWA
### Implementasi CRUD dan Validasi Input Menggunakan CodeIgniter 4

## 1. Pendahuluan

Modul Data Mahasiswa merupakan aplikasi sederhana berbasis web yang dibuat menggunakan framework CodeIgniter 4. Program ini dikembangkan untuk mengelola data mahasiswa, mulai dari menampilkan, menambahkan, mengubah, hingga menghapus data yang tersimpan di dalam database.

Dalam pengembangan modul ini, saya menerapkan konsep CRUD (*Create, Read, Update, Delete*) serta fitur validasi input menggunakan Validation Rules yang telah disediakan oleh CodeIgniter 4. Validasi tersebut digunakan untuk memastikan bahwa data yang dimasukkan oleh pengguna telah sesuai dengan ketentuan sebelum diproses dan disimpan ke dalam database.

Selain mengimplementasikan fitur utama, saya juga menampilkan pesan kesalahan pada halaman formulir agar pengguna dapat mengetahui bagian input yang belum sesuai. Dengan demikian, aplikasi tidak hanya dapat digunakan untuk mengelola data, tetapi juga membantu menjaga konsistensi data yang tersimpan.

## 2. Tujuan Pembuatan

Pembuatan modul ini bertujuan untuk:

1. Memahami penerapan framework CodeIgniter 4 dalam pengembangan aplikasi berbasis web.
2. Mengimplementasikan proses CRUD untuk pengelolaan data mahasiswa.
3. Menerapkan validasi input menggunakan Validation Rules CodeIgniter 4.
4. Menampilkan pesan kesalahan validasi pada halaman formulir.
5. Menghubungkan aplikasi dengan database MySQL untuk menyimpan dan mengelola data mahasiswa.

## 3. Teknologi yang Digunakan

Dalam pembuatan modul ini, teknologi yang digunakan adalah:

| Teknologi | Keterangan |
|---|---|
| PHP 8.2.12 | Bahasa pemrograman sisi server |
| CodeIgniter 4.7.5 | Framework pengembangan aplikasi web |
| MySQL | Sistem manajemen basis data |
| XAMPP | Lingkungan server lokal |
| phpMyAdmin | Antarmuka untuk mengelola database |
| Visual Studio Code | Editor kode program |

## 4. Struktur Database

Aplikasi ini menggunakan database bernama `akademik_ci4` dengan tabel `mahasiswa` untuk menyimpan informasi mahasiswa.

Struktur tabel yang digunakan adalah sebagai berikut:

| Nama Kolom | Tipe Data | Keterangan |
|---|---|---|
| id | INT(11) | Primary Key dan Auto Increment |
| nim | VARCHAR(20) | Nomor Induk Mahasiswa |
| nama | VARCHAR(100) | Nama mahasiswa |
| prodi | VARCHAR(100) | Program studi mahasiswa |
| ipk | DECIMAL(3,2) | Indeks Prestasi Kumulatif |

Kolom `id` digunakan sebagai identitas unik setiap data mahasiswa. Sementara itu, kolom lainnya digunakan untuk menyimpan informasi mahasiswa yang ditampilkan dan dikelola melalui aplikasi.

## 5. Fitur dan Implementasi Program

Pada modul ini terdapat beberapa fitur utama yang digunakan untuk mengelola data mahasiswa.

### 5.1. Menampilkan Data Mahasiswa (Read)

Fitur ini digunakan untuk menampilkan seluruh data mahasiswa yang tersimpan di dalam database. Data ditampilkan dalam bentuk tabel sehingga informasi seperti NIM, nama, program studi, dan IPK dapat dilihat dengan mudah.

### 5.2. Menambahkan Data Mahasiswa (Create)

Fitur tambah data digunakan untuk memasukkan data mahasiswa baru melalui formulir yang telah disediakan. Pengguna perlu mengisi NIM, nama, program studi, dan IPK. Sebelum data disimpan, sistem akan melakukan validasi terhadap input yang diberikan.

### 5.3. Mengubah Data Mahasiswa (Update)

Fitur edit digunakan untuk memperbarui informasi mahasiswa yang sudah tersimpan. Ketika pengguna memilih tombol edit, sistem akan menampilkan formulir yang telah terisi dengan data sebelumnya. Setelah perubahan disimpan, data pada tabel akan diperbarui.

### 5.4. Menghapus Data Mahasiswa (Delete)

Fitur hapus digunakan untuk menghilangkan data mahasiswa dari database. Sebelum proses penghapusan dilakukan, sistem menampilkan konfirmasi agar pengguna dapat memastikan kembali tindakan yang akan dilakukan.

### 5.5. Validasi Input

Validasi diterapkan untuk memeriksa data yang dimasukkan pengguna sebelum proses penyimpanan atau pembaruan dilakukan. Aturan validasi yang digunakan meliputi:

| Field | Ketentuan Validasi |
|---|---|
| NIM | Wajib diisi, minimal 5 karakter, maksimal 20 karakter, dan tidak boleh duplikat |
| Nama | Wajib diisi, minimal 3 karakter, maksimal 100 karakter |
| Program Studi | Wajib diisi dan maksimal 100 karakter |
| IPK | Wajib diisi, harus berupa angka, dengan nilai minimal 0 dan maksimal 4 |

Apabila input tidak memenuhi ketentuan, sistem akan menampilkan pesan kesalahan pada halaman formulir. Pesan tersebut membantu pengguna mengetahui kesalahan yang perlu diperbaiki sebelum mengirimkan data kembali.

## 6. Dokumentasi Perkembangan Program (Before & After)

Bagian ini berisi dokumentasi tampilan aplikasi sebelum dan sesudah pembaruan. Screenshot disusun berdasarkan tahapan pengembangan agar perubahan tampilan dan fitur yang diterapkan dapat dilihat dengan lebih jelas.

### 6.1. Before — Sebelum Pembaruan

Berikut merupakan dokumentasi tampilan aplikasi sebelum dilakukan pembaruan pada tugas.

**1. Halaman Daftar Mahasiswa**

Menampilkan data mahasiswa yang telah tersimpan di dalam database dalam bentuk tabel.

![Before - Daftar Mahasiswa](screenshots/before-01-daftar-mahasiswa.png)

**2. Halaman Edit Mahasiswa**

Menampilkan formulir untuk mengubah informasi mahasiswa yang telah tersedia sebelumnya.

![Before - Edit Mahasiswa](screenshots/before-02-edit-mahasiswa.png)

**3. Halaman Tambah Mahasiswa**

Menampilkan formulir yang digunakan untuk memasukkan data mahasiswa baru.

![Before - Tambah Mahasiswa](screenshots/before-03-tambah-mahasiswa.png)

**4. Halaman Validasi Input**

Menampilkan contoh pesan kesalahan ketika pengguna memasukkan data yang belum sesuai dengan ketentuan.

![Before - Validasi Input](screenshots/before-04-validasi-input.png)

### 6.2. After — Setelah Pembaruan

Berikut merupakan hasil tampilan aplikasi setelah dilakukan pembaruan dan penyempurnaan fitur sesuai dengan tugas yang dikerjakan.

**1. Halaman Daftar Mahasiswa**

Menampilkan data mahasiswa dalam tabel yang dilengkapi dengan tombol untuk melakukan pengubahan dan penghapusan data.

![After - Daftar Mahasiswa](screenshots/after-01-daftar-mahasiswa.png)

**2. Halaman Tambah Mahasiswa**

Menampilkan formulir penambahan data mahasiswa dengan susunan input yang lebih terstruktur.

![After - Tambah Mahasiswa](screenshots/after-02-tambah-mahasiswa.png)

**3. Halaman Edit Mahasiswa**

Menampilkan formulir pengubahan data mahasiswa yang telah terisi dengan informasi sebelumnya sehingga pengguna dapat melakukan pembaruan data.

![After - Edit Mahasiswa](screenshots/after-03-edit-mahasiswa.png)

**4. Konfirmasi Penghapusan Data**

Menampilkan jendela konfirmasi sebelum data mahasiswa dihapus. Konfirmasi ini digunakan untuk memastikan bahwa pengguna memang ingin melanjutkan proses penghapusan.

![After - Konfirmasi Hapus](screenshots/after-04-konfirmasi-hapus.png)

**5. Notifikasi Penghapusan Berhasil**

Menampilkan kondisi setelah proses penghapusan berhasil dilakukan. Data yang dipilih sudah tidak ditampilkan lagi pada daftar mahasiswa.

![After - Hapus Berhasil](screenshots/after-05-hapus-berhasil.png)

## 7. Cara Menjalankan Program

Untuk menjalankan aplikasi secara lokal, langkah-langkah yang dilakukan adalah sebagai berikut:

1. Pastikan XAMPP telah terpasang pada komputer.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Pastikan database `akademik_ci4` beserta tabel `mahasiswa` telah tersedia.
4. Pastikan konfigurasi koneksi database pada file `.env` telah sesuai dengan pengaturan MySQL lokal.
5. Buka terminal pada direktori project `p8-akademik-ci4`.
6. Jalankan perintah berikut:

   ```bash
   php spark serve
   ```

7. Setelah server berhasil dijalankan, buka browser dan akses alamat berikut:

   `http://localhost:8080/mahasiswa`

Setelah halaman berhasil dibuka, aplikasi dapat digunakan untuk melakukan pengelolaan data mahasiswa melalui fitur yang tersedia.

## 8. Kesimpulan

Berdasarkan proses pengembangan yang telah dilakukan, modul Data Mahasiswa berhasil menerapkan fitur CRUD menggunakan CodeIgniter 4. Pengguna dapat melihat, menambahkan, mengubah, dan menghapus data mahasiswa melalui halaman aplikasi.

Selain itu, penerapan Validation Rules membantu memastikan bahwa data yang dimasukkan telah memenuhi ketentuan yang ditetapkan. Pesan kesalahan juga ditampilkan pada halaman formulir sehingga pengguna dapat mengetahui dan memperbaiki input yang belum sesuai.

Melalui pengerjaan modul ini, saya dapat memahami lebih lanjut penerapan CRUD, penggunaan model dan controller, pengelolaan database, serta proses validasi input pada framework CodeIgniter 4.