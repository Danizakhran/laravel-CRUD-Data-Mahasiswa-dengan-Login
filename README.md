# Laravel CRUD Data Mahasiswa dengan Login

Tugas Praktikum mata kuliah **Pemrograman Web** — Laravel Login dan CRUD
**Universitas AMIKOM Yogyakarta**
Dosen Pengampu: Mujiyanto, M.Kom

---

## Identitas Mahasiswa

| | |
|---|---|
| **Nama** | M Kahlil Dani Zakhran M |
| **NIM** | 21.61.0227 |
| **Mata Kuliah** | Pemrograman Web |
| **Kampus** | Universitas AMIKOM Yogyakarta |

---

## Tentang Project

Aplikasi manajemen data mahasiswa berbasis web yang dibangun menggunakan **Laravel 11** dengan fitur login, register, dan CRUD lengkap. Tampilan menggunakan **Blade Template** dan **Tailwind CSS** melalui Laravel Breeze.

---

## Fitur

- Login dan Register dengan Laravel Breeze
- Halaman list data mahasiswa
- Tambah data mahasiswa baru
- Detail data mahasiswa
- Edit data mahasiswa
- Hapus data mahasiswa
- Validasi form
- Search berdasarkan NIM, nama, atau prodi
- Pagination 5 data per halaman
- Tampilan responsive dengan Tailwind CSS

---

## Teknologi yang Digunakan

- PHP 8.2
- Laravel 11
- Laravel Breeze (Authentication)
- Blade Template
- Tailwind CSS
- MySQL
- XAMPP
- Vite
- Visual Studio Code

---

## Struktur Project

```
laravel-bci-crud/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Auth/
│   │       ├── ProfileController.php
│   │       └── StudentController.php
│   └── Models/
│       ├── User.php
│       └── Student.php
├── database/
│   └── migrations/
│       └── xxxx_create_students_table.php
├── resources/
│   └── views/
│       ├── auth/
│       ├── layouts/
│       └── students/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           ├── show.blade.php
│           └── form.blade.php
├── routes/
│   └── web.php
├── screenshots/
└── README.md
```

---

## Cara Menjalankan

### Persyaratan
- PHP >= 8.2
- Composer
- Node.js & NPM
- XAMPP (Apache + MySQL)

### Langkah Instalasi

1. Clone repository ini
```bash
git clone https://github.com/Danizakhran/laravel-CRUD-Data-Mahasiswa-dengan-Login.git
```

2. Masuk ke folder project
```bash
cd laravel-CRUD-Data-Mahasiswa-dengan-Login
```

3. Install dependencies PHP
```bash
composer install
```

4. Install dependencies Node
```bash
npm install
```

5. Copy file environment
```bash
cp .env.example .env
```

6. Generate application key
```bash
php artisan key:generate
```

7. Buat database `laravel_bci_crud` di phpMyAdmin, lalu sesuaikan file `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_bci_crud
DB_USERNAME=root
DB_PASSWORD=
DB_COLLATION=utf8mb4_unicode_ci
```

8. Jalankan migration
```bash
php artisan migrate
```

9. Jalankan server (buka 2 terminal)

Terminal 1:
```bash
php artisan serve
```

Terminal 2:
```bash
npm run dev
```

10. Buka browser dan akses:
```
http://127.0.0.1:8000
```

---

## Screenshots

### Login
![Login](screenshots/login.png)

### List Data Mahasiswa
![List](screenshots/list.png)

### Tambah Mahasiswa
![Tambah](screenshots/create.png)

### Detail Mahasiswa
![Detail](screenshots/detail.png)

### Edit Mahasiswa
![Edit](screenshots/edit.png)

---

## Checklist Fitur

- [x] Login dan register berjalan
- [x] Tabel students berhasil dibuat
- [x] Halaman list mahasiswa
- [x] Tambah mahasiswa berhasil
- [x] Edit mahasiswa berhasil
- [x] Hapus mahasiswa berhasil
- [x] Detail mahasiswa berhasil
- [x] Search mahasiswa berhasil
- [x] Pagination berjalan
- [x] Validasi form berjalan
- [x] Tampilan Blade rapi dan responsive
