# Fitur-Fitur Baru CafeMu

## 1. Nomor Register Pesanan (Register Number)

**Deskripsi:** Setiap pesanan yang dibuat otomatis mendapatkan nomor register unik dengan format `ORD-YYYYMMDDHHmmss-XXX`

**Lokasi:**
- Model: `app/Models/Order.php` - Auto-generated saat membuat order baru
- View: Ditampilkan di dashboard, laporan pemasukan, dan detail pesanan
- Database: Kolom `register_number` di tabel `orders`

**Penggunaan:**
- Nomor register ditampilkan di setiap pesanan untuk memudahkan identifikasi
- Format: `ORD-20260516123456-123`

---

## 2. Notifikasi Berbunyi (Sound Notification)

**Deskripsi:** Admin akan mendengar notifikasi bunyi ketika ada pesanan baru masuk

**Lokasi:** `resources/views/admin/dashboard.blade.php` (JavaScript)

**Fitur:**
- Bunyi beep otomatis terdengar saat ada pesanan baru
- Menggunakan Web Audio API (tidak perlu file audio eksternal)
- Frekuensi 800Hz, durasi 0.5 detik
- Refresh otomatis setiap 5 detik untuk deteksi pesanan baru

**Cara Kerja:**
1. Dashboard melacak jumlah pesanan total
2. Ketika jumlah pesanan bertambah, sistem memutar bunyi notifikasi
3. Musik yang diputar adalah nada murni 800Hz yang lembut

---

## 3. Admin Dapat Menghapus Pesanan dari Laporan (Delete Order)

**Deskripsi:** Admin dapat menghapus 1 baris pesanan dari laporan pemasukan

**Lokasi:**
- Controller: `app/Http/Controllers/AdminController.php` - Method `destroyOrder()`
- View: `resources/views/admin/reports/income.blade.php`
- Route: `DELETE /admin/orders/{order}`

**Fitur:**
- Tombol "Hapus" di setiap baris pesanan di laporan pemasukan
- Konfirmasi sebelum penghapusan untuk mencegah kesalahan
- Hapus otomatis cascade ke OrderItems

**Cara Menggunakan:**
1. Pergi ke menu "Laporan" (admin hanya)
2. Cari pesanan yang ingin dihapus
3. Klik tombol "Hapus" di kolom Aksi
4. Konfirmasi penghapusan
5. Pesanan akan dihapus dari database dan laporan

---

## 4. User Kasir Dapat Membuat Pesanan untuk Pelanggan

**Deskripsi:** User dengan role 'cashier' dapat membuat pesanan langsung dari dashboard tanpa perlu QR code

**Lokasi:**
- Controller: `app/Http/Controllers/AdminController.php`
  - Method `createCashierOrder()` - Tampilkan form
  - Method `storeCashierOrder()` - Simpan pesanan
- View: `resources/views/admin/cashier/order-create.blade.php`
- Route: 
  - GET `/admin/order/create` - Form pemesanan
  - POST `/admin/order` - Simpan pesanan
- Middleware: `app/Http/Middleware/EnsureIsCashier.php`

**Fitur:**
- Form lengkap untuk membuat pesanan
- Pilih meja, nama pelanggan, metode pembayaran
- Tambah/hapus item menu dengan quantity
- Preview total harga real-time
- Validasi input yang ketat

**Cara Menggunakan:**
1. Login sebagai user kasir
2. Klik tombol "+ Buat Pesanan" di dashboard
3. Isi informasi pesanan:
   - Pilih meja tempat pelanggan duduk
   - (Opsional) Masukkan nama pelanggan
   - Pilih metode pembayaran (Tunai/QRIS)
4. Tambahkan menu dari daftar:
   - Masukkan jumlah item
   - Klik tombol "+" untuk menambah ke pesanan
5. Review pesanan di ringkasan
6. Klik "Buat Pesanan" untuk menyimpan
7. Pesanan akan muncul di dashboard dengan nomor register

**Batasan:**
- Hanya user dengan role 'cashier' yang dapat mengakses
- User dengan role 'admin' tidak bisa menggunakan fitur ini
- Minimal 1 item menu harus ada dalam pesanan

---

## File-File yang Dimodifikasi/Dibuat

### Migrations
- ✅ `database/migrations/2026_05_16_000000_add_register_number_to_orders_table.php` (DIMODIFIKASI)

### Models
- ✅ `app/Models/Order.php` (DIMODIFIKASI) - Tambah register_number dan auto-generate

### Controllers
- ✅ `app/Http/Controllers/AdminController.php` (DIMODIFIKASI)
  - `destroyOrder()` - Hapus pesanan
  - `createCashierOrder()` - Form kasir
  - `storeCashierOrder()` - Simpan pesanan kasir
  - Update `recentOrdersJson()` - Tambah register_number

### Middleware
- ✅ `app/Http/Middleware/EnsureIsCashier.php` (BARU)

### Routes
- ✅ `routes/web.php` (DIMODIFIKASI)
  - Tambah route delete order
  - Tambah routes cashier order creation

### Views
- ✅ `resources/views/admin/dashboard.blade.php` (DIMODIFIKASI)
  - Tambah kolom register_number
  - Tambah sound notification JavaScript
  - Tambah menu button untuk kasir
  
- ✅ `resources/views/admin/reports/income.blade.php` (DIMODIFIKASI)
  - Tambah kolom register_number
  - Tambah tombol delete untuk setiap pesanan
  
- ✅ `resources/views/admin/cashier/order-create.blade.php` (BARU)
  - Form lengkap pembuatan pesanan

---

## Database Schema

### Tabel `orders` - Kolom Baru

| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| register_number | string | Nomor register unik, auto-generated |

---

## Testing

### Test Scenario 1: Nomor Register
```
1. Buat pesanan baru dari QR code atau kasir
2. Periksa nomor register di database: SELECT register_number FROM orders;
3. Verifikasi format: ORD-YYYYMMDDHHmmss-XXX
```

### Test Scenario 2: Notifikasi Bunyi
```
1. Buka dashboard di browser dengan speaker aktif
2. Buat pesanan baru dari QR code/kasir
3. Tunggu max 5 detik
4. Dengarkan bunyi beep notifikasi
```

### Test Scenario 3: Hapus Pesanan
```
1. Login sebagai admin
2. Pergi ke Laporan Pemasukan
3. Klik tombol "Hapus" di pesanan mana saja
4. Konfirmasi penghapusan
5. Verifikasi pesanan hilang dari tabel dan database
```

### Test Scenario 4: Kasir Membuat Pesanan
```
1. Login sebagai user kasir
2. Di dashboard, klik "+ Buat Pesanan"
3. Isi form:
   - Pilih meja
   - Masukkan nama (optional)
   - Pilih metode pembayaran
   - Tambah beberapa menu items
4. Klik "Buat Pesanan"
5. Pesanan muncul di dashboard dengan register number
```

---

## Catatan Teknis

- Register number dijamin unik via database constraint
- Delete pesanan secara otomatis menghapus order items via cascade
- Sound notification hanya jika browser mendukung Web Audio API
- Kasir middleware memastikan hanya user cashier yang bisa akses fitur
- Semua validasi dilakukan di backend untuk keamanan

