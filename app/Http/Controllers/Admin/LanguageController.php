<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LanguageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.general_setting.language_list', [
            'language_count' => Language::count(),
            'languages' => Language::latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.general_setting.language_add', [
            'language_count' => Language::count(),
            'languages' => Language::latest()->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'name'  => 'required|string|max:50',
            'code'  => 'nullable|string|max:10', // Fixed here

        ]);

        // Store Data
        Language::create([
            'generated_by' => Auth::user()->id,
            'name'         => $request->name,
            'code'         => $request->code,
            'is_default'   => $request->is_default ?? '0', // default if not sent
        ]);

        $notification = [
            'message'    => 'Inserted Successfully',
            'alert-type' => 'success',
        ];

        return back()->with($notification);
    }


    /**
     * Display the specified resource.
     */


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
        return view('admin.general_setting.language_edit', [
            'value' => Language::where('uid', $id)->first(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $language = Language::where('uid', $id)->firstOrFail();
        $request->validate([
            'name' => 'required|string',

        ]);


        $language->update([
            'generated_by' => Auth::user()->id ?? null,
            'name' => $request->name,
            'code' => $request->code,
            'is_default' => $request->is_default, // default if not

        ]);

        $notification = [
            'message' => ' Updated Successfully',
            'alert-type' => 'success',
        ];

        return redirect()->route('language.index')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $language = Language::where('uid', $id)->firstOrFail();
        $language->delete();

        $notification = [
            'message' => 'Deleted Successfully',
            'alert-type' => 'success',
        ];

        return back()->with($notification);
    }


    public function updateStatus(Request $request, $id)
    {
        try {
            $language = Language::where('uid', $id)->firstOrFail();
            $language->status = $request->status;
            $language->save();

            return response()->json([
                'success' => true,
                'status' => $language->status,
                'message' => 'status updated successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error(' status update failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong!'
            ], 500);
        }
    }
}
