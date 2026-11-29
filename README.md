# SI Trivia — Project README

> **SI Trivia** adalah web trivia untuk kegiatan HMPS Sistem Informasi. Pemain menjawab pertanyaan dalam dua pilihan durasi (1 menit atau 2 menit), memperoleh poin berdasarkan tingkat kesulitan, dan bersaing pada leaderboard. Admin mengelola bank soal serta hasil permainan melalui panel Filament.

Dokumen ini menjadi panduan utama kolaborasi tim: cara mengambil project dari Git, menyiapkan backend dan frontend di komputer masing-masing, menjalankan aplikasi, serta memahami kontrak REST API yang digunakan frontend dan backend.

---

## 1. Ringkasan project

| Bagian | Teknologi | Tanggung jawab |
|---|---|---|
| Backend | Laravel 13, PHP 8.3+, REST API | Logika permainan, timer, validasi jawaban, perhitungan skor, penyimpanan data |
| Admin panel | Filament 5 | CRUD soal, pengelolaan game sessions/leaderboard, dashboard admin |
| Frontend | Next.js App Router, JavaScript, Tailwind CSS | Home, nickname, pemilihan mode, gameplay, game over, leaderboard pemain |
| Database | MySQL 8+ | Bank soal, sesi permainan, riwayat jawaban, user admin |
| Version control | Git + GitHub | Kolaborasi source code, branch, pull request, dan sinkronisasi tim |

**Arsitektur aplikasi:** Next.js dan Laravel berjalan sebagai dua aplikasi terpisah. Next.js berkomunikasi dengan Laravel melalui HTTP JSON API. Frontend tidak mengakses database secara langsung.

```text
Pemain / Browser
       |
       v
Next.js (Frontend) :3000
       |
       | HTTP JSON — /api/v1
       v
Laravel (Backend) :8000
       |
       +---- MySQL (si_trivia)
       |
       +---- Filament Admin (/admin)
```

### Prinsip pembagian tanggung jawab

- **Backend adalah sumber kebenaran** untuk waktu permainan, pertanyaan aktif, urutan difficulty, kunci jawaban, dan skor.
- **Frontend bertanggung jawab atas UI/UX**, countdown visual, pemilihan jawaban, navigasi layar, dan menampilkan data dari API.
- Frontend tidak boleh menghitung atau mengirim skor akhir sendiri.
- Admin mengelola soal melalui Filament. Frontend pemain hanya menerima soal aktif tanpa informasi kunci jawaban.

---

## 2. Struktur repository

Gunakan satu repository Git (*monorepo*) agar semua anggota tim mengambil versi project yang sama. Backend dan frontend tetap merupakan aplikasi terpisah.

```text
SI-Trivia/
├── README.md                     # Panduan utama untuk semua anggota tim
├── .gitignore                    # Aturan ignore tambahan di root (jika diperlukan)
│
├── backend/                      # Laravel 13 + Filament 5 + REST API
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── routes/
│   ├── tests/
│   ├── .env.example
│   ├── composer.json
│   └── artisan
│
├── frontend/                     # Next.js App Router
│   ├── public/
│   ├── src/
│   ├── .env.local.example
│   ├── package.json
│   └── next.config.*
│
├── docs/
│   ├── API-CONTRACT.md            # Detail endpoint, request, response
│   ├── DATABASE-ERD.md            # Penjelasan tabel dan relasi
│   └── DASHBOARD-DESIGN.md        # Panduan dashboard Filament
│
└── database/
    └── si_trivia.sql             # Alternatif bootstrap database via phpMyAdmin
```

Nama folder `backend` dan `frontend` adalah standar repository yang disarankan. Saat memakai starter kit yang dibagikan, pindahkan isi `backend-files/` ke folder `backend/` sesuai pemetaan di README starter kit. Folder `frontend/` dibuat dengan instalasi Next.js.

> Jangan meng-commit folder `vendor/`, `node_modules/`, `.next/`, file `.env`, `.env.local`, kredensial, atau file hasil build. Commit `composer.lock` dan `package-lock.json` agar versi dependency konsisten antaranggota.

---

## 3. Cara mengambil project dari GitHub

Bagian ini digunakan anggota tim yang **belum memiliki project di komputer**.

### 3.1. Persiapan

Install aplikasi berikut sebelum mulai:

- Git.
- PHP 8.3 atau lebih baru.
- Composer 2.x.
- MySQL 8+ (atau versi MariaDB yang kompatibel).
- Node.js 20.9 atau lebih baru dan npm.
- VS Code atau editor pilihan.

Cek instalasi melalui terminal:

```bash
git --version
php -v
composer --version
node -v
npm -v
```

### 3.2. Publikasi awal repository oleh pengelola project

Bagian ini dilakukan **satu kali** oleh orang yang membuat repository GitHub. Buat repository baru di GitHub (disarankan Private untuk project internal HMPS). Bila source code sudah ada di komputer, buat repository kosong tanpa menambahkan README, `.gitignore`, atau License dari GitHub agar tidak terjadi dua initial commit yang berbeda.

