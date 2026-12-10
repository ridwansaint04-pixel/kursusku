@extends('layouts.app')

@section('title', 'Edit Participant')

@section('content')

<style>
    .participant-edit-page {
        min-height: 100vh;
        padding: 45px 0;
        background: linear-gradient(135deg, #f4f6fb, #e9eef7);
    }

    .participant-edit-card {
        background: white;
        border: none;
        border-radius: 18px;
        box-shadow: 0 8px 30px rgba(16, 28, 50, 0.08);
    }

    .participant-edit-title {
        color: #101c32;
        font-weight: 700;
    }

    .participant-current-photo {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 12px;
        border: 2px solid #e5e7eb;
    }
</style>

<div class="participant-edit-page">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-7">

                <div class="participant-edit-card">
                    <div class="card-body p-4 p-md-5">

                        <h3 class="participant-edit-title mb-2">
                            Edit Participant
                        </h3>

                        <p class="text-muted mb-4">
                            Perbarui informasi peserta kursus.
                        </p>

                        <form action="{{ route('participants.update', $participant->id) }}"
                              method="POST"
                              enctype="multipart/form-data">

                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Nama Lengkap
                                </label>

                                <input type="text"
                                       name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $participant->name) }}">

                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Email
                                </label>

                                <input type="email"
                                       name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $participant->email) }}">

                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Nomor HP
                                </label>

                                <input type="text"
                                       name="phone"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       value="{{ old('phone', $participant->phone) }}">

                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Foto Participant
                                </label>

                                <div class="mb-3">
                                    @if($participant->photo)
                                        <img
                                            src="{{ asset('storage/' . $participant->photo) }}"
                                            class="participant-current-photo"
                                            alt="Foto participant">
                                    @else
                                        <p class="text-muted mb-0">
                                            Belum ada foto.
                                        </p>
                                    @endif
                                </div>

                                <input type="file"
                                       name="photo"
                                       class="form-control @error('photo') is-invalid @enderror"
                                       accept=".jpg,.jpeg,.png,.webp">

                                <small class="text-muted">
                                    Pilih foto baru jika ingin mengganti foto saat ini.
                                    Maksimal 2 MB.
                                </small>

                                @error('photo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between gap-2">
                                <a href="{{ route('participants.index') }}"
                                   class="btn btn-outline-secondary px-4">
                                    Kembali
                                </a>

                                <button type="submit"
                                        class="btn btn-success px-4">
                                    Simpan Perubahan
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection