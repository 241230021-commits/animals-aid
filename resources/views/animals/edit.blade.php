@extends('app')

@section('content')

<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">

<h1 class="text-2xl font-bold mb-5">

    Edit Hewan

</h1>

<form action="/animals/{{ $animal->id }}" method="POST">

@csrf
@method('PUT')

<input type="text"
name="nama"
value="{{ $animal->nama }}"
class="border p-3 w-full mb-3 rounded">

<input type="text"
name="jenis"
value="{{ $animal->jenis }}"
class="border p-3 w-full mb-3 rounded">

<input type="number"
name="umur"
value="{{ $animal->umur }}"
class="border p-3 w-full mb-3 rounded">

<textarea
name="kondisi"
class="border p-3 w-full mb-3 rounded">{{ $animal->kondisi }}</textarea>

<input type="text"
name="lokasi"
value="{{ $animal->lokasi }}"
class="border p-3 w-full mb-3 rounded">

<input type="text"
name="status"
value="{{ $animal->status }}"
class="border p-3 w-full mb-3 rounded">

<button class="bg-blue-500 text-white px-5 py-2 rounded">

    Update

</button>

</form>

</div>

@endsection