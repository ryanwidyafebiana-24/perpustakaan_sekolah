@extends('layouts.app')

@section('content')

<h1 class="h3 mb-4 text-gray-800">
    Data Anggota
</h1>

<a href="/anggota/create" class="btn btn-primary mb-3">
    Tambah Anggota
</a>

@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

<div class="card shadow mb-4">

    <div class="card-body">

        <table class="table table-bordered">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Alamat</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                @foreach($anggota as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $item->nama }}</td>

                    <td>{{ $item->kelas }}</td>

                    <td>{{ $item->alamat }}</td>

                    <td>

                        <a href="/anggota/{{ $item->id }}/edit"
                            class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <form action="/anggota/{{ $item->id }}"
                            method="POST"
                            style="display:inline;">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection