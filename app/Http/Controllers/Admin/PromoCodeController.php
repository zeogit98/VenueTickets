<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use Illuminate\Http\Request;

class PromoCodeController extends Controller
{
    public function index() { return view('admin.promo-codes.index', ['codes' => PromoCode::all()]); }
    public function create() { return view('admin.promo-codes.form', ['code' => null]); }
    public function store(Request $request) {
        $data = $request->validate(['code' => 'required|unique:promo_codes,code|max:50', 'discount_amount' => 'required|numeric|min:0', 'discount_type' => 'required|in:percentage,fixed', 'expiry_date' => 'required|date', 'max_uses' => 'required|integer|min:1']);
        $data['times_used'] = 0;
        PromoCode::create($data);
        return redirect()->route('admin.promo-codes.index')->with('success', 'Promo code created!');
    }
    public function edit(PromoCode $promo_code) { return view('admin.promo-codes.form', ['code' => $promo_code]); }
    public function update(Request $request, PromoCode $promo_code) {
        $data = $request->validate(['code' => 'required|max:50', 'discount_amount' => 'required|numeric|min:0', 'discount_type' => 'required|in:percentage,fixed', 'expiry_date' => 'required|date', 'max_uses' => 'required|integer|min:1']);
        $promo_code->update($data);
        return redirect()->route('admin.promo-codes.index')->with('success', 'Promo code updated!');
    }
    public function destroy(PromoCode $promo_code) { $promo_code->delete(); return redirect()->route('admin.promo-codes.index')->with('success', 'Promo code deleted.'); }
}
