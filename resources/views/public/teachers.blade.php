@extends('layouts.public')

@section('title', 'Direktori Guru & Staf - ' . ($profile->school_name ?? 'SMP Pelita Sriwijaya Palembang'))

@section('content')
<!-- HEADER HALAMAN -->
<section style="background-color: var(--color-primary);" class="relative text-white py-16 overflow-hidden">
    <div style="background: linear-gradient(135deg, var(--color-primary) 25%, rgba(11,30,59,0.85) 100%);" class="absolute inset-0"></div>
    <div class="relative site-container">
        <a href="{{ route('home') }}#guru" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-300 hover:text-white transition mb-4">
            <span>←</span>
            <span>Kembali ke Beranda</span>
        </a>
        <div class="max-w-3xl">
            <span style="color: var(--color-accent);" class="text-xs font-bold tracking-widest uppercase">Pendidik Berdedikasi</span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold mt-2 leading-tight">
                Direktori Guru & Staf
            </h1>
            <p class="text-slate-200 mt-3 text-sm sm:text-base leading-relaxed">
                Mengenal lebih dekat tenaga pendidik dan kependidikan {{ $profile?->school_name ?? 'SMP Pelita Sriwijaya Palembang' }}. Klik kartu untuk melihat profil lengkap.
            </p>
        </div>
    </div>
</section>

<!-- DAFTAR GURU & STAF -->
<section
    x-data="{
        activeTeacher: null,
        search: '',
        openTeacher(data) {
            this.activeTeacher = data;
            document.body.classList.add('overflow-hidden');
        },
        closeTeacher() {
            this.activeTeacher = null;
            document.body.classList.remove('overflow-hidden');
        },
        matchesSearch(name, subject, status) {
            if (!this.search.trim()) return true;
            const q = this.search.toLowerCase();
            return (name && name.toLowerCase().includes(q)) ||
                   (subject && subject.toLowerCase().includes(q)) ||
                   (status && status.toLowerCase().includes(q));
        }
    }"
    @keydown.escape.window="closeTeacher()"
    class="py-16 site-container">

    <!-- Bar Pencarian Cepat -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <p class="text-sm text-slate-600">
            Menampilkan <span style="color: var(--color-primary);" class="font-bold">{{ $teachers->count() }}</span> pendidik & staf
        </p>
        <div class="w-full sm:w-80 relative">
            <input type="text"
                   x-model="search"
                   placeholder="Cari nama guru atau mata pelajaran..."
                   class="w-full rounded-xl border-slate-300 text-sm pl-4 pr-9 py-2.5 focus:border-[#0B1E3B] focus:ring-[#0B1E3B]">
            <button type="button"
                    x-show="search.length > 0"
                    x-cloak
                    @click="search = ''"
                    aria-label="Hapus pencarian"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 font-bold">
                ×
            </button>
        </div>
    </div>

    <!-- Grid Kartu Guru -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($teachers as $teacher)
            @php
                $teacherPayload = [
                    'name'      => $teacher->name,
                    'nip'       => $teacher->nip ?? '',
                    'subject'   => $teacher->subject,
                    'status'    => $teacher->status ?? 'Guru Tetap',
                    'photo_url' => $teacher->photo ? Storage::disk('s3')->url($teacher->photo) : null,
                    'initials'  => strtoupper(substr($teacher->name, 0, 2)),
                ];
            @endphp
            <div x-show="matchesSearch({{ Js::from($teacher->name) }}, {{ Js::from($teacher->subject) }}, {{ Js::from($teacher->status ?? '') }})"
                 @click="openTeacher({{ Js::from($teacherPayload) }})"
                 role="button"
                 tabindex="0"
                 @keydown.enter.prevent="openTeacher({{ Js::from($teacherPayload) }})"
                 class="group cursor-pointer bg-slate-50 rounded-2xl overflow-hidden border border-slate-200/80 hover:border-slate-300 hover:shadow-md hover:-translate-y-1 transition duration-200 flex flex-col text-left">
                <div class="relative card-media-teacher bg-slate-200/60 flex items-center justify-center overflow-hidden">
                    @if($teacher->photo)
                        <img src="{{ Storage::disk('s3')->url($teacher->photo) }}"
                             alt="{{ $teacher->name }}"
                             class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-300">
                    @else
                        <div style="background-color: var(--color-primary); color: var(--color-accent);"
                             class="w-20 h-20 rounded-full flex items-center justify-center font-bold text-2xl">
                            {{ strtoupper(substr($teacher->name, 0, 2)) }}
                        </div>
                    @endif
                    <span style="color: var(--color-primary);" class="absolute bottom-3 left-3 bg-white/95 text-xs font-bold px-3 py-1 rounded-lg shadow-sm">
                        {{ $teacher->status ?? 'Guru Tetap' }}
                    </span>
                </div>
                <div class="p-5 bg-white flex-1 flex flex-col justify-between">
                    <div>
                        <h2 style="color: var(--color-primary);" class="font-bold text-base clamp-1 safe-wrap" title="{{ $teacher->name }}">
                            {{ $teacher->name }}
                        </h2>
                        <p class="text-sm text-slate-500 mt-1 clamp-1 safe-wrap" title="{{ $teacher->subject }}">
                            {{ $teacher->subject }}
                        </p>
                    </div>
                    <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-400 truncate">{{ $teacher->nip ? 'NIP: ' . $teacher->nip : 'Pendidik & Staf' }}</span>
                        <span style="color: var(--color-primary);" class="font-bold shrink-0 group-hover:translate-x-0.5 transition">Detail →</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
                Belum ada data guru atau staf yang ditampilkan.
            </div>
        @endforelse
    </div>

    @if(method_exists($teachers, 'hasPages') && $teachers->hasPages())
        <div class="mt-10">
            {{ $teachers->links() }}
        </div>
    @endif

    <x-teacher-detail-modal />
</section>
@endsection