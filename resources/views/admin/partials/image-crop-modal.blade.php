{{-- Modal de recorte de imagem --}}
<div id="crop-modal" class="hidden fixed inset-0 z-50 bg-black/75 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-xl">

        <div class="flex items-center justify-between px-6 pt-5 pb-4 border-b border-gray-100">
            <div>
                <h3 class="text-base font-bold text-gray-800">Recortar Imagem</h3>
                <p class="text-xs text-gray-400 mt-0.5">Imagem <span id="crop-counter-current">1</span> de <span id="crop-counter-total">1</span></p>
            </div>
            <div class="text-xs text-gray-400 bg-gray-100 px-3 py-1.5 rounded-lg font-medium">Proporção 4:3</div>
        </div>

        <div class="px-6 py-4">
            <div class="bg-gray-100 rounded-xl overflow-hidden" style="max-height:380px;">
                <img id="crop-image" src="" alt="" class="block max-w-full">
            </div>
            <p class="text-xs text-gray-400 mt-3 text-center">
                Arraste para reposicionar · Scroll para aplicar zoom
            </p>
        </div>

        <div class="flex gap-3 px-6 pb-5 justify-end">
            <button id="crop-skip" type="button"
                    class="border border-gray-200 text-gray-600 hover:bg-gray-50 font-medium px-5 py-2.5 rounded-xl text-sm transition">
                Usar sem recortar
            </button>
            <button id="crop-confirm" type="button"
                    class="bg-primary-600 hover:bg-primary-700 text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition">
                Confirmar recorte
            </button>
        </div>
    </div>
</div>

