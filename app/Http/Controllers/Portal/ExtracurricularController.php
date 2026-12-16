<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Extracurricular;
use App\Models\SchoolProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ExtracurricularController extends Controller
{
    public function index()
    {
        $extracurriculars = Extracurricular::orderBy('name')->get();
        $profile = SchoolProfile::first();
        return view('portal.extracurriculars', compact('extracurriculars', 'profile'));
    }

    public function updateSettings(Request $request)
    {
        $profile = SchoolProfile::first();
        if (!$profile) {
            $profile = SchoolProfile::create([
                'school_name' => 'SMP Pelita Sriwijaya Palembang',
                'hero_title' => 'Membentuk Generasi Unggul, Berkarakter, dan Berprestasi',
                'hero_subtitle' => 'Bersama SMP Pelita Sriwijaya Palembang, tumbuhkan potensi terbaik putra-putri Anda dalam lingkungan belajar yang inspiratif.',
                'principal_name' => 'Drs. H. Muhammad Idris, M.Pd.',
                'principal_quote' => 'Tugas kami adalah mendampingi mereka untuk tumbuh, berkarya, dan memberi makna.',
                'history' => 'SMP Pelita Sriwijaya Palembang.',
                'vision_mission' => 'Menjadi sekolah menengah pertama unggulan yang berkarakter, berilmu, dan berdaya saing.',
                'facilities' => 'Ruang kelas nyaman, laboratorium, perpustakaan, dan lapangan olahraga.',
                'address' => 'Palembang, Sumatera Selatan',
                'phone' => '(0711) 412 789',
                'whatsapp' => '6281234567890',
                'email' => 'info@smppelitasriwijaya.sch.id',
            ]);
        }

        if (
            isset($_FILES['ekskul_bg_image']) &&
            $_FILES['ekskul_bg_image']['error'] !== UPLOAD_ERR_NO_FILE &&
            $_FILES['ekskul_bg_image']['error'] !== UPLOAD_ERR_OK
        ) {
            return back()->withInput()->withErrors([
                'ekskul_bg_image' => 'Gambar background gagal diunggah karena melebihi batas upload server (' . ini_get('upload_max_filesize') . ').',
            ]);
        }

        $validated = $request->validate([
            'ekskul_title' => 'nullable|string|max:200',
            'ekskul_subtitle' => 'nullable|string|max:500',
            'ekskul_header_align' => 'required|in:left,center,right',
            'ekskul_bg_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:25600',
        ]);

        if ($request->boolean('remove_ekskul_bg') && !$request->hasFile('ekskul_bg_image')) {
            if ($profile->ekskul_bg_image) {
                Storage::disk('public')->delete($profile->ekskul_bg_image);
            }
            $validated['ekskul_bg_image'] = null;
        } elseif ($request->hasFile('ekskul_bg_image')) {
            if ($profile->ekskul_bg_image) {
                Storage::disk('public')->delete($profile->ekskul_bg_image);
            }
            $validated['ekskul_bg_image'] = $request->file('ekskul_bg_image')->store('school', 'public');
        }

        // Pastikan hanya kolom yang sudah ada di tabel yang diupdate
        $dataToSave = [];
        foreach ($validated as $column => $value) {
            if (Schema::hasColumn('school_profiles', $column)) {
                $dataToSave[$column] = $value;
            }
        }

        $profile->fill($dataToSave);
        $profile->save();

        return back()->with('success', 'Pengaturan tampilan, posisi teks, dan background Ekstrakurikuler berhasil disimpan.');
    }

    public function store(Request $request)
    {
        foreach (['logo', 'image'] as $fileField) {
            if (
                isset($_FILES[$fileField]) &&
                $_FILES[$fileField]['error'] !== UPLOAD_ERR_NO_FILE &&
                $_FILES[$fileField]['error'] !== UPLOAD_ERR_OK
            ) {
                return back()->withInput()->withErrors([
                    $fileField => 'File gambar gagal diunggah karena melebihi batas upload server (' . ini_get('upload_max_filesize') . ').',
                ]);
            }
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'tagline' => 'required|string|max:200',
            'schedule' => 'nullable|string|max:100',
            'advisor' => 'nullable|string|max:150',
            'description' => 'nullable|string',
            'image_position' => 'required|in:top,center,bottom',
            'image_fit' => 'required|in:cover,contain',
            'logo' => 'nullable|file|mimes:jpg,jpeg,png,webp,svg|max:25600',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:25600',
            'gallery' => 'nullable|array',
            'gallery.*' => 'image|mimes:jpg,jpeg,png,webp|max:25600',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('extracurriculars/logos', 'public');
        }
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('extracurriculars/images', 'public');
        }

        $galleryPaths = [];
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $galleryPaths[] = $file->store('extracurriculars/gallery', 'public');
            }
        }
        $validated['gallery'] = $galleryPaths;

        Extracurricular::create($validated);

        return back()->with('success', 'Ekstrakurikuler berhasil ditambahkan.');
    }

    public function update(Request $request, Extracurricular $extracurricular)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'tagline' => 'required|string|max:200',
            'schedule' => 'nullable|string|max:100',
            'advisor' => 'nullable|string|max:150',
            'description' => 'nullable|string',
            'image_position' => 'required|in:top,center,bottom',
            'image_fit' => 'required|in:cover,contain',
            'logo' => 'nullable|file|mimes:jpg,jpeg,png,webp,svg|max:25600',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:25600',
            'gallery' => 'nullable|array',
            'gallery.*' => 'image|mimes:jpg,jpeg,png,webp|max:25600',
            'remove_gallery' => 'nullable|array',
            'remove_gallery.*' => 'string',
        ]);

        if ($request->hasFile('logo')) {
            if ($extracurricular->logo) {
                Storage::disk('public')->delete($extracurricular->logo);
            }
            $validated['logo'] = $request->file('logo')->store('extracurriculars/logos', 'public');
        }
        if ($request->hasFile('image')) {
            if ($extracurricular->image) {
                Storage::disk('public')->delete($extracurricular->image);
            }
            $validated['image'] = $request->file('image')->store('extracurriculars/images', 'public');
        }

        $currentGallery = is_array($extracurricular->gallery) ? $extracurricular->gallery : [];
        $toRemove = $request->input('remove_gallery', []);
        if (!empty($toRemove)) {
            foreach ($toRemove as $removePath) {
                if (in_array($removePath, $currentGallery, true)) {
                    Storage::disk('public')->delete($removePath);
                    $currentGallery = array_values(array_diff($currentGallery, [$removePath]));
                }
            }
        }

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $currentGallery[] = $file->store('extracurriculars/gallery', 'public');
            }
        }
        $validated['gallery'] = $currentGallery;

        $extracurricular->update($validated);

        return back()->with('success', 'Ekstrakurikuler & galeri foto berhasil diperbarui.');
    }

    public function destroy(Extracurricular $extracurricular)
    {
        if ($extracurricular->logo) {
            Storage::disk('public')->delete($extracurricular->logo);
        }
        if ($extracurricular->image) {
            Storage::disk('public')->delete($extracurricular->image);
        }
        if (is_array($extracurricular->gallery)) {
            foreach ($extracurricular->gallery as $path) {
                Storage::disk('public')->delete($path);
            }
        }
        $extracurricular->delete();

        return back()->with('success', 'Ekstrakurikuler berhasil dihapus.');
    }
}