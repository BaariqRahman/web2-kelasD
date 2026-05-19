@extends('layouts.template')

@section('content')
    <div class="container mt-3">
        <h1>Halaman Buku</h1>
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
    </div>
    <div class="card">
        <div class="card-body">
            <div class="input-group mb-3 d-flex justify-content-between align-items-center">
                <a href="{{route('form-create')}}" class="btn btn-primary">Tambah Data</a>
                <form class="d-flex align-items-center">
                    <select class="class="d-flex align-items-center name="perPage" onchange="this.form.submit()">
                        <option value="5" {{request('perPage') == 5 ? 'selected' : ''}}>5</option>
                        <option value="10" {{request('perPage') == 10 ? 'selected' : ''}}>10</option>
                        <option value="15" {{request('perPage') == 15 ? 'selected' : ''}}>15</option>
                        <option value="20" {{request('perPage') == 20 ? 'selected' : ''}}>20</option>
                    </select>
                        <div class="input-group mb-3">
                            <input name="keyword" type="text" class="form-control" placeholder="Cari data..">
                            <button type="submit" class="btn btn-succes">Cari</button>
                        </div>
                </form>
                
            </div>
        </div>


    </div>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">Judul Buku</th>
                <th scope="col">Penulis</th>
                <th scope="col">Tahun Terbit</th>
                <th scope="col">Harga</th>
                <th scope="col">Stok</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataBuku as $index => $buku)
                <tr>
                    <th scope="row" class="text-center">{{ $dataBuku->firstItem() + $index }}</th>
                    <td>{{ $buku->judul }}</td>
                    <td>{{ $buku->penulis }}</td>
                    <td>{{ $buku->tahun_terbit }}</td>
                    <td>{{ $buku->harga }}</td>
                    <td>{{ $buku->stok }}</td>
                    <td>
                        <form action="{{ route('delete-buku', ['id' => $buku->id]) }}" method="POST"
                            style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Apakah Anda Yakin ingin menghapus buku ini?')">Hapus</button>
                        </form>
                        <a href="{{ route('edit-buku', ['id' => $buku->id]) }}" class="btn btn-warning">Edit</a>
                        <a href="{{ route('detail-buku', ['id' => $buku->id]) }}" class="btn btn-info">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <span class="text-danger">data buku yang anda cari tidak ada</span>
                    </td>
                </tr>
            @endforelse

        </tbody>
    </table>
    {{ $dataBuku->links() }}
    </div>    
    </div>
@endsection