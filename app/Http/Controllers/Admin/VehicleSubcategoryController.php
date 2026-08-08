<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VehicleSubcategory;
use App\Models\VehicleCategory;
use Illuminate\Http\Request;

class VehicleSubcategoryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_category_id' => 'required|exists:vehicle_categories,id',
            'name' => 'required|max:255',
            'image' => 'nullable|image',
        ]);

        VehicleSubcategory::create($request->only('name', 'vehicle_category_id'));


        if ($request->hasFile('image')) {
        $path = $request->file('image')->store('vehicle/subcategories', 'public');

        $subcategory->images()->create([
            'path' => $path,
            'type' => 'subcategory',
            'related_table' => 'vehicle_subcategories',
        ]);
    }

        return back()->with('success', 'Vehicle Subcategory created!');
    }

    public function update(Request $request, VehicleSubcategory $vehicleSubcategory)
    {
        $request->validate([
            'name' => 'required|max:255',
            'image' => 'nullable|image',
        ]);

        $vehicleSubcategory->update(['name' => $request->name]);


         if ($request->hasFile('image')) {
        $path = $request->file('image')->store('vehicle/subcategories', 'public');

        $vehicleSubcategory->images()->delete();

        $vehicleSubcategory->images()->create([
            'path' => $path,
            'type' => 'subcategory',
            'related_table' => 'vehicle_subcategories',
        ]);
    }

        return back()->with('success', 'Vehicle Subcategory updated!');
    }

    public function destroy(VehicleSubcategory $vehicleSubcategory)
    {
        $vehicleSubcategory->delete();
        return back()->with('success', 'Vehicle Subcategory deleted!');
    }
}
