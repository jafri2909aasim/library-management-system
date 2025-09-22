@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Notifications</h2>
                <div>
                    <!-- <button class="btn btn-outline-primary" onclick="markAllAsRead()">
                        <i class="fas fa-check-double"></i> Mark All as Read
                    </button> -->
                    <button class="btn btn-primary" onclick="refreshNotifications()">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
            </div>

            <!-- Filter Tabs -->
            <ul class="nav nav-tabs mb-4" id="notificationTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab">
                        All Notifications <span class="text-secondary" id="all-count">{{ $notifications->count() }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="unread-tab" data-bs-toggle="tab" data-bs-target="#unread" type="button" role="tab">
                        Unread <span class="text-danger" id="unread-count">{{ $notifications->where('is_read', false)->count() }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="read-tab" data-bs-toggle="tab" data-bs-target="#read" type="button" role="tab">
                        Read <span class="text-success" id="read-count">{{ $notifications->where('is_read', true)->count() }}</span>
                    </button>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="notificationTabContent">
                <!-- All Notifications -->
                <div class="tab-pane fade show active" id="all" role="tabpanel">
                    @forelse($notifications as $notification)
                        <div class="notification-item {{ $notification->is_read ? '' : 'unread' }}" data-notification-id="{{ $notification->id }}">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">
                                        @if(!$notification->is_read)
                                            <span class="badge bg-danger me-2">New</span>
                                        @endif
                                        {{ $notification->title }}
                                    </h6>
                                    <p class="mb-1 text-muted">{{ $notification->message }}</p>
                                    <small class="text-muted">
                                        <i class="fas fa-clock"></i> {{ $notification->created_at->diffForHumans() }}
                                        @if($notification->borrowing)
                                            | <i class="fas fa-book"></i> {{ $notification->borrowing->book->title }}
                                        @endif
                                    </small>
                                </div>
                                <div class="ms-3">
                                    @if(!$notification->is_read)
                                        <button class="btn btn-sm btn-outline-primary" onclick="markAsRead({{ $notification->id }})">
                                            <i class="fas fa-check"></i> Mark as Read
                                        </button>
                                    @else
                                        <span class="text-success">
                                            <i class="fas fa-check-circle"></i> Read
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No notifications found</h5>
                            <p class="text-muted">You don't have any notifications yet.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Unread Notifications -->
                <div class="tab-pane fade" id="unread" role="tabpanel">
                    @forelse($notifications->where('is_read', false) as $notification)
                        <div class="notification-item unread" data-notification-id="{{ $notification->id }}">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">
                                        <span class="badge bg-danger me-2">New</span>
                                        {{ $notification->title }}
                                    </h6>
                                    <p class="mb-1 text-muted">{{ $notification->message }}</p>
                                    <small class="text-muted">
                                        <i class="fas fa-clock"></i> {{ $notification->created_at->diffForHumans() }}
                                        @if($notification->borrowing)
                                            | <i class="fas fa-book"></i> {{ $notification->borrowing->book->title }}
                                        @endif
                                    </small>
                                </div>
                                <div class="ms-3">
                                    <button class="btn btn-sm btn-outline-primary" onclick="markAsRead({{ $notification->id }})">
                                        <i class="fas fa-check"></i> Mark as Read
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h5 class="text-success">All caught up!</h5>
                            <p class="text-muted">You have no unread notifications.</p>
                        </div>
                    @endforelse
                </div>

                <!-- Read Notifications -->
                <div class="tab-pane fade" id="read" role="tabpanel">
                    @forelse($notifications->where('is_read', true) as $notification)
                        <div class="notification-item" data-notification-id="{{ $notification->id }}">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">
                                        <span class="text-success me-2">
                                            <i class="fas fa-check-circle"></i>
                                        </span>
                                        {{ $notification->title }}
                                    </h6>
                                    <p class="mb-1 text-muted">{{ $notification->message }}</p>
                                    <small class="text-muted">
                                        <i class="fas fa-clock"></i> {{ $notification->created_at->diffForHumans() }}
                                        @if($notification->borrowing)
                                            | <i class="fas fa-book"></i> {{ $notification->borrowing->book->title }}
                                        @endif
                                    </small>
                                </div>
                                <div class="ms-3">
                                    <span class="text-success">
                                        <i class="fas fa-check-circle"></i> Read
                                    </span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="fas fa-history fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No read notifications</h5>
                            <p class="text-muted">You haven't read any notifications yet.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Pagination -->
            @if($notifications->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function markAsRead(notificationId) {
    fetch(`/notifications/${notificationId}/mark-read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update the notification item
            const notificationItem = document.querySelector(`[data-notification-id="${notificationId}"]`);
            if (notificationItem) {
                notificationItem.classList.remove('unread');
                const button = notificationItem.querySelector('button');
                if (button) {
                    button.outerHTML = '<span class="text-success"><i class="fas fa-check-circle"></i> Read</span>';
                }
            }
            
            // Update counts
            updateNotificationCounts();
            
            // Show success message
            showAlert('Notification marked as read', 'success');
        } else {
            showAlert('Failed to mark notification as read', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('An error occurred', 'danger');
    });
}

function markAllAsRead() {
    if (confirm('Are you sure you want to mark all notifications as read?')) {
        fetch('/notifications/mark-all-read', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Reload the page to update all notifications
                location.reload();
            } else {
                showAlert('Failed to mark all notifications as read', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('An error occurred', 'danger');
        });
    }
}

function refreshNotifications() {
    location.reload();
}

function updateNotificationCounts() {
    // Update the counts in the tabs
    const unreadCount = document.querySelectorAll('.notification-item.unread').length;
    const readCount = document.querySelectorAll('.notification-item:not(.unread)').length;
    const allCount = unreadCount + readCount;
    
    document.getElementById('all-count').textContent = allCount;
    document.getElementById('unread-count').textContent = unreadCount;
    document.getElementById('read-count').textContent = readCount;
    
    // Update the notification count in the navbar
    loadNotificationCount();
}

function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.container-fluid');
    container.insertBefore(alertDiv, container.firstChild);
    
    // Auto-dismiss after 3 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 3000);
}

// Load notification count on page load
document.addEventListener('DOMContentLoaded', function() {
    loadNotificationCount();
});

function loadNotificationCount() {
    fetch('/notifications/unread-count')
        .then(response => response.json())
        .then(data => {
            const countElement = document.getElementById('notification-count');
            if (countElement) {
                countElement.textContent = data.count;
                countElement.style.display = data.count > 0 ? 'inline' : 'none';
            }
        })
        .catch(error => console.error('Error loading notification count:', error));
}
</script>
@endsection
