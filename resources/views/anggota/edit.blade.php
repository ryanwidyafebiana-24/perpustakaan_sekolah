@extends('layouts.app')

@section('content')

<h1 class="h3 mb-4 text-gray-800">
    Edit Anggota
</h1>

<div class="card shadow">

    <div class="card-body">

        <form action="/anggota/{{ $anggota->id }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>Nama</label>

                <input type="text"
                    name="nama"
                    value="{{ $anggota->nama }}"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Kelas</label>

                <input type="text"
                    name="kelas"
                    value="{{ $anggota->kelas }}"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Alamat</label>

                <textarea name="alamat"
                    class="form-control">{{ $anggota->alamat }}</textarea>

            </div>

            <button class="btn btn-success">

                Update

            </button>

        </form>

    </div>

</div>

@endsection