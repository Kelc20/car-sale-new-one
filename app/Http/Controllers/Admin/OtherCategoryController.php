<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OtherCategory;
use App\Models\Image;
use Illuminate\Http\Request;

class OtherCategoryController extends Controller
{
    public function index()
    {
        $otherCategories = OtherCategory::with(['subcategories', 'images'])->get();
        return view('admin.other-category', compact('otherCategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image', 
        ]);

        $category = OtherCategory::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('other/categories', 'public');

            Image::create([
                'path' => $imagePath,
                'type' => 'other-category',
                'related_id' => $category->id,
                'related_table' => 'other_categories',
            ]);
        }

        return back()->with('success', 'Category Added Successfully');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image',
        ]);

        $category = OtherCategory::findOrFail($id);
        $category->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('other/categories', 'public');

            Image::create([
                'path' => $imagePath,
                'type' => 'other-category',
                'related_id' => $category->id,
                'related_table' => 'other_categories',
            ]);
        }

        return back()->with('success', 'Category Updated Successfully');
    }

    public function destroy($id)
    {
        $category = OtherCategory::findOrFail($id);

       
        $category->images()->delete();

        $category->delete();
        return back()->with('success', 'Category Deleted Successfully');
    }

    public function show()
{
    $otherCategories = OtherCategory::orderBy('name')->get();
    return view('frontend.partials.header', compact('otherCategories'));
}
}
