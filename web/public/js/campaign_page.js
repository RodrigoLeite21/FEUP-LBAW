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
    const cList = document.getElementById('contribution-list');

    if (seeAllBtn && cList) {
        const items = Array.from(cList.querySelectorAll('.contribution-item'));

        function showAll() {
            cList.classList.remove('overflow-hidden');
            cList.classList.add('overflow-y-auto');

            items.forEach(it => {
                it.classList.remove('hidden');
            });

            seeAllBtn.style.display = 'none';
        }

        seeAllBtn.addEventListener('click', (e) => {
            e.preventDefault();
            showAll();
        });
    }
});
