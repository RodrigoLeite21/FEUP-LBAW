document.addEventListener('DOMContentLoaded', function() {
    const notificationButton = document.getElementById('notificationButton');
    const notificationDropdown = document.getElementById('notificationDropdown');
    const notificationBadge = document.getElementById('notificationBadge');
    const notificationList = document.getElementById('notificationList');
    const markAllReadButton = document.getElementById('markAllReadButton');

    let isOpen = false;

    // Toggle dropdown
    notificationButton?.addEventListener('click', function(e) {
        e.stopPropagation();
        isOpen = !isOpen;
        if (isOpen) {
            notificationDropdown.style.display = 'flex';
            loadNotifications();
        } else {
            notificationDropdown.style.display = 'none';
        }
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (notificationDropdown && !notificationDropdown.contains(e.target) && !notificationButton.contains(e.target)) {
            notificationDropdown.style.display = 'none';
            isOpen = false;
        }
    });

    // Load notifications
    function loadNotifications() {
        fetch('/api/notifications', {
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
                updateBadge(data.unread_count);
                renderNotifications(data.notifications);
            })
            .catch(error => {
                console.error('Error loading notifications:', error);
                if (notificationList) {
                    notificationList.innerHTML = '<div class="px-4 py-8 text-center text-sm text-red-500">Failed to load notifications</div>';
                }
            });
    }

    // Update badge
    function updateBadge(count) {
        if (notificationBadge) {
            if (count > 0) {
                notificationBadge.textContent = count > 99 ? '99+' : count;
                notificationBadge.style.display = 'flex';
            } else {
                notificationBadge.style.display = 'none';
            }
        }
    }

    // Render notifications
    function renderNotifications(notifications) {
        if (notifications.length === 0) {
            notificationList.innerHTML = '<div class="px-4 py-8 text-center text-sm text-gray-500">No notifications</div>';
            return;
        }

        notificationList.innerHTML = notifications.map(notif => {
            const isManagerRequest = notif.manager_request !== undefined;
            
            return `
                <div class="notification-item group relative px-4 py-3 hover:bg-gray-50 transition-colors ${notif.is_read ? 'opacity-60' : ''}" 
                     data-id="${notif.id}">
                    <div>
                        <p class="text-sm ${notif.is_read ? 'text-gray-600' : 'text-gray-900 font-semibold'}">${notif.message}</p>
                        
                        ${isManagerRequest ? `
                            <div class="flex gap-2 mt-2">
                                <form action="/campaigns/${notif.manager_request.campaign_id}/manager-requests/${notif.manager_request.requester_id}/accept" method="POST" class="inline">
                                    <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''}">
                                    <button type="submit" class="px-3 py-1 text-xs bg-green-600 text-white rounded hover:bg-green-700 transition-colors">
                                        Accept
                                    </button>
                                </form>
                                <form action="/campaigns/${notif.manager_request.campaign_id}/manager-requests/${notif.manager_request.requester_id}/reject" method="POST" class="inline">
                                    <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''}">
                                    <button type="submit" class="px-3 py-1 text-xs bg-red-600 text-white rounded hover:bg-red-700 transition-colors">
                                        Reject
                                    </button>
                                </form>
                            </div>
                        ` : ''}
                        
                        <div class="flex items-center justify-between mt-1 gap-2">
                            <p class="text-xs text-gray-400">${formatDate(notif.created_at)}</p>
                            <div class="flex items-center gap-2 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
                                ${!notif.is_read && !isManagerRequest ? `
                                    <button class="mark-read-btn text-xs text-green-600 hover:text-green-700 font-medium" 
                                            data-id="${notif.id}">
                                        Mark as read
                                    </button>
                                ` : ''}
                                ${!isManagerRequest ? `
                                    <button class="delete-notif-btn text-xs text-red-600 hover:text-red-700 font-medium" 
                                            data-id="${notif.id}">
                                        Delete
                                    </button>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        // Add click handlers to mark as read buttons
        document.querySelectorAll('.mark-read-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation(); // Prevent triggering the parent click
                const id = this.dataset.id;
                markAsRead(id);
            });
        });

        // Add click handlers to delete buttons
        document.querySelectorAll('.delete-notif-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation(); // Prevent triggering the parent click
                const id = this.dataset.id;
                deleteNotification(id);
            });
        });

        // Optional: Keep the whole card clickable for read notifications or as fallback
        document.querySelectorAll('.notification-item').forEach(item => {
            item.addEventListener('click', function(e) {
                // Only mark as read if clicking the card itself (not the buttons)
                if (!e.target.closest('.mark-read-btn') && !e.target.closest('.delete-notif-btn')) {
                    const id = this.dataset.id;
                    const notif = notifications.find(n => n.id == id);
                    if (notif && !notif.is_read) {
                        markAsRead(id);
                    }
                }
            });
        });
    }

    // Mark notification as read
    function markAsRead(id) {
        fetch(`/api/notifications/${id}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(() => loadNotifications())
            .catch(error => console.error('Error marking notification as read:', error));
    }

    // Delete notification
    function deleteNotification(id) {
        fetch(`/api/notifications/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(() => loadNotifications())
            .catch(error => console.error('Error deleting notification:', error));
    }

    // Mark all as read
    markAllReadButton?.addEventListener('click', function(e) {
        e.stopPropagation();
        fetch('/api/notifications/read-all', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(() => loadNotifications())
            .catch(error => console.error('Error marking all as read:', error));
    });

    // Format date
    function formatDate(dateString) {
        const date = new Date(dateString);
        const now = new Date();
        const diffMs = now - date;
        const diffMins = Math.floor(diffMs / 60000);
        const diffHours = Math.floor(diffMs / 3600000);
        const diffDays = Math.floor(diffMs / 86400000);

        if (diffMins < 1) return 'Just now';
        if (diffMins < 60) return `${diffMins}m ago`;
        if (diffHours < 24) return `${diffHours}h ago`;
        if (diffDays < 7) return `${diffDays}d ago`;
        return date.toLocaleDateString();
    }

    // Load badge count on page load (silently - just for the badge)
    fetch('/api/notifications', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            updateBadge(data.unread_count);
        })
        .catch(error => console.error('Error loading notification count:', error));

    // Poll for new notifications every 30 seconds
    setInterval(() => {
        fetch('/api/notifications', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => updateBadge(data.unread_count))
            .catch(error => console.error('Error polling notifications:', error));
    }, 30000);
});
