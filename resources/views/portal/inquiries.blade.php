@extends('layouts.portal')
@section('breadcrumb', 'Pesan Wali Murid')
@section('content')
    <div class="mb-6">
        <h1 class="text-3xl font-extrabold text-[#0B1E3B]">Kotak Masuk Pertanyaan Wali Murid</h1>
        <p class="text-sm text-slate-600 mt-1">Pesan dari formulir "Tanya Informasi Sekolah" pada halaman beranda.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Pengirim</th>
                        <th class="px-6 py-4">Pertanyaan</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Tindak Lanjut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($inquiries as $inq)
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-bold text-[#0B1E3B]">{{ $inq->parent_name }}</p>
                                <p class="text-xs text-slate-500">{{ $inq->whatsapp_number }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $inq->created_at->translatedFormat('d M Y, H:i') }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-700 max-w-md">{{ $inq->question }}</td>
                            <td class="px-6 py-4">
                                @if($inq->status === 'sudah_dibalas')
                                    <span class="bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full text-xs font-bold">Sudah Dibalas</span>
                                @else
                                    <span class="bg-amber-100 text-amber-800 px-2.5 py-1 rounded-full text-xs font-bold">Belum Dibalas</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    @php
                                        $waNumber = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $inq->whatsapp_number));
                                    @endphp
                                    <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Bapak/Ibu ' . $inq->parent_name . ', terima kasih telah menghubungi SMP Pelita Sriwijaya Palembang. Menjawab pertanyaan Anda: ') }}"
                                       target="_blank"
                                       class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg">
                                        Balas WA ↗
                                    </a>
                                    <form action="{{ route('portal.inquiries.toggle', $inq) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold px-3 py-1.5 rounded-lg">
                                            Ubah Status
                                        </button>
                                    </form>
                                    <form action="{{ route('portal.inquiries.destroy', $inq) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline text-xs font-semibold px-2 py-1.5">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-slate-500">Belum ada pertanyaan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection