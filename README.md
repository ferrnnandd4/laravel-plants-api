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
