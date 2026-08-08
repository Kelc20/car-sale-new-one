<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OtherSubCategory;
use Illuminate\Http\Request;

class OtherSubCategoryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'other_category_id' => 'required',
            'name' => 'required|string|max:255',
        ]);

        OtherSubCategory::create([
            'other_category_id' => $request->other_category_id,
            'name' => $request->name,
        ]);

        return back()->with('success', 'Subcategory Added Successfully');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $sub = OtherSubCategory::findOrFail($id);

        $sub->update([
            'name' => $request->name,
        ]);

        return back()->with('success', 'Subcategory Updated');
    }

    public function destroy($id)
    {
        OtherSubCategory::findOrFail($id)->delete();

        return back()->with('success', 'Subcategory Deleted');
    }
}
