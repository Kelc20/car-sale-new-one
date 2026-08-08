<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VehicleCategory;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VehicleCategoryController extends Controller
{
  
    public function index()
    {
        $categories = VehicleCategory::with('subcategories')->get();
        return view('admin.vehicle-categories', compact('categories'));
    }

    
public function store(Request $request)
{
    $request->validate([
        'name' => 'required|max:255',
        'image' => 'nullable|image',
        'description' => 'nullable|string',
    ]);

    $category = VehicleCategory::create([
        'name' => $request->name,
        'description' => $request->description,
    ]);

    // Save image in images table only
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('vehicle/categories', 'public');

        Image::create([
            'path' => $imagePath,
            'type' => 'vehicle-category',
            'related_id' => $category->id,
            'related_table' => 'vehicle_categories',
        ]);
    }

    return redirect()->route('admin.vehicle-categories.index')
        ->with('success', 'Vehicle Category created successfully!');
}


   public function update(Request $request, VehicleCategory $vehicleCategory)
{
    $request->validate([
        'name' => 'required|max:255',
        'image' => 'nullable|image',
        'description' => 'nullable|string',
    ]);

    $vehicleCategory->update([
        'name' => $request->name,
        'description' => $request->description,
    ]);

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('vehicle/categories', 'public');

        
        Image::create([
            'path' => $imagePath,
            'type' => 'vehicle-category',
            'related_id' => $vehicleCategory->id,
            'related_table' => 'vehicle_categories',
        ]);
    }

    return redirect()->route('admin.vehicle-categories.index')
        ->with('success', 'Vehicle Category updated successfully!');
}


    // Delete category
    public function destroy(VehicleCategory $vehicleCategory)
{
    Image::where('related_id', $vehicleCategory->id)
        ->where('related_table', 'vehicle_categories')
        ->delete();

    $vehicleCategory->delete();

    return redirect()->route('admin.vehicle-categories.index')
        ->with('success', 'Vehicle Category deleted successfully!');
}

}
