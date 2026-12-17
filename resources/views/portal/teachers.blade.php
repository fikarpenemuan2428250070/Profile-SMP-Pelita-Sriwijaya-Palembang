@extends('layouts.portal')
@section('breadcrumb', 'Direktori Guru')
@section('content')
<div x-data="{
    editModal: false,
    actionUrl: '',
    editTeacher: { name: '', nip: '', subject: '', status: 'Guru Tetap', is_featured: true }
}">
    <div class="mb-6">
        <h1 class="text-3xl font-extrabold text-[#0B1E3B]">Direktori Guru & Staf</h1>
        <p class="text-sm text-slate-600 mt-1">Tambah, ubah, atau hapus data tenaga pendidik SMP Pelita Sriwijaya.</p>
    </div>

    <!-- Form Tambah Guru -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 mb-8 shadow-sm">
        <h2 class="font-bold text-lg text-[#0B1E3B] mb-4">Tambah Guru / Staf Baru</h2>
        <form action="{{ route('portal.teachers.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Nama Lengkap & Gelar</label>
                <input type="text" name="name" required placeholder="Budi Santoso, S.Pd." class="w-full rounded-xl border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">NIP (Opsional)</label>
                <input type="text" name="nip" placeholder="19881103..." class="w-full rounded-xl border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Mata Pelajaran / Jabatan</label>
                <input type="text" name="subject" required placeholder="Matematika" class="w-full rounded-xl border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Status</label>
                <select name="status" class="w-full rounded-xl border-slate-300 text-sm">
                    <option value="Guru Tetap">Guru Tetap</option>
                    <option value="Wali Kelas">Wali Kelas</option>
                    <option value="Staf TU">Staf TU</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Foto (Opsional)</label>
                <input type="file" name="photo" accept="image/*"
                    data-crop-aspect="4/5"
                    data-crop-title="Atur Bingkai Foto Guru (Rasio Card 4:5)"
                    class="w-full text-xs text-slate-600">
            </div>
            <div class="flex flex-col gap-2">
                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700">
                    <input type="checkbox" name="is_featured" value="1" checked class="rounded border-slate-300 text-[#0B1E3B]">
                    <span>Tampilkan di Beranda</span>
                </label>
                <button type="submit" class="bg-[#0B1E3B] hover:bg-[#15325e] text-white font-bold py-2.5 px-4 rounded-xl text-sm">
                    + Simpan Data
                </button>
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Guru -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Nama Guru</th>
                        <th class="px-6 py-4">Mata Pelajaran</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Beranda</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($teachers as $teacher)
                    <tr>
                        <td class="px-6 py-4 font-bold text-[#0B1E3B]">
                            <div class="flex items-center gap-3">
                                @if($teacher->photo)
                                <img src="{{ Storage::disk('s3')->url($teacher->photo) }}" class="w-10 h-10 rounded-full object-cover shrink-0">
                                @else
                                <div class="w-10 h-10 rounded-full bg-[#0B1E3B] text-[#D9A536] flex items-center justify-center text-xs font-bold shrink-0">
                                    {{ strtoupper(substr($teacher->name, 0, 2)) }}
                                </div>
                                @endif
                                <div>
                                    <div>{{ $teacher->name }}</div>
                                    @if($teacher->nip)
                                    <div class="text-xs font-normal text-slate-400">NIP: {{ $teacher->nip }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-slate-600">{{ $teacher->subject }}</td>
                        <td class="px-6 py-4"><span class="bg-slate-100 px-2.5 py-1 rounded-md text-xs font-semibold">{{ $teacher->status }}</span></td>
                        <td class="px-6 py-4">{{ $teacher->is_featured ? 'Ya' : 'Tidak' }}</td>
                        <td class="px-6 py-4 text-right space-x-3">
                            <button type="button"
                                @click="editTeacher = {{ Js::from(['name' => $teacher->name, 'nip' => $teacher->nip ?? '', 'subject' => $teacher->subject, 'status' => $teacher->status, 'is_featured' => (bool) $teacher->is_featured]) }}; actionUrl = '{{ route('portal.teachers.update', $teacher) }}'; editModal = true"
                                class="text-[#0B1E3B] hover:underline font-semibold text-xs">
                                Edit
                            </button>
                            <form action="{{ route('portal.teachers.destroy', $teacher) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data guru ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline font-semibold text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Edit Guru -->
    <div x-show="editModal" x-cloak @click.self="editModal = false" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4">
        <div class="bg-white rounded-2xl max-w-2xl w-full p-6 sm:p-8 shadow-xl">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-xl font-extrabold text-[#0B1E3B]">Edit Data Guru / Staf</h3>
                <button @click="editModal = false" class="text-slate-400 hover:text-slate-600 font-bold text-xl">×</button>
            </div>
            <form :action="actionUrl" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Nama Lengkap & Gelar</label>
                    <input type="text" name="name" x-model="editTeacher.name" required class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">NIP (Opsional)</label>
                        <input type="text" name="nip" x-model="editTeacher.nip" class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Status</label>
                        <select name="status" x-model="editTeacher.status" class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="Guru Tetap">Guru Tetap</option>
                            <option value="Wali Kelas">Wali Kelas</option>
                            <option value="Staf TU">Staf TU</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Mata Pelajaran / Jabatan</label>
                    <input type="text" name="subject" x-model="editTeacher.subject" required class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Ganti Foto (Opsional)</label>
                    <input type="file" name="photo" accept="image/*"
                        data-crop-aspect="4/5"
                        data-crop-title="Atur Bingkai Foto Guru (Rasio Card 4:5)"
                        class="w-full text-xs text-slate-600">
                </div>
                <div>
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700">
                        <input type="checkbox" name="is_featured" value="1" x-model="editTeacher.is_featured" class="rounded border-slate-300 text-[#0B1E3B]">
                        <span>Tampilkan di Beranda</span>
                    </label>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
                    <button type="submit" class="bg-[#0B1E3B] hover:bg-[#15325e] text-white font-bold px-6 py-2 rounded-xl text-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection