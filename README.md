# LapakDigital

Platform toko & link digital personal — jual ebook, template, source code, preset, dan produk digital lainnya. Mirip Mayar.id / Lynk.id, dengan fitur linktree-style dan payment gateway Midtrans.

🌐 **Live Demo:** [demo-lapakdigital.arifsiddikm.com](https://demo-lapakdigital.arifsiddikm.com)

---

## Tech Stack

- **Backend:** PHP 8.3 + Laravel 13
- **Database:** MySQL (SQLite untuk dev)
- **Frontend:** Tailwind CSS CDN · SweetAlert2 · Lucide Icons · CKEditor 4
- **Payment:** Midtrans Snap via Riplabs Bridge
- **Email:** PHPMailer (SMTP Hostinger)
- **Font:** DM Sans + DM Serif Display (Google Fonts)

---

## Fitur

**Publik**
- Halaman beranda, explore toko, dan pencarian produk + autocomplete
- Halaman toko seller dengan tema kustom (warna, font, background, layout)
- Halaman detail produk + checkout
- Linktree-style store links dengan analytics klik
- Payment Midtrans Snap (via Riplabs Bridge + direct fallback)
- Download produk digital via token aman (limited + expired)

**Seller Dashboard** (`/dashboard`)
- CRUD produk digital (upload file ke private disk)
- Kelola pesanan & riwayat penjualan
- Saldo & request penarikan dana
- Kelola store links (drag reorder)
- Pengaturan toko: banner, tema warna, social links
- Chart revenue bulanan (6 bulan)

**Buyer** (`/akun`)
- Riwayat pembelian & download

**Admin Panel** (`/admin`)
- Dashboard statistik (revenue, user, produk, order)
- Manajemen seller, user, produk, pesanan
- Kelola penarikan dana + upload bukti transfer
- Pengaturan situs (komisi, maintenance, dll)

---

## Instalasi

```bash
# 1. Clone repo
git clone https://github.com/arifsiddikm/lapakdigital.git
cd lapakdigital

# 2. Install dependencies
composer install

# 3. Copy dan konfigurasi .env
cp file env to .env and setting your password
php artisan key:generate

# 4. Setup database MySQL
# Edit .env: DB_CONNECTION=mysql, DB_DATABASE=lapakdigital, dst
php artisan migrate
php artisan db:seed

# 5. Storage link
php artisan storage:link

# 6. Jalankan server
php artisan serve
```

Akses di `http://localhost:8000`

---

## Konfigurasi MySQL

Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lapakdigital
DB_USERNAME=root
DB_PASSWORD=
```

---

## Konfigurasi Midtrans & Email

Tambahkan ke `.env` (isi dengan key kamu sendiri):
```env
ADMIN_EMAIL=your-admin@email.com

MIDTRANS_CLIENT_KEY=
MIDTRANS_SERVER_KEY=
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_SNAP_JS_URL=https://app.sandbox.midtrans.com/snap/snap.js

RIPLABS_KEY=
RIPLABS_SNAPTOKEN_URL=https://restapi.riplabs.co.id/snaptokenlapakdigital/getsnaptoken
MIDTRANS_CALLBACK_KEY=

ADMIN_WHATSAPP=628xxxxxxxxxx
```

---

## Login Demo

| Role   | Email                        | Password    |
|--------|------------------------------|-------------|
| Admin  | admin@lapakdigital.com       | admin123    |
| Seller | arifsiddikmuharam@gmail.com  | seller123   |
| Buyer  | buyer@lapakdigital.com       | buyer123    |

Admin URL: `http://localhost:8000/admin/dashboard`

---

### Support me on

<a href="https://saweria.co/arifsiddikm" target="_blank"><img src="https://user-images.githubusercontent.com/26188697/180601310-e82c63e4-412b-4c36-b7b5-7ba713c80380.png" alt="Sawer me" height="41" width="174"></a>
