<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CurrencyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.general_setting.Currency_list', [
            'currency_count' => Currency::count(),
            'currencys' => Currency::latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.general_setting.currency_add', [
            'currency_count' => Currency::count(),
            'currencys' => Currency::latest()->get(),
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
            'symbol'  => 'nullable|string|max:10', // Fixed here
            'rate'  => 'nullable|numeric', // Fixed here


        ]);

        // Store Data
        Currency::create([

            'name'         => $request->name,
            'symbol'         => $request->symbol,
            'rate'   => $request->rate ?? '0', // default if not sent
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
        return view('admin.general_setting.currency_edit', [
            'value' => Currency::where('uid', $id)->first(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $Currency = Currency::where('uid', $id)->firstOrFail();
        $request->validate([
            'name' => 'required|string',

        ]);


        $Currency->update([

            'name' => $request->name,
            'symbol' => $request->symbol,
            'rate' => $request->rate, // default if not

        ]);

        $notification = [
            'message' => ' Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('currency.index')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $Currency = Currency::where('uid', $id)->firstOrFail();
        $Currency->delete();

        $notification = [
            'message' => 'Deleted Successfully',
            'alert-type' => 'success',
        ];

        return back()->with($notification);
    }


    public function updateStatus(Request $request, $id)
    {
        try {
            $Currency = Currency::where('uid', $id)->firstOrFail();
            $Currency->status = $request->status;
            $Currency->save();

            return response()->json([
                'success' => true,
                'status' => $Currency->status,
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
