<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BrokersDetail;
use App\Models\Image;
use Illuminate\Support\Facades\Storage;

class BrokerRegistrationController extends Controller
{

//----------------------------------------- Frontend Broker Register Controllers ------------------------------------------------------------------------------//

    // Step 1: Show Personal Info Form
    public function showPersonalInfo()
    {
        return view('frontend.index');
    }
    
    
   // Store Personal Info
public function storePersonalInfo(Request $request)
{
    $validated = $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email|unique:broker_details,email',
        'phone' => 'required|string|max:20',
    ]);
    
    // CHECK IF USER EXISTS BEFORE ALLOWING APPLICATION
    $userEmail = $validated['email'];
    $user = \App\Models\User::where('email', $userEmail)->first();
    
    if (!$user) {
        return redirect()->back()->withInput()->with('error', 
            'No user account found with this email: ' . $userEmail . 
            '. Please Register First, Before applying as a Broker.');
    }
    
    // CHECK IF USER ROLE IS 'broker'
    if ($user->role != 'broker') {
        return redirect()->back()->withInput()->with('error', 
            'Your account is not registered as a broker. Please contact admin to change your role.');
    }
    
    // CHECK IF USER IS ACTIVE/APPROVED
    if ($user->status != 'active' && $user->status != 'approved') {
        return redirect()->back()->withInput()->with('error', 
            'Your account is not active. Status: ' . ($user->status ?? 'inactive') . 
            '. Please contact Admin.');
    }
    
    // Store in session with consistent key
    session(['broker_data.personal' => $validated]);
    
    return redirect()->route('business-info');
}
    
    // Step 2: Show Business Info Form
    public function showBusinessInfo()
    {
        // Check if user came from personal info
        if (!session('broker_data.personal')) {
            return redirect()->route('brokerRegister')->with('error', 'Please complete personal information first.');
        }
        
        return view('frontend.business-info');
    }
    
    // Store Business Info
    public function storeBusinessInfo(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'license_number' => 'required|string|unique:broker_details,license_number',
            'business_address' => 'required|string',
            'city' => 'required|string|max:100',
        ]);
        
        // Store in session with consistent key
        session(['broker_data.business' => $validated]);
        
        return redirect()->route('professional-info');
    }
    
    // Step 3: Show Professional Info Form
    public function showProfessionalInfo()
    {
        if (!session('broker_data.business')) {
            return redirect()->route('brokerRegister')->with('error', 'Please complete previous steps first.');
        }
        
        return view('frontend.professional-info');
    }
    
    // Store Professional Info
    public function storeProfessionalInfo(Request $request)
    {
        $validated = $request->validate([
            'years_experience' => 'required|string',
            'experience_type' => 'required|string',
            'professional_description' => 'required|string',
        ]);
        
        // Store in session with consistent key
        session(['broker_data.professional' => $validated]);
        
        return redirect()->route('documents');
    }
    
    // Step 4: Show Documents Form
    public function showDocuments()
    {
        if (!session('broker_data.professional')) {
            return redirect()->route('brokerRegister')->with('error', 'Please complete previous steps first.');
        }
        
        return view('frontend.documents');
    }
    
   // Store Documents - UPDATED VERSION with profile picture
