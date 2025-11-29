// Home page filters - AJAX implementation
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

    // Debounce function for search input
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

    // Check if any filters are active
    function hasActiveFilters() {
        const search = searchInput.value.trim();
        const category = categoryFilter.value;
        const status = statusFilter.value;
        const sort = sortFilter.value;
        const follows = followsCheckbox && followsCheckbox.checked;
        
        return !!(search || category || status || (sort && sort !== 'newest') || follows);
    }

    // Update clear filters button visibility
    function updateClearFiltersButton() {
        if (clearFiltersBtn) {
            if (hasActiveFilters()) {
                clearFiltersBtn.style.display = 'flex';
            } else {
                clearFiltersBtn.style.display = 'none';
            }
        }
    }

    // Get current filter values
    function getFilters() {
        const params = new URLSearchParams();
        
        const search = searchInput.value.trim();
        if (search) params.set('search', search);
        
        const category = categoryFilter.value;
        if (category) params.set('category', category);
        
        const status = statusFilter.value;
        if (status) params.set('status', status);
        
        const sort = sortFilter.value;
        if (sort && sort !== 'newest') params.set('sort', sort);
        
        if (followsCheckbox && followsCheckbox.checked) {
            params.set('follows', '1');
        }
        
        return params;
    }

    // Load campaigns via AJAX
    function loadCampaigns(page = 1) {
        const params = getFilters();
        if (page > 1) params.set('page', page);

        // Show loading state
        campaignsGrid.style.opacity = '0.5';
        campaignsGrid.style.pointerEvents = 'none';

        // Make AJAX request to the RESTful API
        fetch(`/api/campaigns?${params.toString()}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            // Update campaigns grid
            campaignsGrid.innerHTML = data.campaigns_html;
            
            // Update pagination
            paginationContainer.innerHTML = data.pagination_html;
            
            // Update search results info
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
            
            // Update URL without reloading
            const url = new URL(window.location);
            url.search = params.toString();
            window.history.pushState({}, '', url);
            
            // Remove loading state
            campaignsGrid.style.opacity = '1';
            campaignsGrid.style.pointerEvents = 'auto';
            
            // Update clear filters button visibility
            updateClearFiltersButton();
            
            // Scroll to top smoothly
            window.scrollTo({ top: 0, behavior: 'smooth' });
            
            // Reattach pagination click handlers
            attachPaginationHandlers();
        })
        .catch(error => {
            console.error('Error loading campaigns:', error);
            campaignsGrid.style.opacity = '1';
            campaignsGrid.style.pointerEvents = 'auto';
            // Fall back to regular page reload on error
            window.location.href = `/?${params.toString()}`;
        });
    }

    // Attach click handlers to pagination links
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

    // Search form submission
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            loadCampaigns();
        });
    }

    // Search input change (debounced)
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function() {
            loadCampaigns();
        }, 500));
    }

    // Category filter change
    if (categoryFilter) {
        categoryFilter.addEventListener('change', function() {
            loadCampaigns();
        });
    }

    // Status filter change
    if (statusFilter) {
        statusFilter.addEventListener('change', function() {
            loadCampaigns();
        });
    }

    // Sort filter change
    if (sortFilter) {
        sortFilter.addEventListener('change', function() {
            loadCampaigns();
        });
    }

    // Follows checkbox change
    if (followsCheckbox) {
        followsCheckbox.addEventListener('change', function() {
            // Update heart icon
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

    // Clear filters button
    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Reset all filters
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
            
            // Update button visibility immediately
            updateClearFiltersButton();
            
            // Load campaigns with no filters
            loadCampaigns();
        });
    }

    // Clear search button
    if (clearSearchBtn) {
        clearSearchBtn.addEventListener('click', function(e) {
            e.preventDefault();
            searchInput.value = '';
            loadCampaigns();
        });
    }

    // Prevent filters form from submitting normally
    if (filtersForm) {
        filtersForm.addEventListener('submit', function(e) {
            e.preventDefault();
        });
    }

    // Attach pagination handlers on initial load
    attachPaginationHandlers();
    
    // Update clear filters button visibility on initial load
    updateClearFiltersButton();

    // Handle browser back/forward buttons
    window.addEventListener('popstate', function() {
        // Reload the page when user navigates back/forward
        window.location.reload();
    });
});