Dari terminal pada folder root `SI-Trivia/`:

```bash
git init
git add .
git status
git commit -m "chore: initialize SI Trivia project"
git branch -M main
git remote add origin <REPOSITORY-URL>
git push -u origin main

git switch -c develop
git push -u origin develop
```

Ganti `<REPOSITORY-URL>` dengan URL GitHub repository yang sebenarnya. Jika repository Git sudah diinisialisasi atau remote `origin` sudah ada, jangan jalankan `git init` atau `git remote add origin` lagi. Cek remote yang tersedia dengan `git remote -v`.

### 3.3. Clone repository

Minta URL repository GitHub dari pengelola project. Ganti `<REPOSITORY-URL>` dengan URL Git yang benar.

```bash
git clone <REPOSITORY-URL>
cd SI-Trivia
```

Contoh bentuk URL (hanya contoh format, bukan alamat repository project):

```text
https://github.com/ORGANIZATION/SI-Trivia.git
```

Jika nama folder hasil clone bukan `SI-Trivia`, masuk ke folder yang dibuat oleh Git.

### 3.4. Checkout branch kerja tim

Project menggunakan pola branch berikut:

| Branch | Fungsi | Aturan |
|---|---|---|
| `main` | Versi stabil / siap demo atau rilis | Jangan push fitur langsung ke sini |
| `develop` | Branch integrasi hasil pekerjaan tim | Semua fitur digabungkan ke sini melalui Pull Request |
| `feat/...` | Branch fitur baru | Dibuat masing-masing anggota dari `develop` |
| `fix/...` | Perbaikan bug | Dibuat dari `develop`, lalu PR ke `develop` |

Ambil branch integrasi:

```bash
git fetch origin
git switch -c develop --track origin/develop
```

Jika branch `develop` sudah pernah dibuat secara lokal:

```bash
git switch develop
git pull --rebase origin develop
```

Jika repository belum mempunyai branch `develop`, pengelola repository perlu membuatnya sekali dari `main`, lalu mengirimkannya ke GitHub:

```bash
git switch main
git pull origin main
git switch -c develop
git push -u origin develop
```

### 3.5. Update project ketika anggota lain melakukan perubahan

Sebelum mulai bekerja setiap hari, pastikan perubahan lokal sudah disimpan atau di-commit, lalu jalankan:

```bash
git status
git switch develop
git pull --rebase origin develop
```

Perintah tersebut mengambil commit terbaru dari branch `develop` dan memperbarui branch lokal.

**Jika sedang mengerjakan branch fitur**, jangan langsung berpindah branch jika masih ada perubahan yang belum disimpan. Setelah update `develop`, perbarui branch fitur dengan:

```bash
git switch feat/nama-fitur
git fetch origin
git rebase origin/develop
```

Jika terjadi conflict:

1. Buka file yang conflict dan tentukan perubahan mana yang harus dipertahankan.
2. Hapus penanda conflict seperti `<<<<<<<`, `=======`, dan `>>>>>>>`.
3. Tandai file yang sudah diperbaiki.
4. Lanjutkan rebase.

```bash
git add .
git rebase --continue
```

Batalkan proses rebase bila perlu kembali ke keadaan sebelumnya:

```bash
git rebase --abort
```

### 3.6. Kalau perubahan lokal belum siap di-commit

Simpan sementara perubahan sebelum melakukan pull atau pindah branch:

```bash
git stash push -u -m "temporary local work"
git pull --rebase origin develop
git stash pop
```

Periksa kembali hasilnya menggunakan `git status`. Jangan memakai `git reset --hard` atau menghapus folder kerja tanpa memastikan tidak ada perubahan yang belum dicadangkan.

---

## 4. Aturan kolaborasi Git

### 4.1. Membuat branch fitur

Selalu mulai dari `develop` terbaru:

```bash
git switch develop
git pull --rebase origin develop
git switch -c feat/frontend-home
```

Contoh nama branch:

```text
feat/frontend-home
feat/frontend-gameplay
feat/frontend-leaderboard
feat/backend-game-api
feat/admin-question-management
fix/game-timer
fix/leaderboard-filter
```

Gunakan nama branch pendek dan jelaskan pekerjaan yang dilakukan.

### 4.2. Simpan pekerjaan dengan commit

Periksa file yang berubah:

```bash
git status
git diff
```

Stage file yang memang dikerjakan. Contoh untuk perubahan frontend:

```bash
git add frontend/
git commit -m "feat(frontend): create home page"
```

Contoh commit lain:

```text
feat(api): add game state endpoint
feat(admin): improve question form
fix(game): handle expired session
 docs: update API contract
```

Usahakan satu commit berisi satu konteks pekerjaan yang jelas. Jangan menggunakan `git add .` tanpa memeriksa apakah `.env`, kredensial, file dump, atau file build ikut terpilih.

### 4.3. Push branch ke GitHub

```bash
git push -u origin feat/frontend-home
```

Setelah push, buka GitHub dan buat **Pull Request (PR)**:

