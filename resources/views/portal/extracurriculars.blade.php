@extends('layouts.portal')
@section('breadcrumb', 'Ekstrakurikuler')
@section('content')
<div x-data="{
    editModal: false,
    actionUrl: '',
    editEkskul: {
        name: '',
        tagline: '',
        schedule: '',
        advisor: '',
        description: '',
        image_position: 'center',
        image_fit: 'cover',
        gallery: []
    }
}">
    <div class="mb-6">
        <h1 class="text-3xl font-extrabold text-[#0B1E3B]">Kelola Ekstrakurikuler & Organisasi</h1>
        <p class="text-sm text-slate-600 mt-1">Atur background bagian ekstrakurikuler, posisi teks judul, foto sampul, galeri foto, dan keterangan detail saat kartu diklik.</p>
    </div>
    <!-- 1. PENGATURAN BACKGROUND & JUDUL BAGIAN EKSTRAKURIKULER -->
    @php
        $ekskulHeaderConfig = [
            'title' => old('ekskul_title', $profile?->ekskul_title ?: 'Temukan Bakat, Kembangkan Potensi'),
            'subtitle' => old('ekskul_subtitle', $profile?->ekskul_subtitle ?: 'Lebih dari sekadar belajar di kelas. Jadilah versi terbaik dirimu melalui berbagai pilihan ekstrakurikuler & organisasi SMP.'),
            'align' => old('ekskul_header_align', $profile?->ekskul_header_align ?? 'center'),
            'bgUrl' => $profile?->ekskul_bg_image ? Storage::disk('s3')->url($profile->ekskul_bg_image) : null,
        ];
    @endphp
    <div data-config="{{ json_encode($ekskulHeaderConfig) }}"
         x-data="{
            previewTitle: '',
            previewSubtitle: '',
            previewAlign: 'center',
            previewBgUrl: null,
            removeBg: false,
            init() {
                const cfg = JSON.parse(this.$el.dataset.config);
                this.previewTitle = cfg.title;
                this.previewSubtitle = cfg.subtitle;
                this.previewAlign = cfg.align;
                this.previewBgUrl = cfg.bgUrl;
            },
            handleBgPreview(event) {
                const file = event.target.files?.[0];
                if (file) {
                    this.removeBg = false;
                    this.previewBgUrl = URL.createObjectURL(file);
                }
            }
         }"
        class="bg-white rounded-2xl border border-slate-200 p-6 mb-8 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <h2 class="font-bold text-lg text-[#0B1E3B]">Pengaturan Background & Judul Bagian Ekstrakurikuler (Beranda)</h2>
            <span class="text-xs font-semibold text-slate-500">Perubahan langsung tampil di halaman utama pengunjung setelah disimpan</span>
        </div>
        <form action="{{ route('portal.ekskul.settings') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Judul Utama Bagian Ekskul</label>
                    <input type="text"
                        name="ekskul_title"
                        x-model="previewTitle"
                        value="{{ old('ekskul_title', $profile?->ekskul_title ?? 'Temukan Bakat, Kembangkan Potensi') }}"
                        class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Subjudul / Keterangan Bagian Ekskul</label>
                    <input type="text"
                        name="ekskul_subtitle"
                        x-model="previewSubtitle"
                        value="{{ old('ekskul_subtitle', $profile?->ekskul_subtitle ?? 'Lebih dari sekadar belajar di kelas. Jadilah versi terbaik dirimu melalui berbagai pilihan ekstrakurikuler & organisasi SMP.') }}"
                        class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Posisi Judul & Keterangan</label>
                    <select name="ekskul_header_align" x-model="previewAlign" class="w-full rounded-xl border-slate-300 text-sm">
                        <option value="center" {{ old('ekskul_header_align', $profile?->ekskul_header_align ?? 'center') === 'center' ? 'selected' : '' }}>Tengah (Center)</option>
                        <option value="left" {{ old('ekskul_header_align', $profile?->ekskul_header_align ?? 'center') === 'left' ? 'selected' : '' }}>Rata Kiri (Left)</option>
                        <option value="right" {{ old('ekskul_header_align', $profile?->ekskul_header_align ?? 'center') === 'right' ? 'selected' : '' }}>Rata Kanan (Right)</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <div class="lg:col-span-7 space-y-3">
                    <label class="block text-xs font-bold text-slate-600">Gambar Background Bagian Ekstrakurikuler (Opsional)</label>
                    @if($profile?->ekskul_bg_image)
                    <div class="flex flex-wrap items-center justify-between gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="flex items-center gap-3">
                            <img src="{{ Storage::disk('s3')->url($profile->ekskul_bg_image) }}" alt="Background Ekskul" class="w-24 h-14 rounded-lg object-cover border border-slate-200">
                            <span class="text-xs font-bold text-emerald-700">✓ Background aktif terpasang</span>
                        </div>
                        <label class="inline-flex items-center gap-1.5 text-xs text-red-600 font-semibold cursor-pointer">
                            <input type="checkbox" name="remove_ekskul_bg" value="1" x-model="removeBg" class="rounded border-slate-300 text-red-600">
                            <span>Hapus gambar background</span>
                        </label>
                    </div>
                    @endif
                    <input type="file"
                        name="ekskul_bg_image"
                        accept=".jpg,.jpeg,.png,.webp"
                        @change="handleBgPreview($event)"
                        data-crop-aspect="16/9"
                        data-crop-title="Atur Bingkai Background Bagian Ekskul"
                        class="w-full text-xs text-slate-600 border border-slate-200 rounded-xl p-2.5 bg-slate-50/50">
                    <p class="text-[11px] text-slate-400">Gambar otomatis dioptimalkan setelah Anda klik "Terapkan Posisi Gambar" agar cepat dimuat dan bebas error upload.</p>
                </div>
                <!-- Pratinjau Tampilan Header & Background -->
                <div class="lg:col-span-5">
                    <span class="block text-xs font-bold text-slate-600 mb-1">Pratinjau Tampilan di Beranda</span>
                    <div class="relative rounded-xl overflow-hidden p-5 bg-[#0B1E3B] text-white border border-slate-300 min-h-[135px] flex flex-col justify-center">
                        <template x-if="previewBgUrl && !removeBg">
                            <div>
                                <img :src="previewBgUrl" alt="Preview Background" style="opacity: 0.45;" class="absolute inset-0 w-full h-full object-cover">
                                <div style="background: linear-gradient(180deg, rgba(11,30,59,0.78) 0%, rgba(11,30,59,0.72) 100%);" class="absolute inset-0"></div>
                            </div>
                        </template>
                        <div class="relative z-10" :style="'text-align: ' + previewAlign">
                            <span class="text-[10px] font-bold tracking-widest uppercase block text-[#D9A536]">Ruang Eksplorasi & Kreasi</span>
                            <h3 class="text-base font-extrabold mt-1 leading-snug" x-text="previewTitle || 'Temukan Bakat, Kembangkan Potensi'"></h3>
                            <p class="text-xs text-slate-200 mt-1 line-clamp-2" x-text="previewSubtitle || 'Lebih dari sekadar belajar di kelas.'"></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pt-3 border-t border-slate-100 flex items-center justify-end">
                <button type="submit"
                    style="background-color: #0B1E3B; color: #ffffff;"
                    class="inline-flex items-center justify-center gap-2 font-bold py-2.5 px-6 rounded-xl text-sm shadow-sm hover:opacity-90 transition cursor-pointer">
                    <span>Simpan Pengaturan Background & Judul</span>
                </button>
            </div>
        </form>
    </div>
    <!-- 2. FORM TAMBAH EKSTRAKURIKULER -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 mb-8 shadow-sm">
        <h2 class="font-bold text-lg text-[#0B1E3B] mb-4">Tambah Ekstrakurikuler / Organisasi Baru</h2>
        <form action="{{ route('portal.ekskul.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Nama Ekskul / Organisasi</label>
                    <input type="text" name="name" required placeholder="Contoh: OSIS / Pramuka" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Slogan Singkat (Tampil di Kartu)</label>
                    <input type="text" name="tagline" required placeholder="Contoh: Belajar memimpin, berani menginspirasi" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Jadwal Latihan / Pertemuan</label>
                    <input type="text" name="schedule" placeholder="Contoh: Setiap Jumat, 14.00 WIB" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Pembina / Pengurus</label>
                    <input type="text" name="advisor" placeholder="Contoh: Pembina: Rizky Pratama, S.Pd." class="w-full rounded-xl border-slate-300 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Logo Organisasi (Opsional)</label>
                    <input type="file" name="logo" accept=".jpg,.jpeg,.png,.webp,.svg"
                        data-crop-aspect="1/1"
                        data-crop-title="Atur Bingkai Logo Organisasi (1:1)"
                        class="w-full text-xs text-slate-600 border border-slate-200 rounded-xl p-2">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Foto Sampul Utama Kartu</label>
                    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
                        data-crop-aspect="16/10"
                        data-crop-title="Atur Bingkai Foto Sampul Card Ekskul (16:10)"
                        class="w-full text-xs text-slate-600 border border-slate-200 rounded-xl p-2">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Posisi Fokus Foto di Kartu</label>
                    <select name="image_position" class="w-full rounded-xl border-slate-300 text-sm">
                        <option value="center">Tengah (Default)</option>
                        <option value="top">Atas (Fokus Wajah / Berdiri)</option>
                        <option value="bottom">Bawah</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Penyesuaian Bingkai Foto</label>
                    <select name="image_fit" class="w-full rounded-xl border-slate-300 text-sm">
                        <option value="cover">Penuh Rapi (Potong Otomatis)</option>
                        <option value="contain">Utuh Tanpa Terpotong</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Galeri Foto Tambahan (Bisa Pilih Banyak & Crop Satu per Satu)</label>
                    <input type="file" name="gallery[]" multiple accept=".jpg,.jpeg,.png,.webp"
                        data-crop-aspect="16/10"
                        data-crop-title="Atur Bingkai Foto Galeri Ekskul (16:10)"
                        class="w-full text-xs text-slate-600 border border-slate-200 rounded-xl p-2">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Keterangan Lengkap (Muncul Saat Kartu Diklik Pengunjung)</label>
                    <textarea name="description" rows="2" placeholder="Tuliskan keterangan lengkap organisasi, program kerja, atau prestasi ekskul..." class="w-full rounded-xl border-slate-300 text-sm"></textarea>
                </div>
            </div>
            <div class="flex justify-end">
                <button type="submit" style="background-color: #0B1E3B; color: #ffffff;" class="font-bold py-2.5 px-6 rounded-xl text-sm hover:opacity-90 transition cursor-pointer">
                    + Tambah Ekstrakurikuler
                </button>
            </div>
        </form>
    </div>
    <!-- 3. DAFTAR KARTU EKSTRAKURIKULER -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
        @foreach($extracurriculars as $ekskul)
        @php
            $editPayload = [
                'url' => route('portal.ekskul.update', $ekskul),
                'ekskul' => [
                    'name' => $ekskul->name,
                    'tagline' => $ekskul->tagline,
                    'schedule' => $ekskul->schedule ?? '',
                    'advisor' => $ekskul->advisor ?? '',
                    'description' => $ekskul->description ?? '',
                    'image_position' => $ekskul->image_position ?? 'center',
                    'image_fit' => $ekskul->image_fit ?? 'cover',
                    'gallery' => collect($ekskul->gallery ?? [])->map(fn($p) => ['path' => $p, 'url' => Storage::disk('s3')->url($p)])->values(),
                ],
            ];
        @endphp
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm flex flex-col justify-between">
            <div>
                <div class="relative bg-[#0B1E3B] overflow-hidden flex items-center justify-center card-media-ekskul">
                    @if($ekskul->image)
                    <img src="{{ Storage::disk('s3')->url($ekskul->image) }}"
                        alt="Kegiatan {{ $ekskul->name }}"
                        @class([
                            'w-full h-full',
                            'object-contain p-2' => $ekskul->image_fit === 'contain',
                            'object-cover' => $ekskul->image_fit !== 'contain',
                            'object-top' => $ekskul->image_position === 'top',
                            'object-bottom' => $ekskul->image_position === 'bottom',
                            'object-center' => !in_array($ekskul->image_position, ['top', 'bottom']),
                        ])>
                    @else
                    <span class="text-xs text-slate-400">Belum ada foto sampul</span>
                    @endif
                </div>
                <div class="px-5 pb-4 relative {{ $ekskul->logo ? '' : 'pt-4' }}">
                    @if($ekskul->logo)
                    <div class="-mt-7 mb-2.5 rounded-2xl bg-white shadow-md border border-slate-200 flex items-center justify-center overflow-hidden p-1.5" style="width: 52px; height: 52px;">
                        <img src="{{ Storage::disk('s3')->url($ekskul->logo) }}" alt="Logo {{ $ekskul->name }}" class="w-full h-full object-contain">
                    </div>
                    @endif
                    <h3 class="font-bold text-lg text-[#0B1E3B] clamp-1 safe-wrap">{{ $ekskul->name }}</h3>
                    <p style="min-height: 2.5rem;" class="text-sm font-medium text-slate-600 mt-1 clamp-2 safe-wrap">{{ $ekskul->tagline }}</p>
                    <div class="mt-3 space-y-1 text-xs">
                        @if($ekskul->advisor)
                        <p class="text-slate-600 font-medium truncate">👤 {{ $ekskul->advisor }}</p>
                        @endif
                        <p class="text-[#D9A536] font-semibold truncate">🕒 {{ $ekskul->schedule ?? 'Jadwal menyusul' }}</p>
                    </div>
                </div>
            </div>
            <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-4">
                <button type="button"
                    data-edit="{{ json_encode($editPayload) }}"
                    @click="const d = JSON.parse($el.dataset.edit); editEkskul = d.ekskul; actionUrl = d.url; editModal = true"
                    class="text-[#0B1E3B] hover:underline font-semibold text-xs">
                    Edit & Kelola Galeri
                </button>
                <form action="{{ route('portal.ekskul.destroy', $ekskul) }}" method="POST" onsubmit="return confirm('Hapus ekstrakurikuler ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-600 hover:underline font-semibold text-xs">Hapus</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    <!-- MODAL EDIT EKSTRAKURIKULER & GALERI -->
    <div x-show="editModal" x-cloak @click.self="editModal = false" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl max-w-2xl w-full p-6 sm:p-8 shadow-xl my-8 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-xl font-extrabold text-[#0B1E3B]">Edit Ekstrakurikuler & Galeri Foto</h3>
                <button type="button" @click="editModal = false" class="text-slate-400 hover:text-slate-600 font-bold text-xl">×</button>
            </div>
            <form :action="actionUrl" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Nama Ekskul / Organisasi</label>
                        <input type="text" name="name" x-model="editEkskul.name" required class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Pembina / Pengurus</label>
                        <input type="text" name="advisor" x-model="editEkskul.advisor" placeholder="Nama pembina..." class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Slogan Singkat</label>
                        <input type="text" name="tagline" x-model="editEkskul.tagline" required class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Jadwal Latihan / Pertemuan</label>
                        <input type="text" name="schedule" x-model="editEkskul.schedule" class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Posisi Fokus Foto di Kartu</label>
                        <select name="image_position" x-model="editEkskul.image_position" class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="center">Tengah (Default)</option>
                            <option value="top">Atas (Fokus Wajah / Berdiri)</option>
                            <option value="bottom">Bawah</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Penyesuaian Bingkai Foto</label>
                        <select name="image_fit" x-model="editEkskul.image_fit" class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="cover">Penuh Rapi (Potong Otomatis)</option>
                            <option value="contain">Utuh Tanpa Terpotong</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Ganti Logo Organisasi (Opsional)</label>
                        <input type="file" name="logo" accept=".jpg,.jpeg,.png,.webp,.svg"
                            data-crop-aspect="1/1"
                            data-crop-title="Atur Bingkai Logo Organisasi (1:1)"
                            class="w-full text-xs text-slate-600 border border-slate-200 rounded-xl p-2">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Ganti Foto Sampul Utama (Opsional)</label>
                        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
                            data-crop-aspect="16/10"
                            data-crop-title="Atur Bingkai Foto Sampul Card Ekskul (16:10)"
                            class="w-full text-xs text-slate-600 border border-slate-200 rounded-xl p-2">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Tambah Foto Galeri Baru (Bisa Pilih Banyak & Crop Satu per Satu)</label>
                    <input type="file" name="gallery[]" multiple accept=".jpg,.jpeg,.png,.webp"
                        data-crop-aspect="16/10"
                        data-crop-title="Atur Bingkai Foto Galeri Ekskul (16:10)"
                        class="w-full text-xs text-slate-600 border border-slate-200 rounded-xl p-2">
                </div>
                <template x-if="editEkskul.gallery && editEkskul.gallery.length > 0">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <p class="text-xs font-bold text-slate-700 mb-2">Foto Galeri Tersimpan (Centang jika ingin menghapus):</p>
                        <div class="gallery-thumb-grid">
                            <template x-for="item in editEkskul.gallery" :key="item.path">
                                <label class="relative block rounded-lg overflow-hidden border border-slate-200 bg-white cursor-pointer">
                                    <img :src="item.url" class="w-full object-cover" style="height: 80px;">
                                    <div class="p-1.5 flex items-center gap-1 bg-white text-[11px] text-red-600 font-semibold">
                                        <input type="checkbox" name="remove_gallery[]" :value="item.path" class="rounded border-slate-300 text-red-600">
                                        <span>Hapus</span>
                                    </div>
                                </label>
                            </template>
                        </div>
                    </div>
                </template>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Keterangan Lengkap (Muncul Saat Kartu Diklik)</label>
                    <textarea name="description" rows="4" x-model="editEkskul.description" class="w-full rounded-xl border-slate-300 text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
                    <button type="submit" style="background-color: #0B1E3B; color: #ffffff;" class="font-bold px-6 py-2 rounded-xl text-sm hover:opacity-90 transition cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection