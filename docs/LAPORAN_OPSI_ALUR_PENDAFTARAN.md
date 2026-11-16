# LAPORAN EVALUASI, OPSI, DAN REKOMENDASI ALUR PENDAFTARAN & ALOKASI KURSI
## PAMERAN KARYA KREMA ISI YOGYAKARTA 2026 (NISKALA)

---

### I. LATAR BELAKANG & TUJUAN
Pameran KREMA ISI Yogyakarta 2026 adalah pameran seni dan pemutaran karya sinematik tahunan mahasiswa dengan akses tiket gratis untuk publik, sivitas akademika, media, dan delegasi seni.

Tantangan utama sistem registrasi & ticketing pada pameran ini meliputi:
1. **Kapasitas Terbatas**:
   - **Studio Utama (Bioskop Mini FSRD)**: 80 kursi teater bertingkat (akustik cinema optimal).
   - **Ruang Alternatif (Panggung Terbuka & Layar 2)**: 150 tempat duduk amfiteater komunal (*overflow venue*).
2. **Karakteristik Tiket Gratis**:
   - Tingkat ketidakhadiran (*no-show rate*) pada acara gratis di Indonesia umumnya berkisar antara **30% s.d. 50%**.
   - Jika penonton diperbolehkan memilih kursi spesifik secara online dari jauh hari, kursi di Studio Utama akan ludes dalam hitungan menit, namun pada hari-H bioskop berisiko tampak separuh kosong karena banyak pemegang tiket tidak hadir (*phantom booking*).
3. **Ekspektasi Pengalaman Pengguna (UX)**:
   - Pengunjung menginginkan kejelasan status: apakah mereka pasti dapat duduk di bioskop atau di panggung terbuka, serta bagaimana alur dari pendaftaran hingga duduk di dalam teater.

---

### II. PERBANDINGAN 3 MODEL ALUR PENDAFTARAN & TIKET

Berikut adalah bedah komparatif 3 model alur registrasi yang dapat diterapkan pada KREMA ISI 2026:

```
+----------------------------------------------------------------------------------------------------+
| MODEL 1: HYBRID GATE ALLOCATION (FCFS DI GERBANG)                                                  |
| Daftar Online -> Paspor 4:3 (QR Masuk) -> Scan di Gerbang -> Kursi Terkunci (1-80 / Overflow)     |
+----------------------------------------------------------------------------------------------------+
| MODEL 2: ONLINE CINEMA SEAT SELECTION (ALA XXI / CGV)                                              |
| Daftar Online -> Buka Denah Bioskop -> Klik Kursi A1-H10 -> Tiket Paspor Memuat Nomor Kursi Tetap  |
+----------------------------------------------------------------------------------------------------+
| MODEL 3: RESERVASI TIKET + CHECK-IN ONLINE H-1 JAM                                                 |
| Daftar Online (Voucher) -> Konfirmasi Mandiri 1 Jam Sebelum Layar -> Kunci Kursi / Antrean Gerbang |
+----------------------------------------------------------------------------------------------------+
```

---

