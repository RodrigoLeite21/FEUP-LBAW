document.addEventListener('DOMContentLoaded', () => {
    // Carousel
    const track = document.getElementById('carousel-track');
    if (track) {
        const slides = Array.from(track.children);
        const prevButton = document.getElementById('prev');
        const nextButton = document.getElementById('next');
        let currentIndex = 0;

        function updateCarousel() {
            const offset = -currentIndex * 100;
            track.style.transform = `translateX(${offset}%)`;
        }

        if (prevButton && nextButton && slides.length > 1) {
            prevButton.addEventListener('click', () => {
                currentIndex = (currentIndex - 1 + slides.length) % slides.length;
                updateCarousel();
            });

            nextButton.addEventListener('click', () => {
                currentIndex = (currentIndex + 1) % slides.length;
                updateCarousel();
            });
        }
    }

    // Modal sorting for contributions
    function sortModalContributions() {
        const list = document.getElementById('contributions-list-modal');
        if (!list) return;

        const mode = document.getElementById('modal-sort')?.value || 'newest';
        const items = Array.from(list.querySelectorAll('.contribution-item-modal'));

        items.forEach((it, idx) => {
            if (typeof it.dataset.originalIndex === 'undefined' || it.dataset.originalIndex === '') {
                it.dataset.originalIndex = idx;
            }
        });

        items.sort((a, b) => {
            if (mode === 'newest') {
                const ta = Date.parse(a.dataset.createdAt || a.getAttribute('data-created-at')) || 0;
                const tb = Date.parse(b.dataset.createdAt || b.getAttribute('data-created-at')) || 0;
                if (tb !== ta) return tb - ta;
            } else if (mode === 'highest') {
                const va = parseFloat(a.dataset.amount || a.getAttribute('data-amount')) || 0;
                const vb = parseFloat(b.dataset.amount || b.getAttribute('data-amount')) || 0;
                if (vb !== va) return vb - va;
            }
            return (parseInt(a.dataset.originalIndex, 10) || 0) - (parseInt(b.dataset.originalIndex, 10) || 0);
        });

        const frag = document.createDocumentFragment();
        items.forEach(it => frag.appendChild(it));
        list.appendChild(frag);
    }

    const modalSortEl = document.getElementById('modal-sort');
    if (modalSortEl) {
        modalSortEl.addEventListener('change', sortModalContributions);
        modalSortEl.addEventListener('input', sortModalContributions);
    }

    document.addEventListener('click', (e) => {
        if (e.target && e.target.getAttribute('onclick')?.includes("openModal('contributions-modal')")) {
            setTimeout(() => {
                sortModalContributions();
                const list = document.getElementById('contributions-list-modal');
                if (list) {
                    list.classList.remove('overflow-hidden');
                    list.classList.add('overflow-y-auto');
                    list.style.maxHeight = list.style.maxHeight || '24rem';
                }
            }, 50);
        }
    });
});

// Comments AJAX handlers (edit/delete)
async function deleteComment(commentId) {
    const url = `/comments/${commentId}`;
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const response = await fetch(url, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json',
        },
    });

    if (response.ok) {
        const commentElement = document.querySelector(`[data-comment-id="${commentId}"]`);
        if (commentElement) commentElement.remove();

        const countElement = document.getElementById('comment-count');
        if (countElement) {
            const text = countElement.textContent.trim();
            const currentCount = parseInt(text, 10) || 0;
            const newCount = Math.max(0, currentCount - 1);

            countElement.textContent = `${newCount} ${newCount === 1 ? 'comment' : 'comments'}`;
        }

        const noCommentsMsg = document.getElementById('no-comments-msg');
        const list = document.getElementById('comments-list');
        if (list && list.children.length === 0 && !noCommentsMsg) {
            const p = document.createElement('p');
            p.id = 'no-comments-msg';
            p.className = 'text-gray-500 py-4';
            p.textContent = 'No comments yet. Be the first to comment!';
            list.appendChild(p);
        }

        closeModal(`delete-comment-modal-${commentId}`);
    } else {
        alert('Could not delete comment. Please try again.');
    }
}

function editComment(commentId) {
    const commentElement = document.querySelector(`[data-comment-id="${commentId}"]`);
    if (!commentElement) return;

    const contentElement = commentElement.querySelector('.comment-content');
    const form = commentElement.querySelector('.edit-form');

    if (contentElement && form) {
        contentElement.classList.add('hidden');
        form.classList.remove('hidden');
    }
}

function cancelEdit(commentId) {
    const commentElement = document.querySelector(`[data-comment-id="${commentId}"]`);
    if (!commentElement) return;

    const contentElement = commentElement.querySelector('.comment-content');
    const form = commentElement.querySelector('.edit-form');

    if (contentElement && form) {
        form.classList.add('hidden');
        contentElement.classList.remove('hidden');
    }
}

async function adminDeleteComment(commentId) {
    if (!confirm('Are you sure you want to delete this comment?')) {
        return;
    }

    const url = `/admin/comments/${commentId}`;
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const response = await fetch(url, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json',
        },
    });

    if (response.ok) {
        const commentElement = document.querySelector(`[data-comment-id="${commentId}"]`);
        if (commentElement) commentElement.remove();

        const countElement = document.getElementById('comment-count');
        if (countElement) {
            const text = countElement.textContent.trim();
            const currentCount = parseInt(text, 10) || 0;
            const newCount = Math.max(0, currentCount - 1);

            countElement.textContent = `${newCount} ${newCount === 1 ? 'comment' : 'comments'}`;
        }

        const noCommentsMsg = document.getElementById('no-comments-msg');
        const list = document.getElementById('comments-list');
        if (list && list.children.length === 0 && !noCommentsMsg) {
            const p = document.createElement('p');
            p.id = 'no-comments-msg';
            p.className = 'text-gray-500 py-4';
            p.textContent = 'No comments yet. Be the first to comment!';
            list.appendChild(p);
        }
    } else {
        alert('Could not delete comment. Please try again.');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const commentForm = document.getElementById('comment-form');
    if (!commentForm) return;

    commentForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const content = document.getElementById('comment-content').value.trim();
        if (!content) return;

        const url = "{{ route('campaigns.comments.store', $campaign) }}";
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ content }),
        });

        if (response.ok) {
            const data = await response.json();

            const list = document.getElementById('comments-list');
            const noCommentsMsg = document.getElementById('no-comments-msg');
            if (noCommentsMsg) noCommentsMsg.remove();

            const newComment = document.createElement('div');
            newComment.className = 'py-4 relative group';
            newComment.setAttribute('data-comment-id', data.comment.id);
            newComment.innerHTML = data.html;
            list.prepend(newComment);

            const countElement = document.getElementById('comment-count');
            if (countElement) {
                const text = countElement.textContent.trim();
                const currentCount = parseInt(text, 10) || 0;
                const newCount = currentCount + 1;

                countElement.textContent = `${newCount} ${newCount === 1 ? 'comment' : 'comments'}`;
            }

            document.getElementById('comment-content').value = '';
        } else {
            alert('Could not post comment. Please try again.');
        }
    });
});
