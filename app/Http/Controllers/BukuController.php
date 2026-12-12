<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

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

        $data['gambar_cover'] = $request->file('gambar_cover')->store('buku/cover', 'public');
        Buku::create($data);

        return redirect()->route('buku');
    }

    public function update(Request $request, Buku $buku)
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'deskripsi' => ['required', 'max:255'],
            'harga' => ['required', 'max:255'],
            'gambar_cover' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'genre_id' => ['required', 'exists:genres,id'],
        ]);

        $oldCover = $buku->gambar_cover;
        $hasNewCover = $request->hasFile('gambar_cover');

        if ($hasNewCover) {
            $data['gambar_cover'] = $request->file('gambar_cover')->store('buku/cover', 'public');
        } else {
            unset($data['gambar_cover']);
        }

        $buku->update($data);

        if ($oldCover && $hasNewCover && Storage::disk('public')->exists($oldCover)) {
            Storage::disk('public')->delete($oldCover);
        }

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

    public function download(Buku $buku): StreamedResponse
    {
        abort_unless($buku->gambar_cover && Storage::disk('public')->exists($buku->gambar_cover), 404);

        $extension = pathinfo($buku->gambar_cover, PATHINFO_EXTENSION);
        $filename = (Str::slug($buku->judul) ?: 'cover-buku').($extension ? '.'.$extension : '');

        return Storage::disk('public')->download(
            $buku->gambar_cover,
            $filename
        );
    }
}
