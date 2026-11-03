<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Film;
use App\Models\ScreeningSchedule;
use App\Models\Article;
use App\Models\Visitor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin KREMA
        $admin = User::firstOrCreate(
            ['email' => 'admin@krema.isi.ac.id'],
            [
                'name' => 'Kurator & Panitia KREMA',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Kategori Film & Karya
        $catFiksi = Category::firstOrCreate(['slug' => 'fiksi-pendek'], [
            'name' => 'Fiksi Pendek',
            'description' => 'Eksplorasi narasi fiksi sinematik karya mahasiswa',
            'badge_color' => '#FF2E75',
        ]);

        $catDokumenter = Category::firstOrCreate(['slug' => 'dokumenter'], [
            'name' => 'Film Dokumenter',
            'description' => 'Rekaman realitas sosial, budaya, dan tradisi nusantara',
            'badge_color' => '#E5FF45',
        ]);

        $catAnimasi = Category::firstOrCreate(['slug' => 'animasi'], [
            'name' => 'Animasi & Eksperimental',
            'description' => 'Seni animasi 2D/3D dan visual eksploratif lintas medium',
            'badge_color' => '#00F5D4',
        ]);

        $catVideoArt = Category::firstOrCreate(['slug' => 'video-art'], [
            'name' => 'Seni Media & Video Art',
            'description' => 'Karya instalasi bergerak dan video performance kontemporer',
            'badge_color' => '#FF8800',
        ]);

        // 3. Film-film Mahasiswa ISI Yogyakarta
        $film1 = Film::firstOrCreate(['slug' => 'gema-di-antara-gamolan'], [
            'category_id' => $catFiksi->id,
            'title' => 'Gema di Antara Gamolan',
            'synopsis' => 'Di sebuah sanggar gamelan tua di Bantul, seorang pemuda pengrajin gong berkejaran dengan waktu untuk menyelesaikan pesanan pusaka suara sebelum malam purnama terakhir. Kisah tentang warisan, trauma keluarga, dan ritme detak jantung tradisi yang tak pernah padam.',
            'director_name' => 'Bima Satria Dewa',
            'director_note' => 'Film ini lahir dari kegelisahan kami melihat bengkel-bengkel gamelan tradisional yang perlahan sunyi di Yogyakarta.',
            'crew_info' => "Sutradara: Bima Satria\nProduser: Nabila Kusuma\nSinematografer: Radit Pamungkas\nPenata Musik: Bayu Anggoro",
            'batch_year' => 'Angkatan 2022 · Film & Televisi FSRD ISI',
            'duration_minutes' => 18,
            'age_rating' => '13+',
            'poster_url' => 'https://images.unsplash.com/photo-1518676590629-3dcbd9c5a5c9?q=80&w=800&auto=format&fit=crop',
            'backdrop_url' => 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=1400&auto=format&fit=crop',
            'trailer_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'award_badges' => 'Official Selection KREMA 2026 · Best Cinematography Nominee',
            'is_featured' => true,
            'status' => 'published',
        ]);

        $film2 = Film::firstOrCreate(['slug' => 'babad-garis-waktu'], [
            'category_id' => $catAnimasi->id,
            'title' => 'Babad Garis Waktu',
            'synopsis' => 'Animasi stop-motion berpadu wayang kulit kertas yang mengeksplorasi mitologi penciptaan kosmologi Jawa melalui pergerakan garis arang dan tinta Cina.',
            'director_name' => 'Sekar Ayuningtyas',
            'director_note' => 'Eksperimen menggunakan 3000 lembar kertas daur ulang buatan tangan mahasiswa Seni Rupa Murni.',
            'crew_info' => "Sutradara & Animator: Sekar Ayuningtyas\nDesain Karakter: Farhan Alif\nSoundscape: Aris Munandar",
            'batch_year' => 'Angkatan 2023 · Animasi & Seni Rupa Murni',
            'duration_minutes' => 12,
            'age_rating' => 'SU',
            'poster_url' => 'https://images.unsplash.com/photo-1534447677768-be436bb09401?q=80&w=800&auto=format&fit=crop',
            'backdrop_url' => 'https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?q=80&w=1400&auto=format&fit=crop',
            'trailer_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'award_badges' => 'Official Selection KREMA 2026 · Pemenang Hibah Karya Kreatif ISI',
            'is_featured' => true,
            'status' => 'published',
        ]);

        $film3 = Film::firstOrCreate(['slug' => 'suara-dari-pesisir-selatan'], [
            'category_id' => $catDokumenter->id,
            'title' => 'Suara dari Pesisir Selatan',
            'synopsis' => 'Dokumenter observasional yang mengikuti kehidupan paguyuban nelayan Parangtritis menghadapi ombak besar dan ritus sedekah laut di tengah modernisasi pariwisata pantai.',
            'director_name' => 'Arya Wicaksono',
            'director_note' => 'Pendekatan cinéma vérité tanpa voice-over buatan, membiarkan deburan ombak dan derak jaring berbicara apa adanya.',
            'crew_info' => "Sutradara: Arya Wicaksono\nKamera: Dwi Prayogo, Rizky Maulana\nEditor: Arya Wicaksono",
            'batch_year' => 'Angkatan 2022 · Seni Media Rekam',
            'duration_minutes' => 26,
            'age_rating' => '13+',
            'poster_url' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=800&auto=format&fit=crop',
            'backdrop_url' => 'https://images.unsplash.com/photo-1509233725247-49e657c54213?q=80&w=1400&auto=format&fit=crop',
            'trailer_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'award_badges' => 'Official Selection KREMA 2026',
            'is_featured' => true,
            'status' => 'published',
        ]);

        $film4 = Film::firstOrCreate(['slug' => 'distorsi-tubuh-dan-cahaya'], [
            'category_id' => $catVideoArt->id,
            'title' => 'Distorsi Tubuh & Cahaya',
            'synopsis' => 'Kolaborasi penari kontemporer Jurusan Tari dengan seniman projection mapping Jurusan Desain Komunikasi Visual, merespons ruang gelap dan pantulan cermin.',
            'director_name' => 'Kirana Larasati & Guntur Panji',
            'director_note' => 'Gerak tubuh bukan sekadar koreografi, melainkan kuas yang melukiskan foton cahaya.',
            'crew_info' => "Koreografer: Kirana Larasati\nVisual Mapping: Guntur Panji\nAudio Desainer: Gilang Ramadhan",
            'batch_year' => 'Angkatan 2023 · Kolaborasi Seni Pertunjukan & DKV',
            'duration_minutes' => 9,
            'age_rating' => '17+',
            'poster_url' => 'https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?q=80&w=800&auto=format&fit=crop',
            'backdrop_url' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?q=80&w=1400&auto=format&fit=crop',
            'trailer_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'award_badges' => 'Official Selection KREMA 2026 · Karya Eksperimental Terbaik',
            'is_featured' => false,
            'status' => 'published',
        ]);

        $film5 = Film::firstOrCreate(['slug' => 'malam-terakhir-di-pojok-malioboro'], [
            'category_id' => $catFiksi->id,
            'title' => 'Malam Terakhir di Pojok Malioboro',
            'synopsis' => 'Dua mahasiswa tingkat akhir yang berselisih paham tentang skripsi dan idealisme seni bertemu tanpa sengaja di warung kopi remang-remang menjelang subuh.',
            'director_name' => 'Dimas Aditya Saputra',
            'director_note' => 'Potret melankolia khas mahasiswa perantauan di Jogja.',
            'crew_info' => "Sutradara: Dimas Aditya\nNaskah: Fitri Handayani\nPemeran: Rio Dewanto Jr, Anindya Putri",
            'batch_year' => 'Angkatan 2021 · Film & Televisi',
            'duration_minutes' => 21,
            'age_rating' => '17+',
            'poster_url' => 'https://images.unsplash.com/photo-1478760329108-5c3ed9d495a0?q=80&w=800&auto=format&fit=crop',
            'backdrop_url' => 'https://images.unsplash.com/photo-1485846234645-a62644f84728?q=80&w=1400&auto=format&fit=crop',
            'trailer_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'award_badges' => 'Official Selection KREMA 2026',
            'is_featured' => false,
            'status' => 'published',
        ]);

        // 4. Jadwal Pemutaran (Screening Schedules)
        ScreeningSchedule::firstOrCreate([
            'film_id' => $film1->id,
            'screening_date' => '2026-11-25',
            'start_time' => '13:00',
        ], [
            'end_time' => '14:30',
            'hall_location' => 'Bioskop Mini Studio FSRD ISI',
            'session_type' => 'Opening Screening & QnA Sutradara',
        ]);

        ScreeningSchedule::firstOrCreate([
            'film_id' => $film2->id,
            'screening_date' => '2026-11-26',
            'start_time' => '15:30',
        ], [
            'end_time' => '17:00',
            'hall_location' => 'Gedung Teater Arena ISI Yogyakarta',
            'session_type' => 'Screening Animasi & Diskusi Kreator',
        ]);

        ScreeningSchedule::firstOrCreate([
            'film_id' => $film3->id,
            'screening_date' => '2026-11-27',
            'start_time' => '19:00',
        ], [
            'end_time' => '21:00',
            'hall_location' => 'Layar Tancap Panggung Terbuka ISI',
            'session_type' => 'Night Open-Air Screening',
        ]);

        // 5. Artikel & Berita Festival
        Article::firstOrCreate(['slug' => 'menjelang-krema-2026-merayakan-keberanian-sinema-mahasiswa'], [
            'user_id' => $admin->id,
            'title' => 'Menjelang KREMA 2026: Merayakan Keberanian Sinema Mahasiswa ISI Yogyakarta',
            'category' => 'Sorotan Festival',
            'excerpt' => 'KREMA 2026 kembali hadir sebagai panggung kuratorial mandiri mahasiswa untuk mempertemukan karya sinema, animasi, dan instalasi lintas fakultas.',
            'content' => "<p>Institut Seni Indonesia Yogyakarta kembali berdenyut melalui gelaran <strong>KREMA 2026 (Kreasi Mahasiswa)</strong>. Mengangkat tema besar <em>'Layar Liar, Suara Muda'</em>, festival tahun ini menghadirkan lebih dari 30 karya terpilih yang melewati proses kurasi ketat selama tiga bulan.</p><p>Tidak hanya menyajikan pemutaran film fiksi dan dokumenter, KREMA tahun ini memperluas ruang pamer untuk karya seni media baru, video art eksperimental, dan panggung pertunjukan lintas disiplin.</p><blockquote>\"KREMA adalah bukti bahwa mahasiswa seni tidak menunggu industri memberi panggung, melainkan menciptakan panggung mereka sendiri,\" tutur Bima Satria, koordinator kuratorial.</blockquote>",
            'thumbnail_url' => 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?q=80&w=1200&auto=format&fit=crop',
            'author_name' => 'Tim Media KREMA',
            'status' => 'published',
            'published_at' => now(),
        ]);

        Article::firstOrCreate(['slug' => 'panduan-mendapatkan-id-pass-pengunjung-krema-2026'], [
            'user_id' => $admin->id,
            'title' => 'Panduan Registrasi & Cara Mendapatkan Festival ID Pass KREMA 2026',
            'category' => 'Informasi Pengunjung',
            'excerpt' => 'Seluruh rangkaian pemutaran dan pameran terbuka untuk umum tanpa dipungut biaya. Simak cara klaim kartu identitas festival kamu di sini.',
            'content' => "<p>Bagi kawan-kawan penikmat seni dan masyarakat umum yang ingin hadir di KREMA 2026, berikut tata cara registrasi mudah dan cepat:</p><ol><li>Kunjungi menu <strong>Daftar Pengunjung / Get Pass</strong> pada website KREMA.</li><li>Isi nama lengkap, alamat email, dan asal kampus/lembaga.</li><li>Upload foto profil kamu (opsional) agar tercetak rapi di ID Card festival pass.</li><li>Sistem akan otomatis menghasilkan <strong>Digital Lanyard Festival Pass</strong> ber-QR Code unik.</li><li>Simpan kartu dalam format PNG/PDF dan tunjukkan saat memasuki area pemutaran.</li></ol>",
            'thumbnail_url' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=1200&auto=format&fit=crop',
            'author_name' => 'Panitia Pelaksana',
            'status' => 'published',
            'published_at' => now(),
        ]);

        Article::firstOrCreate(['slug' => 'catatan-kuratorial-niskala-ketika-tarot-bertemu-rasi-bintang'], [
            'user_id' => $admin->id,
            'title' => 'Catatan Kuratorial Niskala: Ketika Simbol Tarot Bertemu Rasi Bintang di Ruang Gelap',
            'category' => 'Esai Kuratorial',
            'excerpt' => 'Mengapa kami memilih Tarot dan Konstelasi sebagai bahasa visual KREMA tahun ini? Sebuah renungan tentang jarak antara gagasan abstrak di kepala sutradara dan mata penonton.',
            'content' => "<p>Di meja penyuntingan, sebuah film sering kali berawal dari sesuatu yang <em>niskala</em>—tak berwujud, samar, dan hanya hidup di dalam benak penciptanya. Namun begitu proyektor dinyalakan di dalam ruang gelap, karya tersebut mengalami kelahiran keduanya.</p><p>Melalui pendekatan simbolik <strong>Tarot</strong> (<em>The Star, The Hermit, The Fool</em>), kami memandang setiap film mahasiswa sebagai sekeping kartu arkana yang menyimpan potensi makna. Sementara <strong>Rasi Bintang</strong> adalah jaringan relasi yang menghubungkan titik pencipta, titik karya, dan titik audiens menjadi satu kesadaran utuh.</p><blockquote>\"Kami ingin menciptakan suasana malam yang tenang diterangi cahaya lilin: misterius namun hangat, seperti galeri yang lampunya menyala hanya pada karya.\"</blockquote>",
            'thumbnail_url' => 'https://images.unsplash.com/photo-1519681393784-d120267933ba?q=80&w=1200&auto=format&fit=crop',
            'author_name' => 'Dewan Kurator Niskala',
            'status' => 'published',
            'published_at' => now()->subDays(2),
        ]);

        Article::firstOrCreate(['slug' => 'di-balik-layar-3000-lembar-kertas-wayang-stop-motion'], [
            'user_id' => $admin->id,
            'title' => 'Di Balik Layar "Babad Garis Waktu": Merakit 3.000 Lembar Kertas Daur Ulang & Arang',
            'category' => 'Di Balik Layar',
            'excerpt' => 'Percakapan intim di studio bersama Sekar Ayuningtyas tentang proses melelahkan menghidupkan mitologi kosmologi Jawa lewat teknik stop-motion manual.',
            'content' => "<p>Selama empat bulan penuh, sudut studio Seni Rupa Murni dan Animasi ISI Yogyakarta dipenuhi tumpukan kertas bertekstur kasar dan bubuk arang hitam. Dari ruang sunyi itulah film pendek <strong>Babad Garis Waktu</strong> lahir.</p><p>Setiap detik pergerakan membutuhkan 12 hingga 24 lukisan tangan yang dihapus, digambar ulang, dan dipotret satu per satu di bawah pencahayaan hangat. Ketidaksempurnaan goresan arang yang tertinggal di atas kertas justru menghadirkan jejak waktu yang terasa sangat manusiawi.</p>",
            'thumbnail_url' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?q=80&w=1200&auto=format&fit=crop',
            'author_name' => 'Jurnal Sinema ISI',
            'status' => 'published',
            'published_at' => now()->subDays(4),
        ]);

        // 6. Contoh Data Pengunjung Terdaftar
        Visitor::firstOrCreate(['ticket_code' => 'KREMA-26-0001'], [
            'full_name' => 'Raden Mas Satya',
            'email' => 'satya@krema.art',
            'phone' => '081234567890',
            'institution' => 'Institut Seni Indonesia Yogyakarta',
            'visitor_type' => 'Mahasiswa ISI',
            'photo_url' => 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?q=80&w=400&auto=format&fit=crop',
            'qr_code_token' => Str::random(32),
            'is_checked_in' => false,
        ]);
    }
}
