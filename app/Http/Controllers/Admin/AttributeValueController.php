<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttributeValue;
use Illuminate\Http\Request;
use App\Models\Attribute;


class AttributeValueController extends Controller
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
        return view('admin.attribute.attribute_value_add', [
            'attributes' => Attribute::latest()->get(),
            'attribute_value_count' => AttributeValue::count(),
            'attribute_values' => AttributeValue::latest()->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'attribute_id' => 'required',
        ]);

        AttributeValue::create([
            'name' => $request->name,
            'attribute_id' => $request->attribute_id,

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
        $attributeValue = AttributeValue::where('uid', $id)->firstOrFail();

        return view('admin.attribute.attribute_value_edit', [
            'attributes' => Attribute::latest()->get(),
            'value' => $attributeValue,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'attribute_id' => 'required',
        ]);

        $attributeValue = AttributeValue::where('uid', $id)->firstOrFail();

        $attributeValue->update([
            'name' => $request->name,
            'attribute_id' => $request->attribute_id,
        ]);

        $notification = array(
            'message' => ' Updated Successfully',
            'alert-type' => 'success',
        );
        return redirect()->route('attribute-value.create')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $attributeValue = AttributeValue::where('uid', $id)->firstOrFail();
        $attributeValue->delete();

        $notification = array(
            'message' => ' Deleted Successfully',
            'alert-type' => 'success',
        );
        return back()->with($notification);
    }
}