- Base branch: `develop`.
- Compare branch: branch fitur milik sendiri.
- Isi PR: jelaskan apa yang dibuat, cara mengetes, dan screenshot jika ada perubahan UI.
- Minta minimal satu anggota tim melakukan review sebelum merge.

Jangan push langsung ke `main`. Hindari mengerjakan langsung pada branch `develop` bersama-sama.

### 4.4. Setelah PR di-merge

Sinkronkan branch lokal:

```bash
git switch develop
git pull --rebase origin develop
```

Branch fitur lokal dapat dihapus setelah pekerjaannya selesai:

```bash
git branch -d feat/frontend-home
```

### 4.5. Pembagian area kerja

| Area | Folder utama | Catatan koordinasi |
|---|---|---|
| Backend | `backend/` | Jika mengubah endpoint atau payload, update `docs/API-CONTRACT.md` dan informasikan tim frontend |
| Frontend | `frontend/` | Ikuti API contract; jangan menebak nama field atau membuat data skor sendiri |
| Database | `backend/database/`, `database/` | Migration Laravel adalah sumber schema utama; diskusikan perubahan kolom sebelum merge |
| Dokumentasi | `README.md`, `docs/` | Update dokumentasi bersamaan dengan perubahan fitur |

**Penting:** jangan mengubah nama endpoint, nama field JSON, tipe data, atau aturan response tanpa koordinasi. Perubahan API dapat membuat frontend yang sedang dikerjakan anggota lain menjadi rusak.

---

## 5. Menyiapkan backend di komputer lokal

Semua anggota yang akan mengembangkan backend atau mengetes integrasi API perlu menjalankan langkah ini.

### 5.1. Masuk ke folder backend

```bash
cd backend
```

Jika folder backend belum dibuat karena repository baru berisi dokumentasi, buat project Laravel di folder tersebut terlebih dahulu. Jangan membuat Laravel kedua di dalam folder `backend/backend`.

### 5.2. Install dependency PHP

```bash
composer install
```

Jika file `.env` belum ada:

```bash
cp .env.example .env
```

Di Windows Command Prompt dapat menggunakan:

```bat
copy .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

### 5.3. Buat database MySQL

Jalankan MySQL, lalu buat database:

```sql
CREATE DATABASE si_trivia
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Atur konfigurasi database pada `backend/.env`:

```dotenv
APP_NAME="SI Trivia API"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=si_trivia
DB_USERNAME=root
DB_PASSWORD=

FRONTEND_URL=http://localhost:3000
```

Sesuaikan username dan password dengan konfigurasi MySQL masing-masing anggota. Jangan menyalin `.env` pribadi ke GitHub.

Pastikan timezone aplikasi menggunakan `Asia/Jakarta` agar waktu yang ditampilkan konsisten:

```php
// config/app.php
'timezone' => 'Asia/Jakarta',
```

### 5.4. Jalankan migration dan seeder

```bash
php artisan migrate --seed
```

Perintah ini membuat tabel aplikasi dan mengisi soal contoh. Seeder starter menyediakan minimal contoh soal untuk setiap difficulty.

**Aturan database tim:** setiap developer menggunakan database lokal masing-masing. Jangan saling mengirim file `.env` atau menimpa database lokal anggota lain. Jika struktur tabel berubah, buat migration baru dan commit migration tersebut ke Git.

### 5.5. Buat akun admin Filament

Setiap developer yang perlu membuka panel admin dapat membuat akun lokal sendiri:

```bash
php artisan make:filament-user
```

Masukkan nama, email, dan password saat diminta. Akun tersebut digunakan untuk login ke:

```text
http://127.0.0.1:8000/admin
```

Jangan menaruh password admin di source code atau repository.

### 5.6. Jalankan backend

```bash
php artisan serve
```

Backend aktif secara default pada:

```text
http://127.0.0.1:8000
```

Cek daftar route API jika diperlukan:

```bash
php artisan route:list --path=api
```

Bersihkan cache konfigurasi setelah mengubah `.env` atau konfigurasi CORS:

```bash
php artisan optimize:clear
```

---

## 6. Menyiapkan frontend di komputer lokal

Buka terminal baru dari root repository:

```bash
cd frontend
```

Jika folder frontend belum dibuat, jalankan dari root repository:

```bash
npx create-next-app@latest frontend --js --tailwind --eslint --app --src-dir --use-npm --import-alias "@/*"
cd frontend
```

Install dependency:

```bash
npm install
```

Buat file `frontend/.env.local`:

```dotenv
NEXT_PUBLIC_API_BASE_URL=http://127.0.0.1:8000/api/v1
```

File `.env.local` bersifat lokal dan tidak boleh di-commit. Buat template `frontend/.env.local.example` untuk dibagikan ke tim.

Jalankan Next.js:

```bash
npm run dev
```

Buka:

```text
http://localhost:3000
```

### 6.1. Konfigurasi CORS

Backend membaca origin frontend dari environment `FRONTEND_URL`. Nilai default starter adalah `http://localhost:3000`.

