<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // dd('ok');
        return view('admin.category.list', [
            'categories' => Category::latest()->get(),
            'category_count' => Category::count(),

        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.category.add', [
            'categories' => Category::latest()->get(),
            'category_count' => Category::count(),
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
        Category::create([
            'generated_by' => Auth::user()->id ?? null,
            'name' => $request->name,
            'logo' => $logoPath,
            'banner' => $bannerPath,
            'serial' => $request->priority ?? 1,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'slug' => 'cat-' . (Category::max('id') + 1),
        ]);
        $notification = array(
            'message' => 'Category Inserted Successfully',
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
        $value = Category::where('uid', $id)->firstOrFail();
        return view('admin.category.edit', compact('value'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::where('uid', $id)->firstOrFail();

        $request->validate([

            'name' => 'required',
            'logo_file' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',


        ]);

        $logoPath = $category->logo;

        if ($request->hasFile('logo_file')) {
            if ($category->logo && File::exists(public_path($category->logo))) {
                File::delete(public_path($category->logo));
            }

            $file = $request->file('logo_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/images/category'), $filename);
            $logoPath = 'uploads/images/category/' . $filename;
        }

        // banner image
        $bannerPath = $category->banner;

        if ($request->hasFile('banner')) {
            if ($category->banner && File::exists(public_path($category->banner))) {
                File::delete(public_path($category->banner));
            }

            $file = $request->file('banner');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/images/category'), $filename);
            $bannerPath = 'uploads/images/category/' . $filename;
        }

        $category->update([
            'generated_by' => Auth::user()->id ?? null,
            'name' => $request->name,
            'logo' => $logoPath,
            'banner' => $bannerPath,
            'serial' => $request->priority,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'slug' => 'cat-' . $category->id,
        ]);

        $notification = [
            'message' => 'Category Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('category.index')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // dd('ok');

        $category = Category::where('uid', $id)->firstOrFail();

        if (!$category) {

            return redirect()->back()->with([
                'message' => 'Category not found!',
                'alert-type' => 'error',
            ]);
        }

        if ($category->logo && File::exists(public_path($category->logo))) {
            File::delete(public_path($category->logo));
        }

        $category->delete();

        return redirect()->back()->with([
            'message' => 'Category deleted successfully!',
            'alert-type' => 'success',
        ]);
    }


    public function updateStatus(Request $request, $id)
    {
        // dd($request->status);

        try {
            $category = Category::where('uid', $id)->firstOrFail();

            $category->status = $request->status;

            $category->save();

            return response()->json([
                'success' => true,
                'status' => $category->status,
                'message' => 'Category status updated successfully!'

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
