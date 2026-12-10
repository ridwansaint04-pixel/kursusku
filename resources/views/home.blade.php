@extends('layouts.app')

@section('title', 'Beranda - KursusKu')

@section('content')

<style>
    .kursusku-home {
        --navy: #14243b;
        --emerald: #087f70;
        --emerald-dark: #06685d;
        --gold: #c9a85d;
        --muted: #718096;

        color: var(--navy);
        padding-bottom: 65px;
        overflow-x: hidden;
        background: #ffffff;
    }

    /* MEMAKSIMALKAN LEBAR HALAMAN LAPTOP */
.kursusku-home .container {
    width: 100%;
    max-width: 1600px;
    padding-left: clamp(20px, 3vw, 48px);
    padding-right: clamp(20px, 3vw, 48px);
    margin-left: auto;
    margin-right: auto;
}

    /* HERO SECTION */
    .kursusku-home .hero-section {
        background: linear-gradient(135deg, #f8faf8 0%, #edf5f0 100%);
        border: 1px solid #e5eee8;
        border-radius: 24px;
        padding: 55px 48px;
        margin-top: 35px;
        margin-bottom: 65px;
        overflow: hidden;
        width: 100%;
    }

    .kursusku-home .hero-label {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        background: #e0f1eb;
        color: var(--emerald-dark);
        padding: 9px 16px;
        border-radius: 30px;
        font-size: .76rem;
        font-weight: 800;
        letter-spacing: .7px;
        margin-bottom: 23px;
    }

    .kursusku-home .hero-label::before {
        content: "";
        width: 8px;
        height: 8px;
        background: var(--emerald);
        border-radius: 50%;
    }

    .kursusku-home .hero-title {
        font-size: clamp(2.3rem, 4vw, 3.5rem);
        font-weight: 800;
        line-height: 1.17;
        letter-spacing: -1.5px;
        color: var(--navy);
        max-width: 570px;
        margin-bottom: 21px;
    }

    .kursusku-home .hero-title span {
        color: var(--emerald);
    }

    .kursusku-home .hero-description {
        font-size: 1rem;
        color: var(--muted);
        max-width: 480px;
        line-height: 1.85;
        margin-bottom: 30px;
    }

    .kursusku-home .hero-button {
        display: inline-flex;
        align-items: center;
        gap: 13px;
        background: var(--emerald);
        color: white;
        padding: 14px 25px;
        border-radius: 9px;
        text-decoration: none;
        font-size: .91rem;
        font-weight: 700;
        box-shadow: 0 7px 18px rgba(8, 127, 112, .16);
        transition: all .25s ease;
    }

    .kursusku-home .hero-button:hover {
        background: var(--emerald-dark);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 11px 23px rgba(8, 127, 112, .23);
    }

    .kursusku-home .hero-arrow {
        font-size: 1.1rem;
    }

    .kursusku-home .hero-image {
        display: block;
        width: 100%;
        height: 310px;
        object-fit: cover;
        object-position: center;
        border-radius: 18px;
        box-shadow: 0 15px 35px rgba(20, 36, 59, .14);
    }

    /* JUDUL KURSUS */
    .kursusku-home .course-section {
        padding: 0 5px 25px;
    }

    .kursusku-home .course-heading {
        margin-bottom: 32px;
    }

    .kursusku-home .section-label {
        color: var(--emerald);
        font-size: .75rem;
        font-weight: 800;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        margin-bottom: 9px;
    }

    .kursusku-home .course-title {
        font-size: 1.9rem;
        font-weight: 800;
        letter-spacing: -.6px;
        color: var(--navy);
        margin-bottom: 9px;
    }

    .kursusku-home .course-subtitle {
        color: var(--muted);
        font-size: .91rem;
        line-height: 1.7;
        margin-bottom: 0;
    }

    .kursusku-home .course-count {
        display: inline-block;
        margin-top: 15px;
        padding: 7px 13px;
        background: #f0f7f3;
        color: var(--emerald-dark);
        border-radius: 20px;
        font-size: .76rem;
        font-weight: 700;
    }

    /* KARTU KURSUS */
    .kursusku-home .course-card {
        height: 100%;
        background: #ffffff;
        border: 1px solid #e8eeea;
        border-radius: 17px;
        overflow: hidden;
        transition: all .3s ease;
        box-shadow: 0 5px 18px rgba(20, 36, 59, .035);
    }

    .kursusku-home .course-card:hover {
        transform: translateY(-7px);
        border-color: #c9e3d9;
        box-shadow: 0 17px 35px rgba(20, 36, 59, .11);
    }

    /* COVER */
    .kursusku-home .course-cover {
        height: 190px;
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #e5f1eb, #e9edf5);
    }

    .kursusku-home .course-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .4s ease;
    }

    .kursusku-home .course-card:hover .course-cover img {
        transform: scale(1.06);
    }

    .kursusku-home .cover-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #087f70;
        font-size: 3rem;
    }

    .kursusku-home .course-code {
        position: absolute;
        top: 13px;
        left: 13px;
        background: rgba(255, 255, 255, .94);
        color: var(--emerald-dark);
        font-size: .70rem;
        font-weight: 800;
        letter-spacing: .5px;
        padding: 7px 11px;
        border-radius: 6px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, .06);
    }

    /* ISI KARTU */
    .kursusku-home .course-card .card-body {
        padding: 21px;
        display: flex;
        flex-direction: column;
    }

    .kursusku-home .course-heading-row {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 13px;
        min-height: 48px;
    }

    .kursusku-home .course-icon {
        width: 45px;
        height: 45px;
        flex-shrink: 0;
        border-radius: 11px;
        background: #f0f7f3;
        padding: 6px;
        object-fit: contain;
        border: 1px solid #e2eee7;
    }

    .kursusku-home .course-icon-placeholder {
        width: 45px;
        height: 45px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e8f4ef;
        border-radius: 11px;
        color: var(--emerald);
        font-size: 1.25rem;
        font-weight: 800;
    }

    .kursusku-home .course-name {
        color: var(--navy);
        font-size: 1.04rem;
        font-weight: 800;
        line-height: 1.4;
        margin: 0;
    }

    .kursusku-home .course-description {
        color: var(--muted);
        font-size: .84rem;
        line-height: 1.75;
        margin-bottom: 17px;
        min-height: 48px;
    }

    /* INFORMASI KURSUS */
    .kursusku-home .course-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        padding: 12px 0;
        border-top: 1px solid #edf0ed;
        border-bottom: 1px solid #edf0ed;
        margin-top: auto;
    }

    .kursusku-home .course-price {
        color: var(--navy);
        font-size: .88rem;
        font-weight: 800;
    }

    .kursusku-home .course-status {
        display: inline-block;
        font-size: .70rem;
        font-weight: 800;
        padding: 6px 9px;
        border-radius: 20px;
        white-space: nowrap;
    }

    .kursusku-home .status-open {
        background: #e4f5eb;
        color: #087f45;
    }

    .kursusku-home .status-closed {
        background: #feecec;
        color: #bd3333;
    }

    .kursusku-home .status-draft {
        background: #f1f2f4;
        color: #687386;
    }

    .kursusku-home .course-footer {
        padding-top: 17px;
    }

    .kursusku-home .course-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: var(--emerald);
        font-size: .85rem;
        font-weight: 800;
        text-decoration: none;
        transition: .2s;
    }

    .kursusku-home .course-link:hover {
        color: var(--gold);
    }

    .kursusku-home .course-link span {
        font-size: 1.1rem;
    }

    /* KURSUS KOSONG */
    .kursusku-home .empty-courses {
        background: #ffffff;
        border: 1px dashed #cbd8d1;
        border-radius: 14px;
        padding: 38px 20px;
        text-align: center;
        color: var(--muted);
    }

    /* RESPONSIVE */
    @media (max-width: 991px) {
        .kursusku-home .hero-section {
            padding: 42px 32px;
        }

        .kursusku-home .hero-image {
            height: 280px;
        }
    }

    @media (max-width: 768px) {
        .kursusku-home .hero-section {
            padding: 32px 23px;
            margin-top: 22px;
            margin-bottom: 45px;
            border-radius: 18px;
        }

        .kursusku-home .hero-title {
            font-size: 2.35rem;
            letter-spacing: -1px;
        }

        .kursusku-home .hero-description {
            font-size: .94rem;
        }

        .kursusku-home .hero-image {
            height: 230px;
            margin-top: 10px;
        }

        .kursusku-home .course-title {
            font-size: 1.55rem;
        }

        .kursusku-home .course-section {
            padding-left: 2px;
            padding-right: 2px;
        }
    }

    @media (max-width: 400px) {
        .kursusku-home .hero-title {
            font-size: 2rem;
        }

        .kursusku-home .hero-section {
            padding: 28px 19px;
        }
    }