#### 1. MODEL 1: HYBRID GATE ALLOCATION (Alur Saat Ini)
**Deskripsi Alur**:
1. Calon pengunjung mengisi form registrasi di `/artefak-pass` (nama, instansi, peran, kontak).
2. Sistem langsung menerbitkan **Artefak Paspor Digital Kolektibel (rasio 4:3)** dengan kode tiket unik (`KREMA-26-XXXX`) dan QR Code dinamis.
3. Nomor kursi belum tertera di tiket; status tiket: `Menunggu Kedatangan di Gerbang`.
4. Di hari-H festival, panitia memindai QR pengunjung di pintu masuk (`/admin/scan`):
   - Pengunjung ke-1 s.d. ke-80: otomatis dialokasikan ke **Studio Utama (Kursi #01 s.d. #80)**.
   - Pengunjung ke-81 s.d. ke-230: otomatis dialokasikan ke **Ruang Alternatif**.
5. Layar tiket di HP pengunjung langsung ter-update otomatis menampilkan nomor kursi mereka.

* **Kelebihan**:
  - **Efisiensi Keterisian 100%**: Menjamin seluruh 80 kursi bioskop mini terisi penuh oleh orang yang benar-benar sudah berdiri di lokasi fisik.
  - **Mencegah Calo & Bot**: Tidak ada pihak yang bisa menimbun kursi-kursi strategis dari rumah.
  - **Alur Cepat**: Pendaftaran online selesai dalam < 1 menit tanpa perlu mikir milih baris kursi.
* **Kelemahan**:
  - Pengunjung yang mendaftar lebih awal secara online bisa merasa kurang mendapat kepastian kursi teater jika mereka datang mepet jam tayang.
  - Berpotensi terjadi antrean lebih awal di pintu screening bagi penonton yang mengincar kursi bioskop utama.

---

#### 2. MODEL 2: FULL ONLINE SEAT SELECTION (Pilih Kursi Langsung di Web)
**Deskripsi Alur**:
1. Pengunjung masuk ke halaman pendaftaran `/artefak-pass`.
2. Muncul denah bioskop interaktif 80 kursi (A1 s.d. H10) yang menunjukkan kursi mana saja yang masih kosong (hijau) dan yang sudah terambil (merah).
3. Pengunjung mengklik kursi favorit (misal: C05), lalu mengisi data diri dalam batas waktu reservasi (misal: 5 menit countdown).
4. Tiket yang diterbitkan sudah mencantumkan: `Studio Utama · Kursi C05`.
5. Jika 80 kursi bioskop telah habis, form baru mengalihkan ke pendaftaran Ruang Alternatif.

* **Kelebihan**:
  - Kepuasan psikologis tinggi bagi penonton (merasa seperti memesan tiket bioskop komersial).
  - Penonton tahu persis posisi duduknya sebelum berangkat ke kampus ISI Yogyakarta.
* **Kelemahan & Risiko Operasional**:
  - **Masalah Kursi Hantu (*Ghost Seats*)**: Karena tiket gratis, banyak orang yang memesan kursi A1-H10 tetapi mendadak berhalangan hadir. Akibatnya, pemutaran film dimulai dengan banyak bangku kosong di tengah, sementara penonton lain yang antusias di luar tidak boleh masuk karena kursinya sudah "dipesan online".
  - **Kekecewaan Kuota Cepat Habis**: 80 kursi akan habis dalam hitungan jam setelah link dibuka, menimbulkan persepsi festival "sudah penuh", padahal kapasitas sebenarnya belum tentu terisi pada hari pemutaran.

---

#### 3. MODEL 3: RESERVASI ONLINE + AUTO-RELEASE RE-CONFIRMATION (Sistem Hybrid Gelombang)
**Deskripsi Alur**:
1. Calon penonton memesan tiket online dengan memilih kursi Studio Utama.
2. Penonton wajib hadir dan melakukan pemindaian fisik di gerbang **maksimal 15 menit sebelum film dimulai**.
3. Jika pada H-15 menit penonton belum memindai tiket di gerbang, **sistem otomatis membatalkan alokasi kursi tersebut (*auto-release*)** dan melelang kursinya kepada antrean penonton *on-the-spot* di Ruang Alternatif.

* **Kelebihan**:
  - Menggabungkan kepastian penonton awal dengan proteksi kursi kosong di bioskop.
* **Kelemahan**:
  - Membutuhkan sistem automasi cron-job ketat dan pemahaman penonton mengenai batas waktu (bisa terjadi komplain jika ada penonton terlambat 5 menit karena macet jalanan lalu kursinya hangus).

---

### III. MATRIKS PERBANDINGAN TINGKAT KEBERHASILAN

| Indikator Penilaian | Model 1 (Gate FCFS - Saat Ini) | Model 2 (Pilih Kursi Online) | Model 3 (Reservasi + Batas Waktu) |
| :--- | :---: | :---: | :---: |
| **Keterisian Kursi Bioskop** | **100% Penuh (Optimal)** | 60% – 70% (Banyak Kosong) | 90% – 95% |
| **Kemudahan Pengunjung** | Cepat, tanpa mikir pilih kursi | Butuh waktu interaksi denah | Butuh disiplin waktu ketat |
| **Beban Server & Concurrency** | Sangat Rendah | Tinggi (Seat Lock Race) | Sedang |
| **Kesiapan Sistem Saat Ini** | **100% Siap Digunakan** | Perlu perombakan form regis | Perlu modul cron auto-release |
| **Kesesuaian Event Kampus Gratis** | **Sangat Sesuai** | Kurang Sesuai | Cukup Sesuai |

---

### IV. REKOMENDASI STRATEGIS & KESIMPULAN

#### Rekomendasi Utama:
**Pertahankan Model 1 (Hybrid Gate Allocation)** dengan penyempurnaan komunikasi copywriting yang transparan dan bersahabat:
1. **Mengapa Model 1 Paling Tepat untuk Pameran KREMA ISI 2026**:
   - Sebagai pameran karya dan screening gratis, prioritas nomor satu kurator dan panitia adalah **memastikan ruangan teater Studio Utama selalu penuh penonton sungguhan** saat kreator mempresentasikan karyanya.
   - Sistem gerbang kita (`/admin/scan`) sudah memiliki teknologi mutakhir: kamera HTML5 otomatis, pencatatan mikrodetik, anti-tiket ganda, serta pengalihan otomatis ke Ruang Alternatif begitu kursi ke-80 terisi.
2. **Langkah Peningkatan User Experience (UX)**:
   - **Pemisahan Persepsi**: Teks di web sudah kita ubah secara eksplisit menjadi **`REGISTRASI TIKET PAMERAN`**, sehingga pengunjung paham bahwa pendaftaran online adalah untuk mengamankan **Tiket & Paspor Masuk Pameran**.
   - **Edukasi Alokasi Kursi yang Jelas di Halaman Paspor**:
     Pada halaman tiket digital (`/pass/{ticket_code}`), tampilkan keterangan elegan:
     > *"Tiket ini menjamin akses masuk Anda ke Pameran KREMA ISI 2026. Penentuan kursi bioskop Studio Utama (80 kursi) berlaku First-Come, First-Served di meja gerbang masuk. Datang lebih awal untuk mengamankan kursi teater terbaik!"*
3. **Pemanfaatan Denah Bioskop**:
   - Denah bioskop interaktif saat ini sangat ideal ditaruh di:
     - **Admin Backstage (`/admin/dashboard`)**: Digunakan panitia untuk memantau kursi terisi secara live, memasukkan tamu VIP/dosen secara manual, dan melihat status overflow.
     - **Halaman Paspor Penonton Pasca Check-In**: Begitu penonton di-scan di gerbang, mereka bisa mengklik *"Lihat Posisi Kursi Saya"* untuk melihat denah di mana kursi mereka menyala terang dengan tanda bintang.

---
*Laporan ini disusun sebagai acuan teknis dan operasional panitia Pameran KREMA ISI Yogyakarta 2026.*

