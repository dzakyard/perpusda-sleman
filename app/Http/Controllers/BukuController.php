<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(): View
    {
        return view('buku.index', [
            'bukuList' => Buku::latest()->get(),
        ]);
    }

    public function buku(): View
    {
        return $this->index();
    }

    public function create()
    {
        return view('buku.create', [
            'genreList' => Genre::get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'deskripsi' => ['required', 'max:255'],
            'harga' => ['required', 'max:255'],
            'gambar_cover' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'genre_id' => ['required', 'exists:genres,id'],
        ]);

        Buku::create($data);

        return redirect()->route('buku');
    }

    public function update(Request $request, Buku $buku)
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'deskripsi' => ['required', 'max:255'],
            'harga' => ['required', 'max:255'],
            'gambar_cover' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'genre_id' => ['required', 'exists:genres,id'],
        ]);

        $buku->update($data);

        return redirect()->route('buku');
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', [
            'buku' => $buku,
            'genreList' => Genre::get(),
        ]);
    }

    public function show(Buku $buku)
    {
        return 'Detail film'.$buku;
    }

    public function destory(Buku $buku)
    {
        $buku->delete();

        return redirect()->route('buku');
    }
}
