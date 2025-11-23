document.addEventListener('DOMContentLoaded', () => {
    const track = document.getElementById('carousel-track');
    if (!track) {
        return;
    }

    const slides = Array.from(track.children);
    const nextButton = document.getElementById('next');
    const prevButton = document.getElementById('prev');

    let i = 0;

    function updatePosition() {
        track.style.transform = `translateX(-${i * 100}%)`;
    }

    if (nextButton) {
        nextButton.addEventListener('click', () => {
            if (!slides.length) {
                return;
            }
            i = (i + 1) % slides.length;
            updatePosition();
        });
    }

    if (prevButton) {
        prevButton.addEventListener('click', () => {
            if (!slides.length) {
                return;
            }
            i = (i - 1 + slides.length) % slides.length;
            updatePosition();
        });
    }

    const seeAllBtn = document.getElementById('see-all');
    const seeTopBtn = document.getElementById('see-top');
    const cList = document.getElementById('contribution-list');

    if (seeAllBtn && seeTopBtn && cList) {
        const items = Array.from(cList.querySelectorAll('.contribution-item'));

        function showAll() {
            items.forEach(i => i.style.display = 'block');
        }

        function showTop() {
            const sorted = [...items].sort((a, b) => parseFloat(b.dataset.amount) - parseFloat(a.dataset.amount));
            const topSet = new Set(sorted.slice(0, 3));
            items.forEach(i => { i.style.display = topSet.has(i) ? 'block' : 'none'; });
        }

        seeAllBtn.addEventListener('click', (e) => {
            e.preventDefault();
            showAll(); 
        });
        seeTopBtn.addEventListener('click', (e) => {
            e.preventDefault();
            showTop();
        });
    }
});

function openModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.remove('hidden');
    el.classList.add('flex');
    document.body.classList.add('overflow-hidden');
}

function closeModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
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
