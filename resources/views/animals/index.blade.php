{{-- resources/views/animals/index.blade.php --}}

@extends('layouts.app')

@section('content')

<style>

    body{
        background:#f8fafc;
    }

    .page-header{
        padding-top:170px;
        padding-bottom:70px;
        background:linear-gradient(135deg,#4338ca,#7c3aed);
        color:white;
    }

    .filter-card{
        background:white;
        border-radius:30px;
        padding:30px;
        box-shadow:0 10px 40px rgba(0,0,0,.06);
        position:sticky;
        top:120px;
    }

    .filter-title{
        font-weight:700;
        margin-bottom:20px;
        color:#312e81;
    }

    .filter-pill{
        display:inline-block;
        padding:10px 18px;
        border-radius:50px;
        background:#eef2ff;
        color:#4338ca;
        margin:5px;
        font-size:14px;
        font-weight:600;
        cursor:pointer;
        transition:.3s;
    }

    .filter-pill:hover{
        background:#4338ca;
        color:white;
    }

    .animal-card{
        background:white;
        border-radius:32px;
        overflow:hidden;
        position:relative;
        box-shadow:0 15px 40px rgba(0,0,0,.06);
        transition:.4s;
    }

    .animal-card:hover{
        transform:translateY(-10px);
    }

    .animal-image-wrapper{
        overflow:hidden;
        position:relative;
    }

    .animal-image{
        width:100%;
        height:320px;
        object-fit:cover;
        transition:.5s;
    }

    .animal-card:hover .animal-image{
        transform:scale(1.05);
    }

    .overlay-btn{
        position:absolute;
        bottom:20px;
        left:50%;
        transform:translateX(-50%);
        opacity:0;
        transition:.4s;
    }

    .animal-card:hover .overlay-btn{
        opacity:1;
    }

    .status-badge{
        position:absolute;
        top:20px;
        left:20px;
        padding:10px 18px;
        border-radius:50px;
        font-size:13px;
        font-weight:700;
        z-index:5;
    }

    .badge-red{
        background:#fee2e2;
        color:#dc2626;
    }

    .badge-green{
        background:#dcfce7;
        color:#15803d;
    }

    .favorite-btn{
        position:absolute;
        top:20px;
        right:20px;
        width:45px;
        height:45px;
        border-radius:50%;
        background:rgba(255,255,255,.85);
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:20px;
        z-index:5;
    }

    .tag{
        display:inline-block;
        background:#f3f4f6;
        padding:7px 15px;
        border-radius:50px;
        font-size:13px;
        margin:4px;
    }

    .premium-btn{
        background:#facc15;
        border:none;
        padding:14px 28px;
        border-radius:50px;
        font-weight:700;
        transition:.3s;
    }

    .premium-btn:hover{
        transform:translateY(-3px);
        background:#fde047;
    }

</style>

<!-- HEADER -->

<section class="page-header">

    <div class="container text-center">

        <h1 class="display-3 fw-bold mb-4">

            Temukan Sahabat Baru

        </h1>

        <p class="fs-5 text-white-50">

            Jelajahi hewan yang membutuhkan rumah dan kasih sayang.

        </p>

    </div>

</section>

<!-- CONTENT -->

<section class="py-5">

    <div class="container">

        <div class="row g-5">

            <!-- FILTER -->

            <div class="col-lg-3">

                <div class="filter-card">

                    <h5 class="filter-title">
                        Jenis Hewan
                    </h5>

                    <div class="mb-4">

                        <span class="filter-pill">
                            🐶 Anjing
                        </span>

                        <span class="filter-pill">
                            🐱 Kucing
                        </span>

                        <span class="filter-pill">
                            🐰 Kelinci
                        </span>

                    </div>

                    <h5 class="filter-title">
                        Lokasi
                    </h5>

                    <div class="mb-4">

                        <span class="filter-pill">
                            Jakarta
                        </span>

                        <span class="filter-pill">
                            Bandung
                        </span>

                        <span class="filter-pill">
                            Surabaya
                        </span>

                    </div>

                    <h5 class="filter-title">
                        Umur
                    </h5>

                    <div>

                        <span class="filter-pill">
                            Bayi
                        </span>

                        <span class="filter-pill">
                            Muda
                        </span>

                        <span class="filter-pill">
                            Dewasa
                        </span>

                    </div>

                </div>

            </div>

            <!-- GRID -->

            <div class="col-lg-9">

                <div class="row g-4">

                    <!-- CARD 1 -->

                    <div class="col-lg-6">

                        <div class="animal-card">

                            <span class="status-badge badge-red">
                                🚨 Butuh Segera
                            </span>

                            <div class="favorite-btn">
                                ❤️
                            </div>

                            <div class="animal-image-wrapper">

                                <img src="https://images.unsplash.com/photo-1517849845537-4d257902454a?q=80&w=1200"
                                     class="animal-image">

                                <div class="overlay-btn">

                                    <button class="premium-btn">

                                        Detail Hewan

                                    </button>

                                </div>

                            </div>

                            <div class="p-4">

                                <h3 class="fw-bold">
                                    Milo
                                </h3>

                                <p class="text-muted">
                                    Anjing • Pontianak
                                </p>

                                <div>

                                    <span class="tag">
                                        Friendly
                                    </span>

                                    <span class="tag">
                                        Vaksin
                                    </span>

                                    <span class="tag">
                                        Sehat
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- CARD 2 -->

                    <div class="col-lg-6">

                        <div class="animal-card">

                            <span class="status-badge badge-green">
                                🏡 Siap Diadopsi
                            </span>

                            <div class="favorite-btn">
                                ❤️
                            </div>

                            <div class="animal-image-wrapper">

                                <img src="https://images.unsplash.com/photo-1519052537078-e6302a4968d4?q=80&w=1200"
                                     class="animal-image">

                                <div class="overlay-btn">

                                    <button class="premium-btn">

                                        Detail Hewan

                                    </button>

                                </div>

                            </div>

                            <div class="p-4">

                                <h3 class="fw-bold">
                                    Luna
                                </h3>

                                <p class="text-muted">
                                    Kucing • Jakarta
                                </p>

                                <div>

                                    <span class="tag">
                                        Manja
                                    </span>

                                    <span class="tag">
                                        Betina
                                    </span>

                                    <span class="tag">
                                        Sehat
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- CARD 3 -->

                    <div class="col-lg-6">

                        <div class="animal-card">

                            <span class="status-badge badge-green">
                                🏡 Siap Diadopsi
                            </span>

                            <div class="favorite-btn">
                                ❤️
                            </div>

                            <div class="animal-image-wrapper">

                                <img src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?q=80&w=1200"
                                     class="animal-image">

                                <div class="overlay-btn">

                                    <button class="premium-btn">

                                        Detail Hewan

                                    </button>

                                </div>

                            </div>

                            <div class="p-4">

                                <h3 class="fw-bold">
                                    Brownie
                                </h3>

                                <p class="text-muted">
                                    Anjing • Bandung
                                </p>

                                <div>

                                    <span class="tag">
                                        Aktif
                                    </span>

                                    <span class="tag">
                                        Ramah
                                    </span>

                                    <span class="tag">
                                        Dewasa
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- CARD 4 -->

                    <div class="col-lg-6">

                        <div class="animal-card">

                            <span class="status-badge badge-red">
                                🚨 Butuh Segera
                            </span>

                            <div class="favorite-btn">
                                ❤️
                            </div>

                            <div class="animal-image-wrapper">

                                <img src="https://images.unsplash.com/photo-1518791841217-8f162f1e1131?q=80&w=1200"
                                     class="animal-image">

                                <div class="overlay-btn">

                                    <button class="premium-btn">

                                        Detail Hewan

                                    </button>

                                </div>

                            </div>

                            <div class="p-4">

                                <h3 class="fw-bold">
                                    Snowy
                                </h3>

                                <p class="text-muted">
                                    Kucing • Surabaya
                                </p>

                                <div>

                                    <span class="tag">
                                        Lucu
                                    </span>

                                    <span class="tag">
                                        Bayi
                                    </span>

                                    <span class="tag">
                                        Vaksin
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection