@extends('layouts.app')

@section('content')

<h1 class="h3 mb-4 text-gray-800">
    Tambah Anggota
</h1>

<div class="card shadow">

    <div class="card-body">

        <form action="/anggota" method="POST">

            @csrf

            <div class="mb-3">

                <label>Nama</label>

                <input type="text"
                    name="nama"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Kelas</label>

                <select name="kelas" class="form-control">

                    <option value="">-- Pilih Kelas --</option>

                    <option value="X">X</option>

                    <option value="XI">XI</option>

                    <option value="XII">XII</option>

                </select>

            </div>

            <div class="mb-3">

                <label>Alamat</label>

                <textarea name="alamat"
                    class="form-control"></textarea>

            </div>

            <button class="btn btn-primary">

                Simpan

            </button>

        </form>

    </div>

</div>

@endsection