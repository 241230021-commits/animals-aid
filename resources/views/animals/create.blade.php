@extends('layouts.app')

@section('content')

<section class="py-5 mt-5">

    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="bg-white rounded-5 shadow-lg p-5">

                    <h1 class="fw-bold mb-4">
                        Lapor Hewan Terlantar
                    </h1>

                    <form action="{{ route('animals.store') }}"
                          method="POST">

                        @csrf

                        <div class="mb-4">

                            <label class="mb-2">
                                Nama Hewan
                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="name">

                        </div>

                        <div class="mb-4">

                            <label class="mb-2">
                                Jenis Hewan
                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="type">

                        </div>

                        <div class="mb-4">

                            <label class="mb-2">
                                Lokasi
                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="location">

                        </div>

                        <div class="mb-4">

                            <label class="mb-2">
                                Deskripsi
                            </label>

                            <textarea class="form-control"
                                      rows="5"
                                      name="description"></textarea>

                        </div>

                        <button class="btn btn-primary-custom">

                            Kirim Laporan

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection