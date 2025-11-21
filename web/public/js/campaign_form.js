document.addEventListener('DOMContentLoaded', () => {
    const fileInput = document.getElementById('mediaInput');
    const addBtn = document.getElementById('addMediaBtn');
    const uploadedMediaList = document.getElementById('uploadedMediaList');
    const mediaCount = document.getElementById('mediaCount');
    const form = fileInput.closest('form');

    let selectedFiles = [];

    const updateInputFiles = () => {
        const dt = new DataTransfer();
        selectedFiles.forEach(f => dt.items.add(f));
        fileInput.files = dt.files;
    };

    const renderList = () => {
        uploadedMediaList.innerHTML = '';
        if (!selectedFiles.length) {
            mediaCount.textContent = 'No files selected';
            return;
        }
        mediaCount.textContent = selectedFiles.length === 1
            ? '1 file selected'
            : `${selectedFiles.length} files selected`;

        selectedFiles.forEach((file, index) => {
            const item = document.createElement('div');
            item.className = 'w-32 flex-shrink-0 flex flex-col items-center gap-2 p-2 border rounded';

            let preview;
            if (file.type.startsWith('image/')) {
                preview = document.createElement('img');
                preview.className = 'w-16 h-16 object-cover rounded';
                preview.alt = file.name;
                preview.src = URL.createObjectURL(file);
                preview.onload = () => URL.revokeObjectURL(preview.src);
            }
            else {
                preview = document.createElement('video');
                preview.className = 'w-16 h-16 object-cover rounded bg-black';
                preview.src = URL.createObjectURL(file);
                preview.muted = true;
                preview.playsInline = true;
                preview.preload = 'metadata';
                preview.onloadeddata = () => URL.revokeObjectURL(preview.src);
            }

            const info = document.createElement('div');
            info.className = 'text-xs text-center break-words';
            info.style.maxWidth = '6.5rem';
            info.textContent = file.name;

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'mt-1 w-full px-2 py-1 bg-red-500 text-white rounded text-xs';
            removeBtn.textContent = 'Remove';
            removeBtn.addEventListener('click', () => {
                selectedFiles.splice(index, 1);
                updateInputFiles();
                renderList();
            });

            item.append(preview, info, removeBtn);
            uploadedMediaList.appendChild(item);
        });
    };

    addBtn.addEventListener('click', () => fileInput.click());

    fileInput.addEventListener('change', e => {
        const incoming = e.target && e.target.files ? Array.from(e.target.files) : [];
        incoming.forEach(f => {
            const allowed = ['image/', 'video/'];
            if (!allowed.some(p => f.type.startsWith(p))) {
                return;
            }
            const exists = selectedFiles.some(sf => sf.name === f.name && sf.size === f.size && sf.lastModified === f.lastModified);
            if (!exists) {
                selectedFiles.push(f);
            }
        });
        updateInputFiles();
        fileInput.value = '';
        renderList();
    });

    if (form) {
        form.addEventListener('submit', () => updateInputFiles());
    }

    renderList();
});
