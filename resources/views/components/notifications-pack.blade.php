<div>
    <div class="dropdown">
        <button class="btn btn-primary dropdown-toggle" type="button" id="notificationsDropdown" data-bs-toggle="dropdown">
            Notifications <span class="badge bg-danger">{{ $unreadCount }}</span>
        </button>
        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationsDropdown">
            @forelse($notifications as $notification)
                <a class="dropdown-item" href="{{ route('admin.orders.show', $notification->data['order_id']) }}">
                    {{ $notification->data['message'] }}
                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                </a>
            @empty
                <span class="dropdown-item">No new notifications</span>
            @endforelse
        </div>
    </div>
    
    <audio id="notificationSound">
        <source src="{{ asset('assets/admin/notification.wav') }}" type="audio/mpeg">
    </audio>
</div>