<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Buku;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // menampilkan data
        // cara 1  query builder
        // $dataBuku = DB::table('table_buku')->get();
        // dd($dataBuku);

        // dd($request->keyword);

        $search = $request->keyword;

        // cara 2 pakai model ORM
        $perPage = $request->perParge ?? 5;
        $dataBuku = Buku::when($search, function($query, $search){
            return $query->where('judul', 'like', "%{$search}%")
                ->orWhere('penulis', 'like', "%{$search}%");

        })

        ->orderBy('id', 'desc')
        ->paginate($perPage)
        ->withQueryString();
        // ->get();

        return view('pages.buku.daftar-buku', compact('dataBuku'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.buku.form-buku');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
        [
            'kode_buku'    => 'required|unique:buku',
            'judul'        => 'required|min:5',
            'penulis'      => 'required|min:5',
            'tahun_terbit' => 'required|numeric',
            'harga'        => 'required|numeric',
            'stok'         => 'required|numeric',
        ],
        [
            'kode_buku.required'    => 'Kode buku wajib diisi',
            'kode_buku.unique'      => 'Kode buku sudah digunakan',
            'judul.required'        => 'Judul buku wajib diisi',
            'judul.min'             => 'Judul buku minimal 5 karakter',
            'penulis.required'      => 'Penulis buku wajib diisi',
            'penulis.min'           => 'Penulis buku minimal 5 karakter',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi',
            'tahun_terbit.numeric'  => 'Tahun terbit harus berupa angka',
            'harga.required'        => 'Harga buku wajib diisi',
            'harga.numeric'         => 'Harga buku harus berupa angka',
            'stok.required'         => 'Stok buku wajib diisi',
            'stok.numeric'          => 'Stok buku harus berupa angka',
        ]

        );
        $validated['kategori_id'] = 1;

        Buku::create($validated);
        return redirect()->route('buku')->with('success', 'Buku berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $detailBuku = Buku::findOrFail($id);
        // dd($detailBuku);
        return view('pages.buku.detail-buku', compact('detailBuku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $detailBuku = Buku::findOrFail($id);
        // dd($detailBuku);
        return view('pages.buku.form-buku', compact('detailBuku'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate(
        [
            'kode_buku'    => 'required|unique:buku,kode_buku,' . $id,
            'judul'        => 'required|min:5',
            'penulis'      => 'required|min:5',
            'tahun_terbit' => 'required|numeric',
            'harga'        => 'required|numeric',
            'stok'         => 'required|numeric',
        ],
        [
            'kode_buku.required'    => 'Kode buku wajib diisi',
            'kode_buku.unique'      => 'Kode buku sudah digunakan',
            'judul.required'        => 'Judul buku wajib diisi',
            'judul.min'             => 'Judul buku minimal 5 karakter',
            'penulis.required'      => 'Penulis buku wajib diisi',
            'penulis.min'           => 'Penulis buku minimal 5 karakter',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi',
            'tahun_terbit.numeric'  => 'Tahun terbit harus berupa angka',
            'harga.required'        => 'Harga buku wajib diisi',
            'harga.numeric'         => 'Harga buku harus berupa angka',
            'stok.required'         => 'Stok buku wajib diisi',
            'stok.numeric'          => 'Stok buku harus berupa angka',
        ]

        );
        $validated['kategori_id'] = 1;

        Buku::where('id', $id)->update($validated);
        return redirect()->route('buku')->with('success', 'Buku berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Buku::destroy($id);
        return redirect()->route('buku.index')->with('succes', 'Buku berhasil dihapus');
    }
}