<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\PricingTier;
use App\Models\Event;
use App\Models\Zone;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function index() { return view('admin.pricing.index', ['tiers' => PricingTier::with(['event', 'zone'])->get()]); }
    public function create() { return view('admin.pricing.form', ['tier' => null, 'events' => Event::all(), 'zones' => Zone::with('venue')->get()]); }
    public function store(Request $request) {
        $data = $request->validate(['event_id' => 'required|exists:events,id', 'zone_id' => 'required|exists:zones,id', 'name' => 'required|max:255', 'price' => 'required|numeric|min:0']);
        PricingTier::create($data);
        return redirect()->route('admin.pricing.index')->with('success', 'Pricing tier created!');
    }
    public function edit(PricingTier $pricing) { return view('admin.pricing.form', ['tier' => $pricing, 'events' => Event::all(), 'zones' => Zone::with('venue')->get()]); }
    public function update(Request $request, PricingTier $pricing) {
        $data = $request->validate(['event_id' => 'required|exists:events,id', 'zone_id' => 'required|exists:zones,id', 'name' => 'required|max:255', 'price' => 'required|numeric|min:0']);
        $pricing->update($data);
        return redirect()->route('admin.pricing.index')->with('success', 'Pricing updated!');
    }
    public function destroy(PricingTier $pricing) { $pricing->delete(); return redirect()->route('admin.pricing.index')->with('success', 'Pricing deleted.'); }
}
