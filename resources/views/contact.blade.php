{{-- resources/views/contact.blade.php --}}

@extends('layouts.app')

@section('content')

<style>

    body{
        background:#f8fafc;
        overflow-x:hidden;
    }

    /* HERO */

    .contact-hero{
        padding-top:170px;
        padding-bottom:90px;

        background:
        linear-gradient(135deg,#4338ca 0%,#6d28d9 100%);

        position:relative;

        overflow:hidden;
    }

    .contact-hero::before{
        content:'';
        position:absolute;
        width:500px;
        height:500px;
        background:rgba(255,255,255,.08);
        border-radius:50%;
        top:-180px;
        right:-120px;
        filter:blur(40px);
    }

    .contact-title{
        font-size:4rem;
        font-weight:800;
        color:white;
    }

    .contact-subtitle{
        color:rgba(255,255,255,.85);
        font-size:1.15rem;
        line-height:1.8;
    }

    /* CONTACT SECTION */

    .contact-section{
        margin-top:-50px;
        position:relative;
        z-index:10;
        padding-bottom:100px;
    }

    .glass-card{
        background:rgba(255,255,255,.75);

        backdrop-filter:blur(20px);

        border:1px solid rgba(255,255,255,.3);

        border-radius:35px;

        padding:35px;

        box-shadow:
        0 15px 40px rgba(0,0,0,.06);
    }

    .info-card{
        background:white;
        border-radius:28px;
        padding:28px;
        margin-bottom:25px;
        box-shadow:0 10px 30px rgba(0,0,0,.05);
    }

    .info-icon{
        width:60px;
        height:60px;

        border-radius:18px;

        display:flex;
        align-items:center;
        justify-content:center;

        font-size:28px;

        margin-bottom:18px;
    }

    .orange{
        background:#fff7ed;
        color:#ea580c;
    }

    .purple{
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
        box-shadow:0 15px 40px rgba(0,0,0,.06);
    }

    .form-control,
    .form-select{
        border:none;
        background:#f8fafc;
        border-radius:22px;
        padding:18px 20px;
        margin-bottom:20px;
        box-shadow:none !important;
    }

    .form-control:focus,
    .form-select:focus{
        background:white;
        border:2px solid #6366f1;
        outline:none;
        box-shadow:0 0 0 4px rgba(99,102,241,.1) !important;
    }

    .send-btn{
        background:#facc15;
        color:black;
        border:none;
        border-radius:50px;
        padding:18px 32px;
        font-weight:700;
        transition:.3s;
    }

    .send-btn:hover{
        background:#fde047;
        transform:translateY(-3px);
    }

    /* QUICK ACTION */

    .quick-btn{
        border-radius:25px;
        padding:18px 24px;
        color:white;
        font-weight:700;
        text-decoration:none;
        display:flex;
        align-items:center;
        justify-content:center;
        gap:10px;
        transition:.3s;
    }

    .quick-btn:hover{
        transform:translateY(-4px);
        color:white;
    }

    .wa-btn{
        background:#22c55e;
    }

    .telegram-btn{
        background:#0ea5e9;
    }

    /* FAQ */

    .faq-section{
        padding:100px 0;
    }

    .faq-card{
        background:white;
        border-radius:25px;
        padding:25px 30px;
        margin-bottom:20px;
        box-shadow:0 10px 30px rgba(0,0,0,.05);
    }

    .faq-question{
        font-weight:700;
        color:#312e81;
        margin-bottom:10px;
    }

    .faq-answer{
        color:#64748b;
        line-height:1.8;
    }

    /* SOCIAL */

    .social-section{
        padding-bottom:100px;
    }

    .social-card{
        background:white;
        border-radius:30px;
        padding:30px;
        text-align:center;
        box-shadow:0 10px 30px rgba(0,0,0,.05);
        transition:.3s;
    }

    .social-card:hover{
        transform:translateY(-6px);
    }

    .social-icon{
        font-size:42px;
        margin-bottom:15px;
    }

    /* MAP */

    .map-section{
        padding-top:60px;
        padding-bottom:120px;
    }

    .map-frame{
        width:100%;
        height:450px;
        border:none;
        border-radius:35px;
        filter:grayscale(100%);
        box-shadow:0 15px 40px rgba(0,0,0,.06);
    }

    /* TRUST */

    .trust-title{
        color:#64748b;
        margin-bottom:50px;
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

<section class="contact-hero">

    <div class="container text-center">

        <h1 class="contact-title mb-4">

            Kontak Kami

        </h1>

        <p class="contact-subtitle">

            Tim Animals Aid siap membantu laporan,
            adopsi, donasi, dan pertanyaan lainnya.

        </p>

    </div>

</section>

<!-- CONTACT -->

<section class="contact-section">

    <div class="container">

        <div class="row g-5 align-items-start">

            <!-- LEFT -->

            <div class="col-lg-5">

                <div class="glass-card">

                    <!-- CARD 1 -->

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

                    <!-- CARD 2 -->

                    <div class="info-card">

                        <div class="info-icon purple">
                            📍
                        </div>

                        <h4 class="fw-bold">

                            Pusat Shelter

                        </h4>

                        <p class="text-muted mb-1">

                            Pontianak Barat,
                            Kalimantan Barat

                        </p>

                        <small class="text-muted">

                            Senin - Sabtu,
                            09.00 - 17.00 WIB

                        </small>

                    </div>

                    <!-- CARD 3 -->

                    <div class="info-card">

                        <div class="info-icon green">
                            ✉️
                        </div>

                        <h4 class="fw-bold">

                            Surel Dukungan

                        </h4>

                        <p class="text-muted mb-2">

                            support@animalsaid.com

                        </p>

                        <small class="text-success">

                            ✅ Rata-rata balas:
                            15 menit

                        </small>

                    </div>

                    <!-- QUICK BUTTON -->

                    <div class="d-grid gap-3 mt-4">

                        <a href="#"
                           class="quick-btn wa-btn">

                            💬 Chat via WhatsApp

                        </a>

                        <a href="#"
                           class="quick-btn telegram-btn">

                            ✈️ Telegram / Live Chat

                        </a>

                    </div>

                </div>

            </div>

            <!-- RIGHT -->

            <div class="col-lg-7">

                <div class="contact-form">

                    <h2 class="fw-bold mb-4">

                        Kirim Pesan

                    </h2>

                    <input type="text"
                           class="form-control focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                           placeholder="Nama Lengkap">

                    <input type="email"
                           class="form-control focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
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

                    <textarea rows="5"
                              class="form-control focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                              placeholder="Tulis pesan..."></textarea>

                    <button class="send-btn mt-3">

                        Kirim Pesan

                    </button>

                    <div class="mt-4">

                        <small class="text-muted">

                            🕒 Jam sibuk operasional:
                            13.00 - 15.00 WIB

                        </small>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- FAQ -->

<section class="faq-section">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">

                Pertanyaan Umum

            </h2>

            <p class="text-muted">

                Jawaban cepat untuk pertanyaan yang
                paling sering ditanyakan.

            </p>

        </div>

        <div class="faq-card">

            <div class="faq-question">

                ❓ Bagaimana melaporkan hewan terlantar?

            </div>

            <div class="faq-answer">

                Klik menu “Lapor Hewan” lalu isi lokasi,
                foto, dan kondisi hewan.

            </div>

        </div>

        <div class="faq-card">

            <div class="faq-question">

                ❓ Apakah adopsi dikenakan biaya?

            </div>

            <div class="faq-answer">

                Tidak ada biaya besar.
                Hanya biaya vaksin atau administrasi.

            </div>

        </div>

        <div class="faq-card">

            <div class="faq-question">

                ❓ Bagaimana memastikan donasi tersalurkan?

            </div>

            <div class="faq-answer">

                Semua donasi dicatat dan dilaporkan
                secara transparan melalui aplikasi.

            </div>

        </div>

    </div>

</section>

<!-- SOCIAL -->

<section class="social-section">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">

                Ikuti Keseharian Hewan Kami

            </h2>

            <p class="text-muted">

                Lihat cerita penyelamatan terbaru
                di media sosial resmi Animals Aid.

            </p>

        </div>

        <div class="row g-4">

            <div class="col-lg-3">

                <div class="social-card">

                    <div class="social-icon">
                        📸
                    </div>

                    <h5 class="fw-bold">
                        Instagram
                    </h5>

                    <p class="text-muted mb-0">
                        @animalsaid.id
                    </p>

                </div>

            </div>

            <div class="col-lg-3">

                <div class="social-card">

                    <div class="social-icon">
                        🎵
                    </div>

                    <h5 class="fw-bold">
                        TikTok
                    </h5>

                    <p class="text-muted mb-0">
                        @animalsaid.id
                    </p>

                </div>

            </div>

            <div class="col-lg-3">

                <div class="social-card">

                    <div class="social-icon">
                        ▶️
                    </div>

                    <h5 class="fw-bold">
                        YouTube
                    </h5>

                    <p class="text-muted mb-0">
                        Animals Aid TV
                    </p>

                </div>

            </div>

            <div class="col-lg-3">

                <div class="social-card">

                    <div class="social-icon">
                        💼
                    </div>

                    <h5 class="fw-bold">
                        LinkedIn
                    </h5>

                    <p class="text-muted mb-0">
                        Animals Aid
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- TRUST -->

<section class="pb-5">

    <div class="container text-center">

        <h5 class="trust-title">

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

<!-- MAP -->

<section class="map-section">

    <div class="container">

        <iframe
            class="map-frame"
            src="https://maps.google.com/maps?q=Pontianak&t=&z=13&ie=UTF8&iwloc=&output=embed">
        </iframe>

    </div>

</section>

@endsection