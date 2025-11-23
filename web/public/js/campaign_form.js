document.addEventListener('DOMContentLoaded', () => {
    const fileInput = document.getElementById('mediaInput');
    const addBtn = document.getElementById('addMediaBtn');
    const uploadedMediaList = document.getElementById('uploadedMediaList');
    const mediaCount = document.getElementById('mediaCount');
    const form = document.getElementById('campaignForm') || (fileInput && fileInput.closest('form'));
    const dynamicHiddenInputs = document.getElementById('dynamicHiddenInputs');

    let allMedia = Array.isArray(window.initialExistingMedia)
        ? window.initialExistingMedia.map(e => ({
            type: 'existing',
            media_id: e.media_id,
            url: e.url,
            is_video: e.is_video,
            filename: e.filename,
        }))
        : [];

    let removedMediaIds = [];

    const generateUid = () => 'uid_' + Math.random().toString(36).slice(2, 9);

    const updateFileInputFromCombined = () => {
        const dt = new DataTransfer();
        allMedia.forEach(it => {
            if (it.type === 'new' && it.file) dt.items.add(it.file);
        });
        fileInput.files = dt.files;
    };

    const updateHiddenInputs = () => {
        if (!dynamicHiddenInputs) return;
        dynamicHiddenInputs.innerHTML = '';

        removedMediaIds.forEach(id => {
            const inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = 'removed_media_ids[]';
            inp.value = id;
            dynamicHiddenInputs.appendChild(inp);
        });

        allMedia.forEach(it => {
            const inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = 'media_order[]';
            inp.value = it.type === 'existing' ? it.media_id : it.uid;
            dynamicHiddenInputs.appendChild(inp);
        });
    };

    const renderList = () => {
        uploadedMediaList.innerHTML = '';

        if (!allMedia.length) {
            mediaCount.textContent = 'No files selected';
            return;
        }
        mediaCount.textContent = allMedia.length === 1 ? '1 file selected' : `${allMedia.length} files selected`;

        allMedia.forEach((item, index) => {
            const el = document.createElement('div');
            el.className = 'w-32 flex-shrink-0 flex flex-col items-center gap-2 p-2 border rounded draggable';
            el.draggable = true;
            el.dataset.index = index;

            let preview;
            if (item.type === 'existing') {
                if (item.is_video) {
                    preview = document.createElement('video');
                    preview.src = item.url;
                    preview.muted = true;
                    preview.playsInline = true;
                    preview.preload = 'metadata';
                    preview.className = 'w-16 h-16 object-cover rounded bg-black';
                } else {
                    preview = document.createElement('img');
                    preview.src = item.url;
                    preview.alt = item.filename;
                    preview.className = 'w-16 h-16 object-cover rounded';
                }
            } else {
                if (item.file.type.startsWith('image/')) {
                    preview = document.createElement('img');
                    preview.src = URL.createObjectURL(item.file);
                    preview.onload = () => URL.revokeObjectURL(preview.src);
                    preview.className = 'w-16 h-16 object-cover rounded';
                } else {
                    preview = document.createElement('video');
                    preview.src = URL.createObjectURL(item.file);
                    preview.muted = true;
                    preview.playsInline = true;
                    preview.preload = 'metadata';
                    preview.onloadeddata = () => URL.revokeObjectURL(preview.src);
                    preview.className = 'w-16 h-16 object-cover rounded bg-black';
                }
            }

            if (preview) preview.draggable = false;

            const info = document.createElement('div');
            info.className = 'text-xs text-center break-words truncate';
            info.style.maxWidth = '6.5rem';
            info.textContent = item.type === 'existing' ? String(item.filename).split('/').pop() : item.file.name;

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'mt-1 w-full px-2 py-1 bg-red-500 text-white rounded text-xs';
            removeBtn.textContent = 'Remove';
            removeBtn.addEventListener('click', () => {
                if (item.type === 'existing') removedMediaIds.push(item.media_id);
                allMedia.splice(index, 1);

                updateFileInputFromCombined();
                renderList();
                updateHiddenInputs();
            });

            el.append(preview, info, removeBtn);
            uploadedMediaList.appendChild(el);

            el.addEventListener('dragstart', (ev) => {
                ev.dataTransfer.setData('text/plain', index.toString());
                ev.dataTransfer.effectAllowed = 'move';
                el.classList.add('opacity-50');
            });
            el.addEventListener('dragend', () => el.classList.remove('opacity-50'));
            el.addEventListener('dragover', (ev) => {
                ev.preventDefault();
                ev.dataTransfer.dropEffect = 'move';
            });
            el.addEventListener('drop', (ev) => {
                ev.preventDefault();
                const fromIndex = parseInt(ev.dataTransfer.getData('text/plain'), 10);
                let toIndex = index;
                if (Number.isNaN(fromIndex) || fromIndex === toIndex) return;
                if (fromIndex < toIndex) toIndex--;
                toIndex = Math.max(0, Math.min(allMedia.length - 1, toIndex));

                const moved = allMedia.splice(fromIndex, 1)[0];
                allMedia.splice(toIndex, 0, moved);

                updateFileInputFromCombined();
                renderList();
                updateHiddenInputs();
            });
        });
    };

    if (addBtn) addBtn.addEventListener('click', () => fileInput && fileInput.click());

    fileInput && fileInput.addEventListener('change', e => {
        const incoming = e.target && e.target.files ? Array.from(e.target.files) : [];
        incoming.forEach(f => {
            const allowed = ['image/', 'video/'];
            if (!allowed.some(p => f.type.startsWith(p))) return;

            allMedia.push({
                type: 'new',
                uid: generateUid(),
                file: f,
                filename: f.name,
                is_video: f.type.startsWith('video/')
            });
        });

        updateFileInputFromCombined();
        if (fileInput) fileInput.value = '';
        renderList();
        updateHiddenInputs();
    });

    if (form) {
        form.addEventListener('submit', () => {
            updateFileInputFromCombined();
            updateHiddenInputs();
        });
    }

    renderList();
    updateHiddenInputs();
});
