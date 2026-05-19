{{-- resources/views/help.blade.php --}}

@extends('layouts.app')

@section('content')

<style>

    body{
        background:#f8fafc;
        overflow-x:hidden;
    }

    .help-hero{
        padding-top:170px;
        padding-bottom:120px;

        background:
        linear-gradient(135deg,#4338ca 0%,#6d28d9 100%);

        position:relative;

        overflow:hidden;
    }

    .help-hero::before{
        content:'';
        position:absolute;
        width:500px;
        height:500px;
        background:rgba(255,255,255,.08);
        border-radius:50%;
        top:-150px;
        right:-120px;
        filter:blur(40px);
    }

    .help-title{
        font-size:4rem;
        font-weight:800;
        color:white;
    }

    .help-subtitle{
        color:rgba(255,255,255,.8);
        font-size:1.15rem;
        line-height:1.8;
    }

    /* BENTO */

    .bento-grid{
        margin-top:-80px;
        position:relative;
        z-index:10;
    }

    .glass-card{
        background:rgba(255,255,255,.75);

        backdrop-filter:blur(20px);

        border:1px solid rgba(255,255,255,.4);

        border-radius:35px;

        padding:40px;

        box-shadow:
        0 15px 50px rgba(0,0,0,.06);

        transition:.4s;
    }

    .glass-card:hover{
        transform:translateY(-8px);
    }

    .main-card{
        min-height:500px;
    }

    .small-card{
        min-height:240px;
    }

    .step-box{
        display:flex;
        align-items:flex-start;
        gap:20px;
        margin-bottom:35px;
    }

    .step-icon{
        width:65px;
        height:65px;
        border-radius:20px;

        background:#eef2ff;

        display:flex;
        align-items:center;
        justify-content:center;

        font-size:28px;
        flex-shrink:0;
    }

    .step-line{
        border-left:2px dashed #c7d2fe;
        margin-left:31px;
        height:40px;
    }

    .price-card{
        background:white;
        border-radius:25px;
        padding:25px;
        margin-bottom:20px;
        box-shadow:0 10px 25px rgba(0,0,0,.05);
    }

    .price-title{
        font-weight:700;
        font-size:1.1rem;
    }

    .price-value{
        font-size:2rem;
        font-weight:800;
        color:#4338ca;
    }

    .outline-btn{
        border:2px solid #c7d2fe;
        color:#4338ca;
        border-radius:50px;
        padding:14px 25px;
        font-weight:700;
        background:white;
        transition:.3s;
    }

    .outline-btn:hover{
        background:#4338ca;
        color:white;
    }

    .join-btn{
        background:#facc15;
        border:none;
        border-radius:50px;
        padding:16px 28px;
        font-weight:700;
        transition:.3s;
    }

    .join-btn:hover{
        background:#fde047;
        transform:translateY(-3px);
    }

    .volunteer-img{
        width:100%;
        height:220px;
        object-fit:cover;
        border-radius:25px;
        margin-bottom:20px;
    }

    .benefit{
        background:#ecfdf5;
        color:#047857;
        padding:10px 16px;
        border-radius:50px;
        display:inline-block;
        margin:5px;
        font-size:14px;
        font-weight:600;
    }

    /* CONTACT */

    .contact-section{
        padding:120px 0;
    }

    .info-card{
        background:rgba(255,255,255,.75);

        backdrop-filter:blur(20px);

        border-radius:30px;

        padding:30px;

        margin-bottom:25px;

        box-shadow:
        0 10px 35px rgba(0,0,0,.05);
    }

    .info-icon{
        width:60px;
        height:60px;

        border-radius:20px;

        display:flex;
        align-items:center;
        justify-content:center;

        font-size:28px;

        margin-bottom:20px;
    }

    .orange{
        background:#fff7ed;
        color:#ea580c;
    }

    .blue{
        background:#eef2ff;
        color:#4338ca;
    }

    .green{
        background:#ecfdf5;
        color:#059669;
    }

    /* FORM */

    .contact-form{
        background:white;
        border-radius:35px;
        padding:45px;
        box-shadow:0 15px 45px rgba(0,0,0,.06);
    }

    .form-control,
    .form-select{
        border:none;
        border-radius:20px;
        padding:18px 20px;
        background:#f8fafc;
        margin-bottom:20px;
        box-shadow:none !important;
    }

    .form-control:focus,
    .form-select:focus{
        border:2px solid #6366f1;
        background:white;
    }

    .send-btn{
        background:#facc15;
        border:none;
        padding:18px 30px;
        border-radius:50px;
        font-weight:700;
        transition:.3s;
    }

    .send-btn:hover{
        background:#fde047;
        transform:translateY(-3px);
    }

    /* TRUST */

    .trust-section{
        padding-bottom:100px;
    }

    .partner-logo{
        opacity:.6;
        filter:grayscale(100%);
        transition:.3s;
    }

    .partner-logo:hover{
        opacity:1;
        filter:none;
        transform:scale(1.05);
    }

</style>

<!-- HERO -->

<section class="help-hero">

    <div class="container text-center">

        <h1 class="help-title mb-4">

            Cara Membantu Hewan

        </h1>

        <p class="help-subtitle">

            Jadilah bagian dari gerakan penyelamatan hewan
            terlantar bersama Animals Aid.

        </p>

    </div>

</section>

<!-- BENTO GRID -->

<section class="bento-grid">

    <div class="container">

        <div class="row g-4">

            <!-- ADOPSI -->

            <div class="col-lg-8">

                <div class="glass-card main-card">

                    <h2 class="fw-bold mb-5">

                        🐾 Adopsi Langsung

                    </h2>

                    <div class="step-box">

                        <div class="step-icon">
                            🔍
                        </div>

                        <div>

                            <h5 class="fw-bold">
                                Pilih Hewan
                            </h5>

                            <p class="text-muted">
                                Temukan hewan yang cocok
                                untuk menjadi sahabat baru.
                            </p>

                        </div>

                    </div>

                    <div class="step-line"></div>

                    <div class="step-box">

                        <div class="step-icon">
                            📄
                        </div>

                        <div>

                            <h5 class="fw-bold">
                                Isi Formulir
                            </h5>

                            <p class="text-muted">
                                Tim kami akan melakukan
                                verifikasi singkat.
                            </p>

                        </div>

                    </div>

                    <div class="step-line"></div>

                    <div class="step-box">

                        <div class="step-icon">
                            🏡
                        </div>

                        <div>

                            <h5 class="fw-bold">
                                Penjemputan
                            </h5>

                            <p class="text-muted">
                                Hewan siap bertemu
                                keluarga barunya.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <!-- DONASI -->

            <div class="col-lg-4">

                <div class="glass-card small-card">

                    <h3 class="fw-bold mb-4">

                        🍖 Donasi Pakan

                    </h3>

                    <div class="price-card">

                        <div class="price-title">

                            Paket Snack

                        </div>

                        <div class="price-value">

                            Rp25K

                        </div>

                        <small class="text-muted">

                            Camilan mingguan kucing.

                        </small>

                    </div>

                    <div class="price-card">

                        <div class="price-title">

                            Paket Medis

                        </div>

                        <div class="price-value">

                            Rp75K

                        </div>

                        <small class="text-muted">

                            Bantuan vaksin & vitamin.

                        </small>

                    </div>

                    <button class="outline-btn w-100 mt-3">

                        Pilih Nominal Lain

                    </button>

                </div>

            </div>

            <!-- RELAWAN -->

            <div class="col-lg-12">

                <div class="glass-card">

                    <div class="row align-items-center g-5">

                        <div class="col-lg-6">

                            <img src="https://images.unsplash.com/photo-1517849845537-4d257902454a?q=80&w=1200"
                                 class="volunteer-img">

                        </div>

                        <div class="col-lg-6">

                            <h2 class="fw-bold mb-4">

                                🤝 Menjadi Relawan

                            </h2>

                            <p class="text-muted mb-4">

                                Bergabung bersama komunitas
                                penyayang hewan dan bantu
                                penyelamatan secara langsung.

                            </p>

                            <div class="mb-4">

                                <span class="benefit">
                                    ✔ Pelatihan Rescue
                                </span>

                                <span class="benefit">
                                    ✔ Komunitas Aktif
                                </span>

                                <span class="benefit">
                                    ✔ Sertifikat Volunteer
                                </span>

                            </div>

                            <button class="join-btn">

                                Gabung Komunitas

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- CONTACT -->

<section class="contact-section">

    <div class="container">

        <div class="row g-5 align-items-start">

            <!-- LEFT -->

            <div class="col-lg-5">

                <div class="info-card">

                    <div class="info-icon orange">
                        🚨
                    </div>

                    <h4 class="fw-bold">

                        Emergency Rescue

                    </h4>

                    <p class="text-muted mb-1">

                        +62 812 0000 1122

                    </p>

                    <small class="text-danger">

                        Layanan 24 Jam

                    </small>

                </div>

                <div class="info-card">

                    <div class="info-icon blue">
                        📍
                    </div>

                    <h4 class="fw-bold">

                        Pusat Shelter

                    </h4>

                    <p class="text-muted mb-1">

                        Pontianak Barat, Kalimantan Barat

                    </p>

                    <small class="text-muted">

                        Senin - Sabtu • 09.00 - 17.00 WIB

                    </small>

                </div>

                <div class="info-card">

                    <div class="info-icon green">
                        ✉️
                    </div>

                    <h4 class="fw-bold">

                        Surel Dukungan

                    </h4>

                    <p class="text-muted">

                        support@animalsaid.com

                    </p>

                </div>

            </div>

            <!-- RIGHT -->

            <div class="col-lg-7">

                <div class="contact-form">

                    <h2 class="fw-bold mb-4">

                        Kirim Pesan

                    </h2>

                    <input type="text"
                           class="form-control"
                           placeholder="Nama Lengkap">

                    <input type="email"
                           class="form-control"
                           placeholder="Alamat Email">

                    <select class="form-select">

                        <option>
                            Pilih Keperluan
                        </option>

                        <option>
                            Adopsi
                        </option>

                        <option>
                            Donasi
                        </option>

                        <option>
                            Kemitraan
                        </option>

                        <option>
                            Masalah Aplikasi
                        </option>

                    </select>

                    <textarea rows="6"
                              class="form-control"
                              placeholder="Tulis pesan..."></textarea>

                    <button class="send-btn mt-3">

                        Kirim Pesan

                    </button>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- TRUST -->

<section class="trust-section">

    <div class="container text-center">

        <h5 class="text-muted mb-5">

            Didukung oleh Jaringan Shelter & Medis Tepercaya

        </h5>

        <div class="row justify-content-center align-items-center g-5">

            <div class="col-6 col-lg-2">

                <img src="https://cdn-icons-png.flaticon.com/512/616/616408.png"
                     class="img-fluid partner-logo"
                     style="height:70px;object-fit:contain;">

            </div>

            <div class="col-6 col-lg-2">

                <img src="https://cdn-icons-png.flaticon.com/512/194/194279.png"
                     class="img-fluid partner-logo"
                     style="height:70px;object-fit:contain;">

            </div>

            <div class="col-6 col-lg-2">

                <img src="https://cdn-icons-png.flaticon.com/512/3069/3069172.png"
                     class="img-fluid partner-logo"
                     style="height:70px;object-fit:contain;">

            </div>

            <div class="col-6 col-lg-2">

                <img src="https://cdn-icons-png.flaticon.com/512/2138/2138440.png"
                     class="img-fluid partner-logo"
                     style="height:70px;object-fit:contain;">

            </div>

        </div>

    </div>

</section>

@endsection