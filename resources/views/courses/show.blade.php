@extends('layouts.app')

@section('title', 'Detail Kursus')

@section('content')

<style>
    .detail-page {
        min-height: 100vh;
        padding: 55px 0;
        background:
            radial-gradient(circle at top right, #e0e7ff 0%, transparent 35%),
            linear-gradient(135deg, #f5f7ff, #eef1f8);
        font-family: 'Segoe UI', sans-serif;
    }

    .detail-wrapper {
        max-width: 1050px;
        margin: auto;
    }

    .detail-header {
        background: linear-gradient(120deg, #10172f, #252c55, #493b75);
        padding: 38px;
        border-radius: 24px;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 18px 40px rgba(22, 30, 65, .20);
        margin-bottom: 30px;
    }

    .detail-header::after {
        content: "";
        position: absolute;
        width: 250px;
        height: 250px;
        border: 35px solid rgba(255,255,255,.06);
        border-radius: 50%;
        right: -50px;
        top: -100px;
    }

    .detail-label {
        display: inline-block;
        background: rgba(226, 193, 120, .16);
        color: #f1d79e;
        padding: 8px 15px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        margin-bottom: 15px;
    }

    .detail-header h2 {
        font-weight: 800;
        font-size: 30px;
        margin-bottom: 8px;
    }

    .detail-header p {
        color: #c4cbe1;
        margin: 0;
    }

    .detail-card {
        background: rgba(255,255,255,.95);
        border: 1px solid #e7e9f3;
        border-radius: 22px;
        padding: 35px;
        box-shadow: 0 12px 35px rgba(35, 43, 80, .08);
    }

    .detail-card-title {
        color: #20294b;
        font-weight: 800;
        font-size: 21px;
        margin-bottom: 25px;
    }

    .course-photo-wrapper {
        margin-bottom: 30px;
        text-align: center;
    }

    .course-photo {
        width: 100%;
        max-height: 380px;
        object-fit: cover;
        border-radius: 18px;
        border: 1px solid #e7e9f3;
        box-shadow: 0 10px 25px rgba(35, 43, 80, .10);
    }

    .course-photo-placeholder {
        min-height: 220px;
        background: linear-gradient(135deg, #eef0f7, #dfe4f1);
        border: 2px dashed #c8cede;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #77809a;
        font-weight: 600;
    }

    .course-identity {
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 20px;
        background: #f7f8ff;
        border: 1px solid #e7e9f3;
        border-radius: 16px;
        margin-bottom: 20px;
    }

    .course-icon {
        width: 75px;
        height: 75px;
        object-fit: contain;
        border-radius: 14px;
        background: white;
        border: 1px solid #e7e9f3;
        padding: 8px;
        flex-shrink: 0;
    }

    .course-icon-placeholder {
        width: 75px;
        height: 75px;
        border-radius: 14px;
        background: linear-gradient(135deg, #252c55, #493b75);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #f1d79e;
        font-size: 30px;
        flex-shrink: 0;
    }

    .course-identity h3 {
        color: #20294b;
        font-size: 19px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .course-identity p {
        color: #858da4;
        font-size: 13px;
        margin: 0;
    }

    .detail-item {
        display: flex;
        align-items: flex-start;
        padding: 17px 18px;
        border-bottom: 1px solid #edf0f6;
        transition: .25s;
    }

    .detail-item:last-child {
        border-bottom: none;
    }

    .detail-item:hover {
        background: #f7f8ff;
        border-radius: 12px;
        padding-left: 25px;
    }

    .detail-item .detail-name {
        width: 190px;
        flex-shrink: 0;
        color: #77809a;
        font-size: 14px;
        font-weight: 600;
    }

    .detail-item .detail-value {
        color: #20294b;
        font-weight: 700;
        font-size: 15px;
        overflow-wrap: anywhere;
    }

    .detail-description {
        white-space: pre-line;
        line-height: 1.8;
        font-weight: 500 !important;
    }

    .detail-fee {
        color: #a77a28 !important;
        font-size: 18px !important;
    }

    .detail-status {
        display: inline-block;
        padding: 7px 17px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .status-open {
        color: #087b58;
        background: #d9f7eb;
    }

    .status-draft {
        color: #a46a13;
        background: #fff0cf;
    }

    .status-closed {
        color: #be3853;
        background: #ffe0e7;
    }

    .media-section {
        margin-top: 30px;
        padding: 24px;
        background: #f7f8ff;
        border: 1px solid #e7e9f3;
        border-radius: 17px;
    }

    .media-heading {
        color: #20294b;
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 18px;
    }

    .course-video {
        width: 100%;
        max-height: 430px;
        border-radius: 14px;
        background: #111;
        display: block;
    }

    .video-placeholder {
        min-height: 150px;
        background: #eef0f7;
        border: 2px dashed #c8cede;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #77809a;
        text-align: center;
        padding: 20px;
    }

    .detail-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
        flex-wrap: wrap;
    }

    .btn-premium {
        display: inline-block;
        padding: 12px 23px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: all .25s ease;
    }

    .btn-back {
        background: #eef0f7;
        color: #303957;
        border: 1px solid #e0e4ef;
    }

    .btn-back:hover {
        background: #dfe4f1;
        color: #20294b;
        transform: translateY(-3px);
    }

    .btn-edit {
        background: linear-gradient(120deg, #b58a43, #e1bd75);
        color: #201b10;
        box-shadow: 0 6px 15px rgba(181, 138, 67, .22);
    }

    .btn-edit:hover {
        color: #201b10;
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(181, 138, 67, .32);
    }

    @media(max-width: 600px) {
        .detail-page {
            padding: 25px 12px;
        }

        .detail-header,
        .detail-card {
            padding: 23px;
        }

        .detail-header h2 {
            font-size: 24px;
        }

        .detail-item {
            display: block;
        }

        .detail-item .detail-name {
            display: block;
            width: 100%;
            margin-bottom: 7px;
        }

        .detail-actions {
            justify-content: stretch;
        }

        .btn-premium {
            flex: 1;
            text-align: center;
        }

        .course-identity {
            gap: 12px;
            padding: 14px;
        }
    }
</style>

<div class="detail-page">
    <div class="container detail-wrapper">

        {{-- HEADER --}}
        <div class="detail-header">
            <span class="detail-label">
                KURSUSKU • COURSE INFORMATION
            </span>

            <h2>Detail Kursus</h2>

            <p>
                Informasi lengkap program pembelajaran
                dan data kursus yang tersedia.
            </p>
        </div>

        <div class="detail-card">

            <h4 class="detail-card-title">
                Informasi Program Kursus
            </h4>

            {{-- FOTO KURSUS --}}
            <div class="course-photo-wrapper">
                @if($course->image)
                    <img
                        src="{{ asset('storage/' . $course->image) }}"
                        alt="Foto {{ $course->name }}"
                        class="course-photo">
                @else
                    <div class="course-photo-placeholder">
                        Foto kursus belum tersedia
                    </div>
                @endif
            </div>

            {{-- IDENTITAS DAN IKON --}}
            <div class="course-identity">

                @if($course->icon)
                    <img
                        src="{{ asset('storage/' . $course->icon) }}"
                        alt="Ikon {{ $course->name }}"
                        class="course-icon">
                @else
                    <div class="course-icon-placeholder">
                        ✦
                    </div>
                @endif

                <div>
                    <h3>{{ $course->name }}</h3>
                    <p>Kode Kursus: {{ $course->code }}</p>
                </div>

            </div>

            {{-- INFORMASI KURSUS --}}
            <div class="detail-item">
                <div class="detail-name">Kode Kursus</div>
                <div class="detail-value">{{ $course->code }}</div>
            </div>

            <div class="detail-item">
                <div class="detail-name">Nama Kursus</div>
                <div class="detail-value">{{ $course->name }}</div>
            </div>

            <div class="detail-item">
                <div class="detail-name">Deskripsi</div>
                <div class="detail-value detail-description">
                    {{ $course->description ?: 'Belum ada deskripsi kursus.' }}
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-name">Biaya Kursus</div>
                <div class="detail-value detail-fee">
                    Rp {{ number_format($course->fee, 0, ',', '.') }}
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-name">Kuota Peserta</div>
                <div class="detail-value">
                    {{ $course->quota }} Peserta
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-name">Tanggal Mulai</div>
                <div class="detail-value">
                    {{ $course->start_date ? $course->start_date->format('d-m-Y') : '-' }}
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-name">Status Kursus</div>
                <div class="detail-value">
                    <span class="detail-status status-{{ $course->status }}">
                        {{ ucfirst($course->status) }}
                    </span>
                </div>
            </div>

            {{-- VIDEO MATERI --}}
            <div class="media-section">

                <h4 class="media-heading">
                    ▶ Video Materi Pembelajaran
                </h4>

                @if($course->video)
                    <video class="course-video" controls preload="metadata">
                        <source src="{{ asset('storage/' . $course->video) }}">
                        Browser kamu tidak mendukung pemutaran video.
                    </video>
                @else
                    <div class="video-placeholder">
                        Video materi untuk kursus ini belum tersedia.
                    </div>
                @endif

            </div>

            {{-- BUTTON --}}
            <div class="detail-actions">

                <a href="{{ route('courses.index') }}"
                   class="btn-premium btn-back">
                    ← Kembali
                </a>

                <a href="{{ route('courses.edit', $course) }}"
                   class="btn-premium btn-edit">
                    ✎ Edit Kursus
                </a>

            </div>

        </div>
    </div>
</div>

@endsection