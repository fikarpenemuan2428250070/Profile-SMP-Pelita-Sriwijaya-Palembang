<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SchoolProfile;
use App\Models\Teacher;
use App\Models\Post;
use App\Models\Extracurricular;
use App\Models\Inquiry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Utama & Kontributor
        $admin = User::create([
            'name' => 'Admin TU Pelita Sriwijaya',
            'email' => 'admin@smppelitasriwijaya.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $contributor = User::create([
            'name' => 'Pembina OSIS & Guru',
            'email' => 'guru@smppelitasriwijaya.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'contributor',
        ]);

        // 2. Profil Sekolah
        SchoolProfile::create([
            'school_name' => 'SMP Pelita Sriwijaya Palembang',
            'hero_title' => 'Membentuk Generasi Unggul, Berkarakter, dan Berprestasi',
            'hero_subtitle' => 'Bersama SMP Pelita Sriwijaya Palembang, tumbuhkan potensi terbaik putra-putri Anda dalam lingkungan belajar yang inspiratif dan berlandaskan nilai-nilai luhur.',
            'accreditation' => 'Terakreditasi A',
            'curriculum' => 'Kurikulum Merdeka',
            'principal_name' => 'Drs. H. Muhammad Idris, M.Pd.',
            'principal_quote' => 'Tugas kami adalah mendampingi mereka untuk tumbuh, berkarya, dan memberi makna.',
            'history' => 'SMP Pelita Sriwijaya hadir di Kota Palembang untuk menghadirkan pendidikan menengah pertama berkualitas yang memadukan keunggulan akademik, pembentukan karakter, dan pengembangan bakat siswa.',
            'vision_mission' => "Visi: Menjadi sekolah menengah pertama unggulan yang berkarakter, berilmu, dan berdaya saing.\nMisi: Menyelenggarakan pembelajaran aktif berbasis Kurikulum Merdeka, membina akhlak mulia, serta memfasilitasi pengembangan minat dan bakat siswa.",
            'facilities' => 'Ruang kelas ber-AC, Laboratorium IPA terpadu, Laboratorium Komputer, Perpustakaan digital, Lapangan olahraga multifungsi, Ruang UKS, dan Musholla.',
            'address' => 'Jl. Angkatan 45, Lorok Pakjo, Ilir Barat I, Palembang, Sumatera Selatan 30137',
            'phone' => '(0711) 412 789',
            'whatsapp' => '6281234567890',
            'email' => 'info@smppelitasriwijaya.sch.id',
            'operating_hours' => 'Senin - Jumat, 07.00 - 15.00 WIB',
        ]);

        // 3. Data Awal Guru & Staf
        $teachers = [
            ['name' => 'Dra. Siti Rahmawati, M.Pd.', 'nip' => '197804122005012004', 'subject' => 'Bahasa Indonesia', 'status' => 'Guru Tetap', 'is_featured' => true],
            ['name' => 'Dewi Anggraini, S.Pd.', 'nip' => '198509202010012008', 'subject' => 'Bahasa Inggris', 'status' => 'Guru Tetap', 'is_featured' => true],
            ['name' => 'Rizky Pratama, S.Pd.', 'nip' => '199002152015031002', 'subject' => 'Ilmu Pengetahuan Alam', 'status' => 'Wali Kelas', 'is_featured' => true],
            ['name' => 'Budi Santoso, S.Si.', 'nip' => '198811032012121001', 'subject' => 'Matematika', 'status' => 'Guru Tetap', 'is_featured' => true],
        ];
        foreach ($teachers as $t) {
            Teacher::create($t);
        }

        // 4. Data Awal Berita (1 Published, 1 Pending Approval)
        Post::create([
            'user_id' => $admin->id,
            'title' => 'Menumbuhkan Jiwa Kepemimpinan Melalui Latihan Dasar OSIS',
            'slug' => Str::slug('Menumbuhkan Jiwa Kepemimpinan Melalui Latihan Dasar OSIS'),
            'category' => 'Kegiatan Sekolah',
            'content' => 'SMP Pelita Sriwijaya Palembang sukses menyelenggarakan kegiatan Latihan Dasar Kepemimpinan Siswa (LDKS) bagi pengurus OSIS periode baru untuk membangun karakter pemimpin muda yang tangguh dan kolaboratif.',
            'status' => 'published',
            'published_at' => now(),
        ]);

        Post::create([
            'user_id' => $contributor->id,
            'title' => 'Siswa SMP Pelita Sriwijaya Raih Medali Perak Olimpiade Sains Kota Palembang',
            'slug' => Str::slug('Siswa SMP Pelita Sriwijaya Raih Medali Perak Olimpiade Sains Kota Palembang'),
            'category' => 'Prestasi',
            'content' => 'Prestasi membanggakan kembali diraih oleh tim sains SMP Pelita Sriwijaya pada ajang kompetisi tingkat kota Palembang tahun ini.',
            'status' => 'pending',
        ]);

        // 5. Data Awal Ekstrakurikuler
        $ekskuls = [
            ['name' => 'OSIS', 'tagline' => 'Belajar memimpin, berani menginspirasi', 'schedule' => 'Setiap Jumat, 14.00 WIB'],
            ['name' => 'Pramuka', 'tagline' => 'Mandiri, tangguh, dan cinta alam', 'schedule' => 'Setiap Sabtu, 08.00 WIB'],
            ['name' => 'Paskibra', 'tagline' => 'Disiplin dan semangat kebangsaan', 'schedule' => 'Setiap Rabu & Sabtu, 15.30 WIB'],
            ['name' => 'Futsal', 'tagline' => 'Sportivitas, kerja sama tim, dan prestasi', 'schedule' => 'Setiap Kamis, 15.30 WIB'],
            ['name' => 'Seni Tari', 'tagline' => 'Melestarikan budaya lewat gerak', 'schedule' => 'Setiap Selasa, 15.30 WIB'],
            ['name' => 'KIR', 'tagline' => 'Rasa ingin tahu, karya bermakna', 'schedule' => 'Setiap Kamis, 15.00 WIB'],
        ];
        foreach ($ekskuls as $e) {
            Extracurricular::create($e);
        }

        // 6. Contoh Pesan Wali Murid
        Inquiry::create([
            'parent_name' => 'Ibu Ratna Sari',
            'whatsapp_number' => '081278901234',
            'question' => 'Assalamualaikum Admin, mohon informasi jadwal observasi sekolah dan syarat berkas untuk calon siswa pindahan kelas 8.',
            'status' => 'belum_dibalas',
        ]);
    }
}