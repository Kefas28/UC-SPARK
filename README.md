# 🚀 Laravel 10 Project

## 📌 Deskripsi
Project ini dibangun menggunakan **Laravel 10**, sebuah framework PHP modern yang powerful untuk membangun aplikasi web dengan fitur **MVC, Eloquent ORM, Authentication, Queue, Event, Artisan CLI**, dan masih banyak lagi.  

Repository ini berisi kode sumber aplikasi beserta dokumentasi untuk proses instalasi, konfigurasi, dan penggunaan.

---

## ✨ Fitur Utama
- ✅ Framework **Laravel 10**
- ✅ **Authentication & Authorization** (Breeze/Fortify/Jetstream opsional)
- ✅ CRUD Data (Create, Read, Update, Delete)
- ✅ RESTful API (opsional jika ada)
- ✅ Middleware untuk keamanan
- ✅ Migration, Seeder, dan Factory untuk database
- ✅ Integrasi dengan **Blade Template Engine**
- ✅ API Resource & Validation
- ✅ Unit Testing dengan PHPUnit/Pest

---

## 📂 Struktur Folder
```

project-name/
├── app/                # Business logic (Models, Controllers, etc.)
├── bootstrap/          # Bootstrap file
├── config/             # Konfigurasi aplikasi
├── database/           # Migration, Seeder, Factory
├── public/             # Public assets (index.php, css, js)
├── resources/          # Views (Blade), lang, js, css
├── routes/             # Web & API routes
├── storage/            # Cache, logs, uploads
├── tests/              # Unit & Feature testing
├── artisan             # Artisan CLI
└── composer.json       # Dependencies

````

---

## ⚙️ Persyaratan Sistem
- PHP >= 8.1
- Composer >= 2.x
- MySQL
- Git (untuk version control)

---

## 📥 Instalasi

Clone repository:
```bash
git clone https://github.com/Kefas28/UC-SPARK.git
cd project-name
````

Install dependencies:

```bash
composer install
npm install && npm run build
```

Copy file environment:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Atur konfigurasi database di file **.env**:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=
```

Migrasi dan seed database:

```bash
php artisan migrate --seed
```

Jalankan server:

```bash
php artisan serve
```

---

## 🔑 Authentication (Opsional)

Jika menggunakan **Laravel Breeze/Jetstream/Fortify**, jalankan:

```bash
composer require laravel/breeze --dev
php artisan breeze:install
npm install && npm run dev
php artisan migrate
```

---

## 🧪 Testing

Jalankan unit test dengan:

```bash
php artisan test
```

atau

```bash
./vendor/bin/pest
```

---

## 📡 API Routes (Jika ada API)

Cek daftar endpoint API:

```bash
php artisan route:list
```

Contoh request:

```http
GET /api/users
POST /api/users
```

---

## 🛠 Deployment

1. Upload project ke server
2. Jalankan `composer install --optimize-autoloader --no-dev`
3. Jalankan `php artisan migrate --force`
4. Jalankan `php artisan config:cache`
5. Jalankan `php artisan route:cache`
6. Jalankan `php artisan view:cache`

---

## 👨‍💻 Kontributor

* **Kefas Zefanya Agusya** – Developer

---

## 📄 Lisensi

Project ini menggunakan lisensi **MIT** – bebas digunakan, dimodifikasi, dan disebarkan dengan mencantumkan kredit.
