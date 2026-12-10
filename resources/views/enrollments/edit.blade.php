@extends('layouts.app')

@section('title', 'Edit Enrollment')

@section('content')

<style>
    .edit-enrollment-page {
        min-height: 100vh;
        padding: 45px 20px 70px;
        background:
            radial-gradient(circle at top right, rgba(8, 127, 112, .10), transparent 35%),
            linear-gradient(135deg, #f5f7fb, #edf2f7);
    }

    .edit-enrollment-card {
        max-width: 750px;
        margin: auto;
        background: #ffffff;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 12px 35px rgba(16, 28, 50, .08);
    }

    .edit-enrollment-title {
        color: #101c32;
        font-weight: 800;
    }

    .edit-enrollment-subtitle {
        color: #7b8798;
        font-size: 14px;
    }

    .form-label {
        color: #101c32;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-control,
    .form-select {
        border: 1px solid #dce3ec;
        border-radius: 10px;
        padding: 12px 14px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #087f70;
        box-shadow: 0 0 0 3px rgba(8, 127, 112, .10);
    }

    .btn-save {
        background: #087f70;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 11px 22px;
        font-weight: 600;
    }

    .btn-save:hover {
        background: #06685d;
        color: white;
    }

    .btn-back {
        background: #eef1f5;
        color: #101c32;
        border-radius: 10px;
        padding: 11px 22px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-back:hover {
        background: #e0e5ec;
        color: #101c32;
    }
</style>

<div class="edit-enrollment-page">

    <div class="edit-enrollment-card">

        <div class="mb-4">
            <h3 class="edit-enrollment-title">
                Edit Enrollment
            </h3>

            <p class="edit-enrollment-subtitle mb-0">
                Perbarui data pendaftaran peserta kursus.
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('enrollments.update', $enrollment->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label">
                    Peserta
                </label>

                <select name="participant_id" class="form-select" required>
                    <option value="">Pilih Peserta</option>

                    @foreach ($participants as $participant)
                        <option value="{{ $participant->id }}"
                            {{ old('participant_id', $enrollment->participant_id) == $participant->id ? 'selected' : '' }}>
                            {{ $participant->name }} — {{ $participant->email }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label">
                    Kursus
                </label>

                <select name="course_id" class="form-select" required>
                    <option value="">Pilih Kursus</option>

                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}"
                            {{ old('course_id', $enrollment->course_id) == $course->id ? 'selected' : '' }}>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">

                <a href="{{ route('enrollments.index') }}"
                   class="btn-back">
                    Kembali
                </a>

                <button type="submit" class="btn-save">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection