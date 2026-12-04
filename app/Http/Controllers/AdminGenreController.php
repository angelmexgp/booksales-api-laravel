<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;

class AdminGenreController extends Controller
{
    public function index()
    {
        $genres = Genre::all();

        return view('genres.index', compact('genres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Genre::create([
            'name' => $request->name,
        ]);

        return redirect('/genres')->with('success', 'Genre berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
    ]);

    $genre = Genre::findOrFail($id);
    $genre->update([
        'name' => $request->name,
    ]);

    return redirect('/genres')->with('success', 'Genre berhasil diperbarui!');
}

public function destroy($id)
{
    $genre = Genre::findOrFail($id);
    $genre->delete();

    return redirect('/genres')->with('success', 'Genre berhasil dihapus!');
}
}