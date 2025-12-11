<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="" type="image/x-icon">
    <title>Admin Dashboard - @yield('title')</title>
    <script src="https://code.jquery.com/jquery-3.7.1.slim.js" integrity="sha256-UgvvN8vBkgO0luPSUl2s8TIlOSYRoGFAX4jlCIm9Adc=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            overflow-x: hidden;c
        }

        #admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        #sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: #ffffff;
            color: #333;
            transition: all 0.3s;
            border-right: 1px solid #dee2e6;
        }

        #content-wrapper {
            flex-grow: 1;
            background-color: #f8f9fa;
            transition: margin-left 0.3s;
        }

        .sidebar-brand {
            font-size: 1.25rem;
            font-weight: bold;
            padding: 1.5rem 1rem;
            display: block;
            text-align: center;
            color: #1337A9;
            text-decoration: none;
        }

        .sidebar-nav {
            padding: 1rem;
        }

        .sidebar-nav .nav-link {
            color: #495057;
            font-size: 0.95rem;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
        }

        .sidebar-nav .nav-link:hover {
            background-color: #eef2ff;
            color: #1337A9;
        }

        .sidebar-nav .nav-link.active {
            background-color: #1337A9;
            color: #fff;
            font-weight: 500;
        }

        .sidebar-nav .fa-icon {
            margin-right: 10px;
        }

        .sidebar-nav .text-muted {
            color: #6c757d !important;
        }

        .content-navbar {
            background-color: #fff;
            border-bottom: 1px solid #dee2e6;
        }

        #admin-wrapper.toggled #sidebar {
            margin-left: -260px;
        }

        .alert-top-right {
            position : fixed;
            top: 20px;
            right: 20px;
            z-index: 1055;
            min-width: 250px;
        }
    </style>

    @stack('style-admin')
</head>
<body>

<div id="admin-wrapper">

    <nav id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <img src="" height="30" alt="logo" class="me-2">
            ADMIN SMKN IBB
        </a>

        <ul class="nav flex-column sidebar-nav">
            <li class="nav-item">
                <a class="nav-link {{ Request::is('admin/dashboard*') ? 'active' : '' }}"
                   href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-tachometer-alt fa-icon"></i> Dashboard
                </a>
            </li>

            <li class="nav-item mt-3">
                <small class="text-muted ps-3">Data Master</small>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ Request::is('admin/teacher*') ? 'active' : '' }}"
                   href="{{ route('admin.teachers.index') }}">
                    <i class="fas fa-user-tie fa-icon"></i> Data Guru
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::is('admin/student*') ? 'active' : '' }}" href="{{ route('admin.students.index') }}">
                    <i class="fas fa-users fa-icon"></i> Data Siswa
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::is('admin/anc*') ? 'active' : '' }}" href="#">
                    <i class="fas fa-bullhorn fa-icon"></i> Pengumuman
                </a>
            </li>
        </ul>
    </nav>

    <div id="content-wrapper">

        <nav class="navbar navbar-expand-lg content-navbar shadow-sm">
            <div class="container-fluid">
                <button class="btn btn-outline-secondary" type="button" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            @if(Auth::user()->photo)
                                <img src="{{ asset('storage/profile_photos/' . Auth::user()->photo) }}"
                                     class="rounded-circle me-2" width="30" height="30" alt="Profile">
                            @else
                                <i class="fas fa-user-circle me-1"></i>
                            @endif
                            {{ Auth::user()->name ?? 'Administrator' }}
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#changePhotoModal">
                                    <i class="fas fa-camera me-2"></i> Ganti Foto Profil
                                </a>
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="container-fluid p-4">
            @yield('content')
        </main>

    </div>
</div>

<div class="modal fade" id="changePhotoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Ganti Foto Profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="file" name="photo" class="form-control" required>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebarToggle = document.getElementById('sidebarToggle');
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function(e) {
                e.preventDefault();
                document.getElementById('admin-wrapper').classList.toggle('toggled');
            });
        }
    });
</script>

@stack('script-admin')
</body>
</html>