public function storeDocuments(Request $request)
{
    // Custom validation - files are required only if they don't already exist
    $rules = [];
    
    // Check if files already exist in session
    $hasExistingLicense = session('broker_data.documents.license_document_path');
    $hasExistingInsurance = session('broker_data.documents.insurance_certificate_path');
    $hasExistingProfile = session('broker_data.documents.profile_picture_path');
    
    // Profile picture is always optional
    $rules['profile_picture'] = 'nullable|image|mimes:jpeg,png,jpg|max:2048'; // 2MB max
    
    // Only require license and insurance if they don't exist
    if (!$hasExistingLicense) {
        $rules['broker_license'] = 'required|file|mimes:pdf,jpg,jpeg,png|max:5120';
    } else {
        $rules['broker_license'] = 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120';
    }
    
    if (!$hasExistingInsurance) {
        $rules['insurance_certificate'] = 'required|file|mimes:pdf,jpg,jpeg,png|max:5120';
    } else {
        $rules['insurance_certificate'] = 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120';
    }
    
    $request->validate($rules);
    
    try {
        // Get existing file paths from session
        $licensePath = session('broker_data.documents.license_document_path');
        $insurancePath = session('broker_data.documents.insurance_certificate_path');
        $profilePath = session('broker_data.documents.profile_picture_path');
        
        // Upload profile picture if provided
        if ($request->hasFile('profile_picture')) {
            $profilePath = $request->file('profile_picture')->store('broker-profile-pictures', 'public');
        }
        
        // Upload new license file if provided
        if ($request->hasFile('broker_license')) {
            $licensePath = $request->file('broker_license')->store('broker-documents', 'public');
        }
        
        // Upload new insurance file if provided
        if ($request->hasFile('insurance_certificate')) {
            $insurancePath = $request->file('insurance_certificate')->store('broker-documents', 'public');
        }
        
        // Store/update ALL file paths in session (including profile picture)
        session(['broker_data.documents' => [
            'profile_picture_path' => $profilePath,
            'license_document_path' => $licensePath,
            'insurance_certificate_path' => $insurancePath,
        ]]);
        
        return redirect()->route('review-submit');
        
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'File upload failed: ' . $e->getMessage());
    }
}
    
    // Step 5: Show Review Page
     public function showReview()
    {
    // Debug: Check what's in session
    \Log::info('Review Page - Session Data:', [
        'personal' => session('broker_data.personal'),
        'business' => session('broker_data.business'),
        'professional' => session('broker_data.professional'),
        'documents' => session('broker_data.documents')
    ]);
    
    // Check if we have enough data
    $hasRequiredData = session('broker_data.personal') && 
                       session('broker_data.business') && 
                       session('broker_data.professional');
    
    if (!$hasRequiredData) {
        return redirect()->route('brokerRegister')
            ->with('error', 'Please complete all steps before review.');
    }
    
    // Pass all data to view
    return view('frontend.review-submit');
    // Don't pass data as array - views will access session directly
    }
    
    // Submit Final Application
    public function submitApplication(Request $request)
    {
    // Get ALL data from session
    $allData = array_merge(
        session('broker_data.personal', []),
        session('broker_data.business', []),
        session('broker_data.professional', []),
        session('broker_data.documents', [])
    );

    \Log::info('DEBUG: All data for submission', $allData);
    
    if (empty($allData)) {
        return redirect()->route('brokerRegister')->with('error', 'Session expired. Please start again.');
    }
    
    try {
        // 1. CHECK IF USER EXISTS IN users TABLE WITH EMAIL
        $userEmail = $allData['email'] ?? '';
        
        if (empty($userEmail)) {
            return redirect()->back()->with('error', 'Email address not found in application data.');
        }
        
        // Check if user exists
        $user = \App\Models\User::where('email', $userEmail)->first();
        
        if (!$user) {
            return redirect()->back()->with('error', 
                'User account not found. Please register as a user first with email: ' . $userEmail);
        }
        
        // 2. CHECK IF USER ROLE IS 'broker'
        if ($user->role != 'broker') {
            return redirect()->back()->with('error', 
                'Your account is not registered as a broker. Your current role is: ' . ($user->role ?? 'not set') . 
                '. Please contact admin to change your role to "broker".');
                 
        }
        
        // 3. CHECK IF ADMIN HAS GIVEN PERMISSION/STATUS
        // Check if user status is 'active' or 'approved'
        if ($user->status != 'active' && $user->status != 'approved') {
            return redirect()->back()->with('error', 
                'Your broker account is not active. Current status: ' . ($user->status ?? 'not set') . 
                '. Please wait for admin approval or contact administrator.');
        }
        
       // 4. CHECK IF USER IS VERIFIED

         $userStatus = strtolower(trim($user->status));
         if (empty($user->email_verified_at) && $userStatus !== 'approved' && $userStatus !== 'active') {
        return redirect()->back()->with('error', 'Please verify your email address before submitting broker application.');
        }
        
        // 5. CHECK IF BROKER ALREADY REGISTERED IN broker_details TABLE
        $existingBroker = BrokersDetail::where('email', $userEmail)->first();
        if ($existingBroker) {
            return redirect()->back()->with('error', 
                'You have already submitted a broker application. Application status: ' . 
                ($existingBroker->status ?? 'pending') . 
                '. Please wait for admin review.');
        }
        
        // 6. CHECK IF LICENSE NUMBER ALREADY EXISTS
        $existingLicense = BrokersDetail::where('license_number', $allData['license_number'] ?? '')->first();
        if ($existingLicense) {
            return redirect()->back()->with('error', 
                'License number ' . ($allData['license_number'] ?? '') . ' is already registered.');
        }
        
        // 7. CREATE BROKER RECORD
       $broker = BrokersDetail::create([
            'user_id' => $user->id,
            'first_name' => $allData['first_name'] ?? '',
            'last_name' => $allData['last_name'] ?? '',
            'email' => $allData['email'] ?? '',
            'phone' => $allData['phone'] ?? '',
            'company_name' => $allData['company_name'] ?? '',
            'license_number' => $allData['license_number'] ?? '',
            'business_address' => $allData['business_address'] ?? '',
            'city' => $allData['city'] ?? '',
            'years_experience' => $allData['years_experience'] ?? '',
            'experience_type' => $allData['experience_type'] ?? '',
            'professional_description' => $allData['professional_description'] ?? '',
            'license_document_path' => $allData['license_document_path'] ?? '',
            'insurance_certificate_path' => $allData['insurance_certificate_path'] ?? '',
            'status' => 'pending',
        ]);

        // 8. SAVE PROFILE PICTURE IN images TABLE IF EXISTS
        // 8. SAVE PROFILE PICTURE IN images TABLE IF EXISTS
if (!empty($allData['profile_picture_path'])) {
    \Log::info('DEBUG: Saving profile picture to images table', [
        'path' => $allData['profile_picture_path'],
        'broker_id' => $broker->id,
        'allData_keys' => array_keys($allData)
    ]);

    try {
        // Use the Image model instead of DB::table
        $image = new \App\Models\Image();
        $image->path = $allData['profile_picture_path'];
        $image->type = 'profile_picture';
        $image->related_id = $broker->id;
        $image->related_table = 'broker_details';
        $image->save();

        \Log::info('DEBUG: Profile picture saved successfully to images table', [
            'image_id' => $image->id,
            'path' => $image->path
        ]);
    } catch (\Exception $e) {
        \Log::error('DEBUG: Failed to save profile picture: ' . $e->getMessage());
        \Log::error('DEBUG: Error details:', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
    }
} else {
    \Log::warning('DEBUG: No profile picture path found in allData!', [
        'allData' => $allData
    ]);
}
    
        
        // 9. CLEAR SESSION
        session()->forget([
        'broker_data.personal',
         'broker_data.business', 
        'broker_data.professional',
        'broker_data.documents'
       ]);

       // ADD THIS LINE - Redirect after submission
        return redirect()->route('brokerRegister')->with('success', 'Application submitted successfully!');
        
        // 10. LOG THE SUBMISSION
        \Log::info('Broker application submitted', [
            'user_id' => $user->id,
            'user_email' => $user->email,
            'broker_id' => $broker->id,
            'license_number' => $broker->license_number
        ]);
        
        // 11. SEND EMAIL NOTIFICATION (optional)
        // \Mail::to($user->email)->send(new BrokerApplicationSubmitted($broker));
        // \Mail::to(env('ADMIN_EMAIL'))->send(new NewBrokerApplication($broker));
        
        // In your submitApplication method, change the redirect line to:

        
    } catch (\Illuminate\Database\QueryException $e) {
        \Log::error('Database error in broker submission: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Database error. Please try again.');
        
    } catch (\Exception $e) {
        \Log::error('Broker submission error: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Error submitting application: ' . $e->getMessage());
    }
}



//-----------------------------------------Backend Broker Controllers ------------------------------------------------------------------------------//

public function adminBrokersList(Request $request)
{
    // Start query
    $query = BrokersDetail::query();
    
    // Search - if search parameter exists and not empty
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('first_name', 'like', "%$search%")
              ->orWhere('last_name', 'like', "%$search%")
              ->orWhere('email', 'like', "%$search%")
              ->orWhere('license_number', 'like', "%$search%")
              ->orWhere('company_name', 'like', "%$search%");
        });
    }
    
    // Filter by status - only if status is provided and not empty
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }
    
    // If status is empty string (from "All Applications"), don't filter
    
    // Order and paginate
    $brokers = $query->orderBy('created_at', 'desc')->paginate(10);
    
    return view('admin.broker-approvals', compact('brokers'));
}

