<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - KursusKu</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f3f6fa;
            color: #26354a;
        }

        header {
            background: #101c32;
            color: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 4px 18px rgba(16,28,50,.15);
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .brand span {
            color: #d6b574;
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 24px;
            flex-wrap: wrap;
        }

        .navbar-menu a {
            color: #e5eaf2;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: .3s;
        }

        .navbar-menu a:hover {
            color: #d6b574;
        }

        .logout-btn {
            background: #087f70;
            color: white;
            border: none;
            padding: 10px 19px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            transition: .3s;
        }

        .logout-btn:hover {
            background: #06685d;
            transform: translateY(-2px);
        }

        .container {
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 22px 50px;
        }

        .welcome-card {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #101c32, #173d50);
            color: white;
            padding: 38px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 12px 30px rgba(16,28,50,.13);
        }

        .welcome-card::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border: 1px solid rgba(214,181,116,.25);
            border-radius: 50%;
            right: -65px;
            top: -100px;
        }

        .welcome-label {
            color: #d6b574;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .welcome-card h1 {
            font-size: 30px;
            margin: 13px 0 8px;
        }

        .welcome-card p {
            color: #d3dce8;
            margin: 0;
            font-size: 14px;
        }

        .section-heading {
            margin: 35px 0 18px;
        }

        .section-heading small {
            color: #087f70;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .section-heading h2 {
            color: #101c32;
            margin: 6px 0;
            font-size: 23px;
        }

        .section-heading p {
            color: #7b8798;
            font-size: 13px;
            margin: 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 15px;
            border: 1px solid #e8edf2;
            box-shadow: 0 5px 18px rgba(16,28,50,.04);
            transition: .3s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(16,28,50,.09);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            background: #e5f4f0;
        }

        .stat-number {
            color: #101c32;
            font-size: 30px;
            font-weight: 800;
        }

        .stat-title {
            color: #7b8798;
            font-size: 13px;
            font-weight: 600;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 20px;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 16px;
            border: 1px solid #e8edf2;
            box-shadow: 0 5px 18px rgba(16,28,50,.04);
            min-width: 0;
        }

        .panel h3 {
            color: #101c32;
            font-size: 17px;
            margin: 0 0 7px;
        }

        .panel p {
            color: #8a95a5;
            font-size: 12px;
            margin: 0 0 20px;
        }

        .chart-wrapper {
            position: relative;
            height: 280px;
            width: 100%;
        }

        .profile-card {
            background: white;
            padding: 28px;
            border-radius: 16px;
            border: 1px solid #e8edf2;
            box-shadow: 0 5px 18px rgba(16,28,50,.04);
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 23px;
        }

        .avatar {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: linear-gradient(135deg, #087f70, #101c32);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 800;
        }

        .profile-header h3 {
            margin: 0 0 5px;
            color: #101c32;
        }

        .profile-header p {
            margin: 0;
            font-size: 12px;
            color: #8792a2;
        }

        .info {
            padding: 15px 17px;
            background: #f5f7fa;
            border-radius: 9px;
            margin-top: 11px;
            font-size: 13px;
            color: #425168;
            overflow-wrap: anywhere;
        }

        .info strong {
            color: #101c32;
        }

        .status {
            color: #087f70;
            font-weight: 800;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #8994a4;
            font-size: 12px;
        }

        @media (max-width: 900px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 650px) {
            header {
                padding: 18px 5%;
            }

            .navbar-menu {
                gap: 13px;
            }

            .container {
                padding: 0 15px 35px;
            }

            .welcome-card {
                padding: 27px;
            }

            .welcome-card h1 {
                font-size: 24px;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                gap: 12px;
            }

            .stat-card {
                padding: 17px;
            }

            .stat-number {
                font-size: 25px;
            }
        }

        @media (max-width: 380px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

@php
    use App\Models\Course;
    use App\Models\Participant;
    use App\Models\Enrollment;
    use Illuminate\Support\Carbon;

    $totalCourses = Course::count();
    $totalParticipants = Participant::count();
    $totalEnrollments = Enrollment::count();
    $openCourses = Course::where('status', 'open')->count();

    // Data grafik Enrollment per Kursus
    $courseStats = Course::withCount('enrollments')
        ->orderBy('name')
        ->get();

    $courseLabels = $courseStats->pluck('name')->values();
    $courseValues = $courseStats->pluck('enrollments_count')->values();

    // Data grafik tren Enrollment 6 bulan terakhir
    $months = collect();

    for ($i = 5; $i >= 0; $i--) {
        $date = Carbon::now()->startOfMonth()->subMonths($i);

        $months->push([
            'label' => $date->translatedFormat('M Y'),
            'year' => $date->year,
            'month' => $date->month,
        ]);
    }

    $enrollmentDates = Enrollment::where(
        'created_at',
        '>=',
        Carbon::now()->startOfMonth()->subMonths(5)
    )->get(['created_at']);

    $trendLabels = $months->pluck('label')->values();

    $trendValues = $months->map(function ($month) use ($enrollmentDates) {
        return $enrollmentDates->filter(function ($enrollment) use ($month) {
            return $enrollment->created_at->year == $month['year']
                && $enrollment->created_at->month == $month['month'];
        })->count();
    })->values();
@endphp

<header>
    <div class="brand">Kursus<span>Ku.</span></div>

    <nav class="navbar-menu">
        <a href="{{ route('home') }}">Halaman Utama</a>
        <a href="{{ route('courses.index') }}">Daftar Kursus</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                Logout
            </button>
        </form>
    </nav>
</header>

<main class="container">

    <section class="welcome-card">
        <div class="welcome-label">Dashboard Administrator</div>

        <h1>Selamat Datang, {{ auth()->user()->name }}!</h1>

        <p>
            Selamat bekerja. Pantau perkembangan pembelajaran
            dan aktivitas pendaftaran melalui Dashboard KursusKu.
        </p>
    </section>

    <section>
        <div class="section-heading">
            <small>Ringkasan Sistem</small>
            <h2>Statistik KursusKu</h2>
            <p>Informasi terkini berdasarkan data dalam database.</p>
        </div>

        <div class="stats-grid">

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon">📚</div>
                </div>
                <div class="stat-number">{{ $totalCourses }}</div>
                <div class="stat-title">Total Kursus</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon">👥</div>
                </div>
                <div class="stat-number">{{ $totalParticipants }}</div>
                <div class="stat-title">Total Peserta</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon">📝</div>
                </div>
                <div class="stat-number">{{ $totalEnrollments }}</div>
                <div class="stat-title">Total Enrollment</div>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon">✅</div>
                </div>
                <div class="stat-number">{{ $openCourses }}</div>
                <div class="stat-title">Kursus Dibuka</div>
            </div>

        </div>
    </section>

    <section>
        <div class="section-heading">
            <small>Advanced Analytics</small>
            <h2>Analisis Pendaftaran</h2>
            <p>Visualisasi perkembangan Enrollment KursusKu.</p>
        </div>

        <div class="content-grid">

            <div class="panel">
                <h3>Enrollment per Kursus</h3>
                <p>Jumlah peserta yang terdaftar pada setiap kursus.</p>

                <div class="chart-wrapper">
                    <canvas id="courseChart"></canvas>
                </div>
            </div>

            <div class="panel">
                <h3>Tren Enrollment</h3>
                <p>Perkembangan pendaftaran selama enam bulan terakhir.</p>

                <div class="chart-wrapper">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>

        </div>
    </section>

    <section>
        <div class="section-heading">
            <small>Account Information</small>
            <h2>Profil Saya</h2>
            <p>Informasi akun yang sedang digunakan.</p>
        </div>

        <div class="profile-card">

            <div class="profile-header">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>
                    <h3>{{ auth()->user()->name }}</h3>
                    <p>Pengguna Sistem KursusKu</p>
                </div>
            </div>

            <div class="info">
                <strong>Nama:</strong>
                {{ auth()->user()->name }}
            </div>

            <div class="info">
                <strong>Email:</strong>
                {{ auth()->user()->email }}
            </div>

            <div class="info">
                <strong>Status:</strong>
                <span class="status">● Aktif</span>
            </div>

        </div>
    </section>

</main>

<footer>
    © {{ date('Y') }} KursusKu. All Rights Reserved.
</footer>

<script>
    const courseLabels = @json($courseLabels);
    const courseValues = @json($courseValues);

    const trendLabels = @json($trendLabels);
    const trendValues = @json($trendValues);

    Chart.defaults.font.family = "'Segoe UI', Arial, sans-serif";

    new Chart(document.getElementById('courseChart'), {
        type: 'bar',
        data: {
            labels: courseLabels,
            datasets: [{
                label: 'Jumlah Enrollment',
                data: courseValues,
                backgroundColor: '#087f70',
                borderRadius: 7,
                maxBarThickness: 38
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: trendLabels,
            datasets: [{
                label: 'Jumlah Enrollment',
                data: trendValues,
                borderColor: '#087f70',
                backgroundColor: 'rgba(8,127,112,.12)',
                fill: true,
                tension: .35,
                borderWidth: 3,
                pointRadius: 5,
                pointBackgroundColor: '#d6b574',
                pointBorderColor: '#087f70'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>

</body>
</html>