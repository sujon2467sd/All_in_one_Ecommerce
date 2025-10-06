<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CouponController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.general_setting.coupon_list', [
            'coupon_count' => Coupon::count(),
            'coupons' => Coupon::latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.general_setting.Coupon_add', [
            'coupon_count' => Coupon::count(),
            'coupons' => Coupon::latest()->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'name'  => 'required|string|max:50',
            'code'  => 'nullable|string', // Fixed here
            'minimum_purchase' => 'nullable|numeric',
            'limit'  => 'nullable|integer', // Fixed here
            'discount_amount'  => 'nullable|numeric', // Fixed here
            'start_date'  => 'nullable|date',
            'end_date'  => 'nullable|date|after_or_equal:start_date',


        ]);

        // Store Data
        Coupon::create([
            'name'         => $request->name,
            'code'         => $request->code,
            'minimum_purchase' => $request->minimum_purchase ?? '0',
            'limit'         => $request->limit ?? '0', // default if not sent
            'discount_amount'         => $request->discount_amount ?? '0', // default if not sent
            'start_date'         => $request->start_date,
            'end_date'         => $request->end_date,


        ]);

        $notification = [
            'message'    => 'Inserted Successfully',
            'alert-type' => 'success',
        ];

        return back()->with($notification);
    }


    /**
     * Display the specified resource.
     */


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('admin.general_setting.Coupon_edit', [
            'value' => Coupon::where('uid', $id)->first(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $Coupon = Coupon::where('uid', $id)->firstOrFail();
        $request->validate([
            'name' => 'required|string',
            'code'  => 'nullable|string', // Fixed here
            'minimum_purchase' => 'nullable|numeric',
            'limit'  => 'nullable|integer', // Fixed here
            'discount_amount'  => 'nullable|numeric', // Fixed here
            'start_date'  => 'nullable|date',
            'end_date'  => 'nullable|date|after_or_equal:start_date',

        ]);


        $Coupon->update([

            'name' => $request->name,
            'code'         => $request->code,
            'minimum_purchase' => $request->minimum_purchase ?? '0',
            'limit'         => $request->limit ?? '0', // default if not sent
            'discount_amount'         => $request->discount_amount ?? '0', // default if
            'start_date'         => $request->start_date,
            'end_date'         => $request->end_date,

        ]);

        $notification = [
            'message' => ' Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('coupon.index')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $Coupon = Coupon::where('uid', $id)->firstOrFail();
        $Coupon->delete();

        $notification = [
            'message' => 'Deleted Successfully',
            'alert-type' => 'success',
        ];

        return back()->with($notification);
    }


    public function updateStatus(Request $request, $id)
    {
        try {
            $Coupon = Coupon::where('uid', $id)->firstOrFail();
            $Coupon->status = $request->status;
            $Coupon->save();

            return response()->json([
                'success' => true,
                'status' => $Coupon->status,
                'message' => ' status updated successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error(' status update failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong!'
            ], 500);
        }
    }
}
