@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="h3 mb-4 text-gray-800">Detail Peminjaman</h1>

    <div class="card shadow">
        <div class="card-body">
            <h5>Kode: {{ $transaksi->kode_peminjaman }}</h5>
            <hr>
            <p><strong>Buku:</strong> {{ $transaksi->buku->judul }}</p>
            <p><strong>ID Anggota:</strong> {{ $transaksi->anggota_id }}</p>
            <p><strong>Jumlah Pinjam:</strong> {{ $transaksi->jumlah_pinjam }}</p>
            <p><strong>Tanggal Pinjam:</strong> {{ $transaksi->tanggal_pinjam }}</p>
            <p><strong>Jatuh Tempo:</strong> {{ $transaksi->tanggal_jatuh_tempo }}</p>
            
            <form method="POST" action="{{ route('kembalikan.proses', $transaksi->id) }}">
                @csrf
                <button type="submit" class="btn btn-success">Kembalikan Buku</button>
            </form>
        </div>
    </div>
</div>
@endsection