<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::all();
        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        $kategori = ['Fiksi', 'Non Fiksi', 'Pendidikan', 'Teknologi', 'Sejarah'];
        return view('buku.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_buku'  => 'required|unique:buku,kode_buku',
            'judul_buku' => 'required',
            'kategori'   => 'required',
        ]);

        Buku::create([
            'kode_buku'  => $request->kode_buku,
            'judul_buku' => $request->judul_buku,
            'kategori'   => $request->kategori,
        ]);

    return redirect('/buku')->with('success', 'Data berhasil ditambahkan');
}}