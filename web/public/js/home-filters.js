document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('searchForm');
    const searchInput = document.getElementById('search');
    const filtersForm = document.getElementById('filtersForm');
    const categoryFilter = document.getElementById('categoryFilter');
    const statusFilter = document.getElementById('statusFilter');
    const sortFilter = document.getElementById('sortFilter');
    const followsCheckbox = document.getElementById('follows');
    const followsIcon = document.getElementById('followsIcon');
    const clearFiltersBtn = document.getElementById('clearFiltersBtn');
    const clearSearchBtn = document.getElementById('clearSearch');
    const campaignsGrid = document.getElementById('campaignsGrid');
    const paginationContainer = document.getElementById('paginationContainer');
    const searchResultsInfo = document.getElementById('searchResultsInfo');

    
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    
    function hasActiveFilters() {
        const search = searchInput.value.trim();
        const category = categoryFilter.value;
        const status = statusFilter.value;
        const sort = sortFilter.value;
        const follows = followsCheckbox && followsCheckbox.checked;
        
        return !!(search || category || (status && status !== 'active') || (sort && sort !== 'newest') || follows);
    }

    
    function updateClearFiltersButton() {
        if (clearFiltersBtn) {
            if (hasActiveFilters()) {
                clearFiltersBtn.style.display = 'flex';
            } else {
                clearFiltersBtn.style.display = 'none';
            }
        }
    }

    
    function getFilters() {
        const params = new URLSearchParams();
        
        const search = searchInput.value.trim();
        if (search) params.set('search', search);
        
        const category = categoryFilter.value;
        if (category) params.set('category', category);
        
        const status = statusFilter.value;
        if (status && status !== 'active') params.set('status', status);
        
        const sort = sortFilter.value;
        if (sort && sort !== 'newest') params.set('sort', sort);
        
        if (followsCheckbox && followsCheckbox.checked) {
            params.set('follows', '1');
        }
        
        return params;
    }

    
    function loadCampaigns(page = 1) {
        const params = getFilters();
        if (page > 1) params.set('page', page);

        
        campaignsGrid.style.opacity = '0.5';
        campaignsGrid.style.pointerEvents = 'none';

        
        sendAjaxRequest('GET', `/api/campaigns?${params.toString()}`, null, (data) => {
            
            campaignsGrid.innerHTML = data.campaigns_html;
            
            
            paginationContainer.innerHTML = data.pagination_html;
            
            
            if (searchInput.value.trim()) {
                if (searchResultsInfo) {
                    searchResultsInfo.style.display = 'flex';
                    const searchTerm = document.getElementById('searchTerm');
                    if (searchTerm) searchTerm.textContent = searchInput.value.trim();
                }
            } else {
                if (searchResultsInfo) {
                    searchResultsInfo.style.display = 'none';
                }
            }
            
            
            const url = new URL(window.location);
            url.search = params.toString();
            window.history.pushState({}, '', url);
            
            
            campaignsGrid.style.opacity = '1';
            campaignsGrid.style.pointerEvents = 'auto';
            
            
            updateClearFiltersButton();
            
            
            window.scrollTo({ top: 0, behavior: 'smooth' });
            
            
            attachPaginationHandlers();
        });
    }

    
    function attachPaginationHandlers() {
        const paginationLinks = paginationContainer.querySelectorAll('a[href*="page="]');
        paginationLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const url = new URL(this.href);
                const page = url.searchParams.get('page') || 1;
                loadCampaigns(page);
            });
        });
    }

    
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            loadCampaigns();
        });
    }

    
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function() {
            loadCampaigns();
        }, 500));
    }

    
    if (categoryFilter) {
        categoryFilter.addEventListener('change', function() {
            loadCampaigns();
        });
    }

    
    if (statusFilter) {
        statusFilter.addEventListener('change', function() {
            loadCampaigns();
        });
    }

    
    if (sortFilter) {
        sortFilter.addEventListener('change', function() {
            loadCampaigns();
        });
    }

    
    if (followsCheckbox) {
        followsCheckbox.addEventListener('change', function() {
            
            if (followsIcon) {
                if (this.checked) {
                    followsIcon.setAttribute('fill', 'red');
                    followsIcon.setAttribute('stroke', 'red');
                } else {
                    followsIcon.setAttribute('fill', 'none');
                    followsIcon.setAttribute('stroke', '#555');
                }
            }
            loadCampaigns();
        });
    }

    
    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            
            searchInput.value = '';
            categoryFilter.value = '';
            statusFilter.value = '';
            sortFilter.value = 'newest';
            if (followsCheckbox) {
                followsCheckbox.checked = false;
                if (followsIcon) {
                    followsIcon.setAttribute('fill', 'none');
                    followsIcon.setAttribute('stroke', '#555');
                }
            }
            
            
            updateClearFiltersButton();
            
            
            loadCampaigns();
        });
    }

    
    if (clearSearchBtn) {
        clearSearchBtn.addEventListener('click', function(e) {
            e.preventDefault();
            searchInput.value = '';
            loadCampaigns();
        });
    }

    
    if (filtersForm) {
        filtersForm.addEventListener('submit', function(e) {
            e.preventDefault();
        });
    }

    
    attachPaginationHandlers();
    
    
    updateClearFiltersButton();

    
    window.addEventListener('popstate', function() {
        
        window.location.reload();
    });
});
