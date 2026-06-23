<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Artist;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    public function index() { return view('admin.artists.index', ['artists' => Artist::all()]); }
    public function create() { return view('admin.artists.form', ['artist' => null]); }
    public function store(Request $request) {
        $data = $request->validate(['name' => 'required|max:255', 'genre' => 'required|max:100', 'bio' => 'nullable', 'image_url' => 'nullable|url']);
        Artist::create($data);
        return redirect()->route('admin.artists.index')->with('success', 'Artist created!');
    }
    public function edit(Artist $artist) { return view('admin.artists.form', compact('artist')); }
    public function update(Request $request, Artist $artist) {
        $data = $request->validate(['name' => 'required|max:255', 'genre' => 'required|max:100', 'bio' => 'nullable', 'image_url' => 'nullable|url']);
        $artist->update($data);
        return redirect()->route('admin.artists.index')->with('success', 'Artist updated!');
    }
    public function destroy(Artist $artist) { $artist->delete(); return redirect()->route('admin.artists.index')->with('success', 'Artist deleted.'); }
}
