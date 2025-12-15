<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Category;
use App\Models\Language;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        $query = Movie::query();

        // Qidiruv: nom, janr, til, turi
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->whereHas('categories', function($q) use ($request) {
                $q->where('id', $request->category);
            });
        }

        if ($request->filled('language')) {
            $query->where('language_id', $request->language);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $movies = $query->latest()->paginate(10);

        $categories = Category::all();
        $languages = Language::all();

        return view('movies.index', compact('movies', 'categories', 'languages'));
    }

    // Kino qo'shish formasi
    public function create()
    {
        $categories = Category::all();
        $languages = Language::all();

        return view('movies.create', compact('categories', 'languages'));
    }

    // Kino saqlash
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'year' => 'nullable|digits:4|integer',
            'type' => 'required|in:kino,serial',
            'language_id' => 'nullable|exists:languages,id',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'video_link' => 'nullable|url',
        ]);

        $movie = Movie::create($request->only([
            'title', 'description', 'year', 'type', 'language_id', 'video_link'
        ]));

        if ($request->filled('categories')) {
            $movie->categories()->attach($request->categories);
        }

        return redirect()->route('movies.index')->with('success', 'Kino muvaffaqiyatli qo‘shildi!');
    }

    // Bitta kinoni ko‘rsatish
    public function show($id)
    {
        $movie = Movie::with('categories', 'language')->findOrFail($id);
        return view('movies.show', compact('movie'));
    }
}
