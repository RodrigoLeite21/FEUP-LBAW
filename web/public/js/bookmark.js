// Handle bookmark/unbookmark actions with AJAX
document.addEventListener('DOMContentLoaded', function() {
    // Get all bookmark forms
    const bookmarkForms = document.querySelectorAll('.bookmark-form');
    
    bookmarkForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const url = this.action;
            const method = this.querySelector('input[name="_method"]')?.value || 'POST';
            const button = this.querySelector('.bookmark-button');
            
            // Disable button during request
            button.disabled = true;
            button.style.opacity = '0.5';
            
            // Make AJAX request
            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    _method: method
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Check if button contains text or SVG icon
                    const hasTextContent = button.textContent.trim().length > 0 && !button.querySelector('svg');
                    
                    if (data.is_bookmarked) {
                        // Now bookmarked - change to DELETE method for unbookmark
                        // Add DELETE method input if not exists
                        let methodInput = this.querySelector('input[name="_method"]');
                        if (!methodInput) {
                            methodInput = document.createElement('input');
                            methodInput.type = 'hidden';
                            methodInput.name = '_method';
                            this.insertBefore(methodInput, this.firstChild);
                        }
                        methodInput.value = 'DELETE';
                        
                        if (hasTextContent) {
                            // Update button text
                            button.textContent = 'Remove bookmark';
                        } else {
                            // Update icon to filled bookmark
                            button.innerHTML = `
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-bookmark-icon lucide-bookmark w-4 h-4 text-green-800 shrink-0">
                            <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z" />
                            </svg>
                            `;
                        }
                    } else {
                        // Now unbookmarked - change back to POST method for bookmark
                        // Remove DELETE method input
                        const methodInput = this.querySelector('input[name="_method"]');
                        if (methodInput) {
                            methodInput.remove();
                        }
                        
                        if (hasTextContent) {
                            // Update button text
                            button.textContent = 'Save campaign';
                        } else {
                            // Update icon to outline bookmark
                            button.innerHTML = `
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-bookmark-icon lucide-bookmark w-4 h-4 text-green-800 shrink-0">
                            <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z" />
                            </svg>
                            `;
                        }
                    }
                    
                    // Re-enable button
                    button.disabled = false;
                    button.style.opacity = '1';
                    
                }
            })
            .catch(error => {
                console.error('Error:', error);
                button.disabled = false;
                button.style.opacity = '1';
            });
        });
    });
});
