<<<<<<< HEAD
# Katalog Tanaman REST API
REST API Laravel + Sanctum untuk katalog tanaman. Nama: Evta Fernanda.

## Instalasi
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Endpoint
| Method | Endpoint | Akses | Keterangan |
|---|---|---|---|
| POST | /api/register | Public | Registrasi user |
| POST | /api/login | Public | Login, mengembalikan token |
| GET | /api/profile | Protected | Data user login |
| POST | /api/logout | Protected | Hapus token aktif |
| GET | /api/plants | Public | Daftar tanaman |
| GET | /api/plants/{id} | Public | Detail tanaman |
| POST | /api/plants | Protected | Tambah tanaman |
| PUT | /api/plants/{id} | Protected | Update seluruh data |
| PATCH | /api/plants/{id} | Protected | Update sebagian data |
| DELETE | /api/plants/{id} | Protected | Hapus tanaman |

## Validasi
| Field | Aturan |
|---|---|
| name | required, string, max 100 |
| species | required, string, max 100 |
| stock | required, integer, min 0, max 100000 |

## Contoh request & response
(isi contoh body + respons untuk register, login, dan POST /plants)

## Status HTTP
200 OK, 201 Created, 204 No Content, 401 Unauthorized, 404 Not Found, 422 Unprocessable Content

## Pengujian
Lihat `api-tests.http` (VS Code REST Client) dan screenshot di `docs/screenshots/`.
Wajib kirim header `Accept: application/json`.

## Bukti Pengujian
File skenario: `api-tests.http` (VS Code REST Client)

| No | Skenario | Status | Screenshot |
|---|---|---|---|
| 1 | Registrasi berhasil | 201 | ![](docs/screenshots/01-register-201.png) |
| 2 | Registrasi email duplikat | 422 | ![](docs/screenshots/02-register-duplikat-422.png) |
...
=======
## Cara Menjalankan Pengujian di VS Code

### 1. Install extension REST Client
1. Buka VS Code, klik ikon **Extensions** (`Cmd + Shift + X`).
2. Cari **REST Client** (penerbit: *Huachao Mao*).
3. Klik **Install**.

### 2. Siapkan project
```bash
git clone https://github.com/ferrnnandd4/laravel-plants-api.git
cd laravel-plants-api
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan serve
```

### 3. Jalankan skenario pengujian
1. Buka file `api-tests.http`.
2. Klik tulisan **Send Request** di atas tiap request.
3. Jalankan **berurutan dari skenario 1 sampai 18**.
4. Hasil muncul di panel kanan (status code dan body).
>>>>>>> 3508097ac3ddcd15ecc1a4189762116da3505bd3
