<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\SchoolProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class SchoolProfileController extends Controller
{
    public function edit()
    {
        $profile = SchoolProfile::firstOrFail();
        return view('portal.profile', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = SchoolProfile::firstOrFail();

        // Deteksi dini jika ukuran file melebihi batas php.ini (upload_max_filesize)
        foreach (['school_logo', 'hero_image', 'principal_photo'] as $fileField) {
            if (
                isset($_FILES[$fileField]) &&
                $_FILES[$fileField]['error'] !== UPLOAD_ERR_NO_FILE &&
                $_FILES[$fileField]['error'] !== UPLOAD_ERR_OK
            ) {
                return back()->withInput()->withErrors([
                    $fileField => 'File gambar gagal diunggah karena melebihi batas upload server (' . ini_get('upload_max_filesize') . '). Silakan kompres ukuran gambar terlebih dahulu.',
                ]);
            }
        }

        $validated = $request->validate([
            'school_name' => 'required|string|max:150',
            'school_logo' => 'nullable|file|mimes:jpg,jpeg,png,webp,svg|max:25600',
            'school_subname' => 'nullable|string|max:100',
            'welcome_text' => 'nullable|string|max:255',
            'hero_title' => 'required|string|max:255',
            'hero_subtitle' => 'required|string',
            'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:25600',
            'accreditation' => 'required|string|max:100',
            'curriculum' => 'required|string|max:100',
            'principal_name' => 'required|string|max:150',
            'principal_quote' => 'required|string',
            'principal_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:25600',
            'principal_photo_size' => 'required|in:large,medium,compact',
            'history' => 'required|string',
            'vision_mission' => 'required|string',
            'facilities' => 'required|string',
            'address' => 'required|string',
            'google_maps_url' => 'nullable|string|max:2000',
            'phone' => 'required|string|max:30',
            'whatsapp' => 'required|string|max:30',
            'email' => 'required|email|max:100',
            'operating_hours' => 'required|string|max:100',
            'font_family' => 'required|in:Plus Jakarta Sans,Inter,Poppins,Nunito,Lora',
            'font_scale' => 'required|in:small,normal,large',
            'hero_title_size' => 'required|in:normal,large,xlarge',
            'primary_color' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'accent_color' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        if (!empty($validated['google_maps_url'])) {
            $mapsInput = trim($validated['google_maps_url']);

            if (preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $mapsInput, $match)) {
                $mapsInput = trim($match[1]);
            }

            if (preg_match('/^https?:\/\/(maps\.app\.goo\.gl|goo\.gl\/maps)\//i', $mapsInput)) {
                try {
                    $response = Http::withOptions(['allow_redirects' => ['track_redirects' => true]])
                        ->timeout(4)
                        ->get($mapsInput);

                    $redirects = $response->header('X-Guzzle-Redirect-History');
                    if (!empty($redirects)) {
                        $urls = array_map('trim', explode(',', $redirects));
                        $resolvedUrl = end($urls);
                        if (filter_var($resolvedUrl, FILTER_VALIDATE_URL)) {
                            $mapsInput = $resolvedUrl;
                        }
                    }
                } catch (\Throwable $e) {
                    // Tetap simpan short link asli jika gagal menghubungi Google
                }
            }

            $validated['google_maps_url'] = $mapsInput;
        }

        if ($request->hasFile('school_logo')) {
            if ($profile->school_logo) {
                Storage::disk('public')->delete($profile->school_logo);
            }
            $validated['school_logo'] = $request->file('school_logo')->store('school', 'public');
        }

        if ($request->boolean('remove_hero_image') && !$request->hasFile('hero_image')) {
            if ($profile->hero_image) {
                Storage::disk('public')->delete($profile->hero_image);
            }
            $validated['hero_image'] = null;
        } elseif ($request->hasFile('hero_image')) {
            if ($profile->hero_image) {
                Storage::disk('public')->delete($profile->hero_image);
            }
            $validated['hero_image'] = $request->file('hero_image')->store('school', 'public');
        }

        if ($request->hasFile('principal_photo')) {
            if ($profile->principal_photo) {
                Storage::disk('public')->delete($profile->principal_photo);
            }
            $validated['principal_photo'] = $request->file('principal_photo')->store('school', 'public');
        }

        $profile->update($validated);

        return back()->with('success', 'Profil, banner sekolah, lokasi peta, dan tampilan website berhasil diperbarui.');
    }
}