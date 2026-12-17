@extends('layouts.portal')
@section('breadcrumb', 'Profil & Fasilitas')
@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-extrabold text-[#0B1E3B]">Profil, Logo & Tampilan Website</h1>
        <p class="text-sm text-slate-600 mt-1">Perubahan di halaman ini langsung memperbarui logo, banner sekolah, ukuran foto, font, lokasi peta, dan konten halaman publik.</p>
    </div>
    <form action="{{ route('portal.profile.update') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
        @csrf
        @method('PUT')
        <!-- BAGIAN 1: LOGO, IDENTITAS & BILAH SELAMAT DATANG -->
        <div>
            <h2 class="text-lg font-extrabold text-[#0B1E3B] mb-4">1. Identitas, Logo & Bilah Selamat Datang</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
                <div>
                    <label class="block text-sm font-bold text-[#0B1E3B] mb-1">Logo Sekolah (PNG / SVG / WebP)</label>
                    <div class="flex items-center gap-3 mb-2">
                        @if($profile->school_logo)
                            <div style="background-image: linear-gradient(45deg, #e2e8f0 25%, transparent 25%), linear-gradient(-45deg, #e2e8f0 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #e2e8f0 75%), linear-gradient(-45deg, transparent 75%, #e2e8f0 75%); background-size: 12px 12px; background-position: 0 0, 0 6px, 6px -6px, -6px 0;"
                                 class="w-14 h-14 rounded-xl border border-slate-200 p-1 flex items-center justify-center shrink-0">
                                <img src="{{ Storage::disk('s3')->url($profile->school_logo) }}" alt="Logo Saat Ini" class="w-full h-full object-contain">
                            </div>
                        @else
                            <div class="w-14 h-14 rounded-xl bg-[#0B1E3B] text-[#D9A536] flex items-center justify-center font-bold shrink-0">PS</div>
                        @endif
                        <span class="text-xs text-slate-500">Gunakan format PNG, WebP, atau SVG berlatar transparan agar menyatu di header & footer.</span>
                    </div>
                    <input type="file" name="school_logo" accept=".jpg,.jpeg,.png,.webp,.svg"
                           data-crop-aspect="1/1"
                           data-crop-title="Atur Bingkai Logo Sekolah (1:1)"
                           class="w-full text-xs text-slate-600">
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#0B1E3B] mb-1">Nama Sekolah (Header Utama)</label>
                    <input type="text" name="school_name" value="{{ old('school_name', $profile->school_name) }}" required class="w-full rounded-xl border-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#0B1E3B] mb-1">Subteks Logo (Bawah Nama Sekolah)</label>
                    <input type="text" name="school_subname" value="{{ old('school_subname', $profile->school_subname ?? 'PALEMBANG') }}" placeholder="Contoh: PALEMBANG" class="w-full rounded-xl border-slate-300">
                </div>
            </div>
            <div class="mt-5">
                <label class="block text-sm font-bold text-[#0B1E3B] mb-1">Teks Bilah Atas / Selamat Datang (Opsional)</label>
                <input type="text" name="welcome_text" value="{{ old('welcome_text', $profile->welcome_text) }}" placeholder="Contoh: Selamat datang di website resmi SMP Pelita Sriwijaya Palembang" class="w-full rounded-xl border-slate-300">
                <p class="text-[11px] text-slate-500 mt-1">Kosongkan kolom ini jika tidak ingin menampilkan bilah teks di bagian paling atas website.</p>
            </div>
        </div>
        <hr class="border-slate-200">
        <!-- BAGIAN 2: FONT, UKURAN & WARNA TEMA -->
        <div x-data="{
            primary: '{{ old('primary_color', $profile->primary_color ?? '#0B1E3B') }}',
            accent: '{{ old('accent_color', $profile->accent_color ?? '#D9A536') }}'
        }">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-extrabold text-[#0B1E3B]">2. Pengaturan Font, Ukuran & Warna Tema</h2>
                <button type="button" @click="primary = '#0B1E3B'; accent = '#D9A536'" class="text-xs font-semibold text-slate-600 hover:text-[#0B1E3B] underline">
                    Reset ke Warna Standar
                </button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Jenis Huruf (Font)</label>
                    <select name="font_family" class="w-full rounded-xl border-slate-300 text-sm">
                        @foreach(['Plus Jakarta Sans', 'Inter', 'Poppins', 'Nunito', 'Lora'] as $font)
                            <option value="{{ $font }}" {{ old('font_family', $profile->font_family ?? 'Plus Jakarta Sans') === $font ? 'selected' : '' }}>
                                {{ $font }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Skala Ukuran Teks Website</label>
                    <select name="font_scale" class="w-full rounded-xl border-slate-300 text-sm">
                        <option value="small" {{ old('font_scale', $profile->font_scale ?? 'normal') === 'small' ? 'selected' : '' }}>Kecil (Ringkas)</option>
                        <option value="normal" {{ old('font_scale', $profile->font_scale ?? 'normal') === 'normal' ? 'selected' : '' }}>Standar (Normal)</option>
                        <option value="large" {{ old('font_scale', $profile->font_scale ?? 'normal') === 'large' ? 'selected' : '' }}>Besar (Mudah Dibaca)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Ukuran Judul Banner</label>
                    <select name="hero_title_size" class="w-full rounded-xl border-slate-300 text-sm">
                        <option value="normal" {{ old('hero_title_size', $profile->hero_title_size ?? 'normal') === 'normal' ? 'selected' : '' }}>Standar</option>
                        <option value="large" {{ old('hero_title_size', $profile->hero_title_size ?? 'normal') === 'large' ? 'selected' : '' }}>Besar</option>
                        <option value="xlarge" {{ old('hero_title_size', $profile->hero_title_size ?? 'normal') === 'xlarge' ? 'selected' : '' }}>Sangat Besar</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Warna Utama Sekolah</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="primary_color" x-model="primary" class="h-10 w-12 rounded-lg border border-slate-300 cursor-pointer">
                        <input type="text" x-model="primary" readonly class="w-full rounded-xl border-slate-200 bg-slate-50 text-xs font-mono">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Warna Aksen / Sorotan</label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="accent_color" x-model="accent" class="h-10 w-12 rounded-lg border border-slate-300 cursor-pointer">
                        <input type="text" x-model="accent" readonly class="w-full rounded-xl border-slate-200 bg-slate-50 text-xs font-mono">
                    </div>
                </div>
            </div>
        </div>
        <hr class="border-slate-200">
        <!-- BAGIAN 3: BANNER & HIGHLIGHTS -->
        <div>
            <h2 class="text-lg font-extrabold text-[#0B1E3B] mb-4">3. Banner Utama & Sorotan Sekolah</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-[#0B1E3B] mb-1">Judul Utama Banner (Hero)</label>
                    <input type="text" name="hero_title" value="{{ old('hero_title', $profile->hero_title) }}" required class="w-full rounded-xl border-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#0B1E3B] mb-1">Akreditasi & Kurikulum</label>
                    <div class="grid grid-cols-2 gap-3">
                        <input type="text" name="accreditation" value="{{ old('accreditation', $profile->accreditation) }}" required class="w-full rounded-xl border-slate-300">
                        <input type="text" name="curriculum" value="{{ old('curriculum', $profile->curriculum) }}" required class="w-full rounded-xl border-slate-300">
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4 items-start">
                <div>
                    <label class="block text-sm font-bold text-[#0B1E3B] mb-1">Subjudul Banner</label>
                    <textarea name="hero_subtitle" rows="3" required class="w-full rounded-xl border-slate-300">{{ old('hero_subtitle', $profile->hero_subtitle) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#0B1E3B] mb-1">Foto Gedung / Banner Utama (Maks. 5MB)</label>
                    @if($profile->hero_image)
                        <div class="mb-2 flex items-center gap-3 p-2.5 rounded-xl bg-slate-50 border border-slate-200">
                            <img src="{{ Storage::disk('s3')->url($profile->hero_image) }}" alt="Banner Saat Ini" class="w-24 h-14 rounded-lg object-cover shrink-0 border border-slate-200">
                            <div class="text-xs">
                                <p class="font-bold text-emerald-700">✓ Banner terpasang</p>
                                <label class="inline-flex items-center gap-1.5 text-red-600 font-semibold mt-1 cursor-pointer">
                                    <input type="checkbox" name="remove_hero_image" value="1" class="rounded border-slate-300 text-red-600">
                                    <span>Hapus foto banner</span>
                                </label>
                            </div>
                        </div>
                    @endif
                    <input type="file" name="hero_image" accept=".jpg,.jpeg,.png,.webp"
                           data-crop-aspect="16/7"
                           data-crop-title="Atur Bingkai Banner Utama Sekolah"
                           class="w-full text-xs text-slate-600 border border-slate-200 rounded-xl p-2">
                </div>
            </div>
        </div>
        <hr class="border-slate-200">
        <!-- BAGIAN 4: SAMBUTAN KEPALA SEKOLAH & PROFIL -->
        <div>
            <h2 class="text-lg font-extrabold text-[#0B1E3B] mb-4">4. Sambutan Kepala Sekolah & Profil</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-bold text-[#0B1E3B] mb-1">Nama Kepala Sekolah</label>
                    <input type="text" name="principal_name" value="{{ old('principal_name', $profile->principal_name) }}" required class="w-full rounded-xl border-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#0B1E3B] mb-1">Foto Kepala Sekolah</label>
                    @if($profile->principal_photo)
                        <p class="text-[11px] text-emerald-700 font-semibold mb-1">✓ Foto kepala sekolah sudah terpasang</p>
                    @endif
                    <input type="file" name="principal_photo" accept=".jpg,.jpeg,.png,.webp"
                           data-crop-aspect="4/5"
                           data-crop-title="Atur Bingkai Foto Kepala Sekolah"
                           class="w-full text-xs text-slate-600 mt-1">
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#0B1E3B] mb-1">Ukuran Tampilan Foto Kepsek</label>
                    <select name="principal_photo_size" class="w-full rounded-xl border-slate-300 text-sm">
                        <option value="large" {{ old('principal_photo_size', $profile->principal_photo_size ?? 'large') === 'large' ? 'selected' : '' }}>Besar (Potret Atas Kartu)</option>
                        <option value="medium" {{ old('principal_photo_size', $profile->principal_photo_size ?? 'large') === 'medium' ? 'selected' : '' }}>Sedang (Potret Samping)</option>
                        <option value="compact" {{ old('principal_photo_size', $profile->principal_photo_size ?? 'large') === 'compact' ? 'selected' : '' }}>Ringkas (Thumbnail)</option>
                    </select>
                </div>
            </div>
            <div class="mt-4">
                <label class="block text-sm font-bold text-[#0B1E3B] mb-1">Kutipan Sambutan Kepala Sekolah</label>
                <textarea name="principal_quote" rows="2" required class="w-full rounded-xl border-slate-300">{{ old('principal_quote', $profile->principal_quote) }}</textarea>
            </div>
            <div class="mt-4">
                <label class="block text-sm font-bold text-[#0B1E3B] mb-1">Sejarah Sekolah</label>
                <textarea name="history" rows="3" required class="w-full rounded-xl border-slate-300">{{ old('history', $profile->history) }}</textarea>
            </div>
            <div class="mt-4">
                <label class="block text-sm font-bold text-[#0B1E3B] mb-1">Visi & Misi</label>
                <textarea name="vision_mission" rows="4" required class="w-full rounded-xl border-slate-300">{{ old('vision_mission', $profile->vision_mission) }}</textarea>
            </div>
            <div class="mt-4">
                <label class="block text-sm font-bold text-[#0B1E3B] mb-1">Fasilitas Pendukung</label>
                <textarea name="facilities" rows="3" required class="w-full rounded-xl border-slate-300">{{ old('facilities', $profile->facilities) }}</textarea>
            </div>
        </div>
        <hr class="border-slate-200">
        <!-- BAGIAN 5: KONTAK, LOKASI & LAYANAN -->
        @php
            $mapsPreview = $profile->getMapsData();
        @endphp
        <div>
            <h2 class="text-lg font-extrabold text-[#0B1E3B] mb-4">5. Kontak, Lokasi Google Maps & Jam Layanan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-[#0B1E3B] mb-1">Alamat Lengkap</label>
                    <input type="text" name="address" value="{{ old('address', $profile->address) }}" required class="w-full rounded-xl border-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#0B1E3B] mb-1">Link / Embed Google Maps Sekolah (Copy-Paste)</label>
                    <input type="text" name="google_maps_url" value="{{ old('google_maps_url', $profile->google_maps_url) }}" placeholder="Paste link Google Maps, link share (maps.app.goo.gl), koordinat, atau kode <iframe>..." class="w-full rounded-xl border-slate-300">
                    <p class="text-[11px] text-slate-500 mt-1">
                        Buka Google Maps → cari lokasi sekolah → klik <strong>Bagikan</strong> → <strong>Salin Link</strong> (atau <strong>Sematkan Peta</strong>), lalu paste di sini.
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#0B1E3B] mb-1">Jam Layanan Sekolah</label>
                    <input type="text" name="operating_hours" value="{{ old('operating_hours', $profile->operating_hours) }}" required class="w-full rounded-xl border-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#0B1E3B] mb-1">Nomor Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}" required class="w-full rounded-xl border-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#0B1E3B] mb-1">Nomor WhatsApp (Awali 62, contoh: 62812...)</label>
                    <input type="text" name="whatsapp" value="{{ old('whatsapp', $profile->whatsapp) }}" required class="w-full rounded-xl border-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#0B1E3B] mb-1">Email Resmi Sekolah</label>
                    <input type="email" name="email" value="{{ old('email', $profile->email) }}" required class="w-full rounded-xl border-slate-300">
                </div>
            </div>
            <!-- Pratinjau Lokasi Peta yang Terpasang -->
            <div class="mt-5 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-[#0B1E3B]">Pratinjau Peta di Halaman Publik Saat Ini:</span>
                    <a href="{{ $mapsPreview['direct_url'] }}" target="_blank" rel="noopener" class="text-xs font-bold text-[#0B1E3B] hover:underline">
                        Uji Buka di Google Maps ↗
                    </a>
                </div>
                <div class="h-44 rounded-xl overflow-hidden border border-slate-200 bg-white">
                    <iframe src="{{ $mapsPreview['embed_url'] }}" class="w-full h-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
        <div class="pt-4">
            <button type="submit" class="bg-[#0B1E3B] hover:bg-[#15325e] text-white font-bold px-8 py-3 rounded-xl transition shadow-sm">
                Simpan Semua Perubahan
            </button>
        </div>
    </form>
@endsection