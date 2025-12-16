
document.addEventListener('DOMContentLoaded', function() {
    
    const followForms = document.querySelectorAll('.follow-form');
    
    followForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const url = this.action;
            const method = this.querySelector('input[name="_method"]')?.value || 'POST';
            const button = this.querySelector('.follow-button');
            
            
            button.disabled = true;
            button.style.opacity = '0.5';
            
            
            sendAjaxRequest('POST', url, { _method: method }, (data) => {
                if (data.success) {
                    
                    const hasTextContent = button.textContent.trim().length > 0 && !button.querySelector('svg');
                    
                    if (data.is_followed) {
                        
                        
                        let methodInput = this.querySelector('input[name="_method"]');
                        if (!methodInput) {
                            methodInput = document.createElement('input');
                            methodInput.type = 'hidden';
                            methodInput.name = '_method';
                            this.insertBefore(methodInput, this.firstChild);
                        }
                        methodInput.value = 'DELETE';
                        
                        if (hasTextContent) {
                            
                            button.textContent = 'Unfollow';
                        } else {
                            
                            button.innerHTML = `
                                <svg xmlns="http:
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-heart-icon lucide-heart w-5 h-5 text-red-600">
                                    <path
                                        d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                </svg>
                            `;
                        }
                    } else {
                        
                        
                        const methodInput = this.querySelector('input[name="_method"]');
                        if (methodInput) {
                            methodInput.remove();
                        }
                        
                        if (hasTextContent) {
                            
                            button.textContent = 'Follow';
                        } else {
                            
                            button.innerHTML = `
                                <svg xmlns="http:
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-heart-icon lucide-heart w-5 h-5">
                                    <path
                                        d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                                </svg>
                            `;
                        }
                    }
                    
                }

                
                button.disabled = false;
                button.style.opacity = '1';
            });
        });
    });
});
