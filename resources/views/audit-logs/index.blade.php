@extends('layouts.app')

@section('title', 'Riwayat Audit Log')

@section('content')

<style>
    .audit-page {
        min-height: 100vh;
        padding: 40px 0;
        background: #f5f7fb;
    }

    .audit-card {
        border: 0;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(16, 28, 50, .07);
    }

    .audit-table thead th {
        background: #101c32;
        color: white;
        font-size: 13px;
        padding: 15px;
        white-space: nowrap;
    }

    .audit-table tbody td {
        padding: 15px;
        font-size: 13px;
        color: #35415a;
        vertical-align: middle;
    }

    .audit-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .badge-create {
        background: #d9f7eb;
        color: #087b58;
    }

    .badge-update {
        background: #fff0cf;
        color: #a46a13;
    }

    .badge-delete {
        background: #ffe0e7;
        color: #be3853;
    }

    .audit-heading {
        color: #101c32;
        font-weight: 800;
    }
</style>

<div class="audit-page">
    <div class="container">

        <div class="mb-4">
            <h3 class="audit-heading">
                Riwayat Audit Log
            </h3>

            <p class="text-muted mb-0">
                Catatan aktivitas Admin dan Operator pada sistem KursusKu.
            </p>
            <form action="{{ route('audit-logs.index') }}" method="GET"
      class="card border-0 shadow-sm p-3 mb-4">

    <div class="row g-3 align-items-end">

        <div class="col-md-4">
            <label class="form-label fw-semibold">Modul</label>
            <select name="module" class="form-select">
                <option value="">Semua Modul</option>
                <option value="Course" {{ ($module ?? '') == 'Course' ? 'selected' : '' }}>Course</option>
                <option value="Participant" {{ ($module ?? '') == 'Participant' ? 'selected' : '' }}>Participant</option>
                <option value="Enrollment" {{ ($module ?? '') == 'Enrollment' ? 'selected' : '' }}>Enrollment</option>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label fw-semibold">Action</label>
            <select name="action" class="form-select">
                <option value="">Semua Aktivitas</option>
                <option value="CREATE" {{ ($action ?? '') == 'CREATE' ? 'selected' : '' }}>CREATE</option>
                <option value="UPDATE" {{ ($action ?? '') == 'UPDATE' ? 'selected' : '' }}>UPDATE</option>
                <option value="DELETE" {{ ($action ?? '') == 'DELETE' ? 'selected' : '' }}>DELETE</option>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label fw-semibold">Role</label>
            <select name="role" class="form-select">
                <option value="">Semua Role</option>
                <option value="admin" {{ ($role ?? '') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="operator" {{ ($role ?? '') == 'operator' ? 'selected' : '' }}>Operator</option>
            </select>
        </div>

        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100">
                Filter
            </button>
            <a href="{{ route('audit-logs.index') }}"
               class="btn btn-outline-secondary">
                Reset
            </a>
        </div>

    </div>
</form>
        </div>

        <div class="card audit-card">
            <div class="card-body p-4">

                <div class="table-responsive">
                    <table class="table audit-table align-middle">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Pengguna</th>
                                <th>Role</th>
                                <th>Action</th>
                                <th>Module</th>
                                <th>Record ID</th>
                                <th>Description</th>
                                <th>IP Address</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($logs as $log)

                                <tr>
                                    <td>
                                        {{ $logs->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        {{ $log->user->name ?? 'Pengguna tidak tersedia' }}
                                    </td>

                                    <td>
                                        {{ ucfirst($log->role ?? '-') }}
                                    </td>

                                    <td>
                                        @php
                                            $actionClass = match($log->action) {
                                                'CREATE' => 'badge-create',
                                                'UPDATE' => 'badge-update',
                                                'DELETE' => 'badge-delete',
                                                default => 'badge-create',
                                            };
                                        @endphp

                                        <span class="audit-badge {{ $actionClass }}">
                                            {{ $log->action }}
                                        </span>
                                    </td>

                                    <td>{{ $log->module ?? '-' }}</td>

                                    <td>{{ $log->record_id ?? '-' }}</td>

                                    <td>{{ $log->description }}</td>

                                    <td>{{ $log->ip_address ?? '-' }}</td>

                                    <td class="text-nowrap">
                                        {{ $log->created_at->format('d/m/Y H:i') }}
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="9"
                                        class="text-center text-muted py-4">
                                        Belum ada aktivitas yang tercatat.
                                    </td>
                                </tr>

                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="mt-3">
                    {{ $logs->links() }}
                </div>

            </div>
        </div>

    </div>
</div>

@endsection