<nav class="navbar navbar-expand-lg navbar-dark"
     style="background: #14243b; padding: 15px 0;">

    <div class="container">

        <!-- LOGO -->
        <a class="navbar-brand fw-bold"
           href="{{ route('home') }}"
           style="font-size: 1.4rem; letter-spacing: .5px;">

            Kursus<span style="color: #36b49b;">Ku.</span>

        </a>

        <!-- TOMBOL MOBILE -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        <!-- MENU NAVBAR -->
        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">

                <!-- BERANDA -->
                <li class="nav-item">
                    <a class="nav-link px-3"
                       href="{{ route('home') }}">
                        Beranda
                    </a>
                </li>

                <!-- PENDAFTARAN PUBLIK -->
                <li class="nav-item">
                    <a class="nav-link px-3"
                       href="{{ route('enrollment.visitor') }}">
                        Pendaftaran
                    </a>
                </li>

                @auth

                    <!-- COURSE -->
                     <a class="nav-link" href="{{ route('participants.index') }}">
    Participant
</a>
                    <li class="nav-item">
                        <a class="nav-link px-3"
                           href="{{ route('courses.index') }}">
                            Course
                        </a>
                    </li>

                    <!-- DATA PENDAFTAR -->
                    <li class="nav-item">
                        <a class="nav-link px-3"
                           href="{{ route('enrollments.index') }}">
                            Data Pendaftar
                        </a>
                    </li>

                    <!-- RIWAYAT AKTIVITAS ADMIN / OPERATOR -->
                    @if (in_array(auth()->user()->role, ['admin', 'operator']))
                        <li class="nav-item">
                            <a class="nav-link px-3"
                               href="{{ route('audit-logs.index') }}">
                                Riwayat Aktivitas Admin
                            </a>
                        </li>
                    @endif

                    <!-- PROFIL -->
                    <li class="nav-item">
                        <a class="nav-link px-3"
                           href="{{ route('dashboard') }}">
                            Profil Saya
                        </a>
                    </li>

                    <!-- LOGOUT -->
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">

                        <form method="POST"
                              action="{{ route('logout') }}">

                            @csrf

                            <button type="submit"
                                    class="btn btn-sm px-4 fw-semibold"
                                    style="
                                        background: #087f70;
                                        color: white;
                                        border-radius: 7px;
                                        border: none;
                                        padding: 9px 20px;
                                    ">

                                Logout

                            </button>

                        </form>

                    </li>

                @else

                    <!-- LOGIN -->
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">

                        <a href="{{ route('login') }}"
                           class="btn btn-sm px-4 fw-semibold"
                           style="
                               background: #087f70;
                               color: white;
                               border-radius: 7px;
                               padding: 9px 20px;
                           ">

                            Login

                        </a>

                    </li>

                @endauth

            </ul>

        </div>

    </div>

</nav>