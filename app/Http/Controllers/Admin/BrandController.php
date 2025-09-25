<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Brand;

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
        return view('admin.brand.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            // Validation
            $request->validate([
                'name' => 'required|string',
                'logo' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
                'logo_alt_text' => 'required|string|max:120',
            ]);

            // Image Upload
            $logoPath = null;
            if ($request->hasFile('logo')) {
                $file = $request->file('logo');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/images/brand'), $filename);
                $logoPath = 'uploads/images/brand/' . $filename;
            }

            // Insert
            $category = Brand::create([
                'generated_by' => Auth::user()->id ?? null,
                'name' => $request->name,
                'logo' => $logoPath,
                'logo_alt_text' => $request->logo_alt_text,
            ]);

            return redirect()->back()->with('success', 'Category added successfully!');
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