public function showBroker($id)
{
    try {
        $broker = BrokersDetail::with('user')->find($id);
        
        if (!$broker) {
            return response()->json([
                'success' => false,
                'error' => 'Broker not found'
            ], 404);
        }
        
        // Render view as HTML string
        $html = view('admin.partials.broker-details', compact('broker'))->render();
        
        return response()->json([
            'success' => true,
            'html' => $html
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Error in showBroker: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'error' => 'Server error: ' . $e->getMessage()
        ], 500);
    }
}

// Add method to update broker status
public function updateStatus(Request $request, $id)
{
   
    
    $request->validate([
        'status' => 'required|in:pending,approved,rejected,active,suspended'
    ]);
    
    $broker = BrokersDetail::findOrFail($id);
    $oldStatus = $broker->status;
    $broker->update(['status' => $request->status]);
    
    // Optional: Update user status if needed
    if ($broker->user) {
        $broker->user->update(['status' => $request->status]);
    }
    
    // Log the change
    \Log::info('Broker status updated', [
        'broker_id' => $broker->id,
        'old_status' => $oldStatus,
        'new_status' => $request->status,
        'admin_id' => auth()->id()
    ]);
    
    return response()->json([
        'success' => true,
        'message' => 'Status updated successfully',
        'status' => $broker->status
    ]);
}

