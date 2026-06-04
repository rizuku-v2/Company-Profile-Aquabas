# 🌊 AQUABAS - Company Profile (BETA)

Website Company Profile resmi untuk **Aquabas**. Proyek ini dikembangkan menggunakan PHP (Native) dan dikustomisasi dengan Tailwind CSS untuk menghasilkan antarmuka yang responsif dan modern.

---

## 🛠️ Teknologi yang Digunakan

| Kategori | Teknologi |
|---|---|
| **Backend** | PHP (Native) |
| **Frontend** | HTML5, CSS3, JavaScript |
| **Framework/Library CSS** | Tailwind CSS, Font-Awesome |
| **Library JS** | SweetAlert2 (pop-up notifikasi interaktif) |

---

## 📁 Struktur Direktori Utama

| Path | Deskripsi |
|---|---|
| `index.php` | Halaman Utama (Home) |
| `produk.php` | Katalog & Informasi Produk Aquabas |
| `tentang.php` | Halaman Tentang Kami (Company History & Vision) |
| `tim.php` | Profil Tim/Manajemen |
| `includes/` | Komponen modular: Navbar, Header, Footer, dan konfigurasi Database (`db.php`) |
| `assets/` | Resource statis (CSS, JS, dan Gambar) |

---

## 🚀 Panduan Instalasi (Development Lokal)

Ikuti langkah-langkah berikut untuk menjalankan proyek di *localhost* (XAMPP, Laragon, atau MAMP):

### 1. Clone Repository

```bash
git clone https://github.com/rizuku-v2/Company-Profile-Aquabas-BETA.git
```

### 2. Pindahkan Folder

Pindahkan folder hasil clone ke dalam direktori root server lokal:
- **XAMPP** → `htdocs/`
- **Laragon** → `www/`

### 3. Konfigurasi Database

Buka file `includes/db.php` menggunakan code editor (misalnya VS Code), lalu sesuaikan kredensial berikut dengan konfigurasi server lokalmu:

```
hostname
username
password
database_name
```

### 4. Jalankan Aplikasi

Buka browser dan akses:

```
http://localhost/Company-Profile-Aquabas-BETA
```

---

## 🔒 Catatan Keamanan

> Pastikan file yang mengandung informasi sensitif seperti `includes/db.php` sudah terdaftar di dalam `.gitignore` agar kredensial database **tidak ikut terunggah** ke public repository.

---

*Developed with ❤️*
