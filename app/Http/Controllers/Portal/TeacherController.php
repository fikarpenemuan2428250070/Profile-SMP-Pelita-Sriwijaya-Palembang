<?php

namespace App\Http\Controllers\Portal;

use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::orderBy('name')->get();
        return view('portal.teachers', compact('teachers'));
    }

    public function store(Request $request)
    {
        Log::info('UPLOAD GURU - REQUEST DITERIMA', [
        'has_file' => $request->hasFile('photo'),
        'file_present' => $request->file('photo') !== null,
        'content_length' => $request->server('CONTENT_LENGTH'),
        'content_type' => $request->header('Content-Type'),
        'all_files' => array_keys($request->allFiles()),
        'upload_error' => $request->file('photo')?->getError(),
        'upload_size' => $request->file('photo')?->getSize(),
]);
Log::info('UPLOAD GURU - MULAI VALIDASI');
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'nip' => 'nullable|string|max:50',
            'subject' => 'required|string|max:100',
            'status' => 'required|string|max:50',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:25600',
        ]);
Log::info('UPLOAD GURU - VALIDASI LOLOS');
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('photo')) {
    Log::info('CEK KREDENSIAL S3', [
        'config_cached' => app()->configurationIsCached(),
'getenv_key_loaded' => (bool) getenv('AWS_ACCESS_KEY_ID'),
'server_key_loaded' => isset($_SERVER['AWS_ACCESS_KEY_ID'])
    && $_SERVER['AWS_ACCESS_KEY_ID'] !== '',
        'key_loaded' => filled(config('filesystems.disks.s3.key')),
        'secret_loaded' => filled(config('filesystems.disks.s3.secret')),
        'region' => config('filesystems.disks.s3.region'),
        'bucket' => config('filesystems.disks.s3.bucket'),
    ]);

    $photoPath = $request->file('photo')->store('teachers', 's3');

    Log::info('UPLOAD GURU - HASIL STORAGE', [
        'photo_path' => $photoPath,
        'path_type' => gettype($photoPath),
    ]);

    $validated['photo'] = $photoPath;
}

        Teacher::create($validated);

        return back()->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'nip' => 'nullable|string|max:50',
            'subject' => 'required|string|max:100',
            'status' => 'required|string|max:50',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:25600',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('photo')) {
            if ($teacher->photo) {
                Storage::disk('s3')->delete($teacher->photo);
            }

            $validated['photo'] = $request->file('photo')->store('teachers', 's3');
        }

        $teacher->update($validated);

        return back()->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Teacher $teacher)
    {
        if ($teacher->photo) {
            Storage::disk('s3')->delete($teacher->photo);
        }

        $teacher->delete();

        return back()->with('success', 'Data guru berhasil dihapus.');
    }
}
