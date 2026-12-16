<!-- resources/views/components/image-cropper-modal.blade.php -->
@once
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
@endonce

<div id="globalCropperModal" style="z-index: 9999;" class="fixed inset-0 hidden items-center justify-center bg-slate-950/85 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full overflow-hidden shadow-2xl border border-slate-200">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h3 class="font-extrabold text-lg text-[#0B1E3B]" id="cropperModalTitle">Sesuaikan Posisi & Ukuran Gambar</h3>
                    <span id="cropperQueueBadge" class="hidden bg-amber-100 text-amber-900 text-xs font-bold px-2.5 py-0.5 rounded-full"></span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">Geser foto atau gunakan zoom. Hasil otomatis disesuaikan ke ukuran standar kartu.</p>
            </div>
            <button type="button" onclick="cancelGlobalCropper()" class="w-8 h-8 rounded-full hover:bg-slate-100 text-slate-500 font-bold text-xl shrink-0">×</button>
        </div>

        <div class="bg-slate-900 flex items-center justify-center p-4" style="height: 380px;">
            <img id="globalCropperImage" src="" alt="Preview Crop" class="max-h-full max-w-full block">
        </div>

        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <button type="button" onclick="window._activeCropper?.zoom(0.1)" class="px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-100">+ Zoom</button>
                <button type="button" onclick="window._activeCropper?.zoom(-0.1)" class="px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-100">− Zoom</button>
                <button type="button" onclick="window._activeCropper?.reset()" class="px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-100">Reset</button>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" onclick="cancelGlobalCropper()" class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-200">Batal</button>
                <button type="button" id="cropperUseOriginalBtn" onclick="useOriginalLogoFile()" class="hidden px-3.5 py-2 rounded-xl text-xs font-bold bg-emerald-50 border border-emerald-300 text-emerald-800 hover:bg-emerald-100">
                    Gunakan File Asli (Tanpa Crop)
                </button>
                <button type="button" id="cropperSkipBtn" onclick="skipCurrentCropFile()" class="hidden px-3.5 py-2 rounded-xl text-xs font-bold bg-white border border-slate-300 text-slate-700 hover:bg-slate-100">
                    Potong Otomatis (Tengah)
                </button>
                <button type="button" onclick="applyGlobalCropper()" style="background-color: #0B1E3B; color: #ffffff;" class="px-5 py-2 rounded-xl text-xs font-bold hover:opacity-90 shadow-sm">
                    Terapkan Posisi Gambar
                </button>
            </div>
        </div>
    </div>
</div>

