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
}
