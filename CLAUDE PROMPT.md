# CLAUDE PROMPT — LapakDigital (PRD Lengkap)

> Upload file ini ke Claude baru dan minta: **"Buatkan website LapakDigital sesuai PRD ini. Kirimkan file ZIP yang relevan saja."**

---

## Konsep Umum

Nama web: **LapakDigital**
Konsep: Platform toko & link digital personal, mirip Mayar.id / Lynk.id
Nuansa warna: **putih dan hijau soft muda**
Tech stack: Laravel 13, MySQL, Tailwind CSS CDN, MVC biasa (tanpa Filament)

---

## Aturan Build

- Kirim file ZIP, hanya file yang relevan/berubah (bukan semua file Laravel default)
- Database: MySQL
- Tailwind via CDN (`cdn.tailwindcss.com`) — **tanpa @apply**, custom CSS pakai `<style>` tag native di layout
- SweetAlert2 untuk konfirmasi logout dan semua action penting
- CKEditor 4 untuk textarea rich text (deskripsi produk, dll)
- Email notifikasi pakai PHPMailer, SMTP: `smtp.hostinger.com`, SSL, port 465
- Chart pakai Chart.js
- Jangan lupa: logo, favicon SVG, HTML meta SEO di tiap halaman
- Desain form input, button, checkbox, radio, sidebar harus rapi dan konsisten — jangan sampai ada yang tidak ter-style
- Security: CSRF, strip_tags, file digital di private disk, download token, role middleware
- Locale: set `APP_LOCALE=id` dan `setLocale('id')` di AppServiceProvider untuk hindari error locale Laravel
- Untuk button autofill login di admin — autofill form (email + password) tapi login tetap manual klik tombol Login
- Logout gunakan SweetAlert confirm

---

## Role & Auth

| Role   | Akses                         |
|--------|-------------------------------|
| admin  | Admin panel `/admin/*`        |
| seller | Seller dashboard `/dashboard/*` |
| buyer  | Akun buyer `/akun/*`          |

- Semua user (non-admin) bisa jadi seller sekaligus buyer
- Middleware: `auth`, `AdminMiddleware` untuk `/admin/*`
- Guest middleware untuk halaman login/register
- Cek username availability via AJAX API

---

## Database & Migration

> Gabungkan `sessions`, `password_reset_tokens`, dan `users` dalam 1 file migration.

### Tabel Utama

**users**
```
id, name, username (unique), email (unique), email_verified_at,
password, role (enum: admin|seller|buyer, default: buyer),
phone, avatar, bio, whatsapp, store_name, store_description,
store_banner, store_theme (default: green),
theme_settings (json), social_links (json),
is_active (bool, default: true), store_is_open (bool, default: true),
total_sales (int, default: 0), rating (decimal 3,2, default: 0),
remember_token, timestamps
```

**password_reset_tokens** — `email (PK), token, created_at`

**sessions** — `id (PK), user_id (nullable FK), ip_address, user_agent, payload, last_activity`

**categories**
```
id, name, slug (unique), icon, description, is_active, sort_order, timestamps
```

**products** (dengan softDeletes)
```
id, user_id (FK seller), category_id (FK nullable),
name, slug (unique), short_description, description (longText),
price (decimal 15,2), discount_price (decimal nullable),
thumbnail, thumbnail_url_external (varchar 500 nullable),
gallery (json), file_path (private disk), file_name, file_type, file_size,
demo_url, status (enum: draft|published|archived, default: draft),
is_featured (bool), total_sales (int), rating (decimal 3,2), rating_count (int),
tags (json), sort_order (int), timestamps, softDeletes
```

**orders**
```
id, order_code (unique, format: LAPAKDIGITAL00000001),
user_id (FK buyer nullable), product_id (FK), seller_id (FK users),
buyer_name, buyer_email, buyer_phone,
price (decimal 15,2), total (decimal 15,2),
status (enum: pending|paid|failed|refunded|expired, default: pending),
payment_method, snap_token, transaction_id, notes,
paid_at, expired_at,
download_token (unique nullable), download_count (int default 0),
download_limit (int default 5), download_expired_at,
timestamps
```

**payment_logs** — `id, order_id (FK), transaction_status, payment_type, raw_payload (json), timestamps`

**product_reviews** — `id, product_id (FK), user_id (FK), order_id (FK), rating (tinyInt), comment, is_approved (bool), timestamps`

**seller_balances** — `id, user_id (FK), balance, total_earned, total_withdrawn (semua decimal 15,2), timestamps`

**withdrawals**
```
id, user_id (FK), amount (decimal 15,2),
bank_name, account_number, account_name,
status (enum: pending|approved|rejected|processed, default: pending),
notes, admin_notes, proof_image, transfer_ref,
processed_at, timestamps
```

**store_views** — `id, user_id (FK seller), ip_address, user_agent, timestamps`

