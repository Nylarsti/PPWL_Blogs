# Web MyProject — UAS Praktikum Pemrograman Web Lanjut

Aplikasi **MyProject** berisi web portofolio dan blog post berbasis **Laravel 12** yang dikembangkan untuk memenuhi Ujian Akhir Semester Mata Kuliah **Praktikum Pemrograman Web Lanjut**, Program Studi Teknologi Rekayasa Perangkat Lunak, Sekolah Vokasi, Universitas Gadjah Mada.

- **Nama:** Nayla Larasati
- **NIM:** 25/567644/SV/27217
- **Live Server:**
  - http://43.173.28.249:8016/
  - http://43.133.145.99:8016/
- **Hash Commit Video:** `c4f5b4c`

## Video UAS

- **Video YouTube Demo & Bedah Kode:** https://youtu.be/GiNjlW_iLHs

## Deskripsi Domain

Aplikasi ini mengambil domain **Portofolio & Blog Post** untuk menampilkan karya, pengalaman magang (*Experience*), riwayat pendidikan (*Education*), keahlian (*Skills*), mengunggah blog, dan menerima pesan dari pengunjung.

### Fitur Utama

- **Halaman Publik (Visitor):**
  - Beranda profil, daftar keahlian, pengalaman, dan pendidikan.
  - Daftar proyek dengan *pagination*, pencarian (*search*), filter kategori, filter teknologi/tag, dan pengurutan (*sorting*).
  - Halaman daftar artikel Blog Post (data contoh di-*generate* melalui `RandomPostSeeder`).
  - Halaman detail proyek beserta galeri gambar (`project_images`).
  - Form kontak yang dilindungi CSRF, *rate limiting* (`throttle:3,1`), dan pemrosesan notifikasi menggunakan Queue.
- **Panel Admin (Authenticated):**
  - Autentikasi login dengan middleware `auth`.
  - Dashboard ringkasan data.
  - Manajemen CRUD Proyek (termasuk upload & penggantian thumbnail dengan penghapusan file lama otomatis, serta galeri gambar), Blog Post / Artikel, Kategori, Teknologi, Pengalaman, Pendidikan, Keahlian, dan Pesan Masuk.
- **Performa, Keamanan & Pengujian:**
  - *Caching* data publik dengan invalidasi otomatis (`Cache::forget`) saat data diperbarui.
  - *Queue* berbasis database (`QUEUE_CONNECTION=database`) untuk *background job*.
  - REST API dengan format JSON dan *rate limiting*.
  - Pengujian otomatis menggunakan `php artisan test`.

## Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    categories ||--o{ projects : "has many"
    projects ||--o{ project_images : "has many"
    projects ||--o{ project_technology : "has many"
    technologies ||--o{ project_technology : "has many"

    users {
        bigint id PK
        varchar name
        varchar email
        timestamp email_verified_at
        varchar password
        varchar remember_token
        varchar role
        varchar photo
        timestamp created_at
        timestamp updated_at
    }

    categories {
        bigint id PK
        varchar name
        varchar slug
        timestamp created_at
        timestamp updated_at
    }

    projects {
        bigint id PK
        bigint category_id FK
        varchar title
        varchar slug
        varchar short_description
        text description
        varchar thumbnail
        varchar status
        date project_date
        tinyint is_featured
        varchar project_url
        varchar repository_url
        timestamp created_at
        timestamp updated_at
    }

    project_images {
        bigint id PK
        bigint project_id FK
        varchar image
        varchar caption
        int sort_order
        timestamp created_at
        timestamp updated_at
    }

    technologies {
        bigint id PK
        varchar name
        varchar slug
        timestamp created_at
        timestamp updated_at
    }

    project_technology {
        bigint project_id PK, FK
        bigint technology_id PK, FK
    }

    posts {
        bigint id PK
        varchar title
        text description
        timestamp created_at
        timestamp updated_at
    }

    contacts {
        bigint id PK
        varchar name
        varchar email
        varchar subject
        text message
        tinyint is_read
        timestamp created_at
        timestamp updated_at
    }

    experiences {
        bigint id PK
        varchar position
        varchar company
        text description
        date start_date
        date end_date
        timestamp created_at
        timestamp updated_at
    }

    educations {
        bigint id PK
        varchar institution
        varchar degree
        varchar field_of_study
        text description
        date start_date
        date end_date
        timestamp created_at
        timestamp updated_at
    }

    skills {
        bigint id PK
        varchar name
        tinyint proficiency
        timestamp created_at
        timestamp updated_at
    }
```

## Cara Instalasi (Lokal)

### Prasyarat

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL / MariaDB

### Langkah Instalasi

1. **Clone repository:**
   ```bash
   git clone https://gitlab.com/Nylarsti/portofolio
   cd portofolio
   ```

2. **Install dependensi PHP dan JavaScript:**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Salin file environment dan generate key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi `.env`:**
   Sesuaikan koneksi database dan pastikan konfigurasi queue menggunakan database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=laravel
   DB_USERNAME=root
   DB_PASSWORD=

   QUEUE_CONNECTION=database
   ```

5. **Jalankan migrasi, seeder, dan storage link:**
   ```bash
   php artisan migrate:fresh --seed
   php artisan db:seed --class=ExperienceEducationSeeder
   php artisan db:seed --class=RandomPostSeeder
   php artisan storage:link
   ```

6. **Jalankan aplikasi dan queue worker:**
   ```bash
   php artisan serve
   # Pada terminal terpisah:
   php artisan queue:work
   ```

7. **Jalankan Feature Test:**
   ```bash
   php artisan test
   ```

## Akun Admin Contoh

Gunakan akun berikut untuk masuk ke panel admin (`/login`):

- **Email:** `admin@example.com`
- **Password:** `password123`

## Daftar Endpoint API

Semua endpoint API mengembalikan respons berformat JSON dan dilindungi oleh *rate limiting* (HTTP `429 Too Many Requests` jika melebihi batas).

| Method | Endpoint | Deskripsi |
| :--- | :--- | :--- |
| `GET` | `/api/projects` | Menampilkan daftar seluruh proyek beserta kategori dan teknologi |
| `GET` | `/api/projects/{slug}` | Menampilkan detail satu proyek berdasarkan slug |
| `GET` | `/api/categories` | Menampilkan daftar seluruh kategori proyek |
| `GET` | `/api/technologies` | Menampilkan daftar seluruh teknologi/tag |

## Catatan Deployment (Docker Compose)

Aplikasi telah di-*deploy* ke server praktikum menggunakan **Docker Compose** dan dapat diakses melalui:

- **URL Utama:** `http://43.173.28.249:8016/`
- **URL Alternatif:** `http://43.133.145.99:8016/`

### Arsitektur Container

- **`app`**: Aplikasi Laravel 12 yang diekspos pada port `8016` (`8016:80`).
- **`queue`**: Worker Laravel untuk memproses *background job*.
- **`db`**: Database **MariaDB 11.4**.

### Perintah Deployment di Server

```bash
# Build dan jalankan seluruh container di background
docker compose up -d --build

# Jalankan migrasi, seeder, storage link, dan bersihkan cache
docker compose exec app php artisan migrate --seed --force
docker compose exec app php artisan db:seed --class=ExperienceEducationSeeder --force
docker compose exec app php artisan db:seed --class=RandomPostSeeder --force
docker compose exec app php artisan storage:link
docker compose exec app php artisan optimize:clear

# Verifikasi status seluruh container
docker compose ps
```