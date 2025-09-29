<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubCategory;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class SubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.subcategory.list', [
            'subcategories' => SubCategory::with('category')->latest()->get(),
            'subcategory_count' => SubCategory::count(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        // $categories = Category::get();
        // dd($categories);

        return view('admin.subcategory.add', [
            'subcategory_count' => SubCategory::count(),
            'categories' => Category::where('status', '1')->get(),
            'subcategories' => SubCategory::with('category')->latest()->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // dd($request->all());
        // Validation
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'logo_file' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',

        ]);



        // logo Image
        $logoPath = null;
        if ($request->hasFile('logo_file')) {
            $file = $request->file('logo_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/images/category'), $filename);
            $logoPath = 'uploads/images/category/' . $filename;
        }

        // Image Upload
        $bannerPath = null;
        if ($request->hasFile('banner')) {
            $file = $request->file('banner');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/images/category'), $filename);
            $bannerPath = 'uploads/images/category/' . $filename;
        }
        SubCategory::create([
            'generated_by' => Auth::user()->id ?? null,
            'name' => $request->name,
            'category_id' => $request->category_id,
            'logo' => $logoPath,
            'banner' => $bannerPath,
            'serial' => $request->priority ?? 1,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'slug' => 'subcat-' . (SubCategory::max('id') + 1),
        ]);
        $notification = array(
            'message' => 'Inserted Successfully',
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
        return view('admin.subcategory.edit', [
            'value' => SubCategory::where('uid', $id)->first(),
            'categories' => Category::where('status', '1')->get(),
        ]);
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $subcategory = SubCategory::where('uid', $id)->firstOrFail();

        $request->validate([
            'name' => 'required',
            'logo_file' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'category_id' => 'required',

        ]);

        $logoPath = $subcategory->logo;

        if ($request->hasFile('logo_file')) {
            if ($subcategory->logo && File::exists(public_path($subcategory->logo))) {
                File::delete(public_path($subcategory->logo));
            }

            $file = $request->file('logo_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/images/category'), $filename);
            $logoPath = 'uploads/images/category/' . $filename;
        }

        // banner image
        $bannerPath = $subcategory->banner;

        if ($request->hasFile('banner')) {
            if ($subcategory->banner && File::exists(public_path($subcategory->banner))) {
                File::delete(public_path($subcategory->banner));
            }

            $file = $request->file('banner');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/images/category'), $filename);
            $bannerPath = 'uploads/images/category/' . $filename;
        }

        $subcategory->update([
            'generated_by' => Auth::user()->id ?? null,
            'name' => $request->name,
            'category_id' => $request->category_id,
            'logo' => $logoPath,
            'banner' => $bannerPath,
            'serial' => $request->priority,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'slug' => 'subcat-' . $subcategory->id,
        ]);

        $notification = [
            'message' => 'Data Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('sub-category.index')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy(string $id)
    {
        // dd('ok');

        $subcategory = SubCategory::where('uid', $id)->firstOrFail();

        if (!$subcategory) {

            return redirect()->back()->with([
                'message' => 'Category not found!',
                'alert-type' => 'error',
            ]);
        }

        if ($subcategory->logo && File::exists(public_path($subcategory->logo))) {
            File::delete(public_path($subcategory->logo));
        }

        $subcategory->delete();

        return redirect()->back()->with([
            'message' => ' deleted successfully!',
            'alert-type' => 'success',
        ]);
    }


    public function updateStatus(Request $request, $id)
    {
        // dd($request->status);

        try {
            $subcategory = SubCategory::where('uid', $id)->firstOrFail();

            $subcategory->status = $request->status;

            $subcategory->save();

            return response()->json([
                'success' => true,
                'status' => $subcategory->status,
                'message' => 'status updated successfully!'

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