Jika frontend memakai port atau host berbeda, sesuaikan `FRONTEND_URL` di `backend/.env` dan pastikan `backend/config/cors.php` mengizinkan origin tersebut. Setelah mengubah konfigurasi:

```bash
cd backend
php artisan config:clear
```

CORS bukan mekanisme autentikasi. CORS hanya mengatur origin browser yang boleh membaca response API.

---

## 7. Aturan inti permainan

| Nomor pertanyaan | Difficulty | Poin untuk jawaban benar |
|---|---|---:|
| 1–5 | `easy` | +10 |
| 6–10 | `medium` | +20 |
| 11 dan seterusnya | `hard` | +50 |

Aturan tambahan:

1. Pemain memasukkan nickname dengan panjang 2–30 karakter.
2. Pemain memilih mode `1` atau `2` menit.
3. Backend membuat sesi dan menetapkan `started_at` serta `ends_at`.
4. Soal dalam difficulty yang sedang aktif dipilih secara acak.
5. Soal yang sudah muncul dalam tier yang sama tidak diulang hingga seluruh soal aktif tier tersebut telah digunakan pada sesi itu. Setelah semua habis, soal pada tier tersebut dapat digunakan kembali.
6. Jawaban benar mendapatkan poin sesuai difficulty; jawaban salah mendapatkan 0 poin.
7. Setelah jawaban diterima, backend langsung menaikkan nomor pertanyaan dan mengirim `next_question`.
8. Ketika waktu habis, sesi berubah menjadi `expired` dan hasilnya dapat tampil di leaderboard.
9. Bank soal harus mempunyai setidaknya satu soal aktif pada setiap difficulty (`easy`, `medium`, `hard`) agar permainan baru dapat dimulai.

Timer pada frontend adalah countdown visual. Waktu yang sah tetap berasal dari server melalui `ends_at` dan `remaining_seconds`.

---

## 8. REST API — kontrak frontend dan backend

### 8.1. Base URL dan headers

Base URL lokal:

```text
http://127.0.0.1:8000/api/v1
```

Semua endpoint game bersifat publik pada starter ini (belum membutuhkan login pemain). Setiap request JSON menggunakan headers:

```http
Accept: application/json
Content-Type: application/json
```

API dibatasi hingga 60 request per menit per IP melalui middleware `throttle:60,1`.

**Jangan mengubah kontrak API tanpa memperbarui `docs/API-CONTRACT.md` dan menginformasikan seluruh anggota tim.**

### 8.2. Tipe nilai yang digunakan

| Field | Tipe | Nilai / aturan |
|---|---|---|
| `nickname` | string | 2–30 karakter; contoh `Cahya` |
| `mode_minutes` | integer | Hanya `1` atau `2` |
| `session.id` | string UUID | ID publik sesi; digunakan pada URL endpoint game |
| `session.score` | integer | Skor total yang dihitung backend |
| `session.status` | string | `in_progress` atau `expired` pada alur starter saat ini |
| `session.question_number` | integer | Nomor pertanyaan berikut yang sedang aktif |
| `question.id` | integer | ID internal soal; dipakai saat submit jawaban |
| `question.number` | integer | Nomor urut pertanyaan dalam sesi |
| `question.difficulty` | string | `easy`, `medium`, atau `hard` |
| `question.points_if_correct` | integer | `10`, `20`, atau `50` |
| `question.options` | object | Memiliki key `A`, `B`, `C`, `D`, setiap value berupa string |
| `selected_option` | string | Salah satu dari `A`, `B`, `C`, `D`; input huruf kecil juga diterima |
| `result.is_correct` | boolean | `true` atau `false` |
| `result.points_awarded` | integer | Poin yang diberikan untuk jawaban tersebut |
| `remaining_seconds` | integer | Sisa waktu menurut server, tidak pernah kurang dari 0 |
| `completed_at` | ISO 8601 string/null | Waktu sesi difinalisasi |

Kunci jawaban (`correct_option`) **tidak pernah dikirim** dalam payload pertanyaan untuk pemain.

### 8.3. Endpoint yang tersedia

| Method | Endpoint | Tujuan |
|---|---|---|
| `POST` | `/games/start` | Membuat sesi baru dan mengirim soal pertama |
| `GET` | `/games/{publicId}` | Mendapatkan state sesi dan pertanyaan aktif; dipakai ketika page reload |
| `POST` | `/games/{publicId}/answer` | Memeriksa jawaban, menambah skor, dan mengirim soal berikutnya |
| `POST` | `/games/{publicId}/finish` | Memfinalisasi sesi setelah waktu server habis |
| `GET` | `/leaderboard?mode_minutes=1&limit=10` | Mendapatkan leaderboard sesuai mode |

`{publicId}` adalah nilai `session.id` (UUID), bukan angka `id` tabel `game_sessions`.

---

### 8.4. Mulai permainan — `POST /games/start`

**Request URL**

```text
POST http://127.0.0.1:8000/api/v1/games/start
```

