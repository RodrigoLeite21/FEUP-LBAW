document.addEventListener("DOMContentLoaded", function () {
    const notificationButton = document.getElementById("notificationButton");
    const notificationDropdown = document.getElementById(
        "notificationDropdown"
    );
    const notificationBadge = document.getElementById("notificationBadge");
    const notificationList = document.getElementById("notificationList");
    const markAllReadButton = document.getElementById("markAllReadButton");
    const notificationsMeta = document.getElementById("notificationsMeta");
    const isAdmin = notificationsMeta?.dataset?.isAdmin === "1";
    const profileDropdownMenu = document.getElementById("profileDropdownMenu");
    let isOpen = false;

    if (!notificationButton || !notificationDropdown) return;

    notificationButton.addEventListener('click', function(e) {
        e.stopPropagation();
        isOpen = !isOpen;
        
        if (profileDropdownMenu && !profileDropdownMenu.classList.contains('hidden')) {
            profileDropdownMenu.classList.add('hidden');
        }
        
        if (isOpen) {
            notificationDropdown.style.display = "flex";
            loadNotifications();
        } else {
            notificationDropdown.style.display = "none";
        }
    });

    
    document.addEventListener('click', function(e) {
        if (notificationDropdown && !notificationDropdown.contains(e.target) && !notificationButton.contains(e.target)) {
            notificationDropdown.style.display = 'none';
            isOpen = false;
        }
    });

    
    function loadNotifications() {
        sendAjaxRequest("GET", "/api/notifications", null, (data) => {
            updateBadge(data.unread_count);
            renderNotifications(data.notifications);
        });
    }

    
    function updateBadge(count) {
        if (notificationBadge) {
            if (count > 0) {
                notificationBadge.textContent = count > 99 ? "99+" : count;
                notificationBadge.style.display = "flex";
            } else {
                notificationBadge.style.display = "none";
            }
        }
    }

    
    function renderNotifications(notifications) {
        if (notifications.length === 0) {
            notificationList.innerHTML =
                '<div class="px-4 py-8 text-center text-sm text-gray-500">No notifications</div>';
            return;
        }

        notificationList.innerHTML = notifications
            .map((notif) => {
                const isManagerRequest = notif.manager_request !== undefined;
                const adminUrl =
                    isAdmin && !!notif.url && !isManagerRequest && !notif.campaign_update
                        ? notif.url
                        : null;
                const isClickable = notif.campaign_update || (isAdmin && notif.url);

                return `
                <div class="notification-item group relative px-4 py-3 hover:bg-gray-50 transition-colors ${
                    notif.is_read ? "opacity-60" : ""
                } ${isClickable ? "cursor-pointer" : ""}" 
                     data-id="${notif.id}">${notif.campaign_update ? `<div class="absolute top-3 right-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-500" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 3a1 1 0 00-1.447-.894L8.763 6H5a3 3 0 000 6h.28l1.771 5.316A1 1 0 008 18h1a1 1 0 001-1v-4.382l6.553 3.276A1 1 0 0018 15V3z" clip-rule="evenodd" />
                            </svg>
                        </div>` : ""}
                    <div>
                        <p class="text-sm ${
                            notif.is_read
                                ? "text-gray-600"
                                : "text-gray-900 font-semibold"
                        }">${notif.message}</p>
                        
                        ${
                            isManagerRequest
                                ? `
                            <div class="flex gap-2 mt-2">
                                <form action="/campaigns/${
                                    notif.manager_request.campaign_id
                                }/manager-requests/${
                                      notif.manager_request.requester_id
                                  }/accept" method="POST" class="inline">
                                    <input type="hidden" name="_token" value="${
                                        document
                                            .querySelector(
                                                'meta[name="csrf-token"]'
                                            )
                                            ?.getAttribute("content") || ""
                                    }">
                                    <button type="submit" class="px-3 py-1 text-xs bg-green-600 text-white rounded hover:bg-green-700 transition-colors">
                                        Accept
                                    </button>
                                </form>
                                <form action="/campaigns/${
                                    notif.manager_request.campaign_id
                                }/manager-requests/${
                                      notif.manager_request.requester_id
                                  }/reject" method="POST" class="inline">
                                    <input type="hidden" name="_token" value="${
                                        document
                                            .querySelector(
                                                'meta[name="csrf-token"]'
                                            )
                                            ?.getAttribute("content") || ""
                                    }">
                                    <button type="submit" class="px-3 py-1 text-xs bg-red-600 text-white rounded hover:bg-red-700 transition-colors">
                                        Reject
                                    </button>
                                </form>
                            </div>
                        `
                                : ""
                        }
                        
                        <div class="flex items-center justify-between mt-1 gap-2">
                            <p class="text-xs text-gray-400">${formatDate(
                                notif.created_at
                            )}</p>
                            <div class="flex items-center gap-2 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
                                ${
                                    notif.campaign_update
                                        ? `
                                    <button class="view-campaign-btn text-xs text-blue-600 hover:text-blue-700 font-medium" 
                                            data-url="${notif.url}" data-id="${notif.id}">
                                        View Campaign
                                    </button>
                                `
                                        : ""
                                }
                                ${
                                    adminUrl
                                        ? `
                                    <button class="admin-open-btn text-xs text-blue-600 hover:text-blue-700 font-medium" 
                                            data-url="${adminUrl}" data-id="${notif.id}">
                                        Open in admin
                                    </button>
                                `
                                        : ""
                                }
                                ${
                                    !notif.is_read && !isManagerRequest
                                        ? `
                                    <button class="mark-read-btn text-xs text-green-600 hover:text-green-700 font-medium" 
                                            data-id="${notif.id}">
                                        Mark as read
                                    </button>
                                `
                                        : ""
                                }
                                ${
                                    !isManagerRequest
                                        ? `
                                    <button class="delete-notif-btn text-xs text-red-600 hover:text-red-700 font-medium" 
                                            data-id="${notif.id}">
                                        Delete
                                    </button>
                                `
                                        : ""
                                }
                            </div>
                        </div>
                    </div>
                </div>
            `;
            })
            .join("");

        
        document.querySelectorAll('.mark-read-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation(); 
                const id = this.dataset.id;
                markAsRead(id);
            });
        });

        document.querySelectorAll('.view-campaign-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const url = this.dataset.url;
                const id = this.dataset.id;
                if (id) {
                    const notif = notifications.find(n => n.id == id);
                    if (notif && !notif.is_read) {
                        markAsRead(id);
                    }
                    if (url) {
                        window.location.href = url;
                    }
                }
            });
        });

        
        document.querySelectorAll('.admin-open-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const url = this.dataset.url;
                const id = this.dataset.id;
                if (id) {
                    const notif = notifications.find(n => n.id == id);
                    if (notif && !notif.is_read) {
                        markAsRead(id);
                    }
                    if (url) {
                        window.location.href = url;
                    }
                }
            });
        });

        
        document.querySelectorAll('.delete-notif-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation(); 
                const id = this.dataset.id;
                deleteNotification(id);
            });
        });

        
        document.querySelectorAll('.notification-item').forEach(item => {
            item.addEventListener('click', function(e) {
                
                if (!e.target.closest('.mark-read-btn') && !e.target.closest('.delete-notif-btn') && !e.target.closest('.admin-open-btn')) {
                    const id = this.dataset.id;
                    const notif = notifications.find((n) => n.id == id);

                    if (notif?.url) {
                        if (notif && !notif.is_read) {
                            markAsRead(id);
                        }
                        if (notif.campaign_update || isAdmin) {
                            window.location.href = notif.url;
                        }
                        return;
                    }

                    if (notif && !notif.is_read) {
                        markAsRead(id);
                    }
                }
            });
        });
    }

    
    function markAsRead(id) {
        sendAjaxRequest("POST", `/api/notifications/${id}/read`, null, () => {
            loadNotifications();
        });
    }

    
    function deleteNotification(id) {
        sendAjaxRequest(
            "DELETE",
            `/api/notifications/${id}`,
            { _method: "DELETE" },
            () => {
                loadNotifications();
            }
        );
    }

    
    markAllReadButton?.addEventListener('click', function(e) {
        e.stopPropagation();
        sendAjaxRequest("POST", "/api/notifications/read-all", null, () => {
            loadNotifications();
        });
    });

    
    function formatDate(dateString) {
        const date = new Date(dateString);
        const now = new Date();
        const diffMs = now - date;
        const diffMins = Math.floor(diffMs / 60000);
        const diffHours = Math.floor(diffMs / 3600000);
        const diffDays = Math.floor(diffMs / 86400000);

        if (diffMins < 1) return "Just now";
        if (diffMins < 60) return `${diffMins}m ago`;
        if (diffHours < 24) return `${diffHours}h ago`;
        if (diffDays < 7) return `${diffDays}d ago`;
        return date.toLocaleDateString();
    }

    
    sendAjaxRequest('GET', '/api/notifications', null, (data) => {
        updateBadge(data.unread_count);
    });

    
    setInterval(() => {
        sendAjaxRequest("GET", "/api/notifications", null, (data) => {
            updateBadge(data.unread_count);
        });
    }, 30000);
});
