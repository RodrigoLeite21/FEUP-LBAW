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

            const preview = document.createElement(file.type.startsWith('image/') ? 'img' : 'div');
            preview.className = file.type.startsWith('image/') 
                ? 'w-16 h-16 object-cover rounded' 
                : 'w-16 h-16 flex items-center justify-center bg-gray-100 rounded text-xs text-gray-700 text-center px-1';

            if (file.type.startsWith('image/')) {
                preview.alt = file.name;
                const reader = new FileReader();
                reader.onload = e => preview.src = e.target.result;
                reader.readAsDataURL(file);
            }
            else {
                preview.textContent = file.type.startsWith('video/') ? 'VIDEO' : 'FILE';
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
        Array.from(e.target.files).forEach(f => {
            const allowed = ['image/', 'video/'];
            if (!allowed.some(p => f.type.startsWith(p))) {
                return;
            }
            if (!selectedFiles.some(sf => sf.name === f.name && sf.size === f.size && sf.lastModified === f.lastModified)) {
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
