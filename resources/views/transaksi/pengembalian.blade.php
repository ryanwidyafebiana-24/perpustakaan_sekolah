@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="h3 mb-4 text-gray-800">Pengembalian Buku</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <form method="POST" action="{{ route('pengembalian.cari') }}">
                @csrf
                <div class="mb-3">
                    <label>Masukkan Kode Peminjaman</label>
                    <input type="text" name="kode" class="form-control" placeholder="Contoh: PJM-20250519-1234" required>
                </div>
                <button type="submit" class="btn btn-info">Cari</button>
            </form>
        </div>
    </div>
</div>
@endsection