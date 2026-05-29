@extends('layouts.app')

@section('content')

<h1 class="h3 mb-4 text-gray-800">
    Data Buku
</h1>

<div class="d-flex justify-content-between mb-3">

    {{-- Tombol tambah hanya admin --}}
    @if(auth()->user()->role == 'admin')

    <a href="/buku/create"
        class="btn btn-primary">

        Tambah Buku

    </a>

    @endif

</div>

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
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Stok</th>

                    {{-- Kolom aksi hanya admin --}}
                    @if(auth()->user()->role == 'admin')
                    <th>Aksi</th>
                    @endif

                </tr>
            </thead>

            <tbody>

                @foreach($buku as $item)

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->penulis }}</td>
                    <td>{{ $item->penerbit }}</td>
                    <td>{{ $item->tahun_terbit }}</td>
                    <td>{{ $item->stok }}</td>

                    {{-- Tombol edit hapus hanya admin --}}
                    @if(auth()->user()->role == 'admin')

                    <td>

                        <a href="/buku/{{ $item->id }}/edit"
                            class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <form action="/buku/{{ $item->id }}"
                            method="POST"
                            style="display:inline;">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">

                                Hapus

                            </button>

                        </form>

                    </td>

                    @endif

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>
</div>

@endsection