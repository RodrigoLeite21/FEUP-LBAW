// Handle follow/unfollow actions with AJAX
document.addEventListener('DOMContentLoaded', function() {
    // Get all follow forms
    const followForms = document.querySelectorAll('.follow-form');
    
    followForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const url = this.action;
            const method = this.querySelector('input[name="_method"]')?.value || 'POST';
            const button = this.querySelector('.follow-button');
            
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
                    
                    // Update the form action and method
                    if (data.is_followed) {
                        // Now followed - change to unfollow
                        this.action = url.replace('/follow', '/unfollow');
                        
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
                            button.textContent = 'Unfollow';
                        } else {
                            // Update icon to filled heart
                            button.innerHTML = `
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-heart-icon lucide-heart w-5 h-5 text-red-600">
                                    <path
                                        d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                </svg>
                            `;
                        }
                    } else {
                        // Now unfollowed - change to follow
                        this.action = url.replace('/unfollow', '/follow');
                        
                        // Remove DELETE method input
                        const methodInput = this.querySelector('input[name="_method"]');
                        if (methodInput) {
                            methodInput.remove();
                        }
                        
                        if (hasTextContent) {
                            // Update button text
                            button.textContent = 'Follow';
                        } else {
                            // Update icon to outline heart
                            button.innerHTML = `
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-heart-icon lucide-heart w-5 h-5">
                                    <path
                                        d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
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
