<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Price;
use Illuminate\Http\Request;

class PriceController extends Controller
{
    public function index()
    {
        $prices = Price::orderBy('sort_order')->get();
        return view('admin.prices.index', compact('prices'));
    }

    public function create()
    {
        $types = ['package', 'extend', 'single_post', 'single_ad', 'promotion','shop'];
        $categories = ['post', 'ad', 'broker_post', 'broker_ad', 'commercial'];
        return view('admin.prices.create', compact('types', 'categories'));
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'type' => 'required|in:package,extend,single_post,single_ad,promotion,shop',
        'price' => 'required|numeric|min:0',
        'duration_days' => 'nullable|integer|min:1',
        'allowed_categories' => 'nullable|array',
        'allowed_categories.*' => 'string',
        'category_limits' => 'nullable|array',
        'category_limits.*' => 'nullable|integer|min:0',
        'featured' => 'boolean',
        'urgent' => 'boolean',
        'highlighted' => 'boolean',
        'description' => 'nullable|string',
        'is_active' => 'boolean',
        'sort_order' => 'integer'
    ]);

    // Remove empty values from category_limits
    if (isset($validated['category_limits'])) {
        $validated['category_limits'] = array_filter($validated['category_limits'], function($value) {
            return $value !== null && $value !== '';
        });
        
        if (empty($validated['category_limits'])) {
            $validated['category_limits'] = null;
        } else {
            $validated['category_limits'] = json_encode($validated['category_limits']);
        }
    }

    if (isset($validated['allowed_categories'])) {
        $validated['allowed_categories'] = json_encode($validated['allowed_categories']);
    }

    Price::create($validated);

    return redirect()->route('admin.prices.index')
        ->with('success', 'Price created successfully.');
}

    public function edit(Price $price)
    {
        $types = ['package', 'extend', 'single_post', 'single_ad', 'promotion','shop'];
        $categories = ['post', 'ad', 'broker_post', 'broker_ad', 'commercial'];
        return view('admin.prices.edit', compact('price', 'types', 'categories'));
    }

    public function update(Request $request, Price $price)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:package,extend,single_post,single_ad,promotion,shop',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'nullable|integer|min:1',
            'allowed_categories' => 'nullable|array',
            'allowed_categories.*' => 'string',
            'max_listings' => 'nullable|integer|min:1',
            'featured' => 'boolean',
            'urgent' => 'boolean',
            'highlighted' => 'boolean',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'sort_order' => 'integer'
        ]);

        if (isset($validated['allowed_categories'])) {
            $validated['allowed_categories'] = json_encode($validated['allowed_categories']);
        }

        $price->update($validated);

        return redirect()->route('admin.prices.index')
            ->with('success', 'Price updated successfully.');
    }

    public function destroy(Price $price)
    {
        $price->delete();
        return redirect()->route('admin.prices.index')
            ->with('success', 'Price deleted successfully.');
    }

    public function toggleStatus(Price $price)
    {
        $price->update(['is_active' => !$price->is_active]);
        return back()->with('success', 'Status updated successfully.');
    }
}