**Request body**

```json
{
  "nickname": "Cahya",
  "mode_minutes": 1
}
```

Keterangan:

- `nickname`: wajib, string 2–30 karakter.
- `mode_minutes`: wajib integer `1` atau `2`.
- Jika memilih 1 menit, backend menetapkan durasi 60 detik.
- Jika memilih 2 menit, backend menetapkan durasi 120 detik.

**Contoh response `201 Created`**

```json
{
  "session": {
    "id": "8c95e4a0-2c89-4ae3-934c-6e9c2d884b7b",
    "nickname": "Cahya",
    "mode_minutes": 1,
    "score": 0,
    "status": "in_progress",
    "question_number": 1,
    "started_at": "2026-11-29T10:00:00+07:00",
    "ends_at": "2026-11-29T10:01:00+07:00",
    "remaining_seconds": 60
  },
  "question": {
    "id": 1,
    "number": 1,
    "difficulty": "easy",
    "points_if_correct": 10,
    "question_text": "Apa kepanjangan dari CPU?",
    "options": {
      "A": "Central Processing Unit",
      "B": "Computer Personal Unit",
      "C": "Central Program Utility",
      "D": "Core Processing User"
    }
  }
}
```

**Frontend harus menyimpan:**

- `session.id` untuk request selanjutnya.
- `session.ends_at` untuk menghitung countdown berdasarkan batas waktu server.
- `question.id`, `question.number`, dan `question.options` untuk menampilkan soal serta membuat request jawaban.

Jangan menyimpan atau menebak kunci jawaban. Kunci jawaban hanya ada di backend/database.

---

### 8.5. Mendapatkan state permainan — `GET /games/{publicId}`

**Request URL**

```text
GET http://127.0.0.1:8000/api/v1/games/8c95e4a0-2c89-4ae3-934c-6e9c2d884b7b
```

Gunakan endpoint ini saat:

- Pemain me-refresh browser ketika permainan masih berjalan.
- Frontend perlu memulihkan pertanyaan aktif setelah navigasi/reload.
- Frontend perlu mengecek apakah sesi sudah berakhir.

**Response ketika permainan masih berjalan** memiliki bentuk yang sama seperti `start`: object `session` dan object `question`.

**Response ketika permainan sudah berakhir** berisi `session` dengan `status: "expired"`, `remaining_seconds: 0`, dan `question: null`.

Jangan memulai sesi baru hanya karena halaman reload. Jika UUID sesi masih tersedia, panggil endpoint ini untuk memulihkan permainan.

---

### 8.6. Mengirim jawaban — `POST /games/{publicId}/answer`

**Request URL**

```text
POST http://127.0.0.1:8000/api/v1/games/8c95e4a0-2c89-4ae3-934c-6e9c2d884b7b/answer
```

**Request body**

```json
{
  "question_id": 1,
  "question_number": 1,
  "selected_option": "A"
}
```

Keterangan field:

- `question_id`: nilai `question.id` dari response terakhir.
- `question_number`: nilai `question.number` dari response terakhir.
- `selected_option`: pilihan pemain, yaitu `A`, `B`, `C`, atau `D`.

Jangan mengirim nilai `score`, `is_correct`, atau `points_awarded`. Backend akan memeriksa jawaban dan menghitung poin.

**Contoh response `200 OK` jika benar**

```json
{
  "expired": false,
  "result": {
    "is_correct": true,
    "points_awarded": 10,
    "difficulty": "easy"
  },
  "session": {
    "id": "8c95e4a0-2c89-4ae3-934c-6e9c2d884b7b",
    "nickname": "Cahya",
    "mode_minutes": 1,
    "score": 10,
    "status": "in_progress",
    "question_number": 2,
    "started_at": "2026-11-29T10:00:00+07:00",
    "ends_at": "2026-11-29T10:01:00+07:00",
    "remaining_seconds": 44
  },
  "next_question": {
    "id": 8,
    "number": 2,
    "difficulty": "easy",
    "points_if_correct": 10,
    "question_text": "Contoh pertanyaan berikutnya",
    "options": {
      "A": "Opsi A",
      "B": "Opsi B",
      "C": "Opsi C",
      "D": "Opsi D"
    }
  }
}
```

Jika jawaban salah, response tetap `200 OK`, tetapi:

```json
{
  "is_correct": false,
  "points_awarded": 0,
  "difficulty": "easy"
}
```

Field tersebut berada di dalam object `result` pada response lengkap.

**Alur frontend setelah menerima response:**

1. Baca `result.is_correct` untuk feedback benar/salah (opsional sesuai desain UI).
2. Update skor dari `session.score`, bukan menjumlahkan skor secara mandiri.
3. Ganti soal yang tampil menggunakan `next_question`.
4. Update countdown berdasarkan nilai `session.ends_at` atau `session.remaining_seconds`.

Satu request jawaban yang valid langsung memajukan sesi ke soal berikutnya. Kombinasi `question_id` dan `question_number` harus sesuai dengan pertanyaan aktif; pengiriman jawaban lama atau replay akan ditolak.

