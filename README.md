#  Daftar Barang Koperasi Sekolah

Aplikasi **Daftar Barang Koperasi Sekolah** merupakan aplikasi berbasis web sederhana yang dibuat menggunakan PHP dan MySQL. Aplikasi ini berfungsi untuk menampilkan daftar barang koperasi sekolah beserta kode barang, nama barang, kategori, dan harga.

## Teknologi yang Digunakan

- **PHP** – Bahasa pemrograman untuk mengolah data.
- **MySQL** – Database untuk menyimpan data barang dan kategori.
- **HTML** – Membuat struktur halaman web.
- **CSS** – Mengatur tampilan halaman web.
- **PDO (PHP Data Objects)** – Menghubungkan PHP dengan database MySQL.

## Struktur Folder

```text
PAS_RPL_X_Farsya_NIS/
│
├── database.sql
├── index.php
├── koneksi.php
├── style.css
└── README.md
```

## Database

Nama database: `db_koperasi_x`

Database ini memiliki dua tabel yang saling berelasi, yaitu tabel `kategori` dan tabel `barang`.

### 1. Tabel kategori

Tabel `kategori` digunakan untuk menyimpan informasi kategori barang.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id_kategori | INT UNSIGNED | Primary Key, AUTO_INCREMENT |
| nama_kategori | VARCHAR(50) | NOT NULL, UNIQUE |

### 2. Tabel barang

Tabel `barang` digunakan untuk menyimpan informasi barang koperasi sekolah.

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id_barang | INT UNSIGNED | Primary Key, AUTO_INCREMENT |
| kode | VARCHAR(10) | NOT NULL, UNIQUE |
| nama_barang | VARCHAR(100) | NOT NULL |
| harga | DECIMAL(10,2) | NOT NULL |
| id_kategori | INT UNSIGNED | Foreign Key, NOT NULL |

### Relasi Antar Tabel

Database menggunakan relasi antara tabel `barang` dan tabel `kategori`.

- `id_kategori` pada tabel `kategori` merupakan Primary Key (PK).
- `id_kategori` pada tabel `barang` merupakan Foreign Key (FK).
- Foreign Key tersebut menghubungkan setiap barang dengan kategori yang sesuai.

Relasi ini digunakan untuk menghindari pengulangan data kategori dan memudahkan pengambilan informasi menggunakan perintah `JOIN`.

### Data Kategori

- Alat Tulis
- Makanan
- Minuman

### Contoh Data Barang

- ATK-01 – Buku Tulis
- ATK-02 – Pena Gel
- MKN-01 – Roti Cokelat
- MKN-02 – Keripik Singkong
- MNM-01 – Air Mineral

##  Cara Menjalankan Aplikasi

1. Install aplikasi XAMPP.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Salin folder `PAS_RPL_X_Farsya_NIS` ke dalam folder `htdocs`.
4. Buka browser dan akses `http://localhost/phpmyadmin`.
5. Pilih menu **Import**.
6. Pilih file `database.sql`.
7. Klik **Import** atau **Go** untuk membuat database beserta tabel dan data awal.
8. Pastikan konfigurasi database pada file `koneksi.php` sudah sesuai dengan pengaturan MySQL.
9. Buka browser dan akses alamat berikut:

```text
http://localhost/PAS_RPL_X_Farsya_NIS/
```

##  Penjelasan File

### database.sql

Digunakan untuk membuat database `db_koperasi_x`, membuat tabel `kategori` dan `barang`, serta memasukkan data awal ke dalam database.

### koneksi.php

Digunakan untuk menghubungkan aplikasi PHP dengan database MySQL menggunakan PDO. File ini juga mengatur penanganan kesalahan koneksi menggunakan PDO Exception.

### index.php

Digunakan untuk mengambil data barang dari database menggunakan perintah `INNER JOIN` antara tabel `barang` dan `kategori`.

Data diambil menggunakan metode `query()` dan `fetchAll(PDO::FETCH_ASSOC)`, kemudian ditampilkan dalam bentuk tabel HTML menggunakan perulangan `foreach`.

File ini juga menampilkan jumlah seluruh data barang, mengurutkan data berdasarkan kategori dan nama barang, serta menggunakan `htmlspecialchars()` untuk membantu mengamankan output.

### style.css

Digunakan untuk mengatur tampilan halaman web, seperti warna latar belakang, header, tabel, footer, jarak, dan tata letak konten agar lebih rapi dan mudah dibaca.

## Fitur Aplikasi

- Menampilkan daftar barang koperasi sekolah.
- Menampilkan kode barang.
- Menampilkan nama barang.
- Menampilkan kategori barang.
- Menampilkan harga barang dalam format Rupiah.
- Menampilkan jumlah seluruh data barang.
- Mengurutkan barang berdasarkan kategori dan nama barang.
- Mengambil data dari dua tabel menggunakan `INNER JOIN`.

##  Penutup

Aplikasi **Daftar Barang Koperasi Sekolah** dibuat untuk memenuhi tugas PAS Praktik Rekayasa Perangkat Lunak (RPL) kelas X.

Melalui aplikasi ini, data barang koperasi dapat disimpan dalam database MySQL dan ditampilkan melalui halaman web menggunakan PHP. Aplikasi ini juga menerapkan konsep relasi database menggunakan Primary Key (PK), Foreign Key (FK), serta pengambilan data menggunakan JOIN.

---

**Proyek:** Daftar Barang Koperasi Sekolah  
**Mata Pelajaran:** Praktik Rekayasa Perangkat Lunak (RPL)  
**Kelas:** X