@push('scripts')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
<script>
(function () {
    let cropperInstance = null;
    let filesToProcess  = [];
    let currentIndex    = 0;
    let activeInput     = null;

    // Lista de arquivos já aprovados (File objects + objectURL para preview)
    let approvedFiles = [];

    /* ── Iniciar fluxo ─────────────────────────────────────────────────── */
    function initImageCropper(inputEl) {
        const newFiles = Array.from(inputEl.files);
        if (!newFiles.length) return;

        activeInput    = inputEl;
        filesToProcess = newFiles;
        currentIndex   = 0;

        processNext();
    }

    /* ── Processar próxima imagem da fila ──────────────────────────────── */
    function processNext() {
        if (currentIndex >= filesToProcess.length) {
            closeCropModal();
            syncInput();
            renderPreview();
            return;
        }

        document.getElementById('crop-counter-current').textContent = currentIndex + 1;
        document.getElementById('crop-counter-total').textContent   = filesToProcess.length;

        const reader = new FileReader();
        reader.onload = (e) => openModal(e.target.result);
        reader.readAsDataURL(filesToProcess[currentIndex]);
    }

    /* ── Abrir modal com cropper ───────────────────────────────────────── */
    function openModal(src) {
        const modal = document.getElementById('crop-modal');
        const img   = document.getElementById('crop-image');

        modal.classList.remove('hidden');
        img.src = src;

        if (cropperInstance) { cropperInstance.destroy(); cropperInstance = null; }

        img.onload = () => {
            cropperInstance = new Cropper(img, {
                aspectRatio : 4 / 3,
                viewMode    : 1,
                dragMode    : 'move',
                autoCropArea: 0.9,
                guides      : true,
            });
        };
    }

    function closeCropModal() {
        document.getElementById('crop-modal').classList.add('hidden');
        if (cropperInstance) { cropperInstance.destroy(); cropperInstance = null; }
    }

    /* ── Confirmar recorte ─────────────────────────────────────────────── */
    document.getElementById('crop-confirm').addEventListener('click', () => {
        if (!cropperInstance) return;
        cropperInstance.getCroppedCanvas({ width: 800, height: 600 }).toBlob((blob) => {
            const orig = filesToProcess[currentIndex];
            const file = new File([blob], orig.name, { type: 'image/jpeg', lastModified: Date.now() });
            approvedFiles.push({ file, url: URL.createObjectURL(file) });
            currentIndex++;
            processNext();
        }, 'image/jpeg', 0.92);
    });

    /* ── Pular recorte ─────────────────────────────────────────────────── */
    document.getElementById('crop-skip').addEventListener('click', () => {
        const orig = filesToProcess[currentIndex];
        approvedFiles.push({ file: orig, url: URL.createObjectURL(orig) });
        currentIndex++;
        processNext();
    });

    /* ── Sincronizar input com approvedFiles ───────────────────────────── */
    function syncInput() {
        if (!activeInput) return;
        try {
            const dt = new DataTransfer();
            approvedFiles.forEach(({ file }) => dt.items.add(file));
            activeInput.files = dt.files;
        } catch (e) {
            console.warn('DataTransfer não suportado:', e);
        }
    }

    /* ── Renderizar área de preview interativa ─────────────────────────── */
    function renderPreview() {
        let container = activeInput.parentElement.querySelector('.img-preview-area');
        if (!container) {
            container = document.createElement('div');
            container.className = 'img-preview-area mt-3';
            activeInput.parentElement.appendChild(container);
        }

        if (!approvedFiles.length) {
            container.innerHTML = '';
            return;
        }

        container.innerHTML = `
            <p class="text-xs text-gray-400 mb-2">Arraste para reordenar · clique em ✕ para remover</p>
            <div class="img-preview-list flex flex-wrap gap-3"></div>
        `;

        const list = container.querySelector('.img-preview-list');
        approvedFiles.forEach((item, idx) => buildThumb(list, item, idx));
        initDragSort(list);
    }

    function buildThumb(list, item, idx) {
        const wrap = document.createElement('div');
        wrap.className   = 'img-thumb relative group cursor-grab';
        wrap.draggable   = true;
        wrap.dataset.idx = idx;
        wrap.innerHTML   = `
            <img src="${item.url}" class="w-24 h-20 object-cover rounded-xl border border-gray-200 pointer-events-none select-none">
            <button type="button"
                    class="img-thumb-remove absolute -top-1.5 -right-1.5 w-5 h-5 bg-red-500 text-white rounded-full text-xs
                           opacity-0 group-hover:opacity-100 transition flex items-center justify-center leading-none">
                ✕
            </button>
            <div class="absolute bottom-1 left-1 bg-black/40 text-white text-[10px] rounded px-1 select-none">${idx + 1}</div>
        `;
        wrap.querySelector('.img-thumb-remove').addEventListener('click', () => {
            approvedFiles.splice(idx, 1);
            syncInput();
            renderPreview();
        });
        list.appendChild(wrap);
    }

    /* ── Drag-and-drop para reordenar ──────────────────────────────────── */
    function initDragSort(list) {
        let dragIdx = null;

        list.querySelectorAll('.img-thumb').forEach(thumb => {
            thumb.addEventListener('dragstart', (e) => {
                dragIdx = parseInt(thumb.dataset.idx);
                thumb.classList.add('opacity-50');
                e.dataTransfer.effectAllowed = 'move';
            });
            thumb.addEventListener('dragend', () => {
                thumb.classList.remove('opacity-50');
            });
            thumb.addEventListener('dragover', (e) => {
                e.preventDefault();
                e.dataTransfer.dropEffect = 'move';
            });
            thumb.addEventListener('drop', (e) => {
                e.preventDefault();
                const dropIdx = parseInt(thumb.dataset.idx);
                if (dragIdx === null || dragIdx === dropIdx) return;

                const moved = approvedFiles.splice(dragIdx, 1)[0];
                approvedFiles.splice(dropIdx, 0, moved);
                dragIdx = null;
                syncInput();
                renderPreview();
            });
        });
    }

    window.initImageCropper = initImageCropper;
})();
</script>
@endpush
