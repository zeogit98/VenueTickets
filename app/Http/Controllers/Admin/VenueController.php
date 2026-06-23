<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Venue;
use Illuminate\Http\Request;

class VenueController extends Controller
{
    public function index() { return view('admin.venues.index', ['venues' => Venue::withCount('zones')->get()]); }
    public function create() { return view('admin.venues.form', ['venue' => null]); }
    public function store(Request $request) {
        $data = $request->validate(['name' => 'required|max:255', 'location' => 'required|max:255', 'capacity' => 'required|integer|min:1']);
        Venue::create($data);
        return redirect()->route('admin.venues.index')->with('success', 'Venue created!');
    }
    public function edit(Venue $venue) { return view('admin.venues.form', compact('venue')); }
    public function update(Request $request, Venue $venue) {
        $data = $request->validate(['name' => 'required|max:255', 'location' => 'required|max:255', 'capacity' => 'required|integer|min:1']);
        $venue->update($data);
        return redirect()->route('admin.venues.index')->with('success', 'Venue updated!');
    }
    public function destroy(Venue $venue) { $venue->delete(); return redirect()->route('admin.venues.index')->with('success', 'Venue deleted.'); }
}