@once
<script>
    window._activeCropper = null;
    window._activeFileInput = null;
    window._cropQueueFiles = [];
    window._cropQueueIndex = 0;
    window._cropProcessedFiles = [];

    function parseCropAspectRatio(attr) {
        if (!attr || attr === 'free') return NaN;
        if (attr.includes('/')) {
            const parts = attr.split('/');
            const num = parseFloat(parts[0]);
            const den = parseFloat(parts[1]);
            if (num > 0 && den > 0) return num / den;
        }
        const val = parseFloat(attr);
        return val > 0 ? val : NaN;
    }

    // Ukuran output seragam & pertahankan transparansi penuh untuk logo
    function getStandardCanvasOptions(aspectAttr, isLogoPng) {
        const presets = {
            '16/10': { width: 1280, height: 800 },
            '4/3':   { width: 1200, height: 900 },
            '4/5':   { width: 800,  height: 1000 },
            '1/1':   { width: 600,  height: 600 },
            '16/9':  { width: 1280, height: 720 },
            '16/7':  { width: 1600, height: 700 },
        };
        const baseOptions = {
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
            fillColor: isLogoPng ? 'transparent' : '#ffffff',
        };
        if (aspectAttr && presets[aspectAttr]) {
            return { ...baseOptions, ...presets[aspectAttr] };
        }
        return {
            ...baseOptions,
            maxWidth: isLogoPng ? 800 : 1600,
            maxHeight: isLogoPng ? 800 : 1600,
        };
    }

    function hideCropperModal() {
        const modal = document.getElementById('globalCropperModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        if (window._activeCropper) {
            window._activeCropper.destroy();
            window._activeCropper = null;
        }
    }

    function cancelGlobalCropper() {
        hideCropperModal();
        if (window._activeFileInput) {
            window._activeFileInput.value = '';
            const statusEl = window._activeFileInput.parentElement?.querySelector('.crop-status-badge');
            if (statusEl) statusEl.remove();
        }
        window._cropQueueFiles = [];
        window._cropProcessedFiles = [];
        window._activeFileInput = null;
    }

    function finalizeCropQueue() {
        if (!window._activeFileInput) return;
        const targetInput = window._activeFileInput;
        const dataTransfer = new DataTransfer();
        window._cropProcessedFiles.forEach((f) => dataTransfer.items.add(f));
        targetInput.files = dataTransfer.files;

        let statusEl = targetInput.parentElement?.querySelector('.crop-status-badge');
        if (!statusEl && targetInput.parentElement) {
            statusEl = document.createElement('p');
            statusEl.className = 'crop-status-badge text-[11px] font-bold text-emerald-700 mt-1';
            targetInput.parentElement.appendChild(statusEl);
        }
        if (statusEl) {
            const count = window._cropProcessedFiles.length;
            statusEl.textContent = count > 1
                ? `✓ ${count} foto diseragamkan ukurannya dan siap diunggah.`
                : '✓ Gambar siap diunggah.';
        }

        hideCropperModal();
        window._cropQueueFiles = [];
        window._cropProcessedFiles = [];
        window._activeFileInput = null;
        targetInput.dataset.cropDone = '1';
        targetInput.dispatchEvent(new Event('change', { bubbles: true }));
    }

    function loadNextCropQueueItem() {
        if (window._cropQueueIndex >= window._cropQueueFiles.length) {
            finalizeCropQueue();
            return;
        }

        const file = window._cropQueueFiles[window._cropQueueIndex];
        const total = window._cropQueueFiles.length;
        const currentNum = window._cropQueueIndex + 1;

        if (!file.type.startsWith('image/') || file.type === 'image/svg+xml') {
            window._cropProcessedFiles.push(file);
            window._cropQueueIndex++;
            loadNextCropQueueItem();
            return;
        }

        const badge = document.getElementById('cropperQueueBadge');
        const skipBtn = document.getElementById('cropperSkipBtn');
        const useOriginalBtn = document.getElementById('cropperUseOriginalBtn');
        const isLogoField = window._activeFileInput.name === 'logo' || window._activeFileInput.name === 'school_logo';

        if (isLogoField) {
            useOriginalBtn.classList.remove('hidden');
        } else {
            useOriginalBtn.classList.add('hidden');
        }

        if (total > 1) {
            badge.textContent = `Foto ${currentNum} dari ${total}`;
            badge.classList.remove('hidden');
            skipBtn.classList.remove('hidden');
        } else {
            badge.classList.add('hidden');
            skipBtn.classList.add('hidden');
        }

        const aspectRatio = parseCropAspectRatio(window._activeFileInput.dataset.cropAspect);
        const title = window._activeFileInput.dataset.cropTitle || 'Sesuaikan Bagian Gambar yang Tampil';
        document.getElementById('cropperModalTitle').textContent = title;

        const imgEl = document.getElementById('globalCropperImage');
        const reader = new FileReader();
        reader.onload = function (event) {
            imgEl.src = event.target.result;
            const modal = document.getElementById('globalCropperModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            if (window._activeCropper) {
                window._activeCropper.destroy();
            }
            window._activeCropper = new Cropper(imgEl, {
                aspectRatio: aspectRatio,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 1,
                restore: false,
                guides: true,
                center: true,
                highlight: false,
                cropBoxMovable: true,
                cropBoxResizable: true,
                toggleDragModeOnDblclick: false,
            });
        };
        reader.readAsDataURL(file);
    }

    function useOriginalLogoFile() {
        if (!window._activeFileInput || window._cropQueueIndex >= window._cropQueueFiles.length) return;
        const currentFile = window._cropQueueFiles[window._cropQueueIndex];
        window._cropProcessedFiles.push(currentFile);
        window._cropQueueIndex++;
        loadNextCropQueueItem();
    }

    function skipCurrentCropFile() {
        if (window._activeCropper) {
            window._activeCropper.reset();
            applyGlobalCropper();
            return;
        }
        window._cropQueueIndex++;
        loadNextCropQueueItem();
    }

    function exportOptimizedBlob(canvas, isLogoPng, quality, callback) {
        const mimeType = isLogoPng ? 'image/png' : 'image/jpeg';
        canvas.toBlob((blob) => {
            if (!blob) return;
            if (!isLogoPng && blob.size > 1500000 && quality > 0.65) {
                exportOptimizedBlob(canvas, false, quality - 0.12, callback);
                return;
            }
            callback(blob, mimeType);
        }, mimeType, quality);
    }

    function applyGlobalCropper() {
        if (!window._activeCropper || !window._activeFileInput) return;
        const currentFile = window._cropQueueFiles[window._cropQueueIndex];
        const isLogoField = window._activeFileInput.name === 'logo' || window._activeFileInput.name === 'school_logo';
        const isTransparentType = currentFile?.type === 'image/png' || currentFile?.type === 'image/webp';
        const isLogoPng = isLogoField && isTransparentType;

        const aspectAttr = window._activeFileInput.dataset.cropAspect || '';
        const canvasOptions = getStandardCanvasOptions(aspectAttr, isLogoPng);
        const canvas = window._activeCropper.getCroppedCanvas(canvasOptions);

        exportOptimizedBlob(canvas, isLogoPng, 0.86, (blob, mimeType) => {
            const baseName = (currentFile?.name || 'cropped-image').replace(/\.[^/.]+$/, '');
            const ext = mimeType === 'image/png' ? 'png' : 'jpg';
            const croppedFile = new File([blob], `${baseName}.${ext}`, { type: mimeType, lastModified: Date.now() });
            window._cropProcessedFiles.push(croppedFile);
            window._cropQueueIndex++;
            loadNextCropQueueItem();
        });
    }

    document.addEventListener('change', function (e) {
        const input = e.target;
        if (!input.matches('input[type="file"][data-crop-aspect]')) return;
        if (input.dataset.cropDone === '1') {
            delete input.dataset.cropDone;
            return;
        }
        if (!input.files || input.files.length === 0) return;
        window._activeFileInput = input;
        window._cropQueueFiles = Array.from(input.files);
        window._cropQueueIndex = 0;
        window._cropProcessedFiles = [];
        loadNextCropQueueItem();
    });
</script>
@endonce