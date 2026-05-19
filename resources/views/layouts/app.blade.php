<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Animals Aid</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>

        *{
            font-family:'Poppins',sans-serif;
        }

        body{
            background:#f5f7fb;
            overflow-x:hidden;
        }

        a{
            text-decoration:none;
        }

        /* TOPBAR */

        .topbar{
            background:#111827;
            color:white;
            padding:8px 0;
            font-size:14px;
        }

        .topbar a{
            color:#d1d5db;
            margin-right:20px;
        }

        /* FLOATING NAVBAR */

        .main-navbar{
            position:fixed;
            top:50px;
            left:50%;
            transform:translateX(-50%);
            width:92%;
            z-index:999;
            padding:16px 30px;
            border-radius:25px;

            background:rgba(255,255,255,.12);

            backdrop-filter:blur(15px);

            border:1px solid rgba(255,255,255,.2);

            box-shadow:0 10px 30px rgba(0,0,0,.1);
        }

        .navbar-brand{
            color:white !important;
            font-size:1.7rem;
            font-weight:700;
        }

        .nav-link{
            color:white !important;
            font-weight:500;
            position:relative;
        }

        .nav-link:hover{
            opacity:.8;
        }

        /* BUTTON */

        .btn-primary-custom{
            background:#facc15;
            border:none;
            color:black;
            font-weight:600;
            border-radius:50px;
            padding:12px 28px;
        }

        .btn-primary-custom:hover{
            background:#eab308;
        }

        .btn-outline-custom{
            border:2px solid white;
            color:white;
            border-radius:50px;
            padding:12px 28px;
            font-weight:600;
        }

        .btn-outline-custom:hover{
            background:white;
            color:#4f46e5;
        }

        /* HERO */

        .hero{
            background:linear-gradient(135deg,#4f46e5,#7c3aed);
            min-height:100vh;
            padding:180px 0 120px;
            display:flex;
            align-items:center;
        }

        .hero h1{
            font-size:4.5rem;
            font-weight:800;
            line-height:1.1;
            color:white;
        }

        .hero p{
            color:#e5e7eb;
            font-size:1.2rem;
        }

        .hero-img{
            border-radius:40px;
            box-shadow:0 20px 60px rgba(0,0,0,.25);
        }

        /* STATS */

        .stats-box{
            background:white;
            border-radius:30px;
            padding:40px;
            margin-top:-80px;
            position:relative;
            z-index:10;
            box-shadow:0 10px 40px rgba(0,0,0,.08);
        }

        .stats-number{
            font-size:2.5rem;
            font-weight:700;
            color:#4f46e5;
        }

        /* TRUST */

        .trust-section{
            background:#eef2ff;
            padding:60px 0;
        }

        .partner-logo{
            font-size:2rem;
            font-weight:700;
            opacity:.5;
            transition:.3s;
        }

        .partner-logo:hover{
            opacity:1;
        }

        /* CARD ANIMAL */

        .card-animal{
            border:none;
            border-radius:30px;
            overflow:hidden;
            position:relative;
            transition:.3s;

            box-shadow:0 10px 30px rgba(0,0,0,.08);
        }

        .card-animal:hover{
            transform:translateY(-10px);
        }

        .card-animal img{
            height:260px;
            object-fit:cover;
        }

        .favorite-btn{
            position:absolute;
            top:20px;
            right:20px;

            width:45px;
            height:45px;

            border-radius:50%;

            background:rgba(255,255,255,.8);

            backdrop-filter:blur(10px);

            display:flex;
            align-items:center;
            justify-content:center;

            color:#ef4444;
            font-size:20px;
        }

        .badge-custom{
            position:absolute;
            top:20px;
            left:20px;

            background:#ef4444;
            color:white;

            padding:8px 16px;

            border-radius:50px;

            font-size:13px;
            font-weight:600;
        }

        .tag{
            background:#f3f4f6;
            padding:7px 15px;
            border-radius:50px;
            display:inline-block;
            margin:3px;
            font-size:13px;
        }

        /* STEP */

        .step-box{
            background:white;
            border-radius:30px;
            padding:40px;
            box-shadow:0 10px 30px rgba(0,0,0,.05);
            height:100%;
        }

        /* TESTIMONI */

        .testimonial-card{
            background:white;
            border-radius:30px;
            padding:35px;
            box-shadow:0 10px 30px rgba(0,0,0,.06);
        }

        .testimonial-card img{
            width:80px;
            height:80px;
            border-radius:50%;
            object-fit:cover;
        }

        /* FORM */

        .form-control,
        .form-select{
            border:none;
            background:#f3f4f6;
            padding:16px;
            border-radius:18px;
        }

        .form-control:focus,
        .form-select:focus{
            box-shadow:none;
            border:2px solid #7c3aed;
        }

        /* FOOTER */

        footer{
            background:#111827;
            color:white;
            padding:70px 0;
            margin-top:100px;
        }

    </style>

</head>
<body>

<!-- TOPBAR -->

<div class="topbar">

    <div class="container d-flex justify-content-between">

        <div>

            <a href="#">ID</a>

            <a href="#">EN</a>

            <a href="#">
                Pusat Bantuan
            </a>

        </div>

        <div>
            Download App
        </div>

    </div>

</div>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg main-navbar">

    <div class="container-fluid">

        <a class="navbar-brand"
           href="{{ route('home') }}">

            🐾 Animals Aid

        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse"
             id="navbarNav">

            <!-- MENU -->

            <ul class="navbar-nav mx-auto gap-4">

                <li class="nav-item">

                    <a class="nav-link"
                       href="{{ route('home') }}">

                        Home

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                       href="{{ route('animals.index') }}">

                        Hewan

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                       href="{{ route('help') }}">

                        Cara Membantu

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                       href="{{ route('contact') }}">

                        Kontak

                    </a>

                </li>

            </ul>

            <!-- RIGHT -->

            <div class="d-flex align-items-center gap-3">

                <!-- NOTIF -->

                <div class="position-relative text-white fs-5">

                    <i class="bi bi-bell"></i>

                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        3
                    </span>

                </div>

                <!-- PROFILE -->

                <div class="text-white fs-4">

                    <i class="bi bi-person-circle"></i>

                </div>

                <!-- BUTTON -->

                <button class="btn btn-outline-custom">
                    Login
                </button>

                <button class="btn btn-primary-custom">
                    Register
                </button>

            </div>

        </div>

    </div>

</nav>

<!-- CONTENT -->

@yield('content')

<!-- FOOTER -->

<footer>

    <div class="container">

        <div class="row">

            <div class="col-lg-4">

                <h3 class="fw-bold mb-3">

                    🐾 Animals Aid

                </h3>

                <p>

                    Platform modern untuk membantu
                    hewan terlantar mendapatkan
                    kehidupan yang lebih baik.

                </p>

            </div>

            <div class="col-lg-4">

                <h5 class="fw-bold mb-3">

                    Menu

                </h5>

                <p>Home</p>

                <p>Hewan</p>

                <p>Cara Membantu</p>

                <p>Kontak</p>

            </div>

            <div class="col-lg-4">

                <h5 class="fw-bold mb-3">

                    Social Media

                </h5>

                <div class="d-flex gap-3 fs-3">

                    <i class="bi bi-instagram"></i>

                    <i class="bi bi-facebook"></i>

                    <i class="bi bi-twitter-x"></i>

                </div>

            </div>

        </div>

        <hr class="my-4">

        <div class="text-center">

            © 2026 Animals Aid.
            All Rights Reserved.

        </div>

    </div>

</footer>

<!-- JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>