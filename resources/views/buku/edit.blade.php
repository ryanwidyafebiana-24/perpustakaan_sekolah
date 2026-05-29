@extends('layouts.app')

@section('content')

<h1 class="h3 mb-4 text-gray-800">
    Edit Buku
</h1>

<div class="card shadow">
    <div class="card-body">

        <form action="/buku/{{ $buku->id }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Judul</label>
                <input type="text"
                    name="judul"
                    value="{{ $buku->judul }}"
                    class="form-control">
            </div>

            <div class="mb-3">
                <label>Penulis</label>
                <input type="text"
                    name="penulis"
                    value="{{ $buku->penulis }}"
                    class="form-control">
            </div>

            <div class="mb-3">
                <label>Penerbit</label>
                <input type="text"
                    name="penerbit"
                    value="{{ $buku->penerbit }}"
                    class="form-control">
            </div>

            <div class="mb-3">
                <label>Tahun Terbit</label>
                <input type="number"
                    name="tahun_terbit"
                    value="{{ $buku->tahun_terbit }}"
                    class="form-control">
            </div>

            <div class="mb-3">
                <label>Stok</label>
                <input type="number"
                    name="stok"
                    value="{{ $buku->stok }}"
                    class="form-control">
            </div>

            <button class="btn btn-success">
                Update
            </button>

        </form>

    </div>
</div>

@endsection