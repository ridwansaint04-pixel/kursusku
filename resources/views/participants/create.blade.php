@extends('layouts.app')

@section('title', 'Tambah Participant')

@section('content')

<style>
    .participant-form-page {
        min-height: 100vh;
        padding: 45px 0;
        background: linear-gradient(135deg, #f4f6fb, #e9eef7);
    }

    .participant-form-card {
        background: white;
        border: none;
        border-radius: 18px;
        box-shadow: 0 8px 30px rgba(16, 28, 50, 0.08);
    }

    .participant-form-title {
        color: #101c32;
        font-weight: 700;
    }
</style>

<div class="participant-form-page">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-7">

                <div class="participant-form-card">
                    <div class="card-body p-4 p-md-5">

                        <h3 class="participant-form-title mb-2">
                            Tambah Participant
                        </h3>

                        <p class="text-muted mb-4">
                            Masukkan informasi peserta kursus baru.
                        </p>

                        <form action="{{ route('participants.store') }}"
                              method="POST"
                              enctype="multipart/form-data">

                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Nama Lengkap
                                </label>

                                <input type="text"
                                       name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name') }}"
                                       placeholder="Masukkan nama lengkap">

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
                                       value="{{ old('email') }}"
                                       placeholder="contoh@email.com">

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
                                       value="{{ old('phone') }}"
                                       placeholder="Masukkan nomor HP">

                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Foto Participant
                                </label>

                                <input type="file"
                                       name="photo"
                                       class="form-control @error('photo') is-invalid @enderror"
                                       accept=".jpg,.jpeg,.png,.webp">

                                <small class="text-muted">
                                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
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
                                    Simpan Participant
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