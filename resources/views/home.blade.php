@extends('layouts.app')

@section('content')

<style>

    body{
        background:#f8fafc;
        overflow-x:hidden;
    }

    /* HERO */

    .hero-section{
        min-height:100vh;
        background:linear-gradient(135deg,#4338ca 0%,#6d28d9 100%);
        position:relative;
        overflow:hidden;
        padding-top:180px;
        padding-bottom:120px;
    }

    .hero-section::before{
        content:'';
        position:absolute;
        width:500px;
        height:500px;
        background:rgba(255,255,255,.08);
        border-radius:50%;
        top:-200px;
        right:-100px;
        filter:blur(30px);
    }

    .hero-section::after{
        content:'';
        position:absolute;
        width:400px;
        height:400px;
        background:rgba(255,255,255,.05);
        border-radius:50%;
        bottom:-150px;
        left:-100px;
        filter:blur(40px);
    }

    .hero-title{
        font-size:5rem;
        font-weight:800;
        line-height:1.1;
        color:white;
    }

    .hero-subtitle{
        color:rgba(255,255,255,.85);
        font-size:1.15rem;
        line-height:1.9;
    }

    .hero-btn{
        background:#facc15;
        color:black;
        border:none;
        padding:18px 35px;
        border-radius:60px;
        font-weight:700;
        transition:.3s;
    }

    .hero-btn:hover{
        background:#fde047;
        transform:translateY(-5px);
    }

    .hero-outline{
        border:2px solid rgba(255,255,255,.3);
        color:white;
        padding:18px 35px;
        border-radius:60px;
        font-weight:700;
        backdrop-filter:blur(10px);
        transition:.3s;
    }

    .hero-outline:hover{
        background:white;
        color:#4f46e5;
    }

    .hero-image{
        border-radius:40px;

        box-shadow:
        0 30px 80px rgba(79,70,229,.35),
        0 10px 30px rgba(0,0,0,.1);

        transition:.4s;
    }

    .hero-image:hover{
        transform:translateY(-10px);
    }

    .floating-card{
        position:absolute;
        bottom:20px;
        left:20px;

        backdrop-filter:blur(18px);

        background:rgba(255,255,255,.15);

        border:1px solid rgba(255,255,255,.2);

        border-radius:25px;

        padding:20px 25px;

        width:280px;

        color:white;

        box-shadow:
        0 20px 40px rgba(0,0,0,.12);
    }

    /* STATS */

    .stats-section{
        margin-top:-70px;
        position:relative;
        z-index:20;
    }

    .stats-box{
        background:white;
        border-radius:35px;
        padding:40px;
        box-shadow:0 20px 50px rgba(0,0,0,.08);
    }

    .stats-number{
        font-size:2.8rem;
        font-weight:800;
        color:#4f46e5;
    }

    /* TRUST */

    .trust-section{
        padding:100px 0;
    }

    .partner-logo{
        opacity:.7;
        transition:.3s;
        filter:grayscale(100%);
    }

    .partner-logo:hover{
        opacity:1;
        filter:none;
        transform:scale(1.05);
    }

    /* BENTO */

    .bento-card{
        border-radius:40px;
        overflow:hidden;
        transition:.3s;
    }

    .bento-card:hover{
        transform:translateY(-8px);
    }

    /* ANIMAL CARD */

    .animal-card{
        background:white;
        border-radius:35px;
        overflow:hidden;
        box-shadow:0 15px 40px rgba(0,0,0,.08);
        transition:.3s;
        position:relative;
    }

    .animal-card:hover{
        transform:translateY(-10px);
    }

    .animal-img{
        height:280px;
        width:100%;
        object-fit:cover;
    }

    .badge-urgent{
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

    .favorite-btn{
        position:absolute;
        top:20px;
        right:20px;

        width:45px;
        height:45px;

        border-radius:50%;

        background:rgba(255,255,255,.8);

        display:flex;
        align-items:center;
        justify-content:center;

        font-size:20px;

        color:#ef4444;
    }

    .tag{
        background:#f3f4f6;
        border-radius:50px;
        padding:7px 15px;
        font-size:13px;
        display:inline-block;
        margin:3px;
    }

    /* TESTIMONI */

    .testimonial-card{
        background:white;
        border-radius:35px;
        padding:35px;
        box-shadow:0 10px 30px rgba(0,0,0,.05);
    }

    .testimonial-img{
        width:80px;
        height:80px;
        border-radius:50%;
        object-fit:cover;
    }

</style>

<!-- HERO -->

<section class="hero-section">

    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <h1 class="hero-title mb-4">

                    Selamatkan
                    Hewan Terlantar
                    Bersama Kita

                </h1>

                <p class="hero-subtitle mb-5">

                    Platform modern untuk membantu hewan
                    jalanan mendapatkan makanan,
                    tempat tinggal, dan keluarga baru.

                </p>

                <div class="d-flex flex-wrap gap-3">

                    <a href="{{ route('animals.index') }}"
                       class="btn hero-btn">

                        🐾 Lihat Hewan

                    </a>

                    <a href="{{ route('animals.create') }}"
                       class="btn hero-outline">

                        🚨 Lapor Hewan

                    
                        </div>

                        <div>

                            <small class="text-white-50">
                                Baru Diselamatkan
                            </small>

                            <h5 class="fw-bold mb-0">
                                Kiko (Pug)
                            </h5>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- STATS -->

<section class="stats-section">

    <div class="container">

        <div class="stats-box">

            <div class="row text-center">

                <div class="col-lg-4">

                    <div class="stats-number">
                        150+
                    </div>

                    <p class="text-muted">
                        Hewan Teradopsi
                    </p>

                </div>

                <div class="col-lg-4">

                    <div class="stats-number">
                        20+
                    </div>

                    <p class="text-muted">
                        Shelter Mitra
                    </p>

                </div>

                <div class="col-lg-4">

                    <div class="stats-number">
                        500kg+
                    </div>

                    <p class="text-muted">
                        Bantuan Makanan
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- TRUST -->

<section class="trust-section">

    <div class="container text-center">

        <h5 class="text-muted mb-5">
            Didukung oleh Mitra Tepercaya
        </h5>

        <div class="row justify-content-center align-items-center g-5">

            <div class="col-6 col-lg-2">

                <div class="bg-white rounded-5 p-4 shadow-sm">

                    <img src="https://cdn-icons-png.flaticon.com/512/616/616408.png"
                         class="img-fluid partner-logo"
                         style="height:80px;object-fit:contain;">

                    <h6 class="mt-3 fw-bold">
                        Whiskas
                    </h6>

                </div>

            </div>

            <div class="col-6 col-lg-2">

                <div class="bg-white rounded-5 p-4 shadow-sm">

                    <img src="https://cdn-icons-png.flaticon.com/512/194/194279.png"
                         class="img-fluid partner-logo"
                         style="height:80px;object-fit:contain;">

                    <h6 class="mt-3 fw-bold">
                        Pedigree
                    </h6>

                </div>

            </div>

            <div class="col-6 col-lg-2">

                <div class="bg-white rounded-5 p-4 shadow-sm">

                    <img src="https://cdn-icons-png.flaticon.com/512/3069/3069172.png"
                         class="img-fluid partner-logo"
                         style="height:80px;object-fit:contain;">

                    <h6 class="mt-3 fw-bold">
                        WWF
                    </h6>

                </div>

            </div>

            <div class="col-6 col-lg-2">

                <div class="bg-white rounded-5 p-4 shadow-sm">

                    <img src="https://cdn-icons-png.flaticon.com/512/2138/2138440.png"
                         class="img-fluid partner-logo"
                         style="height:80px;object-fit:contain;">

                    <h6 class="mt-3 fw-bold">
                        Animal Care
                    </h6>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- TESTIMONI -->

<section class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="display-5 fw-bold">
                Cerita Sukses
            </h2>

            <p class="text-muted">
                Kisah bahagia bersama keluarga baru.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-lg-4">

                <div class="testimonial-card h-100">

                    <div class="d-flex align-items-center gap-3 mb-4">

                        <img src="https://randomuser.me/api/portraits/women/44.jpg"
                             class="testimonial-img">

                        <div>

                            <h5 class="fw-bold mb-0">
                                Jovanka
                            </h5>

                            <small class="text-muted">
                                Jakarta
                            </small>

                        </div>

                    </div>

                    <p class="text-muted">

                        “Milo sekarang jadi sahabat terbaik
                        anak saya.”

                    </p>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="testimonial-card h-100">

                    <div class="d-flex align-items-center gap-3 mb-4">

                        <img src="https://randomuser.me/api/portraits/men/32.jpg"
                             class="testimonial-img">

                        <div>

                            <h5 class="fw-bold mb-0">
                                Rizky
                            </h5>

                            <small class="text-muted">
                                Bandung
                            </small>

                        </div>

                    </div>

                    <p class="text-muted">

                        “Saya menemukan kucing terlantar
                        dan sekarang dia jadi keluarga baru.”

                    </p>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="testimonial-card h-100">

                    <div class="d-flex align-items-center gap-3 mb-4">

                        <img src="https://randomuser.me/api/portraits/women/68.jpg"
                             class="testimonial-img">

                        <div>

                            <h5 class="fw-bold mb-0">
                                Celine
                            </h5>

                            <small class="text-muted">
                                Surabaya
                            </small>

                        </div>

                    </div>

                    <p class="text-muted">

                        “Animals Aid membantu saya
                        menemukan shelter terpercaya.”

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection