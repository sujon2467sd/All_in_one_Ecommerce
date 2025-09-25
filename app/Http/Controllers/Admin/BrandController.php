<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandController extends Controller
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
        return view('admin.brand.add', [
            'brands' => Brand::latest()->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // dd($request->all());

        $request->validate([
            'name'  => 'required|array',
            'logo'  => 'nullable|image|max:2048',
        ]);

        $brand = new Brand();
        $brand->uid = Str::uuid();
        $brand->generated_by = auth()->id();
        $brand->serial = $request->serial;
        $brand->name = $request->name;

        if ($request->hasFile('logo')) {
            $fileName = time() . '_' . $request->logo->getClientOriginalName();
            $request->logo->move(public_path('backend/uploads/brands'), $fileName);
            $brand->logo = 'backend/uploads/brands/' . $fileName; // Save with path
        }

        $brand->logo_alt_text = $request->logo_alt_text;
        $brand->status = $request->status ?? 1;
        $brand->top = $request->top ?? 1;

        $brand->save();

        return redirect()->back()->with('success', 'Brand created successfully.');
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
    public function edit(string $uid)
    {
        $brand = Brand::where('uid', $uid)->firstOrFail();

        return view('admin.brand.edit', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'name'  => 'required|array',
            'logo'  => 'nullable|image|max:2048',
        ]);

        $brand->serial = $request->serial;
        $brand->name   = $request->name;

        // Handle logo update
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($brand->logo && file_exists(public_path($brand->logo))) {
                unlink(public_path($brand->logo));
            }

            // Upload new logo
            $fileName = time() . '_' . $request->logo->getClientOriginalName();
            $request->logo->move(public_path('backend/uploads/brands/'), $fileName);

            // Save relative path in database (same as store)
            $brand->logo = 'backend/uploads/brands/' . $fileName;
        }


        $brand->logo_alt_text = $request->logo_alt_text;
        $brand->status        = $request->status ?? 2;
        $brand->top           = $request->top ?? 1;

        $brand->save();

        return redirect()->route('admin.brand.create')
            ->with('success', 'Brand updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $uid)
    {
        // Find brand by UID
        $brand = Brand::where('uid', $uid)->firstOrFail();

        // Delete logo file if exists
        if ($brand->logo && file_exists(public_path($brand->logo))) {
            unlink(public_path($brand->logo));
        }

        // Delete brand record
        $brand->delete();

        return redirect()->route('admin.brand.create')
            ->with('success', 'Brand deleted successfully.');
    }
}
