// Notification System
let notifications = [];
let notificationCount = 0;

// Initialize notification system
document.addEventListener('DOMContentLoaded', function() {
    loadNotifications();
    
    // Toggle dropdown
    document.getElementById('notification-btn').addEventListener('click', function(e) {
        e.stopPropagation();
        toggleNotificationDropdown();
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function() {
        closeNotificationDropdown();
    });
    
    // Prevent dropdown from closing when clicking inside
    document.getElementById('notification-dropdown').addEventListener('click', function(e) {
        e.stopPropagation();
    });
    
    // Auto refresh notifications every 30 seconds
    setInterval(loadNotifications, 30000);
});

function toggleNotificationDropdown() {
    const dropdown = document.getElementById('notification-dropdown');
    dropdown.classList.toggle('hidden');
    
    if (!dropdown.classList.contains('hidden')) {
        markNotificationsAsRead();
    }
}

function closeNotificationDropdown() {
    document.getElementById('notification-dropdown').classList.add('hidden');
}

async function loadNotifications() {
    try {
        const response = await fetch('../api/notifications_api.php?action=get_pending_requests');
        const data = await response.json();
        
        if (data.success) {
            notifications = data.data;
            notificationCount = data.count;
            updateNotificationBadge();
            updateNotificationList();
        }
    } catch (error) {
        console.error('Error loading notifications:', error);
    }
}

function updateNotificationBadge() {
    const badge = document.getElementById('notification-badge');
    
    if (notificationCount > 0) {
        badge.textContent = notificationCount > 99 ? '99+' : notificationCount;
        badge.classList.remove('hidden');
        
        // Add pulse animation
        badge.classList.add('animate-pulse');
    } else {
        badge.classList.add('hidden');
        badge.classList.remove('animate-pulse');
    }
}

function updateNotificationList() {
    const listContainer = document.getElementById('notification-list');
    
    if (notifications.length === 0) {
        listContainer.innerHTML = `
            <div class="p-4 text-center text-slate-500">
                <div class="text-2xl mb-2">🔔</div>
                <div class="text-sm">Belum ada notifikasi</div>
            </div>
        `;
        return;
    }
    
    let html = '';
    notifications.forEach(notification => {
        const timeAgo = getTimeAgo(notification.created_time);
        const statusColor = getStatusColor(notification.status);
        
        html += `
            <div class="p-4 hover:bg-slate-50 cursor-pointer border-b border-slate-100 last:border-b-0"
                 onclick="handleNotificationClick(${notification.id})">
                <div class="flex items-start space-x-3">
                    <div class="text-2xl flex-shrink-0">🛒</div>
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-slate-800 text-sm">
                            Permintaan Belanja - ${notification.nama_dapur}
                        </div>
                        <div class="text-xs text-slate-600 mt-1">
                            ${notification.kode_pesanan} • ${notification.total_items} item
                        </div>
                        <div class="text-xs text-slate-500 mt-1">
                            Supplier: ${notification.supplier_name}
                        </div>
                        <div class="flex items-center justify-between mt-2">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ${statusColor}">
                                ${notification.status}
                            </span>
                            <span class="text-xs text-slate-400">${timeAgo}</span>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    
    listContainer.innerHTML = html;
}

function getStatusColor(status) {
    switch(status) {
        case 'Pending': return 'bg-orange-100 text-orange-700';
        case 'Proses': return 'bg-blue-100 text-blue-700';
        case 'Selesai': return 'bg-green-100 text-green-700';
        default: return 'bg-slate-100 text-slate-700';
    }
}

function getTimeAgo(datetime) {
    const now = new Date();
    const past = new Date(datetime);
    const diffInSeconds = Math.floor((now - past) / 1000);
    
    if (diffInSeconds < 60) return 'Baru saja';
    if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)} menit lalu`;
    if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)} jam lalu`;
    return `${Math.floor(diffInSeconds / 86400)} hari lalu`;
}

function handleNotificationClick(id) {
    // Redirect to pembelian page with hash
    window.location.href = '../modules/pembelian/index.php#pesanan-dapur';
    closeNotificationDropdown();
}

function markNotificationsAsRead() {
    // Remove pulse animation
    const badge = document.getElementById('notification-badge');
    badge.classList.remove('animate-pulse');
}

function clearAllNotifications() {
    if (confirm('Apakah Anda yakin ingin menghapus semua notifikasi?')) {
        // This would typically make an API call to clear notifications
        // For now, just reload the page
        window.location.reload();
    }
}

// Show browser notification if permission granted
function showBrowserNotification(title, body, icon) {
    if ('Notification' in window && Notification.permission === 'granted') {
        new Notification(title, {
            body: body,
            icon: icon || '/favicon.ico'
        });
    }
}

// Request notification permission
function requestNotificationPermission() {
    if ('Notification' in window && Notification.permission === 'default') {
        Notification.requestPermission();
    }
}

// Initialize notification permission
requestNotificationPermission();
