# 🦅 GarudaHub — Hadil

> Platform web terpadu berbasis Laravel untuk manajemen dan kolaborasi komunitas Garuda.

---

## 📋 Deskripsi

**GarudaHub** adalah aplikasi web full-stack yang dibangun menggunakan Laravel (PHP) sebagai backend dan HTML/CSS/JavaScript sebagai antarmuka pengguna. Aplikasi ini dirancang sebagai hub terpusat yang menyediakan fitur manajemen, informasi, dan interaksi berbasis komunitas dengan dukungan database relasional.

---

## 🛠️ Teknologi yang Digunakan

| Layer | Teknologi |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP (Laravel Framework) |
| Database | MySQL / PostgreSQL / MongoDB |
| Template Engine | Blade (Laravel) |

---

## ✨ Fitur Utama

- 🔐 Autentikasi & manajemen pengguna
- 📊 Dashboard interaktif
- 📁 Manajemen data terpusat
- 🌐 Antarmuka web responsif
- 🔗 RESTful routing dengan Laravel

---

## 🚀 Cara Instalasi & Menjalankan

### Prasyarat

Pastikan kamu telah menginstal:

- PHP >= 8.1
- Composer
- Node.js & NPM
- MySQL / PostgreSQL / MongoDB
- Git

### Langkah Instalasi

```bash
# 1. Clone repository
git clone https://github.com/musHadil007/garudaHub_Hadil.git
cd garudaHub_Hadil

# 2. Install dependensi PHP
composer install

# 3. Install dependensi JavaScript
npm install && npm run build

# 4. Salin file environment
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Konfigurasi database di file .env
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=garuda_hub
# DB_USERNAME=root
# DB_PASSWORD=

# 7. Jalankan migrasi database
php artisan migrate

# (Opsional) Jalankan seeder
php artisan db:seed

# 8. Jalankan server lokal
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

---

## 📁 Struktur Direktori

```
garudaHub_Hadil/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   └── web.php
├── .env.example
├── composer.json
└── package.json
```

---

## ⚙️ Konfigurasi Environment

Sesuaikan file `.env` dengan kebutuhan lokal kamu:

```env
APP_NAME=GarudaHub
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=garuda_hub
DB_USERNAME=root
DB_PASSWORD=
```

---

## 🤝 Kontribusi

Kontribusi sangat terbuka! Ikuti langkah berikut:

1. Fork repository ini
2. Buat branch fitur baru: `git checkout -b fitur/nama-fitur`
3. Commit perubahan: `git commit -m 'Tambah fitur: nama-fitur'`
4. Push ke branch: `git push origin fitur/nama-fitur`
5. Buat Pull Request

---

## 👤 Author

**Mustofa Hadiel Ulya** (NIM: 252410102070)
- GitHub: [@musHadil007](https://github.com/musHadil007)

---

## 📄 Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE).

---

<p align="center">Dibuat dengan ❤️ oleh Mustofa Hadiel Ulya (252410102070)</p>
