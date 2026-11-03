<div align="center">

# ✦ NISKALA ✦
### KREASI MAHASISWA ISI YOGYAKARTA · XXVI
**Visual &amp; Cinema Breakdown — Platform Web Interaktif Pameran &amp; Sinema Mahasiswa**

[![Laravel Version](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.4-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![GSAP](https://img.shields.io/badge/GSAP-3.12-88CE02?style=for-the-badge&logo=greensock&logoColor=white)](https://greensock.com/gsap/)
[![Vite](https://img.shields.io/badge/Vite-7.x-646CFF?style=for-the-badge&logo=vite&logoColor=white)](https://vitejs.dev)

<p align="center">
  <em>"Dari yang abstrak dan tak bernama, menuju wujud karya yang bermakna melalui perjumpaannya dengan audiens."</em>
  <br>
  <strong>25 – 28 November 2026 · Institut Seni Indonesia (ISI) Yogyakarta</strong>
</p>

</div>

---

## ✦ Tentang Proyek

**NISKALA** adalah perhelatan KREMA (Kreasi Mahasiswa) ISI Yogyakarta ke-XXVI yang mempertemukan eksperimen visual, arsip proses kreatif, serta sinema mahasiswa lintas jurusan. 

Platform web ini dirancang sebagai sebuah **pengalaman interaktif sinematik (*immersive web experience*)**, menggabungkan bahasa simbolik **Tarot**, struktur relasional **Rasi Bintang (*Constellations*)**, dan atmosfer malam berkabut khas galeri seni lilin dengan performa rendering modern 60fps.

---

## ✦ Arsitektur Pengalaman Pengguna (Babak I – V)

Platform ini mengadopsi struktur naratif 5 babak yang membimbing pengunjung menelusuri filosofi hingga pencetakan paspor resmi:

```mermaid
flowchart LR
    B0["Babak 0<br/>Cover Awakening"] --> B1["Babak I<br/>Tiga Pilar Filosofi"]
    B1 --> B2["Babak II<br/>Piringan Sinema"]
    B2 --> B3["Babak III<br/>Arsip Manuskrip"]
    B3 --> B4["Babak IV<br/>Peta Konstelasi"]
    B4 --> B5["Babak V<br/>Tempa Paspor"]
```

### 1. Babak 0 — The Niskala Cover Awakening
- **Visual Utama**: Kanvas malam beludru (*Deep Burgundy-Night*), 7 kartu Tarot yang mekar (*fanning deck*), astrolabe langit berputar, dan bola awan kristal (*celestial cloud orb*).
- **Fitur Interaktif**: *Astronomical countdown* menuju 25 November 2026 serta animasi *scroll-scrubbing* yang mengangkat dan melebarkan kartu layaknya tirai panggung emas.

### 2. Babak I — Tiga Pilar Filosofi Arkana (`#tentang`)
- Tiga pilar kuratorial: **Arkana XVII (The Star · Bahasa Simbolik)**, **Arkana IX (The Hermit · Galeri Cahaya Lilin)**, dan **Arkana 0 (The Fool · Peta Rasi Interpretasi)**.
- **Desktop**: *60fps GPU Sticky Camera Track* dengan mekanisme *zero-snap scrub* (kartu bertumpuk di tengah dan mekar halus saat halaman digulir).
- **Mobile**: *Interactive Stacked Tarot Deck Shuffle* (1 tumpukan deck di tengah layar yang dapat dikocok bergantian via gestur *swipe* jempol, ketukan langsung, dan tombol navigasi Romawi `XVII • IX • 0`).

### 3. Babak II — Meja Rekaman & Piringan Sinema (`#katalog`)
- Meja kurator semi-3D dengan sampul lipat persegi (*Square Gatefold Sleeves*).
- Piringan seluloid astrolabe emas yang berputar dan dapat difilter berdasarkan kategori karya.
- **Animasi 60fps Disc Flight**: Piringan vinyl meluncur terbang dari sampul meja kurator menuju *turntable dock* di dalam modal kurasi (*dossier*).
- Modal kuratorial lengkap dengan proyeksi trailer, sinopsis filosofis, dan direktori kru produksi.

### 4. Babak III — Arsip Manuskrip & Catatan Kuratorial (`#artikel`)
- **3D Interactive Grimoire / Book Reader**: Menghadirkan buku arsip tebal dengan sampul beludru berukir emas (*gold foil*), tekstur perkamen kuno, dan fisika pembalikan halaman (*page flip*) yang responsif.
- Mengarsipkan catatan proses, riset visual, dan esai kuratorial mahasiswa.

### 5. Babak IV — Peta Konstelasi Waktu & Rasi Penayangan (`#jadwal`)
- **100% Cardless & Borderless Living Constellation Space**: Langit malam interaktif yang dapat digeser (*drag/pan*) dengan kedalaman *multi-layer parallax*.
- 3 titik bintang literal bercahaya difraksi yang terhubung oleh lintasan rasi emas.
- **2.0-Second Deep-Space Warp Zoom**: Saat bintang diklik, kamera melesat masuk ke dalam rasi bintang dengan kanvas *radial motion blur* 60fps.
- Tampilan rasi dalam (*split cosmic view*) menampilkan gugusan bintang SVG hidup (*Rasi Lyra, Orion, Cygnus*) dan rangkaian *rundown* harian yang melayang di angkasa.

### 6. Babak V — Altar Pengesahan & Paspor Pengunjung (`#daftar-pass`)
- **Prasasti Monolit Kuno**: Menggunakan stylus pahat emas kuno (*Pangot / Stylus Emas*) yang melayang dan memancarkan percikan bara api (*ember & spark particles*) mengikuti setiap huruf yang diketikkan pengunjung secara *real-time*.
- **Paspor Niskala 2-Halaman**: Lembar paspor lipat ganda dengan stempel lilin segel (*wax stamp*), stempel cap kuratorial, tanda tangan pengunjung, dan QR-code unik yang dapat diunduh/dicetak di `/pass/{uuid}`.

### 7. Gerbang Kurator (Admin CMS)
- Panel administratif terlindungi untuk mengelola kurasi karya film, jadwal sesi penayangan, arsip artikel manuskrip, serta direktori dan verifikasi kehadiran paspor pengunjung.

---

## ✦ Teknologi & Dependensi

| Komponen | Teknologi |
| :--- | :--- |
| **Backend Framework** | Laravel 12.x (PHP 8.2+) |
| **Database** | SQLite (Development) / MySQL compatible |
| **Styling & Design System** | Tailwind CSS 3.4 & Custom Niskala Tokens |
| **Animasi & Motion** | GSAP 3.12 (ScrollTrigger), HTML5 Canvas 2D Motion Blur |
| **Smooth Scrolling** | Lenis Scroll v1 |
| **Fisika Taktil & 3D** | Vanilla-Tilt 3D, CSS 3D Transforms |
| **Build Tooling** | Vite 7.x |

---

## ✦ Panduan Instalasi Lokal

### 1. Prasyarat Sistem
- PHP >= 8.2 (dengan ekstensi `pdo_sqlite`, `mbstring`, `openssl`, `curl`)
- Composer >= 2.x
- Node.js >= 18.x & NPM

### 2. Kloning Repositori
```bash
git clone https://github.com/RadenSatyaPangestu/Kremaisiyk.git
cd Kremaisiyk
```

### 3. Instalasi Dependensi PHP & JavaScript
```bash
composer install
npm install
```

### 4. Konfigurasi Lingkungan
Salin file konfigurasi `.env`:
```bash
cp .env.example .env
php artisan key:generate
```

### 5. Migrasi Database & Seeding Data Kurasi
```bash
touch database/database.sqlite
php artisan migrate --seed
```
> Akun default Gerbang Kurator:
> - **Email**: `kurator@krema.isi.ac.id`
> - **Password**: `niskala2026`

### 6. Kompilasi Aset & Menjalankan Server
Jalankan kompilasi aset:
```bash
npm run build
```

Nyalakan server pengembangan:
```bash
php artisan serve
```
Buka peramban di [http://127.0.0.1:8000](http://127.0.0.1:8000).

---

## ✦ Kredit & Tim Rekayasa

**KREASI MAHASISWA (KREMA) ISI YOGYAKARTA 2026**  
*Fakultas Seni Rupa dan Desain · Institut Seni Indonesia Yogyakarta*

**Tim Rekayasa Digital &amp; Pengembangan Sistem:**
- **Raden Satya**
- **Christian Banyubiru**
- **Daniel Anlindra Kenanga**

---

<div align="center">
  <sub>✦ Ditempa dengan dedikasi untuk estetika visual dan sinema mahasiswa Indonesia ✦</sub>
</div>
