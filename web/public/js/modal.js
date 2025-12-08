window.openModal = function(id) {
    const el = document.getElementById(id);
    if (!el) {
        console.error('Modal not found:', id);
        return;
    }
    el.classList.remove('hidden');
    el.classList.add('flex');
    document.body.classList.add('overflow-hidden');
}

window.closeModal = function(id) {
    const el = document.getElementById(id);
    if (!el) {
        console.error('Modal not found:', id);
        return;
    }
    el.classList.add('hidden');
    el.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
}

window.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal').forEach(function(modal) {
            if (!modal.classList.contains('hidden')) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        });
    }
});
