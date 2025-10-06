<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class UnitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.unit.list', [
            'units' => Unit::latest()->get(),
            'unit_count' => Unit::count(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.unit.add', [
            'units' => Unit::latest()->get(),
            //count
            'unit_count' => Unit::count(),

        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',

        ]);

        Unit::create([
            'name' => $request->name,
            'generated_by' => Auth::user()->id ?? null,
        ]);

        $notification = array(
            'message' => ' Inserted Successfully',
            'alert-type' => 'success',
        );
        return back()->with($notification);
    }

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
        $unit = Unit::where('uid', $id)->firstOrFail();
        return view('admin.unit.edit', [
            'value' => $unit,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',

        ]);

        $unit = Unit::where('uid', $id)->firstOrFail();

        $unit->update([
            'name' => $request->name,

        ]);

        $notification = array(
            'message' => ' Updated Successfully',
            'alert-type' => 'success',
        );
        return redirect()->route('unit.index')->with($notification);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $unit = Unit::where('uid', $id)->firstOrFail();
        $unit->delete();

        $notification = array(
            'message' => ' Deleted Successfully',
            'alert-type' => 'success',
        );
        return back()->with($notification);
    }
}
