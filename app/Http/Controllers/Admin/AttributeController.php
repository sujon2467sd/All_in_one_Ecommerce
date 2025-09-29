<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Attribute;
use Illuminate\Support\Facades\Log;

class AttributeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.attribute.add', [
            'attributes' => Attribute::latest()->get(),
            'attribute_count' => Attribute::count(),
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

        Attribute::create([
            'name' => $request->name,
            'status' => $request->status ? 1 : 2,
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
        // dd($id);
        $attribute = Attribute::where('uid', $id)->firstOrFail();
        return view('admin.attribute.edit', [
            'value' => $attribute,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $attribute = Attribute::where('uid', $id)->firstOrFail();
        $request->validate([
            'name' => 'required',
        ]);

        $attribute->update([
            'name' => $request->name,
            'status' => $request->status ? 1 : 2,
        ]);

        $notification = array(
            'message' => ' Updated Successfully',
            'alert-type' => 'success',
        );
        return redirect()->route('attribute.create')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $attribute = Attribute::where('uid', $id)->firstOrFail();

        $attribute->delete();
        $notification = array(
            'message' => ' Deleted Successfully',
            'alert-type' => 'success',
        );
        return back()->with($notification);
    }

    public function updateStatus(Request $request, $id)
    {
        // dd($request->status);

        try {
            $attribute = Attribute::where('uid', $id)->firstOrFail();

            $attribute->status = $request->status;

            $attribute->save();

            return response()->json([
                'success' => true,
                'status' => $attribute->status,
                'message' => ' status updated successfully!'

            ]);
        } catch (\Exception $e) {
            Log::error('category status update failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong!'
            ], 500);
        }
    }
}
