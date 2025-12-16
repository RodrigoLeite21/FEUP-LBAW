
document.addEventListener('DOMContentLoaded', function() {
    
    const bookmarkForms = document.querySelectorAll('.bookmark-form');
    
    bookmarkForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const url = this.action;
            const method = this.querySelector('input[name="_method"]')?.value || 'POST';
            const button = this.querySelector('.bookmark-button');
            
            
            button.disabled = true;
            button.style.opacity = '0.5';
            
            
            sendAjaxRequest('POST', url, { _method: method }, (data) => {
                if (data.success) {
                    
                    const hasTextContent = button.textContent.trim().length > 0 && !button.querySelector('svg');
                    
                    if (data.is_bookmarked) {
                        
                        
                        let methodInput = this.querySelector('input[name="_method"]');
                        if (!methodInput) {
                            methodInput = document.createElement('input');
                            methodInput.type = 'hidden';
                            methodInput.name = '_method';
                            this.insertBefore(methodInput, this.firstChild);
                        }
                        methodInput.value = 'DELETE';
                        
                        if (hasTextContent) {
                            button.textContent = 'Remove bookmark';
                        } else {
                            
                            button.innerHTML = `
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-bookmark w-4 h-4 text-green-800 shrink-0">
                                    <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z" />
                                </svg>
                            `;
                        }
                    } else {
                        
                        
                        const methodInput = this.querySelector('input[name="_method"]');
                        if (methodInput) {
                            methodInput.remove();
                        }
                        
                        if (hasTextContent) {
                            button.textContent = 'Save campaign';
                        } else {
                            
                            button.innerHTML = `
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-bookmark w-4 h-4 text-green-800 shrink-0">
                                    <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z" />
                                </svg>
                            `;
                        }
                    }
                } else {
                    alert(data.message || 'Failed to update bookmark');
                }

                button.disabled = false;
                button.style.opacity = '1';
            });
        });
    });
});