**store_links**
```
id, user_id (FK), title, url, icon, type (default: link),
thumbnail, is_active, sort_order, click_count, timestamps
```
> Tipe link: `link | whatsapp | instagram | youtube | shopee | tokopedia | tiktok | telegram | website | custom`

**link_clicks** — `id, store_link_id (FK), ip_address, user_agent, referer, timestamps`

**settings** — `id, key (unique), value (text), group (default: general), timestamps`

**banners** — `id, title, image, url, is_active, sort_order, timestamps`

---

## Routes

```php
// PUBLIC
GET  /                          → home
GET  /explore                   → explore toko
GET  /cari                      → search
GET  /api/suggest               → search autocomplete
GET  /toko/{username}           → halaman toko seller
GET  /toko/{username}/{slug}    → detail produk
GET  /link/{linkId}             → redirect link + catat klik

// AUTH (guest middleware)
GET/POST /masuk   → login
GET/POST /daftar  → register
POST     /keluar  → logout (auth middleware)
GET      /api/check-username → cek ketersediaan username

// PAYMENT
GET  /checkout/{username}/{slug}          → form checkout
POST /checkout/{username}/{slug}/proses   → proses checkout
POST /payment/midtrans/notification       → webhook Midtrans
GET  /payment/finish-redirect             → halaman selesai
GET  /download/{token}                    → download file
GET  /api/order/{code}/status             → cek status order

// BUYER — prefix: /akun, name: buyer.*
GET /akun/dashboard

// SELLER — prefix: /seller & /dashboard (mirror keduanya), middleware: auth
dashboard, produk (CRUD + reorder), pesanan, saldo + tarik,
link-saya (CRUD + reorder), pengaturan-toko, akun + password

// ADMIN — prefix: /admin, middleware: auth + AdminMiddleware
dashboard, sellers (toggle), users (CRUD), produk (toggle + delete),
pesanan (detail + mark-paid), penarikan (detail + proses), pengaturan
```

---

## Halaman & Fitur Detail

### Public

**Homepage**
- Hero section dengan tagline dan CTA daftar/jual
- Fitur produk featured (carousel/grid)
- Kategori produk (icon + nama)
- Section explore seller terpopuler
- Footer dengan link penting

**Explore** — grid toko seller dengan filter + pagination

**Search** — cari produk + toko, autocomplete suggest via AJAX

**Halaman Toko** (`/toko/{username}`)
- Profil toko (avatar, banner, nama, bio, social links)
- Tema toko kustom (CSS variables inject dari DB)
- Grid produk published
- Store links (linktree-style)
- Store view counter (per IP/session)

**Detail Produk** — foto, harga (coret jika ada diskon), deskripsi, tombol beli, review

**Checkout** — form nama, email, telepon → Midtrans Snap popup

**Payment Finish** — status berhasil/gagal + link download (jika paid)

**Download** — validasi token, expired, limit → serve file dari private disk

---

### Seller Dashboard

- Sidebar dengan navigasi lengkap + desain rapi
- **Dashboard**: stats card (produk, penjualan, saldo, views), chart revenue 6 bulan (Chart.js), tabel order terbaru
- **Produk**: list + filter status + search, drag-sort, CRUD
  - Form produk: nama, kategori, deskripsi (CKEditor), harga, diskon, thumbnail (upload), file digital (upload ke private disk), demo URL, status
- **Pesanan**: tabel order dengan status badge, filter
- **Saldo**: total saldo, riwayat penarikan, form request withdrawal (bank, no. rek, nama, jumlah)
- **Link Saya**: daftar store links, tambah/edit/hapus, drag reorder
  - Tipe: WhatsApp, Instagram, YouTube, Shopee, Tokopedia, TikTok, Telegram, Website, Custom
- **Pengaturan Toko**: upload banner, deskripsi, pilih tema warna, social links (Instagram, YouTube, TikTok, dll), theme builder (primary color, font, background type)
- **Akun**: edit profil + ganti password

---

### Admin Panel

- Sidebar hijau tua, desain rapi
- **Dashboard**: stats card total, chart revenue, top seller, tabel order terbaru
- **Sellers**: list + toggle aktif/nonaktif + search/filter
- **Users**: CRUD + filter role + autofill login button
- **Produk**: list semua produk + toggle publish + delete
- **Pesanan**: list + detail + mark-paid manual
- **Penarikan**: list + detail + proses (approve/reject) + upload bukti transfer + input nomor referensi
- **Pengaturan**: site_name, site_tagline, email, komisi seller/admin, min withdrawal, maintenance mode, toggle registrasi

---

## Theme Builder (per Toko)

Disimpan di kolom `theme_settings` (JSON) di tabel users.

```json
{
  "primary_color": "#16a34a",
  "accent_color": "#22c55e",
  "text_color": "#111827",
  "font_family": "DM Sans",
  "bg_type": "flat|gradient|image",
  "bg_color": "#f0fdf4",
  "bg_color_2": "#dcfce7",
  "bg_opacity": 0.5,
  "card_style": "rounded|flat|shadow",
  "button_style": "rounded|pill|square"
}
```

