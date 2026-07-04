# 🛒 Sistem E-Commerce - Proyek UAS Compro

Sistem informasi e-commerce berbasis web yang dirancang untuk mengelola operasional penjualan produk fashion secara online. Sistem ini mencakup halaman katalog pelanggan (*Frontend*), keranjang belanja, manajemen transaksi terintegrasi payment gateway, hingga halaman administrator (*Backend*) untuk pengelolaan data.

---

## 👥 Identitas Mahasiswa
| Kategori | Detail Informasi |
| :--- | :--- |
| **Nama Mahasiswa** | Rifky Alfayadh |
| **Mata Kuliah** | Pemrograman Web / Komputasi Proses (Compro) |
| **Tugas** | Ujian Akhir Semester (UAS) |
| **Tautan Domain (Live)** | 🌐 [marinasi-dardah.my.id](https://marinasi-dardah.my.id) |

---

## 🛠️ Fitur Utama Sistem

### 👤 1. Modul Pelanggan (Frontend)
* **Katalog Produk:** Menampilkan galeri produk fashion aktif secara dinamis lengkap dengan kategori dan ketersediaan stok.
* **Keranjang Belanja:** Sistem keranjang belanja yang interaktif untuk menambahkan item, memperbarui kuantitas (validasi stok otomatis), dan menghapus item.
* **Direct Order:** Fitur pemesanan langsung dari beranda/katalog produk tanpa harus melalui keranjang terlebih dahulu.
* **Manajemen Transaksi:** Form detail pemesanan (nama, email, alamat, telepon, catatan) dan visualisasi status pembayaran secara real-time.
* **Midtrans Snap Integration:** Pembayaran otomatis terintegrasi menggunakan Midtrans Snap (mendukung QRIS, GoPay, E-Wallet, dan Virtual Account Transfer).

### 🔐 2. Modul Administrator (Backend)
* **Dual Login Authentication:** Login admin konvensional (username & password terenkripsi) serta integrasi login cepat sekali klik menggunakan **Google OAuth 2.0**.
* **Dashboard Admin:** Panel informasi visual mengenai data statistik pesanan masuk dan produk.
* **Manajemen Data (CRUD):** 
  * CRUD Produk & Kategori
  * CRUD Layanan & Jasa
  * CRUD Galeri Foto
  * CRUD User Admin
* **Kelola Pesanan & Kontak:** Pelacakan pesanan masuk dari pelanggan dan data pesan kritik/saran dari halaman kontak.

---

## 💻 Spesifikasi Teknologi

* **Backend Framework:** CodeIgniter 4.7.2 (PHP 8.2+)
* **Database:** MySQL
* **Admin Template:** AdminLTE 3 (Bootstrap 4)
* **Payment Gateway:** Midtrans Snap API
* **Third Party Auth:** Google API Client (OAuth 2.0)
* **Hosting Platform:** Hostinger Cloud Hosting

---


```
Buka browser dan akses **`http://localhost:8080`**. Untuk masuk ke panel admin, akses **`http://localhost:8080/login`**.
