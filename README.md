
# Mini Project Kasir Rumah Sakit  
**Laravel 12 – PostgreSQL**

Aplikasi kasir rumah sakit berbasis Laravel 12 yang mendukung transaksi pembayaran, voucher, asuransi, dashboard marketing, serta laporan transaksi harian otomatis dalam bentuk Excel yang dikirim melalui email menggunakan Laravel Scheduler (Cron Job).

Untuk mempermudah testing, berikut akun demo yang sudah tersedia:

| Role      | Nama          | Email                | Password     |
|-----------|---------------|--------------------|-------------|
| Kasir     | Kasir Demo    | kasir@gmail.com      | kasir123    |
| Marketing | Marketing Demo| marketing@gmail.com  | marketing123 |


---

## 1. Teknologi yang Digunakan

- PHP 8.5
- Laravel 12
- PostgreSQL
- Laravel Scheduler (Cron Job)
- Maatwebsite Excel
- Tailwind CSS
- Chart.js
- SMTP Email (Gmail / Yopmail)

---

## 2. Kebutuhan Sistem

Pastikan environment sudah memenuhi kebutuhan berikut:

- PHP >= 8.5
- Composer
- PostgreSQL >= 13
- Node.js & NPM
- Git
- SMTP Email aktif (Gmail App Password / SMTP lainnya)

Cek versi:
```bash
php -v
composer -V
psql --version
node -v
```

---

## 3. Clone Repository dari GitLab

```bash
http://gitrc.rsdeltasurya.com/aryhnr/mini-project-kasir-rumahsakit.git
cd mini-project-kasir-rumahsakit
```

---

## 4. Install Dependency Backend

```bash
composer install
```

> Semua dependency (termasuk `maatwebsite/excel`) akan otomatis ter-install dari `composer.lock`.

---

## 5. Setup Environment (.env)

Salin file `.env.example`:

```bash
cp .env.example .env
```

Edit `.env`:

```env
APP_NAME="Mini Project Kasir RS"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
APP_TIMEZONE=Asia/Jakarta

APP_LOCALE=id
APP_FALLBACK_LOCALE=id

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=mini_project_kasir
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

Generate key aplikasi:

```bash
php artisan key:generate
```

---

## 6. Setup Database PostgreSQL

Buat database:

```sql
CREATE DATABASE mini_project_kasir;
```

Jalankan migration dan seeder:

```bash
php artisan migrate --seed
```

---

## 7. Install Dependency Frontend

```bash
npm install
npm run build
```

---

## 8. Storage & Permission

Buat symbolic link storage:

```bash
php artisan storage:link
```

Pastikan folder berikut writable:

* `storage/`
* `bootstrap/cache/`

---

## 9. Konfigurasi Email (SMTP)

Contoh menggunakan Gmail App Password:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=interview.deltasurya@yopmail.com
MAIL_PASSWORD=APP_PASSWORD_GMAIL
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=interview.deltasurya@yopmail.com
MAIL_FROM_NAME="Kasir RS Delta Surya"

```

> `MAIL_PASSWORD` **bukan password email**, tapi **App Password Gmail**.

---
### Cara Membuat App Password Gmail

Sebelum bisa digunakan di Laravel, Gmail harus menggunakan **2-Step Verification (2FA)** dan App Password.

---

#### Aktifkan 2-Step Verification (2FA)
1. Buka akun Google: [https://myaccount.google.com/security](https://myaccount.google.com/security)  
2. Cek **2-Step Verification** jika sudah aktif lanjut buat **APP Password**
3. jika belum, klik **2-Step Verification**
4. Ikuti langkah-langkah verifikasi:  
   - Bisa pakai **SMS**, **telepon**, atau **Google Authenticator**  
5. Setelah selesai, 2FA aktif di akun Gmail kamu

---

#### Buat App Password
1. buka akun Google: https://myaccount.google.com/apppasswords
2. Isi nama bebas, misal: `Laravel Kasir RS` → klik **Generate**  
3. Google akan menampilkan **16 karakter password**  
   - Contoh: `abcd efgh ijkl mnop`  
   - **Catatan:** jangan pakai spasi saat dimasukkan ke `.env`, jadi: `abcdefghijklmnop`  
4. Salin password ini, dan masukkan ke `.env` Laravel:  

```env
MAIL_PASSWORD=abcdefghijklmnop
```

## 10. Menjalankan Aplikasi

```bash
php artisan serve
npm run dev
```

Akses aplikasi:

```
http://127.0.0.1:8000
```

---

## 11. Cron Job Laporan Transaksi Harian

### Deskripsi

Cron Job akan berjalan **setiap jam 01:00 dini hari**, mengambil seluruh transaksi pembayaran **hari kemarin**, mengekspor ke **Excel**, lalu mengirimkannya ke email:

```
interview.deltasurya@yopmail.com
```

---

### 11.1 Command Laporan

```bash
php artisan report:daily
```

---

### 11.2 Scheduler (Laravel 12)

`routes/console.php`

```php
use Illuminate\Support\Facades\Schedule;

Schedule::command('report:daily')
    ->dailyAt('23:59')
    ->withoutOverlapping();
```


---

## 12. Struktur Laporan Excel

* Tanggal transaksi
* Kode transaksi
* Nama pasien
* Asuransi
* Total pembayaran
* Kasir
* Waktu pembayaran

File disimpan sementara di:

```
storage/app/private/
```

---

## 13. Testing Manual

Test laporan harian:

```bash
php artisan report:daily
```

---

## 14. Catatan Penting

* Laravel 12 **tidak menggunakan Kernel Scheduler**
* Scheduler didefinisikan di `routes/console.php`
* `maatwebsite/excel` otomatis aktif via auto-discovery
* Storage `private` aman dan tidak public-accessible

---

## 15. Penutup

Project ini dibuat sebagai bagian dari technical test dan menampilkan:

* Manajemen transaksi
* Integrasi asuransi & voucher
* Dashboard analytics
* Otomatisasi laporan harian via cron job

Jika terdapat kendala saat setup atau testing, pastikan:

* Konfigurasi `.env` sudah benar
* Database PostgreSQL aktif
* SMTP email valid

---
