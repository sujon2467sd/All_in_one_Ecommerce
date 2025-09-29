<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubCategory;
use App\Models\SubSubCategory;

use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class SubSubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.subsubcategory.list', [
            'subsubcategories' => SubSubCategory::with('category', 'subCategory')->latest()->get(),
            'subsubcategory_count' => SubSubCategory::count(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.subsubcategory.add', [
            'subsubcategory_count' => SubSubCategory::count(),
            'categories' => Category::where('status', '1')->get(),

            'subsubcategories' => SubSubCategory::with('category', 'subCategory')->latest()->get(),
        ]);
    }

    public function GetSubCategory($category_id)
    {
        $subcategories = SubCategory::where('category_id', $category_id)->where('status', '1')->get();
        return response()->json($subcategories);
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
            'priority' => 'nullable|numeric',
            'meta_title' => 'nullable',
            'meta_description' => 'nullable',
            'sub_category_id' => 'required',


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
        SubSubCategory::create([
            'generated_by' => Auth::user()->id ?? null,
            'name' => $request->name,
            'category_id' => $request->category_id,
            'sub_category_id' => $request->sub_category_id,
            'logo' => $logoPath,
            'banner' => $bannerPath,
            'serial' => $request->priority ?? 1,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'slug' => 'subsubcat-' . (SubSubCategory::max('id') + 1),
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
        return view('admin.subsubcategory.edit', [
            'value' => SubSubCategory::where('uid', $id)->first(),
            'categories' => Category::where('status', '1')->get(),
            'subcategories' => SubCategory::where('status', '1')->get(),



        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $subsubcategory = SubSubCategory::where('uid', $id)->firstOrFail();

        $request->validate([
            'name' => 'required',
            'logo_file' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'category_id' => 'required',
            'sub_category_id' => 'required',

        ]);

        $logoPath = $subsubcategory->logo;

        if ($request->hasFile('logo_file')) {
            if ($subsubcategory->logo && File::exists(public_path($subsubcategory->logo))) {
                File::delete(public_path($subsubcategory->logo));
            }

            $file = $request->file('logo_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/images/category'), $filename);
            $logoPath = 'uploads/images/category/' . $filename;
        }

        // banner image
        $bannerPath = $subsubcategory->banner;

        if ($request->hasFile('banner')) {
            if ($subsubcategory->banner && File::exists(public_path($subsubcategory->banner))) {
                File::delete(public_path($subsubcategory->banner));
            }

            $file = $request->file('banner');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/images/category'), $filename);
            $bannerPath = 'uploads/images/category/' . $filename;
        }

        $subsubcategory->update([
            'generated_by' => Auth::user()->id ?? null,
            'name' => $request->name,
            'category_id' => $request->category_id,
            'sub_category_id' => $request->sub_category_id,
            'logo' => $logoPath,
            'banner' => $bannerPath,
            'serial' => $request->priority,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'slug' => 'subcat-' . $subsubcategory->id,
        ]);

        $notification = [
            'message' => 'Data Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('sub-sub-category.index')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // dd('ok');

        $subsubcategory = SubSubCategory::where('uid', $id)->firstOrFail();

        if (!$subsubcategory) {

            return redirect()->back()->with([
                'message' => 'Category not found!',
                'alert-type' => 'error',
            ]);
        }

        if ($subsubcategory->logo && File::exists(public_path($subsubcategory->logo))) {
            File::delete(public_path($subsubcategory->logo));
        }

        $subsubcategory->delete();

        return redirect()->back()->with([
            'message' => ' deleted successfully!',
            'alert-type' => 'success',
        ]);
    }


    public function updateStatus(Request $request, $id)
    {
        // dd($request->status);

        try {
            $subsubcategory = SubSubCategory::where('uid', $id)->firstOrFail();

            $subsubcategory->status = $request->status;

            $subsubcategory->save();

            return response()->json([
                'success' => true,
                'status' => $subsubcategory->status,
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
