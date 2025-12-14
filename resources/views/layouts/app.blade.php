<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Sistem Monitoring Produksi 4.0</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        html, body {
            height: 100%;
            margin: 0;
            background: linear-gradient(150deg, #DBCD9BFF 0%, ##DDC29DFF 100%);
            font-family: 'Nunito', sans-serif;
        }


        body {
            display: flex;
            flex-direction: column;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: #f6e39c;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            padding: 20px;
            transition: all 0.3s ease;
            z-index: 100;
        }

        .sidebar.collapsed {
            margin-left: -250px;
        }

        .sidebar h4 {
            font-weight: 800;
            color: #333;
        }

        .sidebar ul {
            list-style: none;
            padding-left: 0;
            margin-top: 20px;
        }

        .sidebar ul li {
            margin-bottom: 15px;
        }

        .sidebar ul li a {
            color: #222;
            text-decoration: none;
            font-weight: 600;
        }

        .sidebar ul li a:hover {
            text-decoration: underline;
        }

        /* Top Navbar */
        .topbar {
            margin-left: 250px;
            background-color: #d8bfa3;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
            z-index: 99;
        }

        .topbar.expanded {
            margin-left: 0;
        }

        .topbar h5 {
            margin: 0;
            font-weight: 700;
        }

        .burger-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            margin-right: 15px;
            cursor: pointer;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
        }

        .user-dropdown {
            position: absolute;
            top: 40px;
            right: 0;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
            display: none;
            flex-direction: column;
            min-width: 150px;
        }

        .user-dropdown a {
            padding: 10px 15px;
            text-decoration: none;
            color: #333;
            display: block;
        }

        .user-dropdown a:hover {
            background: #f6e39c;
        }

        .user-menu:hover .user-dropdown {
            display: flex;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 30px;
            transition: all 0.3s ease;
        }

        .main-content.full {
            margin-left: 0;
        }

        /* Footer di kanan bawah */
        footer {
            background-color: #d8bfa3;
            text-align: right;
            padding: 15px 30px;
            font-size: 14px;
            color: #333;
            transition: all 0.3s ease;
            margin-left: 250px;
        }

        footer.full {
            margin-left: 0;
        }
    </style>
</head>
<body>

    @auth
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <h4>NURISSAH</h4>
        <small>CV Nurissah Indomakmur</small>
        <ul class="mt-4">
            <li><a href="{{ url('/home') }}">Beranda</a></li>
            <li><a href="{{ route('pi.index') }}">Proforma Invoice</a></li>
            <li><a href="{{ route('skk.index') }}">Surat Kontrak Kerja</a></li>
        </ul>
    </div>
    @endauth
    @include('partials.navbar')

    <div class="main-content @guest full @endguest" id="mainContent">
        @yield('content')
    </div>

    @include('partials.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <script>
        const burgerBtn = document.getElementById('burgerBtn');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const topbar = document.getElementById('topbar');
        const footer = document.getElementById('footer');

        if (burgerBtn) {
            burgerBtn.addEventListener('click', () => {
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('full');
                topbar.classList.toggle('expanded');
                footer.classList.toggle('full');
            });
        }
    </script>
</body>
</html>
