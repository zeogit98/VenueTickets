<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Zone;
use App\Models\Venue;
use Illuminate\Http\Request;

class ZoneController extends Controller
{
    public function index() { return view('admin.zones.index', ['zones' => Zone::with('venue')->withCount('seats')->get()]); }
    public function create() { return view('admin.zones.form', ['zone' => null, 'venues' => Venue::all()]); }
    public function store(Request $request) {
        $data = $request->validate(['venue_id' => 'required|exists:venues,id', 'name' => 'required|max:255', 'color_code' => 'required|max:10']);
        Zone::create($data);
        return redirect()->route('admin.zones.index')->with('success', 'Zone created!');
    }
    public function edit(Zone $zone) { return view('admin.zones.form', ['zone' => $zone, 'venues' => Venue::all()]); }
    public function update(Request $request, Zone $zone) {
        $data = $request->validate(['venue_id' => 'required|exists:venues,id', 'name' => 'required|max:255', 'color_code' => 'required|max:10']);
        $zone->update($data);
        return redirect()->route('admin.zones.index')->with('success', 'Zone updated!');
    }
    public function destroy(Zone $zone) { $zone->delete(); return redirect()->route('admin.zones.index')->with('success', 'Zone deleted.'); }
}
