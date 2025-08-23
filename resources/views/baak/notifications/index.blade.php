@extends('baak.layouts.main')

@section('content-baak')
    <br>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-bell me-2"></i>Daftar Notifikasi
                        </h5>
                        <form action="{{ route('notifications.mark-all-read') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-light">
                                <i class="fas fa-check-circle me-1"></i>Tandai Semua Dibaca
                            </button>
                        </form>
                    </div>

                    <div class="card-body">
                        @if ($notifications->isEmpty())
                            <div class="alert alert-info text-center py-4">
                                <i class="fas fa-bell-slash fa-3x mb-3 text-muted"></i>
                                <h5>Tidak ada notifikasi</h5>
                            </div>
                        @else
                            <div class="list-group">
                                @foreach ($notifications as $notification)
                                    <a href="{{ $notification->data['action_url'] ?? '#' }}"
                                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-start py-3
                                  {{ $notification->read() ? '' : 'bg-light' }}"
                                        onclick="markAsRead('{{ $notification->id }}')">
                                        <div class="ms-2 me-auto">
                                            <div class="fw-bold mb-1">
                                                {{ $notification->data['message'] }}
                                                @if (!$notification->read())
                                                    <span class="badge bg-danger ms-2">Baru</span>
                                                @endif
                                            </div>
                                            @if (isset($notification->data['status']))
                                                <span
                                                    class="badge bg-{{ $notification->data['status'] === 'selesai'
                                                        ? 'success'
                                                        : ($notification->data['status'] === 'ditolak'
                                                            ? 'danger'
                                                            : ($notification->data['status'] === 'diproses'
                                                                ? 'warning'
                                                                : 'primary')) }} me-2">
                                                    {{ ucfirst($notification->data['status']) }}
                                                </span>
                                            @endif
                                            <small
                                                class="text-muted">{{ $notification->created_at->format('d M Y H:i') }}</small>
                                        </div>
                                        <i class="fas fa-chevron-right text-muted"></i>
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        <div class="mt-4 d-flex justify-content-center">
                            {{ $notifications->links('pagination::bootstrap-5') }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function markAsRead(notificationId) {
            fetch(`/notifications/${notificationId}/mark-as-read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            }).then(response => {
                if (response.ok) {
                    // Optional: Update UI to show notification as read
                    const notificationElement = document.querySelector(`a[onclick*="${notificationId}"]`);
                    if (notificationElement) {
                        notificationElement.classList.remove('bg-light');
                        const newBadge = notificationElement.querySelector('.badge.bg-danger');
                        if (newBadge) {
                            newBadge.remove();
                        }
                    }
                }
            });
        }
    </script>
@endpush
