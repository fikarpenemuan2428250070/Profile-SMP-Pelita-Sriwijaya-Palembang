@extends('layouts.portal')
@section('breadcrumb', 'Berita & Prestasi')
@section('content')
<div x-data="{
    editModal: false,
    actionUrl: '',
    editPost: { title: '', category: 'Kegiatan Sekolah', content: '', status: 'pending' }
}">
    <div class="mb-6">
        <h1 class="text-3xl font-extrabold text-[#0B1E3B]">Berita & Prestasi Sekolah</h1>
        <p class="text-sm text-slate-600 mt-1">
            {{ auth()->user()->role === 'admin' ? 'Tinjau, setujui publikasi, atau terbitkan artikel baru secara langsung.' : 'Tulis berita kegiatan atau prestasi siswa untuk ditinjau oleh Admin Utama.' }}
        </p>
    </div>

    <!-- Form Tulis Berita -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 mb-8 shadow-sm">
        <h2 class="font-bold text-lg text-[#0B1E3B] mb-4">Tulis Artikel Baru</h2>
        <form action="{{ route('portal.posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-600 mb-1">Judul Berita / Prestasi</label>
                    <input type="text" name="title" required placeholder="Masukkan judul artikel..." class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Kategori</label>
                    <select name="category" class="w-full rounded-xl border-slate-300 text-sm">
                        <option value="Kegiatan Sekolah">Kegiatan Sekolah</option>
                        <option value="Prestasi">Prestasi</option>
                        <option value="Pengumuman">Pengumuman</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Isi Artikel</label>
                <textarea name="content" rows="4" required placeholder="Tuliskan isi berita secara lengkap..." class="w-full rounded-xl border-slate-300 text-sm"></textarea>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Foto Dokumentasi (Opsional)</label>
                    <input type="file" name="image" accept="image/*"
                        data-crop-aspect="16/9"
                        data-crop-title="Atur Bingkai Foto Dokumentasi Berita (16:9)"
                        class="w-full text-xs text-slate-600">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Status Pengiriman</label>
                    <select name="status" class="w-full rounded-xl border-slate-300 text-sm">
                        @if(auth()->user()->role === 'admin')
                        <option value="published">Langsung Publish</option>
                        <option value="draft">Simpan sebagai Draft</option>
                        @else
                        <option value="pending">Ajukan Approval ke Admin</option>
                        <option value="draft">Simpan sebagai Draft</option>
                        @endif
                    </select>
                </div>
                <div>
                    <button type="submit" class="w-full bg-[#0B1E3B] hover:bg-[#15325e] text-white font-bold py-2.5 px-4 rounded-xl text-sm">
                        Simpan Artikel
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Manajemen Berita -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Judul Artikel</th>
                        <th class="px-6 py-4">Penulis</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($posts as $post)
                    <tr>
                        <td class="px-6 py-4 font-bold text-[#0B1E3B]">{{ $post->title }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $post->author->name ?? 'Admin Sekolah' }}</td>
                        <td class="px-6 py-4 text-xs">{{ $post->category }}</td>
                        <td class="px-6 py-4">
                            @if($post->status === 'published')
                            <span class="bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full text-xs font-bold">Published</span>
                            @elseif($post->status === 'pending')
                            <span class="bg-amber-100 text-amber-800 px-2.5 py-1 rounded-full text-xs font-bold">Pending Approval</span>
                            @else
                            <span class="bg-slate-200 text-slate-700 px-2.5 py-1 rounded-full text-xs font-bold">Draft</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right flex items-center justify-end gap-3">
                            @if(auth()->user()->role === 'admin' && $post->status !== 'published')
                            <form action="{{ route('portal.posts.approve', $post) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg">
                                    Approve & Publish
                                </button>
                            </form>
                            @endif
                            <button type="button"
                                @click="editPost = {{ Js::from(['title' => $post->title, 'category' => $post->category, 'content' => $post->content, 'status' => $post->status]) }}; actionUrl = '{{ route('portal.posts.update', $post) }}'; editModal = true"
                                class="text-[#0B1E3B] hover:underline font-semibold text-xs">
                                Edit
                            </button>
                            <form action="{{ route('portal.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?')">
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

    <!-- Modal Edit Artikel -->
    <div x-show="editModal" x-cloak @click.self="editModal = false" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4">
        <div class="bg-white rounded-2xl max-w-2xl w-full p-6 sm:p-8 shadow-xl">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-xl font-extrabold text-[#0B1E3B]">Edit Artikel</h3>
                <button @click="editModal = false" class="text-slate-400 hover:text-slate-600 font-bold text-xl">×</button>
            </div>
            <form :action="actionUrl" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-600 mb-1">Judul Berita / Prestasi</label>
                        <input type="text" name="title" x-model="editPost.title" required class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Kategori</label>
                        <select name="category" x-model="editPost.category" class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="Kegiatan Sekolah">Kegiatan Sekolah</option>
                            <option value="Prestasi">Prestasi</option>
                            <option value="Pengumuman">Pengumuman</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1">Isi Artikel</label>
                    <textarea name="content" rows="5" x-model="editPost.content" required class="w-full rounded-xl border-slate-300 text-sm"></textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Ganti Foto (Opsional)</label>
                        <input type="file" name="image" accept="image/*"
                            data-crop-aspect="16/9"
                            data-crop-title="Atur Bingkai Foto Dokumentasi Berita (16:9)"
                            class="w-full text-xs text-slate-600">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Status</label>
                        <select name="status" x-model="editPost.status" class="w-full rounded-xl border-slate-300 text-sm">
                            @if(auth()->user()->role === 'admin')
                            <option value="published">Published</option>
                            <option value="pending">Pending Approval</option>
                            <option value="draft">Draft</option>
                            @else
                            <option value="pending">Ajukan Approval ke Admin</option>
                            <option value="draft">Simpan sebagai Draft</option>
                            @endif
                        </select>
                    </div>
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