Inject sebagai CSS variables ke halaman toko:
```css
--brand, --brand-light, --text, --font, --btn-radius, --card-radius, --bg-overlay-opacity
```

---

## Payment — Midtrans via Riplabs

### Flow
1. User submit checkout → generate `order_code` (format: `LAPAKDIGITAL00000001`)
2. Request snap token ke Riplabs API (primary) → fallback ke direct Midtrans API
3. Tampilkan Midtrans Snap popup
4. Midtrans kirim webhook ke `/payment/midtrans/notification`
5. Verifikasi callback key → update status order → kirim email download ke buyer

### Riplabs Request Format
```
POST {RIPLABS_SNAPTOKEN_URL}
form-data: key, order_id, total_harga, nama, email, notelp, namaproduk
Response: { "status": true, "snaptoken": "uuid" }
```

### ENV yang dibutuhkan (isi sendiri, jangan hardcode di kode)
```
ADMIN_EMAIL=
MIDTRANS_CLIENT_KEY=
MIDTRANS_SERVER_KEY=
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_SNAP_JS_URL=https://app.sandbox.midtrans.com/snap/snap.js
MIDTRANS_ORDER_PREFIX=INV
RIPLABS_KEY=
RIPLABS_SNAPTOKEN_URL=https://restapi.riplabs.co.id/snaptokenlapakdigital/getsnaptoken
MIDTRANS_CALLBACK_KEY=
ADMIN_WHATSAPP=
```

---

## Email — PHPMailer

```
SMTP: smtp.hostinger.com
Enkripsi: SSL
Port: 465
From: noreply@[domain-kamu].com
```

Kirim notifikasi:
- Order baru → ke admin & seller
- Pembayaran berhasil + link download → ke buyer

---

## Seeder Default

- **1 Admin**: `admin@lapakdigital.com` / `admin123`
- **4 Seller** (tema berbeda): `seller123`
- **5 Buyer**: `buyer123`
- 8 Kategori: Ebook, Template, Source Code, Desain Grafis, Kursus Online, Plugin & Tools, Video & Audio, Preset & Filter
- 10 Produk demo (dengan Unsplash thumbnail via kolom `thumbnail_url_external`)
- 8 Orders + payment logs + reviews
- Settings default (komisi 80/20, min withdrawal 50rb, dll)
- Store links tiap seller

---

## Model Penting — Method & Accessor

**User model:**
- `getAvatarUrlAttribute()` — fallback ke ui-avatars.com
- `getStoreBannerUrlAttribute()`
- `getStoreUrlAttribute()` → route store.show
- `getEffectiveStoreNameAttribute()` → store_name ?: name + "'s Lapak"
- `getThemeAttribute()` → merge defaults + theme_settings JSON
- `getThemeCssAttribute()` → generate CSS variables string
- `getThemeBackgroundCssAttribute()` → background CSS
- `generateUsername(name)` static → slug + increment kalau sudah ada
- Relations: products, orders, sales, sellerBalance, withdrawals, reviews, storeViews, storeLinks
- `isAdmin()`, `isSeller()`, `isBuyer()`

**Product model:**
- `getThumbnailUrlAttribute()` → prioritas: upload > thumbnail_url_external > placeholder

---

## Catatan CSS (Wajib Diikuti)

> Tailwind via CDN — @apply TIDAK bisa digunakan.
> Semua custom CSS harus ditulis CSS native murni di `<style>` tag di layout.

Wajib ada style untuk:
- `.navbar`, `.nav-logo`, `.nav-link`
- `.btn`, `.btn-primary`, `.btn-secondary`, `.btn-danger`, `.btn-outline`
- `.card`, `.form-input`, `.form-label`, `.form-select`, `.form-textarea`
- `.badge`, `.badge-success`, `.badge-warning`, `.badge-danger`
- `.sidebar`, `.sidebar-link`, `.sidebar-link.active`
- Responsive mobile menu / hamburger
- Semua checkbox dan radio harus terlihat styled

---

## Keamanan

- CSRF token di semua form POST/PUT/DELETE
- `strip_tags()` pada input teks yang ditampilkan ke publik
- File digital disimpan di **private disk** (bukan public)
- Download hanya via token unik (random 64 char), limited count, ada expired date
- Midtrans callback diverifikasi dengan `MIDTRANS_CALLBACK_KEY`
- Role-based access control via middleware
- `@method('PUT')/@method('DELETE')` di form HTML

---

## File yang Perlu Dikirim (Bukan Semua File Laravel)

Prioritaskan file-file ini:
- `routes/web.php`
- `app/Http/Controllers/*` (semua controller)
- `app/Models/*`
- `app/Services/*` (MidtransService, EmailService)
- `app/Http/Middleware/*`
- `database/migrations/*`
- `database/seeders/DatabaseSeeder.php`
- `resources/views/**/*.blade.php`
- `config/midtrans.php`
- `.env.example`
- `README.md`