</style>


<div class="kursusku-home">

    <div class="container">

        <!-- HERO SECTION -->
        <section class="hero-section">

            <div class="row align-items-center g-5">

                <div class="col-lg-7">

                    <div class="hero-label">
                        KURSUS TEKNOLOGI UNTUK MAHASISWA
                    </div>

                    <h1 class="hero-title">
                        Belajar lebih terarah bersama
                        <span>KursusKu.</span>
                    </h1>

                    <p class="hero-description">
                        Kembangkan kemampuan dan wawasan teknologi melalui
                        berbagai pilihan kursus. Temukan kelas yang sesuai,
                        periksa ketersediaan, dan daftarkan dirimu dengan mudah.
                    </p>

                    <a href="{{ route('courses.index') }}"
                       class="hero-button">
                        Jelajahi Kursus
                        <span class="hero-arrow">→</span>
                    </a>

                </div>

                <div class="col-lg-5">

                    <img
                        src="{{ asset('images/hero-kursus.jpg') }}"
                        alt="Ilustrasi pembelajaran KursusKu"
                        class="hero-image"
                    >

                </div>

            </div>

        </section>


        <!-- KURSUS PILIHAN -->
        <section class="course-section">

            <div class="course-heading">

                <div class="section-label">
                    PILIHAN PEMBELAJARAN
                </div>

                <h2 class="course-title">
                    Kursus Pilihan
                </h2>

                <p class="course-subtitle">
                    Temukan kursus terbaik untuk mengembangkan kemampuan
                    dan wawasan teknologi bersama KursusKu.
                </p>

                <div class="course-count">
                    Menampilkan maksimal 10 kursus pilihan
                </div>

            </div>


            <div class="row g-4">

                @forelse ($featured as $course)

                    <div class="col-md-6 col-lg-3">

                        <article class="card course-card">

                            <!-- COVER KURSUS -->
                            <div class="course-cover">

                                @if ($course->image)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::url($course->image) }}"
                                        alt="Cover {{ $course->name }}"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="cover-placeholder">
                                        <span>✦</span>
                                    </div>
                                @endif

                                <span class="course-code">
                                    {{ $course->code }}
                                </span>

                            </div>


                            <div class="card-body">

                                <!-- IKON DAN NAMA -->
                                <div class="course-heading-row">

                                    @if ($course->icon)
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::url($course->icon) }}"
                                            alt="Ikon {{ $course->name }}"
                                            class="course-icon"
                                            loading="lazy"
                                        >
                                    @else
                                        <div class="course-icon-placeholder">
                                            {{ strtoupper(substr($course->name, 0, 1)) }}
                                        </div>
                                    @endif

                                    <h3 class="course-name">
                                        {{ $course->name }}
                                    </h3>

                                </div>


                                <!-- DESKRIPSI -->
                                <p class="course-description">
                                    {{ \Illuminate\Support\Str::limit($course->description, 95) }}
                                </p>


                                <!-- BIAYA DAN STATUS -->
                                <div class="course-info">

                                    <div class="course-price">
                                        Rp{{ number_format($course->fee, 0, ',', '.') }}
                                    </div>

                                    @if ($course->status === 'open')
                                        <span class="course-status status-open">
                                            Tersedia
                                        </span>
                                    @elseif ($course->status === 'closed')
                                        <span class="course-status status-closed">
                                            Ditutup
                                        </span>
                                    @else
                                        <span class="course-status status-draft">
                                            Draft
                                        </span>
                                    @endif

                                </div>


                                <!-- TOMBOL DETAIL -->
                                <div class="course-footer">

                                    <a
                                        href="{{ route('courses.show', $course->id) }}"
                                        class="course-link"
                                    >
                                        Lihat Detail
                                        <span>→</span>
                                    </a>

                                </div>

                            </div>

                        </article>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="empty-courses">
                            <h5 class="fw-bold mb-2">
                                Belum Ada Kursus
                            </h5>

                            <p class="mb-0">
                                Kursus pilihan akan ditampilkan di sini
                                setelah tersedia.
                            </p>
                        </div>

                    </div>

                @endforelse

            </div>

        </section>

    </div>

</div>

@endsection