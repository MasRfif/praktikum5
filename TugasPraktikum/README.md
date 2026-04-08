# SmartSociety - Tugas Praktikum Modul 5

## Struktur Folder

```
TugasPraktikum/
├── config/
│   ├── db.php           - Koneksi database
│   ├── session.php      - Helper memulai session
│   └── setup.sql        - SQL untuk buat database dan tabel
├── auth/
│   ├── login_process.php    - Proses login (POST)
│   ├── register_process.php - Proses registrasi (POST)
│   └── logout.php           - Proses logout
├── event_api/
│   └── event_handler.php    - Handler CRUD event + upload gambar
├── uploads/
│   └── (file gambar tersimpan di sini)
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── dashboard.js
├── login.php            - Halaman login
├── register.php         - Halaman registrasi
└── admin_dashboard.php  - Dashboard utama (CRUD event)
```

## Cara Setup

1. Jalankan XAMPP (Apache + MySQL)
2. Copy folder `TugasPraktikum` ke `htdocs/`
3. Buka phpMyAdmin dan jalankan file `config/setup.sql`
4. Akses `http://localhost/TugasPraktikum/login.php`

## Akun Testing

| Email                     | Password | Role          |
|---------------------------|----------|---------------|
| admin@desa.com            | 123456   | admin         |
| penyelenggara@desa.com    | 123456   | penyelenggara |
| user@desa.com             | 123456   | user          |

## Fitur

- Login dengan session dan cookie "Ingat Saya"
- Register akun baru
- Logout (hapus session dan cookie)
- Dashboard overview dengan statistik
- Manajemen Event: Create, Read, Update, Delete
- Upload gambar event (validasi tipe, ukuran, cek getimagesize)
- Nama file gambar di-hash pakai uniqid agar tidak bentrok
- Flash message sukses/error otomatis hilang
- Tampilan dark mode konsisten
