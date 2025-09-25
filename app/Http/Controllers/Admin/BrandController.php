<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Brand;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function list()
    {
        $brands= Brand::latest()->get();
        return view('admin.brand.list', compact('brands'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $brands= Brand::latest()->get();
        return view('admin.brand.add', compact('brands'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            // Validation
            $request->validate([
                'name' => 'required|string',
                'logo_file' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
                'logo_alt_text' => 'required|string|max:120',
            ]);
            // Image Upload
            $logoPath = null;
            if ($request->hasFile('logo_file')) {
                $file = $request->file('logo_file');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/images/brand'), $filename);
                $logoPath = 'uploads/images/brand/' . $filename;
            }
            Brand::create([
                'generated_by' => Auth::user()->id ?? null,
                'name' => $request->name,
                'logo' => $logoPath,
                'logo_alt_text' => $request->logo_alt_text,
            ]);
            $notification = array(
                'message' => 'Brand Inserted Successfully',
                'alert-type' => 'success',
            );
            return back()->with($notification);
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $brand= Brand::where('uid',$id)->firstOrFail();
        return view('admin.brand.edit', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $brand = Brand::where('uid', $id)->firstOrFail();
        $request->validate([
            'name' => 'required|string',
            'logo_file' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'logo_alt_text' => 'required|string|max:120',
        ]);

        $logoPath = $brand->logo;

        if ($request->hasFile('logo_file')) {
            if ($brand->logo && File::exists(public_path($brand->logo))) {
                File::delete(public_path($brand->logo));
            }

            $file = $request->file('logo_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/images/brand'), $filename);
            $logoPath = 'uploads/images/brand/' . $filename;
        }

        $brand->update([
            'generated_by' => Auth::user()->id ?? null,
            'name' => $request->name,
            'logo' => $logoPath,
            'logo_alt_text' => $request->logo_alt_text,
        ]);

        $notification = [
            'message' => 'Brand Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('admin.brand.list')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $brand = Brand::where('uid', $id)->firstOrFail();
        if (!$brand) {
            return redirect()->back()->with([
                'message' => 'Brand not found!',
                'alert-type' => 'error',
            ]);
        }
        if ($brand->logo && File::exists(public_path($brand->logo))) {
            File::delete(public_path($brand->logo));
        }
        $brand->delete();
        return redirect()->back()->with([
            'message' => 'Brand deleted successfully!',
            'alert-type' => 'success',
        ]);
    }
    public function updateStatus(Request $request, $id)
    {
        try {
            $brand = Brand::where('uid', $id)->firstOrFail();
            $brand->status = $request->status; 
            $brand->save();

            return response()->json([
                'success' => true,
                'status' => $brand->status,
                'message' => 'Brand status updated successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Brand status update failed: '.$e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong!'
            ], 500);
        }
    }
}
