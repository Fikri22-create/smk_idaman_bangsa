<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="" type="image/x-icon" alt="logo">
    <title>SMKN IDAMAN BANGSA BANDUNG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .alert-top-right {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index:1055;
            min-width: 250px;
        }
    </style>
    @stack('style')
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="">
                <img src="" height="40" class="me-2" alt="logo">
                <span class="fw-bold" style="color:#1337A9;">SMKN IDAMAN BANGSA<br>BANDUNG</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    @auth
                        @if (Auth::user()->role === 'admin')
                            <li class="nav-item">
                                <a class="nav-link fw-semibold" href="" style="color:#1337A9;">Dashboard</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle fw-semibold" href="#" role="button" data-bs-toggle="dropdown" style="color:#1337A9;">Data Master</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="">Data Guru</a></li>
                                    <li><a class="dropdown-item" href="#">Data Siswa</a></li>
                                </ul>
                            </li>
                             <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle fw-semibold" href="#" role="button" data-bs-toggle="dropdown" style="color:#1337A9;">Managemen Konten</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">Pengumuman</a></li>
                                    <li><a class="dropdown-item" href="#">Jadwal</a></li>
                                </ul>
                            </li>
                        @else
                            <li class="nav-item"><a class="nav-link fw-semibold" href="#" style="color:#1337A9;">Pengumuman</a></li>
                            <li class="nav-item"><a class="nav-link fw-semibold" href="#" style="color:#1337A9;">Jadwal</a></li>
                        @endif
                    @else
                        <li class="nav-item"><a class="nav-link fw-semibold" href="#about" style="color:#1337A9;">ABOUT</a></li>
                        <li class="nav-item"><a class="nav-link fw-semibold" href="#academics" style="color:#1337A9;">ACADEMICS</a></li>
                        <li class="nav-item"><a class="nav-link fw-semibold" href="#events" style="color:#1337A9;">EVENTS</a></li>
                        <li class="nav-item"><a class="nav-link fw-semibold" href="#galery" style="color:#1337A9;">GALERY</a></li>
                        <li class="nav-item"><a class="nav-link fw-semibold" href="#contact" style="color:#1337A9;">CONTACT</a></li>
                    @endauth
                </ul>

                <div class="d-flex ms-auto">
                    @auth
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn" style="background-color:#D30000; color:white; border-radius:6px; padding:6px 16px;">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn me-2"style="background-color:#1337A9; color:white; border-radius:6px; padding:6px 16px;">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @yield('content')

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>