Jika waktu server telah habis sebelum jawaban diproses, server mengembalikan `409 Conflict` dengan `expired: true`, `next_question: null`, dan state sesi yang sudah difinalisasi.

---

### 8.7. Mengakhiri permainan — `POST /games/{publicId}/finish`

**Request URL**

```text
POST http://127.0.0.1:8000/api/v1/games/8c95e4a0-2c89-4ae3-934c-6e9c2d884b7b/finish
```

Endpoint ini digunakan saat countdown frontend mencapai nol. Server tetap memeriksa waktu aslinya.

**Penting:** endpoint `finish` hanya berhasil jika waktu server sudah habis. Jika dipanggil terlalu awal, API mengembalikan `409 Conflict` dan pesan bahwa waktu server belum habis. Jangan mengakhiri permainan hanya berdasarkan state timer browser yang mungkin tidak sinkron.

**Contoh response berhasil**

```json
{
  "session": {
    "id": "8c95e4a0-2c89-4ae3-934c-6e9c2d884b7b",
    "nickname": "Cahya",
    "mode_minutes": 1,
    "score": 120,
    "status": "expired",
    "question_number": 8,
    "started_at": "2026-11-29T10:00:00+07:00",
    "ends_at": "2026-11-29T10:01:00+07:00",
    "remaining_seconds": 0
  }
}
```

Ambil skor akhir dari `response.session.score`, kemudian tampilkan layar Game Over. Setelah itu, ambil ulang leaderboard dengan mode yang sama.

---

### 8.8. Mengambil leaderboard — `GET /leaderboard`

**Request URL**

```text
GET http://127.0.0.1:8000/api/v1/leaderboard?mode_minutes=1&limit=10
```

Query parameters:

| Parameter | Wajib? | Nilai |
|---|---|---|
| `mode_minutes` | Ya | `1` atau `2` |
| `limit` | Tidak | Integer 1–50; default `10` |

Mode leaderboard harus dipisah:

- Mode 1 menit: `GET /leaderboard?mode_minutes=1&limit=10`
- Mode 2 menit: `GET /leaderboard?mode_minutes=2&limit=10`

**Contoh response `200 OK`**

```json
{
  "mode_minutes": 1,
  "data": [
    {
      "rank": 1,
      "nickname": "Cahya",
      "mode_minutes": 1,
      "score": 260,
      "completed_at": "2026-11-29T10:01:00+07:00"
    },
    {
      "rank": 2,
      "nickname": "Andi",
      "mode_minutes": 1,
      "score": 220,
      "completed_at": "2026-11-29T10:03:00+07:00"
    }
  ]
}
```

Urutan ranking:

1. Skor paling tinggi berada di urutan pertama.
2. Jika skor sama, sesi yang selesai lebih dahulu berada di urutan lebih tinggi.

Leaderboard saat ini menghitung **hasil per sesi permainan**, bukan satu record unik per nickname. Satu nickname dapat muncul lebih dari satu kali jika memainkan game beberapa kali.

---

### 8.9. Ringkasan HTTP status dan error

| HTTP status | Arti | Contoh kondisi |
|---|---|---|
| `200 OK` | Request berhasil | State, jawaban diproses, leaderboard, finish berhasil |
| `201 Created` | Resource baru dibuat | Sesi game berhasil dibuat |
| `404 Not Found` | Data tidak ditemukan | UUID sesi atau ID soal tidak ditemukan |
| `409 Conflict` | Kondisi permainan tidak sesuai | Sesi sudah berakhir, jawaban bukan soal aktif, atau finish dipanggil terlalu awal |
| `422 Unprocessable Entity` | Validasi input gagal | Nickname kosong, mode bukan 1/2, opsi bukan A–D, tier soal belum tersedia |
| `429 Too Many Requests` | Rate limit terlampaui | Lebih dari 60 request per menit dari IP yang sama |

Bentuk umum validasi Laravel `422` (teks `message` dan detail error mengikuti field yang gagal):

```json
{
  "message": "Validation failed.",
  "errors": {
    "mode_minutes": [
      "The selected mode minutes is invalid."
    ]
  }
}
```

Contoh conflict `409`:

```json
{
  "message": "Pertanyaan ini bukan pertanyaan aktif. Refresh state permainan."
}
```

Untuk kondisi waktu habis ketika submit jawaban, response `409` juga menyertakan `expired`, `session`, dan `next_question: null`.

---

## 9. Contoh integrasi API dari Next.js

Contoh berikut menggunakan JavaScript `fetch`. Simpan base URL pada environment, jangan hardcode berulang kali.

### 9.1. Helper API sederhana

Buat file misalnya `frontend/src/lib/api.js`:

