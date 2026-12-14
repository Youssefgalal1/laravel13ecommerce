<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function coupons(){
        $coupons = Coupon::orderBy('expiry_date','DESC')->paginate(10);
        return view('admin.coupons',compact('coupons'));
    }

    public function coupon_add(){
        return view('admin.coupon-add');
    }

    public function coupon_store(Request $request){
        $validated = $request->validate([
            'code' => 'required|string|unique:coupons,code',
            'type' => 'required|in:fixed,percent',
            'value' => 'required|numeric|min:0',
            'cart_value' => 'required|numeric|min:0',
            'expiry_date' => 'required|date|after_or_equal:today',
        ]);

        Coupon::create($validated);
        return redirect()->route('admin.coupons')->with('success', 'Coupon created successfully.');
    }

    public function coupon_edit(Coupon $coupon){
        return view('admin.coupon-edit',compact('coupon'));
    }

    public function coupon_update(Request $request, Coupon $coupon){
        $validated = $request->validate([
            'code' => 'required|string|unique:coupons,code,'.$coupon->id,
            'type' => 'required|in:fixed,percent',
            'value' => 'required|numeric|min:0',
            'cart_value' => 'required|numeric|min:0',
            'expiry_date' => 'required|date|after_or_equal:today',
        ]);

        $coupon->update($validated);
        return redirect()->route('admin.coupons')->with('success', 'Coupon updated successfully.');
    }

    public function coupon_delete(Coupon $coupon){
        $coupon->delete();
        return redirect()->route('admin.coupons')->with('success', 'Coupon deleted successfully.');
    }
}
