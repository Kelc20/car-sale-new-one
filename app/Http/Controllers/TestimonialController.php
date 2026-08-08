<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testimonial; // 


class TestimonialController extends Controller
{
    // 
    public function store(Request $request)
    {
        try {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:500',
        ]);

        \App\Models\Testimonial::create([
            'user_name' => auth()->check() ? auth()->user()->name : 'Guest User',
            'rating' => $request->rating,
            'comment' => $request->comment,
            'status' => 0, 
        ]);

        return response()->json(['success' => 'Review submitted successfully!']);

    } catch (\Exception $e) {
        // 
        return response()->json(['error' => $e->getMessage()], 500);
    }
    }

    // 
    public function adminIndex()
    {
        $reviews = Testimonial::latest()->get();
        return view('admin.testimonials.index', compact('reviews'));
    }

    // 
    public function approve($id)
    {
        $review = Testimonial::findOrFail($id);
        $review->update(['status' => 1]); // Status  (Approved) 

        return back()->with('success', 'Review approved successfully!');
    }

    public function destroy($id)
{
    $review = \App\Models\Testimonial::findOrFail($id);
    $review->delete();

    return back()->with('success', 'Review deleted successfully!');
}

public function showServices()
{
    $testimonials = \App\Models\Testimonial::where('status', 1)->latest()->get();
    return view('frontend.services', compact('testimonials'));
}

}