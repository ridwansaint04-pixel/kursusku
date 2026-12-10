@extends('layouts.app')

@section('title', 'Data Participant')

@section('content')

<style>
    .participant-page {
        min-height: 100vh;
        padding: 40px 0;
        background: #f4f6fb;
    }

    .participant-card {
        background: white;
        border: none;
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(16, 28, 50, 0.06);
    }

    .participant-title {
        color: #101c32;
        font-weight: 700;
    }

    .participant-table thead th {
        background: #101c32;
        color: white;
        padding: 15px;
        white-space: nowrap;
    }

    .participant-table tbody td {
        padding: 14px;
        vertical-align: middle;
    }

    .participant-photo {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
    }
</style>

<div class="participant-page">
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h3 class="participant-title mb-1">
                    Data Participant
                </h3>
                <p class="text-muted mb-0">
                    Kelola data peserta kursus KursusKu.
                </p>
            </div>

            <a href="{{ route('participants.create') }}"
               class="btn btn-success">
                + Tambah Participant
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="participant-card">
            <div class="card-body p-0">
                <div class="table-responsive">

                    <table class="table participant-table mb-0">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>No. HP</th>
                                <th>Total Kursus</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($participants as $participant)
                                <tr>
                                    <td>
                                        {{ $participants->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        @if($participant->photo)
                                            <img
                                                src="{{ asset('storage/' . $participant->photo) }}"
                                                class="participant-photo"
                                                alt="Foto participant">
                                        @else
                                            <div class="participant-photo bg-light d-flex align-items-center justify-content-center">
                                                <span class="text-muted">-</span>
                                            </div>
                                        @endif
                                    </td>

                                    <td class="fw-semibold">
                                        {{ $participant->name }}
                                    </td>

                                    <td>{{ $participant->email }}</td>

                                    <td>{{ $participant->phone ?? '-' }}</td>

                                    <td>
                                        <span class="badge bg-success">
                                            {{ $participant->enrollments_count }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('participants.edit', $participant->id) }}"
                                               class="btn btn-sm btn-warning">
                                                Edit
                                            </a>

                                            <form action="{{ route('participants.destroy', $participant->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus participant ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-danger">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        Belum ada data participant.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>

            <div class="card-body">
                {{ $participants->links() }}
            </div>
        </div>

    </div>
</div>

@endsection