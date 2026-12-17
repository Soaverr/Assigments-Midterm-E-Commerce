@extends('layouts.frontend')

@section('title', 'Attendance')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h3 class="mb-1">QR Attendance</h3>
                            <p class="text-muted mb-0">Scan your QR code to record your attendance time.</p>
                        </div>
                        <span class="badge bg-success">Live</span>
                    </div>

                    <div class="mb-4 text-center">
                        <div class="bg-light rounded-4 p-4 border">
                            <i class="bi bi-qr-code-scan display-1 text-primary"></i>
                            <div class="mt-3 small text-muted">Scan QR to record attendance</div>
                        </div>
                    </div>

                    <form action="{{ route('attendance.scan') }}" method="POST" id="attendance-form">
                        @csrf
                        <div class="mb-3">
                            <label for="qr" class="form-label fw-semibold">QR Data</label>
                            <input
                                type="text"
                                name="qr"
                                id="qr"
                                class="form-control form-control-lg"
                                placeholder="user:{{ auth()->id() ?? 1 }}"
                                value="user:{{ auth()->id() ?? 1 }}"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-camera-fill me-2"></i>Scan & Save Attendance
                        </button>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0 mt-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0">Recent Scans</h5>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($attendances as $attendance)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">{{ $attendance->user->name }}</div>
                                <small class="text-muted">{{ $attendance->qr_code ?? 'QR scan' }}</small>
                            </div>
                            <div class="text-end">
                                <div class="small text-success">{{ $attendance->scan_type }}</div>
                                <small class="text-muted">{{ $attendance->scanned_at ? $attendance->scanned_at->format('d M Y H:i:s') : '-' }}</small>
                            </div>
                        </div>
                    @empty
                        <div class="list-group-item text-center text-muted py-4">
                            No attendance scan yet.
                        </div>
                    @endforelse
                </div>
                @if($attendances->hasPages())
                    <div class="card-body pb-3">
                        {{ $attendances->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('attendance-form');
        const qrInput = document.getElementById('qr');

        if (form && qrInput) {
            qrInput.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    form.submit();
                }
            });
        }

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '{{ session('success') }}',
                timer: 1800,
                showConfirmButton: false,
                allowOutsideClick: false
            }).then(() => {
                window.location.reload();
            });
        @endif
    });
</script>
@endpush
