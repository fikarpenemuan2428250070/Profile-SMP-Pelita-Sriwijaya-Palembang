<!-- resources/views/components/teacher-detail-modal.blade.php -->
<div x-show="activeTeacher !== null"
     x-cloak
     @click.self="closeTeacher()"
     style="z-index: 9000;"
     class="fixed inset-0 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4">
    <div x-show="activeTeacher !== null"
         class="bg-white text-slate-800 rounded-2xl shadow-2xl relative modal-box-teacher">
        <button type="button"
                @click="closeTeacher()"
                aria-label="Tutup Detail Guru"
                class="absolute top-3.5 right-3.5 z-20 w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center font-bold text-lg transition">
            ×
        </button>
        <template x-if="activeTeacher">
            <div class="flex flex-col h-full overflow-hidden">
                <!-- Header Profil Guru (Rasio Foto 4:5 Sama dengan Card) -->
                <div class="p-6 pb-5 border-b border-slate-100 shrink-0 bg-slate-50/60">
                    <div class="flex flex-col sm:flex-row items-center sm:items-start gap-5 pr-8">
                        <div class="modal-teacher-avatar rounded-2xl overflow-hidden shadow-md border border-slate-200 bg-slate-200 flex items-center justify-center">
                            <template x-if="activeTeacher.photo_url">
                                <img :src="activeTeacher.photo_url"
                                     :alt="activeTeacher.name"
                                     class="w-full h-full object-cover object-top">
                            </template>
                            <template x-if="!activeTeacher.photo_url">
                                <div style="background-color: var(--color-primary); color: var(--color-accent);"
                                     class="w-full h-full flex items-center justify-center font-bold text-3xl"
                                     x-text="activeTeacher.initials">
                                </div>
                            </template>
                        </div>
                        <div class="min-w-0 flex-1 text-center sm:text-left">
                            <span style="background-color: var(--color-primary);"
                                  class="inline-block text-white text-xs font-bold px-3 py-1 rounded-lg mb-2.5"
                                  x-text="activeTeacher.status">
                            </span>
                            <h3 style="color: var(--color-primary);"
                                class="text-lg sm:text-xl font-extrabold leading-snug clamp-2 safe-wrap"
                                :title="activeTeacher.name"
                                x-text="activeTeacher.name">
                            </h3>
                            <p class="text-sm font-semibold text-slate-600 mt-1.5 clamp-2 safe-wrap"
                               :title="activeTeacher.subject"
                               x-text="activeTeacher.subject"></p>
                        </div>
                    </div>
                </div>
                <!-- Area Data Detail -->
                <div class="p-6 modal-scroll-area space-y-3.5 text-sm">
                    <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100">
                        <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Nama Lengkap & Gelar</span>
                        <span style="color: var(--color-primary);" class="font-bold mt-1 block safe-wrap" x-text="activeTeacher.name"></span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100">
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">NIP / Nomor Induk</span>
                            <span style="color: var(--color-primary);" class="font-bold mt-1 block safe-wrap" x-text="activeTeacher.nip ? activeTeacher.nip : '-'"></span>
                        </div>
                        <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100">
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Status Kepegawaian</span>
                            <span style="color: var(--color-primary);" class="font-bold mt-1 block safe-wrap" x-text="activeTeacher.status"></span>
                        </div>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100">
                        <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Mata Pelajaran / Jabatan Lengkap</span>
                        <span style="color: var(--color-primary);" class="font-bold mt-1 block safe-wrap" x-text="activeTeacher.subject"></span>
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>