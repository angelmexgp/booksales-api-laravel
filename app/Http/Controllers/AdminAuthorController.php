<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AdminAuthorController extends Controller
{
    // Menampilkan semua author
    public function index()
    {
        $authors = Author::all();

        return view('authors.index', compact('authors'));
    }

    // Menambahkan author
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'required|string',
            'bio' => 'required|string',
        ]);

        Author::create($validated);

        return redirect('/authors')->with('success', 'Author berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'photo' => 'required|string',
        'bio' => 'required|string',
    ]);

    $author = Author::findOrFail($id);
    $author->update($validated);

    return redirect('/authors')->with('success', 'Author berhasil diperbarui!');
}

public function destroy($id)
{
    $author = Author::findOrFail($id);
    $author->delete();

    return redirect('/authors')->with('success', 'Author berhasil dihapus!');
}
}
