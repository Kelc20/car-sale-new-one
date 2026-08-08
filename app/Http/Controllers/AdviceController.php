<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdviceRequest;


class AdviceController extends Controller
{

    //--------------------------------------------------- Frontend --------------------------------------------------------------------------//

    public function store(Request $request)
    {
        // Validate form data
        $validated = $request->validate([
            'advice_type' => 'required|string|max:255',
            'vehicle_category' => 'required|string|max:255',
            'consultation_format' => 'required|string|max:255',
            'urgency_level' => 'nullable|string|max:255',
            'preferred_date' => 'nullable|date',
            'preferred_time' => 'nullable|string|max:255',
            'vehicle_information' => 'nullable|string',
            'specific_question' => 'required|string',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
        ]);

        // Check if user exists with this email
    $user = \App\Models\User::where('email', $validated['email'])->first();
    
    if (!$user) {
        return redirect()->back()
            ->withInput()  // Keep form data
            ->with('error', 'No account found with email: ' . $validated['email'] . '. Please register first.');
    }

        // Add default status
        $validated['status'] = 'pending';

        // Save to database
        AdviceRequest::create($validated);

        // Redirect with success message
        return redirect()->back()->with('success', 'Your advice request has been submitted successfully! Our experts will contact you within 24 hours.');
    }


//---------------------------------------------------------------- Admin Dashboard --------------------------------------------------------//

         public function adminAdviceRequests()
{
    // Get search term
    $search = request('search');
    
    // Start query
    $query = AdviceRequest::query();
    
    // If search exists
    if ($search) {
        $query->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
    }
    
    // If status filter exists
    if (request('status')) {
        $query->where('status', request('status'));
    }
    
    // Get results
    $adviceRequests = $query->orderBy('created_at', 'desc')->paginate(6);
    $totalRequests = AdviceRequest::count();
    
    return view('admin.advice-requests', compact('adviceRequests', 'totalRequests'));
}

   

  public function sendReply(Request $request, $id)
{
    try {
        // 1. Find the advice request
        $adviceRequest = AdviceRequest::findOrFail($id);
        
        // 2. Get the reply text from admin
        $replyText = $request->input('reply_text');
        
        // 3. Validate
        if (empty($replyText)) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter your response'
            ], 422);
        }
        
        // 4. Update database - USE EXISTING FIELDS!
        $adviceRequest->update([
            'status' => 'replied',           // Change status
            'admin_notes' => $replyText,     // Store reply text
            'assigned_at' => now(),          // Use as replied_at timestamp
            'assigned_to' => 1,              // Default admin ID (or auth()->id() if you have login)
        ]);
        
        // 5. Return success response
        return response()->json([
            'success' => true,
            'message' => '✅ Reply saved successfully! Status updated to "Replied".'
        ]);
        
    } catch (\Exception $e) {
        // Log the error
        \Log::error('Send reply error: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => '❌ Error: ' . $e->getMessage()
        ], 500);
    }
}


}
