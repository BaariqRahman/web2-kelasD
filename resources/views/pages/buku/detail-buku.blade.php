@extends('layouts.template')

@section('content')
    <div class="container mt-3">
        <h1>Detail Buku</h1>

        <div class="card">
            <div class="card-header">
                <strong>Detail Buku</strong>
            </div>
            <div class="card-body">
                <p><strong>Kode Buku:</strong> {{ $detailBuku->kode_buku }}</p>
                <p><strong>Judul Buku:</strong> {{ $detailBuku->judul }}</p>
                <p><strong>Penulis:</strong> {{ $detailBuku->penulis }}</p>
                <p><strong>Tahun Terbit:</strong> {{ $detailBuku->tahun_terbit }}</p>
                <p><strong>Harga:</strong> {{ $detailBuku->harga }}</p>
                <p><strong>Stok:</strong> {{ $detailBuku->stok }}</p>
            </div>
        </div>
    </div>
@endsection