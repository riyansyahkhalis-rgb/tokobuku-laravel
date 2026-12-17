<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KitaBuku - Toko Buku Bekas')</title>
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            background-color: #050510;
            color: #e0e0e0;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
            padding-top: 100px; /* Agar tidak tertutup navbar */
        }

        /* --- BACKGROUND EFFECTS --- */
        .background-nebula {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: -3;
            background:
                radial-gradient(circle at 15% 50%, rgba(88, 24, 69, 0.4) 0%, transparent 40%),
                radial-gradient(circle at 85% 30%, rgba(20, 40, 80, 0.5) 0%, transparent 40%),
                radial-gradient(circle at 50% 80%, rgba(255, 215, 0, 0.05) 0%, transparent 50%);
            filter: blur(30px);
        }

        .bokeh { position: fixed; border-radius: 50%; filter: blur(15px); z-index: -2; opacity: 0.5; }
        .bokeh-1 { width: 150px; height: 150px; background: rgba(255, 215, 0, 0.15); top: 20%; left: 10%; }
        .bokeh-2 { width: 200px; height: 200px; background: rgba(50, 100, 255, 0.15); top: 60%; left: 80%; }

        .bintang-bergerak {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -1; pointer-events: none;
        }
        .bintang-bergerak::before {
            content: ""; position: absolute; width: 2px; height: 2px; background: white; border-radius: 50%;
            box-shadow: 10vw 20vh 0 0 white, 40vw 10vh 0 0 rgba(255, 255, 255, 0.8), 80vw 40vh 0 0 white,
                        20vw 60vh 0 0 rgba(255, 255, 255, 0.5), 70vw 80vh 0 0 white, 90vw 10vh 0 0 white,
                        30vw 90vh 0 0 rgba(255, 255, 255, 0.7), 50vw 50vh 0 0 white;
            animation: naik 15s linear infinite;
        }
        @keyframes naik {
            0% { transform: translateY(0); }
            100% { transform: translateY(-100vh); }
        }

        /* --- NAVBAR FIXED --- */
        nav {
            display: flex; justify-content: space-between; align-items: center;
            width: 100%; padding: 20px 40px;
            position: fixed; top: 0; left: 0; z-index: 999;
            background: rgba(10, 10, 15, 0.7);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .logo-nav {
            font-size: 1.5rem; font-weight: 700; color: #fff; letter-spacing: 1px; text-decoration: none;
        }
        .logo-nav:hover { color: #ffd700; text-shadow: 0 0 10px rgba(255, 215, 0, 0.5); }
        
        .nav-links a { color: #ccc; text-decoration: none; margin-left: 20px; font-weight: 500; transition: 0.3s; }
        .nav-links a:hover { color: #ffd700; }
        .btn-nav-titip {
            background: transparent; color: #ffd700; border: 2px solid #ffd700;
            padding: 8px 20px; border-radius: 30px; font-weight: 600; transition: all 0.3s ease;
        }
        .btn-nav-titip:hover { background: #ffd700; color: #000; box-shadow: 0 0 15px rgba(255, 215, 0, 0.5); }

        /* --- CARD STYLE (Untuk Home & Dashboard) --- */
        .card-custom {
            background: rgba(20, 20, 30, 0.6);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            transition: all 0.4s ease;
            color: #e0e0e0;
        }
        .card-custom:hover {
            transform: translateY(-5px);
            border-color: rgba(255, 215, 0, 0.8);
            box-shadow: 0 0 25px rgba(255, 215, 0, 0.3);
        }
        
        /* Style untuk Form Input agar menyatu dengan tema */
        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
        }
        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: #ffd700;
            color: #fff;
            box-shadow: 0 0 15px rgba(255, 215, 0, 0.2);
        }

        /* Memperbaiki warna teks dropdown agar terbaca */
        .form-select option {
            color: #000 !important;
            background-color: #fff !important;
        }

        /* Custom Select (Dropdown) agar menyatu dengan tema gelap */
        select.form-select {
            appearance: none !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23ffd700' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e") !important;
            background-repeat: no-repeat !important;
            background-position: right 1rem center !important;
            background-size: 1em !important;
            background-color: rgba(255, 255, 255, 0.05) !important;
            color: #fff !important;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0.375rem;
            padding: 0.375rem 2.25rem 0.375rem 0.75rem;
        }

        select.form-select:focus {
            background-color: rgba(255, 255, 255, 0.1) !important;
            border-color: #ffd700 !important;
            box-shadow: 0 0 15px rgba(255, 215, 0, 0.2) !important;
        }
    </style>
</head>
<body>
    <!-- BACKGROUND ELEMENTS -->
    <div class="background-nebula"></div>
    <div class="bokeh bokeh-1"></div>
    <div class="bokeh bokeh-2"></div>
    <div class="bintang-bergerak"></div>

    <!-- NAVBAR -->
    @include('partials.nav')
    
    <!-- KONTEN UTAMA -->
    <div class="container" style="position: relative; z-index: 1;">
        @yield('content')
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>