```javascript
const API_BASE_URL = process.env.NEXT_PUBLIC_API_BASE_URL;

if (!API_BASE_URL) {
  throw new Error("NEXT_PUBLIC_API_BASE_URL belum diatur.");
}

export async function apiRequest(path, options = {}) {
  const response = await fetch(`${API_BASE_URL}${path}`, {
    ...options,
    headers: {
      Accept: "application/json",
      "Content-Type": "application/json",
      ...options.headers,
    },
    cache: "no-store",
  });

  const data = await response.json().catch(() => ({}));

  if (!response.ok) {
    const error = new Error(data.message || "Request API gagal.");
    error.status = response.status;
    error.data = data;
    throw error;
  }

  return data;
}
```

### 9.2. Mulai permainan

```javascript
import { apiRequest } from "@/lib/api";

export async function startGame(nickname, modeMinutes) {
  return apiRequest("/games/start", {
    method: "POST",
    body: JSON.stringify({
      nickname,
      mode_minutes: modeMinutes, // 1 atau 2
    }),
  });
}
```

### 9.3. Submit jawaban

```javascript
export async function submitAnswer(sessionId, question) {
  return apiRequest(`/games/${sessionId}/answer`, {
    method: "POST",
    body: JSON.stringify({
      question_id: question.id,
      question_number: question.number,
      selected_option: "A", // ganti sesuai pilihan pemain
    }),
  });
}
```

Dalam implementasi UI sebenarnya, `selected_option` harus berasal dari pilihan yang diklik pemain, bukan selalu `A`.

### 9.4. Ambil state dan leaderboard

```javascript
export function getGameState(sessionId) {
  return apiRequest(`/games/${sessionId}`);
}

export function getLeaderboard(modeMinutes, limit = 10) {
  const params = new URLSearchParams({
    mode_minutes: String(modeMinutes),
    limit: String(limit),
  });

  return apiRequest(`/leaderboard?${params.toString()}`);
}

export function finishGame(sessionId) {
  return apiRequest(`/games/${sessionId}/finish`, {
    method: "POST",
  });
}
```

### 9.5. Rekomendasi alur screen frontend

```text
HOME
  |
  | klik Play
  v
PRE-GAME
  | masukkan nickname
  | pilih 1 atau 2 menit
  | POST /games/start
  v
GAMEPLAY
  | render question + options
  | timer dihitung dari ends_at
  | pemain memilih A/B/C/D
  | POST /games/{id}/answer
  | gunakan next_question dari response
  | ketika countdown 0:
  | POST /games/{id}/finish
  v
GAME OVER
  | tampilkan session.score dari backend
  | GET /leaderboard?mode_minutes=...
  v
HOME
```

Jika browser reload ketika gameplay:

```text
Baca session UUID yang disimpan sementara
                |
                v
GET /games/{publicId}
                |
       +--------+--------+
       |                 |
 status in_progress   status expired
       |                 |
 tampilkan game       tampilkan Game Over
```

Simpan UUID sesi di `sessionStorage` atau mekanisme client-side sementara yang disepakati tim. Hapus data sesi lokal setelah Game Over atau ketika pemain memilih kembali ke Home. Jangan menyimpan `correct_option` di storage atau state frontend.

---

## 10. Database dan aturan perubahan schema

Tabel utama:

| Tabel | Kegunaan |
|---|---|
| `questions` | Teks soal, pilihan A–D, kunci jawaban, difficulty, status aktif |
| `game_sessions` | Satu percobaan game, nickname, mode, skor, status, waktu, soal aktif |
| `game_answers` | Jawaban setiap nomor, pilihan, benar/salah, poin, snapshot teks soal |
| `users` | Akun admin Filament (disediakan Laravel) |

Relasi inti:

```text
questions 1 ----- many game_answers
questions 1 ----- many game_sessions (current question, nullable)
game_sessions 1 ----- many game_answers
```

### Migration adalah sumber schema utama

Jika perlu mengubah struktur database:

1. Buat migration baru melalui Artisan.
2. Terapkan perubahan ke model/validasi/API bila diperlukan.
3. Jalankan migration di komputer sendiri.
4. Test alur terkait.
5. Commit file migration dan perubahan kode.
6. Beritahu tim agar menjalankan `php artisan migrate` setelah pull.

Contoh:

```bash
php artisan make:migration add_example_column_to_questions_table
php artisan migrate
```

Hindari mengubah migration lama yang sudah digunakan bersama atau sudah masuk branch integrasi. Buat migration baru agar database anggota yang sudah ada dapat diperbarui dengan aman.

### SQL import adalah alternatif, bukan cara utama

File `database/si_trivia.sql` dapat digunakan untuk bootstrap melalui phpMyAdmin. Namun, untuk project Laravel bersama, gunakan:

```bash
php artisan migrate --seed
```

**Jangan import `si_trivia.sql` lalu menjalankan migration pada database yang sama.** SQL tersebut membuat tabel secara langsung dan tidak otomatis mengisi tabel riwayat `migrations` Laravel. Pilih satu metode bootstrap saja.

---

## 11. Filament admin panel

Admin panel berjalan di backend:

```text
http://127.0.0.1:8000/admin
```

Fitur admin yang disediakan:

