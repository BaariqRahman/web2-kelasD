@extends('layouts.template')

@section('content')
    <div class="container mt-3">
        <h1> {{ isset($detailBuku) ? 'Edit' : 'Tambah' }} Buku</h1>

        <div class="card">
            <div class="card-header">
                <strong>Form {{ isset($detailBuku) ? 'Edit' : 'Tambah' }} Buku</strong>
            </div>
            <div class="card-body">
                <form method="POST"
                    action="{{ isset($detailBuku) ? route('update-buku', ['id' => $detailBuku->id]) : route('store') }}">
                    @csrf
                    @if (isset($detailBuku))
                        @method('PUT')
                    @endif
                    <div class="mb-3">
                        <label for="kode" class="form-label">Kode Buku</label>
                        <input type="text" class="form-control" name="kode_buku" id="kode"
                            value="{{ old('kode_buku', $detailBuku ?? '') }}">
                        @error('kode_buku')
                            <div class="form-text text-danger"> {{ $message }} </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Buku</label>
                        <input type="text" class="form-control" name="judul" id="judul"
                            value="{{ old('judul', $detailBuku ?? '') }}">
                        @error('judul')
                            <div class="form-text text-danger"> {{ $message }} </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="penulis" class="form-label">Penulis</label>
                        <input type="text" class="form-control" name="penulis" id="penulis"
                            value="{{ old('penulis', $detailBuku ?? '') }}">
                        @error('penulis')
                            <div class="form-text text-danger"> {{ $message }} </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                        <input type="text" class="form-control" name="tahun_terbit" id="tahun_terbit"
                            value="{{ old('tahun_terbit', $detailBuku ?? '') }} ">
                        @error('tahun_terbit')
                            <div class="form-text text-danger"> {{ $message }} </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga</label>
                        <input type="number" class="form-control" name="harga" id="harga"
                            value="{{ old('harga', $detailBuku ?? '') }}">
                        @error('harga')
                            <div class="form-text text-danger"> {{ $message }} </div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="stok" class="form-label">Stok</label>
                        <input type="number" class="form-control" name="stok" id="stok"
                            value="{{ old('stok', $detailBuku ?? '') }}">
                        @error('stok')
                            <div class="form-text text-danger"> {{ $message }} </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
@endsection