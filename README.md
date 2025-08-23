# 🚀 Laravel 10 - Default Project

Project ini merupakan boilerplate Laravel 10 standar (tanpa package autentikasi tambahan).  
Dibuat untuk kebutuhan pengembangan aplikasi berbasis Laravel dengan konfigurasi dasar yang sudah siap dijalankan.

---

## 📦 Persyaratan Sistem

Sebelum menjalankan project ini, pastikan environment kamu sudah memenuhi syarat berikut:

- PHP >= 8.1
- Composer >= 2.x
- MySQL
- Git

---

## ⚙️ Instalasi

Ikuti langkah-langkah berikut untuk menjalankan project Laravel 10 ini:

### 1. Clone Repository
```bash
git clone https://github.com/Kefas28/UC-SPARK.git
cd NAMA-REPO
````

### 2. Install Dependency via Composer

```bash
composer update
```

👉 Command ini akan meng-install semua dependency Laravel ke dalam folder `/vendor`.

### 3. Copy File Environment

```bash
cp .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Konfigurasi Database

Edit file `.env` sesuai dengan konfigurasi database lokal kamu, contoh:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Migrasi Database (Opsional)

```bash
php artisan migrate
```

### 7. Jalankan Server Lokal

```bash
php artisan serve
```

Aplikasi akan berjalan di:

```
http://127.0.0.1:8000
```

---

## 📂 Struktur Folder Penting

* `app/` → berisi kode utama aplikasi (Models, Http, Console, dll).
* `bootstrap/` → bootstrap file Laravel & cache konfigurasi.
* `config/` → file konfigurasi Laravel.
* `database/` → migration, seeder, dan factory.
* `public/` → entry point aplikasi (index.php), asset publik.
* `resources/` → view (Blade), file Vue/React (jika pakai), CSS, JS.
* `routes/` → definisi route aplikasi.
* `storage/` → cache, logs, sessions, file upload.
* `vendor/` → library hasil `composer update`.

---

## ⚡ Perintah Artisan Berguna

* `php artisan serve` → menjalankan server lokal.
* `php artisan migrate` → menjalankan migration database.
* `php artisan make:model NamaModel -m` → membuat model beserta migration.
* `php artisan route:list` → melihat daftar route.
  
---

## 📝 Lisensi

Project ini menggunakan [MIT License](https://opensource.org/licenses/MIT).

---

## 👨‍💻 Kontributor

* **Kefas Zefanya Agusya** ([@Kefas28](https://github.com/Kefas28))