- **Dashboard:** statistik total permainan, pemain unik, soal aktif, skor tertinggi, tren permainan, dan permainan terbaru.
- **Bank Soal:** tambah, lihat, edit, hapus soal; atur pilihan A–D, kunci jawaban, difficulty, dan status aktif.
- **Leaderboard / Game Sessions:** lihat hasil permainan, filter mode, cari nickname, dan hapus data sesi/skor yang tidak sesuai.

Panel admin memakai autentikasi Filament. Endpoint pemain pada `/api/v1` tidak memakai login pemain pada starter ini.

Jika dashboard custom tidak muncul setelah instalasi, periksa registrasi page pada `backend/app/Providers/Filament/AdminPanelProvider.php` dan ikuti `docs/DASHBOARD-DESIGN.md`.

---

Backend menyediakan feature test untuk alur API. Jalankan dari folder `backend/`:

```bash
php artisan test
```

Periksa juga route:

```bash
php artisan route:list --path=api
```

Sebelum mengirim Pull Request, pastikan:

- [ ] Aplikasi yang diubah dapat dijalankan secara lokal.
- [ ] Tidak ada `.env`, password, token, atau credential di commit.
- [ ] Tidak ada `vendor/`, `node_modules/`, `.next/`, atau file build yang ikut di-commit.
- [ ] Perubahan API sudah memperbarui `docs/API-CONTRACT.md`.
- [ ] Perubahan database sudah memiliki migration baru.
- [ ] Backend test yang relevan berhasil.
- [ ] Frontend tidak mengirim skor atau kunci jawaban ke backend.
- [ ] UI dites untuk kondisi loading, error API, dan waktu habis.
- [ ] PR ditujukan ke `develop`, bukan langsung ke `main`.

---

## 12. Troubleshooting umum

### `SQLSTATE[HY000] [1049] Unknown database 'si_trivia'`

Database belum dibuat atau nama database di `.env` tidak sama. Buat database `si_trivia` dan cek `DB_DATABASE`.

### `SQLSTATE[HY000] [1045] Access denied`

Username/password MySQL salah. Sesuaikan `DB_USERNAME` dan `DB_PASSWORD`.

### `php artisan migrate` gagal karena tabel sudah ada

Kemungkinan database dibuat lewat `database/si_trivia.sql` sebelumnya. Gunakan database baru yang kosong untuk migration Laravel, atau lanjutkan dengan metode SQL tanpa menjalankan migration. Jangan menggabungkan kedua metode.

### API menghasilkan error CORS

Pastikan:

- Backend berjalan.
- `NEXT_PUBLIC_API_BASE_URL` menunjuk ke URL Laravel yang benar.
- `FRONTEND_URL` sama dengan origin browser, misalnya `http://localhost:3000`.
- `config/cors.php` mengizinkan origin itu.
- Sudah menjalankan `php artisan config:clear` setelah ubah konfigurasi.

### API mengembalikan `422` saat start game

Pastikan bank soal mempunyai minimal satu soal aktif untuk masing-masing difficulty: `easy`, `medium`, dan `hard`. Periksa juga nickname dan `mode_minutes`.

### API mengembalikan `409` saat finish

Timer di browser sudah mencapai nol, tetapi waktu server belum habis. Gunakan `ends_at` dari server sebagai sumber waktu. Jangan mempercepat atau memanipulasi timer lokal.

### Filament `/admin` tidak dapat dibuka

Pastikan dependency Filament sudah terpasang, panel provider sudah terdaftar, migration selesai, dan akun admin dibuat menggunakan `php artisan make:filament-user`.

### Port 8000 atau 3000 sedang digunakan

Gunakan port lain ketika menjalankan server, lalu perbarui environment API/CORS sesuai port yang dipakai. Contoh Laravel:

```bash
php artisan serve --port=8001
```

Jika backend memakai port 8001, ubah `NEXT_PUBLIC_API_BASE_URL` menjadi `http://127.0.0.1:8001/api/v1`.

---

## 13. Catatan keamanan dan deployment

Starter ini ditujukan untuk development dan integrasi awal. Sebelum dipakai dalam event publik:

- Set `APP_DEBUG=false` pada production.
- Gunakan HTTPS dan kredensial database yang kuat.
- Batasi akses akun admin dan gunakan password yang kuat.
- Backup database sebelum dan selama event.
- Review rate limit sesuai jumlah pemain serentak.
- Pertimbangkan proteksi tambahan terhadap spam, automation, dan penyalahgunaan endpoint publik.
- Jangan menganggap timer frontend sebagai pengaman; timer server tetap otoritatif.
- Uji beban API dan database jika jumlah pemain diperkirakan besar.
- Tentukan kebijakan moderasi nickname dan penghapusan data sebelum acara.

---

## 14. Referensi dokumentasi dalam repository

Dokumentasi resmi teknologi:

- [Laravel Documentation](https://laravel.com/docs)
- [Filament Documentation](https://filamentphp.com/docs)
- [Next.js Documentation](https://nextjs.org/docs)
- [Git Documentation](https://git-scm.com/doc)