public function deleteBroker($id)
{
    try {
        $broker = BrokersDetail::findOrFail($id);
        
        // Optional: Delete associated files from storage
        if ($broker->license_document_path) {
            Storage::delete('public/' . $broker->license_document_path);
        }
        if ($broker->insurance_certificate_path) {
            Storage::delete('public/' . $broker->insurance_certificate_path);
        }
        
        // Delete the broker record
        $broker->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Broker deleted successfully'
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Error deleting broker: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'error' => 'Failed to delete broker'
        ], 500);
    }
}

//----------------------------------------- Frontend Broker Display Controllers ---------------------------------------------------------------//


public function frontendBrokers()
{
    // Fetch approved/active brokers from database
    $brokers = BrokersDetail::whereIn('status', ['approved', 'active'])
        ->orderBy('created_at', 'desc')
        ->paginate(4);  
    
    return view('frontend.findBroker', compact('brokers'));
}

/**
 * Display single broker profile page
 */
public function showBrokerProfile($id)
{
    $broker = BrokersDetail::whereIn('status', ['approved', 'active'])
        ->findOrFail($id);
    
    return view('frontend.broker-profile', compact('broker'));
}

/**
 * Display all brokers listing page
 */
public function brokerListingPage(Request $request)
{
    $query = BrokersDetail::whereIn('status', ['approved', 'active']);
    
    // Optional: Add search filter
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('first_name', 'like', "%$search%")
              ->orWhere('last_name', 'like', "%$search%")
              ->orWhere('email', 'like', "%$search%")
              ->orWhere('company_name', 'like', "%$search%")
              ->orWhere('professional_description', 'like', "%$search%");
        });
    }
    
    // Optional: Add experience filter
    if ($request->filled('experience')) {
        $query->where('years_experience', '>=', $request->experience);
    }
    
    $brokers = $query->orderBy('created_at', 'asc')->paginate(4);;
    
    return view('frontend.broker-listing', compact('brokers'));
}

}