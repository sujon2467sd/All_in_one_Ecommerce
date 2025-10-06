<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\SubSubCategory;
use App\Models\Brand;
use App\Models\Unit;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;




class ProductController extends Controller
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
        return view('admin.product.add', [
            'categories' => Category::latest()->get(),
            'brands' => Brand::latest()->get(),
            'units' => Unit::latest()->get(),
        ]);
    }


    public function GetSubSubCategory($subcategory_id)
    {
        $subSubCategories = SubSubCategory::where('sub_category_id', $subcategory_id)->get();

        return response()->json($subSubCategories);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // dd($request->all());

        //  Validation
        $request->validate([
            'product_type'          => 'required|in:101,102',
            'category_id'           => 'required|integer|exists:categories,id',
            'sub_category_id'       => 'nullable|integer|exists:sub_categories,id',
            'sub_sub_category_id'   => 'nullable|integer|exists:sub_sub_categories,id',
            'name.en'               => 'required|string|max:255',
            'sku'                   => 'required|string|max:100|unique:products,sku',
            'barcode'               => 'nullable|string|max:100|unique:products,barcode',
            'price'                 => 'required|numeric|min:0',
            'featured_image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'meta_image'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'additional_images.*'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // File Handling
        $featuredImagePath = null;
        $metaImagePath     = null;

        if ($request->hasFile('featured_image')) {
            $file = $request->file('featured_image');
            $filename = time() . '_featured_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/images/product'), $filename);
            $featuredImagePath = 'uploads/images/product/' . $filename;
        }

        if ($request->hasFile('meta_image')) {
            $file = $request->file('meta_image');
            $filename = time() . '_meta_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/images/product'), $filename);
            $metaImagePath = 'uploads/images/product/' . $filename;
        }

        //  Store Product
        $product = Product::create([
            'uid'                 => uniqid('prd_'),
            'product_type'        => $request->product_type,
            'seller_id'           => auth()->id() ?? null,
            'brand_id'            => $request->brand_id,
            'category_id'         => $request->category_id,
            'sub_category_id'     => $request->sub_category_id,
            'sub_sub_category_id' => $request->sub_sub_category_id,
            'name'                => $request->name,
            'sku'                 => $request->sku,
            'barcode'             => $request->barcode,
            'slug'                => $request->slug ?? \Str::slug($request->name['en']),
            'price'               => $request->price,
            'discount'            => $request->discount,
            'discount_percentage' => $request->discount_percentage,
            'tax_percentage'      => $request->tax_percentage,
            'featured_image'      => $featuredImagePath,
            'video_link'          => $request->video_link,
            'short_description'   => $request->short_description,
            'description'         => $request->description,
            'shipping_country'    => $request->shipping_country,
            'shipping_cost'       => $request->shipping_cost,
            'meta_title'          => $request->meta_title,
            'meta_image'          => $metaImagePath,
            'meta_description'    => $request->meta_description,
            'minimum_purchase_qty' => $request->minimum_purchase_qty,
            'maximum_purchase_qty' => $request->maximum_purchase_qty,
            'status'              => $request->status ?? 0,
        ]);

        // 4️⃣ Handle Multiple Additional Images
        if ($request->hasFile('additional_images')) {
            foreach ($request->file('additional_images') as $index => $file) {
                $filename = time() . '_additional_' . $index . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/images/product'), $filename);
                $filePath = 'uploads/images/product/' . $filename;

                // Save into product_images table
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $filePath,
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
            'data'    => $product
        ]);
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
