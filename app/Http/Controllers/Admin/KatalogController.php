<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index()
    {
        $books = Book::latest()->paginate(10);
        return view('admin.katalog.index', compact('books'));
    }

    public function create()
    {
        return view('admin.katalog.katalog');
    }

    public function store(Request $request)
    {
        $request->validate([
            'cover' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penyunting' => 'nullable|string|max:255',
            'desain_sampul_tata_letak' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:255',
            'tahun' => 'nullable|numeric',
            'halaman' => 'nullable|numeric',
            'ukuran_buku' => 'nullable|string|max:255',
            'harga' => 'required|numeric',
            'link_buku' => 'required|url',
        ]);

        $coverPath = $request->file('cover')->store('covers', 'public');

        Book::create([
            'cover' => $coverPath,
            'judul' => $request->judul,
            'pengarang' => $request->pengarang,
            'penyunting' => $request->penyunting,
            'desain_sampul_tata_letak' => $request->desain_sampul_tata_letak,
            'isbn' => $request->isbn,
            'tahun' => $request->tahun,
            'halaman' => $request->halaman,
            'ukuran_buku' => $request->ukuran_buku,
            'harga' => $request->harga,
            'link_buku' => $request->link_buku,
        ]);

        return redirect()->route('admin.katalog.index')->with('success', 'Buku berhasil ditambahkan!');
    }
}
