<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Course Management System')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7fb;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(45deg, #4e73df, #224abe) !important;
        }

        .navbar-brand {
            font-weight: bold;
        }

        /* Sidebar */
        .sidebar {
            height: 100vh;
            background: linear-gradient(180deg, #1e3c72, #2a5298);
            padding-top: 20px;
        }

        .sidebar .nav-link {
            color: #d1d3e2;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 5px 10px;
            transition: 0.3s;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
            color: #fff;
        }

        .sidebar .nav-link.active {
            background-color: #4e73df;
            color: #fff;
        }

        /* Main content */
        main {
            background-color: #f5f7fb;
            min-height: 100vh;
        }

        /* Header */
        .page-header {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark shadow">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                🎓 Course Management
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('courses.index') }}">
                            <i class="fas fa-book"></i> Courses
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('enrollments.index') }}">
                            <i class="fas fa-users"></i> Enrollments
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">

            <!-- SIDEBAR -->
            <nav class="col-md-2 d-none d-md-block sidebar">
                <ul class="nav flex-column">

                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('dashboard') }}">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('courses.index') }}">
                            <i class="fas fa-book"></i> Courses
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('enrollments.index') }}">
                            <i class="fas fa-user-graduate"></i> Enrollments
                        </a>
                    </li>

                </ul>
            </nav>

            <!-- MAIN CONTENT -->
            <main class="col-md-10 ms-sm-auto col-lg-10 px-md-4 py-3">

                <!-- HEADER -->
                <div class="d-flex justify-content-between align-items-center mb-3 page-header">
                    <h1 class="h4 mb-0">@yield('page-title')</h1>
                    @yield('page-actions')
                </div>

                @include('components.alert')

                @yield('content')

            </main>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>