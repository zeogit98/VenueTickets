<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Seat;
use App\Models\Zone;
use Illuminate\Http\Request;

class SeatController extends Controller
{
    public function index() { return view('admin.seats.index', ['seats' => Seat::with('zone.venue')->orderBy('zone_id')->get(), 'zones' => Zone::with('venue')->get()]); }
    public function create() { return view('admin.seats.form', ['zones' => Zone::with('venue')->get()]); }
    public function store(Request $request) {
        $data = $request->validate(['zone_id' => 'required|exists:zones,id', 'row' => 'required|max:10', 'number_start' => 'required|integer|min:1', 'number_end' => 'required|integer|min:1|gte:number_start']);
        for ($i = $data['number_start']; $i <= $data['number_end']; $i++) {
            Seat::create(['zone_id' => $data['zone_id'], 'row' => $data['row'], 'number' => $i]);
        }
        $count = $data['number_end'] - $data['number_start'] + 1;
        return redirect()->route('admin.seats.index')->with('success', "{$count} seat(s) created!");
    }
    public function destroy(Seat $seat) { $seat->delete(); return redirect()->route('admin.seats.index')->with('success', 'Seat deleted.'); }
}
