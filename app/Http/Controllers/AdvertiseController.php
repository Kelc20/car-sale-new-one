<?php

namespace App\Http\Controllers;

use App\Models\AdvertiseRequest;
use App\Models\BrokerPackageRequest;
use App\Models\Price;
use App\Models\Payment;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdvertiseController extends Controller
{
    /**
     * Show advertise form
     */
    public function create()
    {
        // Get single ad prices
        $singleAdPrices = Price::where('type', 'single_ad')
            ->where('is_active', true)
            ->orderBy('price', 'asc')
            ->get();
        
        return view('frontend.advertise_with_us_page', ['singleAdPrices' => $singleAdPrices]);
    }
    
    /**
     * CHECK USER PACKAGE
     */
    public function checkUserPackage(Request $request)
{
    try {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json([
                'success' => true,
                'has_package' => false,
                'message' => 'Please login to check package status.'
            ]);
        }
        
        // Use the model's getActivePackage method
        $package = BrokerPackageRequest::getActivePackage($user->id);
        
        // Also check if package has ads available
        if ($package && $package->hasAdsAvailable()) {
            return response()->json([
                'success' => true,
                'has_package' => true,
                'package' => [
                    'id' => $package->id,
                    'name' => $package->price->name ?? 'Package',
                    'ads_left' => $package->max_ads - $package->ads_used,
                    'expires_at' => $package->expires_at ? $package->expires_at->format('M d, Y') : 'No expiry'
                ]
            ]);
        }
        
        return response()->json([
            'success' => true,
            'has_package' => false,
            'message' => 'No active package with ads found.'
        ]);
        
    } catch (\Exception $e) {
        Log::error('Advertise package check error: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'has_package' => false,
            'message' => 'Error checking package status.'
        ], 500);
    }
}
    /**
     * STORE ADVERTISE REQUEST
     */
    public function store(Request $request)
{
    try {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to submit advertise request.');
        }
        
        // STEP 1: CHECK IF USER HAS ACTIVE PACKAGE WITH ADS
$package = BrokerPackageRequest::getActivePackage($user->id);

// Also check if package has ads available
if ($package && !$package->hasAdsAvailable()) {
    $package = null;
}
        
        $hasPackage = !is_null($package);
        
        // STEP 2: VALIDATION RULES
        $rules = [
            'company_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'ad_type' => 'required|string',
            'duration_days' => 'required|integer|min:1|max:365',
            'target_audience' => 'nullable|string',
            'notes' => 'nullable|string|max:500',
            'terms' => 'required|accepted',
           'ad_image' => 'required|image|max:2048'  
        ];
        
        // If NO package, require price selection (LIKE POSTCONTROLLER)
        if (!$hasPackage) {
            $rules['price_id'] = 'required|exists:prices,id';
        }
        
        $validated = $request->validate($rules);

        DB::beginTransaction();

        $paymentId = null;
        $amount = 0;
        $imageId = null;

        // Handle image upload
        if ($request->hasFile('ad_image')) {
            $file = $request->file('ad_image');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('advertisements', $fileName, 'public');
            
            $image = Image::create([
                'path' => $path,
                'type' => 'advertisement',
                'related_id' => null,
                'related_table' => 'advertise_requests',
            ]);
            
            $imageId = $image->id;
        }

        // STEP 3: DECISION - Package or Payment? (LIKE POSTCONTROLLER)
        if ($hasPackage) {
            // ========== USER HAS PACKAGE - CREATE DIRECTLY ==========
            $advertiseRequest = AdvertiseRequest::create([
                'user_id' => $user->id,
                'broker_package_id' => $package->id,
                'company_name' => $validated['company_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'ad_type' => $validated['ad_type'],
                'duration_days' => $validated['duration_days'],
                'target_audience' => $validated['target_audience'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
                'payment_status' => 'free',
                'amount' => 0,
                'image_id' => $imageId,
                'address' => $validated['address'],
            ]);
            
            // Update image with related_id
            if ($imageId) {
                Image::where('id', $imageId)->update(['related_id' => $advertiseRequest->id]);
            }
            
            // INCREMENT ADS USED IN PACKAGE (LIKE POSTCONTROLLER)
            $package->increment('ads_used');
            
            $message = 'Your advertisement request has been submitted using your package!';
            
            // Return response based on request type
            if ($request->ajax()) {
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'redirect' => route('home')
                ]);
            }
            
        } else {
            // ========== USER HAS NO PACKAGE - REQUIRE PAYMENT ==========
            
            // Check if price_id is present (validation already ensured this)
            $price = Price::findOrFail($validated['price_id']); // use validated data

            $amount = (float) $price->price * (int) $validated['duration_days'];

            if ($amount <= 0) {
                throw new \Exception('Invalid payment amount calculated.');
            }
            
            // Create payment record
            $payment = Payment::create([
                'price_id' => $request->price_id,
                'user_id' => $user->id,
                'name' => $validated['company_name'],
                'address' => $request->input('address', 'Not provided'), 
                'contact_no' => $validated['phone'],
                'email' => $validated['email'],
                'description' => 'Advertisement: ' . $validated['ad_type'],
                'amount' => $amount,
                'duration_days' => $request->duration_days,
                'status' => 'pending',
                'type' => 'ad',
            ]);
            
            $paymentId = $payment->id;
            
            // Handle payment slip upload
            if ($request->hasFile('payment_slip')) {
                $file = $request->file('payment_slip');
                $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('payment_slips', $fileName, 'public');
                
                $slipImage = Image::create([
                    'path' => $path,
                    'type' => 'payment_slip',
                    'related_id' => $payment->id,
                    'related_table' => 'payments',
                ]);
                
                $payment->update(['payment_slip_id' => $slipImage->id]);
            }
            
            // Handle payment code if provided
            if ($request->filled('payment_code')) {
                $payment->update(['payment_code_used' => $request->payment_code]);
            }
            
            // Create advertise request with payment
            $advertiseRequest = AdvertiseRequest::create([
                'user_id' => $user->id,
                'company_name' => $validated['company_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'ad_type' => $validated['ad_type'],
                'duration_days' => $validated['duration_days'],
                'target_audience' => $validated['target_audience'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
                'payment_status' => 'pending',
                'amount' => $amount,
                'payment_id' => $paymentId,
                'price_id' => $request->price_id,
                'image_id' => $imageId,
            ]);
            
            // Update image with related_id
            if ($imageId) {
                Image::where('id', $imageId)->update(['related_id' => $advertiseRequest->id]);
            }
            
            $message = 'Your advertisement request has been submitted successfully! We will review your payment and contact you soon.';
            
            // Return response based on request type
            if ($request->ajax()) {
                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'redirect' => route('home')
                ]);
            }
        }

        DB::commit();

        // For non-AJAX requests
        return redirect()->route('home')->with('success', $message);

    } catch (\Illuminate\Validation\ValidationException $e) {
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        }
        throw $e;
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Advertise request error: ' . $e->getMessage());
        Log::error($e->getTraceAsString());
        
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again.'
            ], 500);
        }

        return redirect()->back()->with('error', 'Something went wrong!')->withInput();
    }
}

    /**
     * Verify payment code (AJAX)
     */
    public function verifyPaymentCode(Request $request)
    {
        $code = trim($request->input('payment_code'));
        
        if (empty($code)) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a payment code.'
            ]);
        }
        
        $user = auth()->user();
        
        if ($user && $user->payment_code === $code) {
            return response()->json([
                'success' => true,
                'message' => 'Payment code verified successfully!'
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Invalid payment code.'
        ]);
    }
    /**
 * ADMIN: List all advertise requests with statistics
 */
public function adminIndex(Request $request)
{
    $query = AdvertiseRequest::with(['user', 'brokerPackage', 'payment.paymentSlip', 'image']);
    
    // Get statistics
    $totalRequests = AdvertiseRequest::count();
    $pendingCount = AdvertiseRequest::where('status', 'pending')->count();
    $approvedCount = AdvertiseRequest::where('status', 'approved')->count();
    $rejectedCount = AdvertiseRequest::where('status', 'rejected')->count();
    $expiredCount = AdvertiseRequest::where('status', 'approved')
        ->where('end_date', '<', now())
        ->count();
    
    // Apply filters
    if ($request->filled('status')) {
        if ($request->status == 'expired') {
            $query->where('status', 'approved')
                  ->where('end_date', '<', now());
        } else {
            $query->where('status', $request->status);
        }
    }

    if ($request->filled('payment_status')) {
        $query->where('payment_status', $request->payment_status);
    }

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('company_name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        });
    }

    $requests = $query->latest()->paginate(15);
    
    return view('admin.advertisement-requests', compact(
        'requests', 
        'totalRequests', 
        'pendingCount', 
        'approvedCount', 
        'rejectedCount',
        'expiredCount'
    ));
}

    /**
 * ADMIN: Show single request
 */
public function adminShow($id)
{
    $request = AdvertiseRequest::with(['user', 'brokerPackage', 'payment.paymentSlip', 'image'])
        ->findOrFail($id);
        
    return view('admin.advertisement-request-details', compact('request'));
}


/**
 * ADMIN: Approve request - KEEPS ORIGINAL DATES
 */
public function approve(Request $request, $id)
{
    $advertiseRequest = AdvertiseRequest::findOrFail($id);
    
    // Check if this is a re-approval after edit
    $isReApproval = $advertiseRequest->status == 'pending' && $advertiseRequest->start_date && $advertiseRequest->end_date;
    
    if ($isReApproval) {
        // This is an edit re-approval - KEEP ORIGINAL DATES
        $advertiseRequest->update([
            'status' => 'approved',
            'approved_at' => now(),
            'rejection_reason' => null,
        ]);
        
        $message = 'Advertise request re-approved successfully! Original dates preserved.';
    } else {
        // This is a new approval - set dates based on today
        $startDate = now();
        $endDate = $startDate->copy()->addDays($advertiseRequest->duration_days);
        
        $advertiseRequest->update([
            'status' => 'approved',
            'approved_at' => $startDate,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'rejection_reason' => null,
        ]);
        
        $message = 'Advertise request approved successfully!';
    }

    // If this was a paid request, update payment status
    if ($advertiseRequest->payment) {
        // Update payment table
        $advertiseRequest->payment->update([
            'status' => 'approved',
            'approved_at' => now()
        ]);
        
        // 🔴 FIXED: Use 'paid' (valid ENUM value) instead of 'approved'
        $advertiseRequest->payment_status = 'paid';
        $advertiseRequest->save();
    }

    return redirect()->route('admin.advertisement-requests.show', $id)
        ->with('success', $message);
}
    /**
     * ADMIN: Reject request
     */
    public function reject(Request $request, $id)
    {
        $advertiseRequest = AdvertiseRequest::findOrFail($id);
        
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);

        $advertiseRequest->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'rejection_reason' => $validated['rejection_reason']
        ]);

        // If this was a paid request, update payment status
        if ($advertiseRequest->payment) {
            $advertiseRequest->payment->update(['status' => 'rejected']);
        }

        return redirect()->route('admin.advertisement-requests.show', $id)
            ->with('success', 'Advertise request rejected.');
    }

    /**
     * ADMIN: Delete request
     */
    public function destroy($id)
    {
        $advertiseRequest = AdvertiseRequest::findOrFail($id);
        
        // Delete image if exists
        if ($advertiseRequest->image) {
            Storage::disk('public')->delete($advertiseRequest->image->path);
            $advertiseRequest->image->delete();
        }
        
        // Delete associated payment if exists
        if ($advertiseRequest->payment) {
            // Delete payment slip image
            if ($advertiseRequest->payment->paymentSlip) {
                Storage::disk('public')->delete($advertiseRequest->payment->paymentSlip->path);
                $advertiseRequest->payment->paymentSlip->delete();
            }
            $advertiseRequest->payment->delete();
        }
        
        $advertiseRequest->delete();

        return redirect()->route('admin.advertisement-requests.index')
            ->with('success', 'Advertise request deleted successfully.');
    }

    /**
     * USER: View my advertise requests
     */
    public function myRequests()
    {
        $user = Auth::user();
        $requests = AdvertiseRequest::where('user_id', $user->id)
            ->with(['brokerPackage', 'payment', 'image'])
            ->latest()
            ->paginate(10);

         return view('userdash.my-advertisement', compact('requests')); 
    }

    /**
 * USER: Update advertise request
 */
public function update(Request $request, $id)
{
    try {
        $user = Auth::user();
        $advertiseRequest = AdvertiseRequest::where('user_id', $user->id)->findOrFail($id);
        
        // Validation rules
        $rules = [
            'company_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'ad_type' => 'required|string',
            'duration_days' => 'required|integer|min:1|max:365',
            'target_audience' => 'nullable|string',
            'notes' => 'nullable|string|max:500',
            'ad_image' => 'nullable|image|max:2048' 
        ];
        
        $validated = $request->validate($rules);

        DB::beginTransaction();

        // Store old values for logging
        $oldValues = [
            'company_name' => $advertiseRequest->company_name,
            'email' => $advertiseRequest->email,
            'phone' => $advertiseRequest->phone,
            'ad_type' => $advertiseRequest->ad_type,
            'duration_days' => $advertiseRequest->duration_days,
            'target_audience' => $advertiseRequest->target_audience,
            'notes' => $advertiseRequest->notes,
        ];

        // Handle image upload if new image is provided
        if ($request->hasFile('ad_image')) {
            // Delete old image
            if ($advertiseRequest->image) {
                Storage::disk('public')->delete($advertiseRequest->image->path);
                $advertiseRequest->image->delete();
            }
            
            // Upload new image
            $file = $request->file('ad_image');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('advertisements', $fileName, 'public');
            
            $image = Image::create([
                'path' => $path,
                'type' => 'advertisement',
                'related_id' => $advertiseRequest->id,
                'related_table' => 'advertise_requests',
            ]);
            
            $advertiseRequest->image_id = $image->id;
        }

        // Update the advertise request - reset status to pending and clear rejection reason
        $advertiseRequest->update([
            'company_name' => $validated['company_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'ad_type' => $validated['ad_type'],
            'duration_days' => $validated['duration_days'],
            'target_audience' => $validated['target_audience'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending', // Reset to pending for admin approval
            'rejection_reason' => null, // Clear any previous rejection reason
            'approved_at' => null, // Clear approval date
            // Don't change start_date and end_date - keep original dates
        ]);

        // If this was a paid request, update payment status back to pending
        if ($advertiseRequest->payment) {
            $advertiseRequest->payment->update([
                'status' => 'pending',
                'approved_at' => null
            ]);
        }

        // Log the update (optional)
        Log::info('Advertise request updated', [
            'user_id' => $user->id,
            'request_id' => $advertiseRequest->id,
            'old_values' => $oldValues,
            'new_values' => $request->only(['company_name', 'email', 'phone', 'ad_type', 'duration_days'])
        ]);

        DB::commit();

        return redirect()->route('user.advertisements')
            ->with('success', 'Your advertisement has been updated and submitted for admin approval.');

    } catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()->back()->withErrors($e->errors())->withInput();
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Advertise update error: ' . $e->getMessage());
        Log::error($e->getTraceAsString());
        
        return redirect()->back()->with('error', 'Something went wrong! Please try again.')->withInput();
    }
}

/**
 * USER: Permanently delete their own advertise request
 */
public function userDestroy($id)
{
    try {
        $user = Auth::user();
        $advertiseRequest = AdvertiseRequest::where('user_id', $user->id)->findOrFail($id);
        
        DB::beginTransaction();
        
        // Store info for logging
        $requestInfo = [
            'id' => $advertiseRequest->id,
            'company' => $advertiseRequest->company_name,
            'status' => $advertiseRequest->status
        ];
        
        // Delete the advertisement image if exists (PERMANENTLY)
        if ($advertiseRequest->image) {
            // Delete file from storage
            if (Storage::disk('public')->exists($advertiseRequest->image->path)) {
                Storage::disk('public')->delete($advertiseRequest->image->path);
            }
            // Force delete the image record
            $advertiseRequest->image->forceDelete();
        }
        
        // If there's a payment associated, handle it
        if ($advertiseRequest->payment_id) {
            $payment = Payment::find($advertiseRequest->payment_id);
            if ($payment) {
                // Delete payment slip image if exists
                if ($payment->paymentSlip) {
                    if (Storage::disk('public')->exists($payment->paymentSlip->path)) {
                        Storage::disk('public')->delete($payment->paymentSlip->path);
                    }
                    $payment->paymentSlip->forceDelete();
                }
                // Force delete the payment
                $payment->forceDelete();
            }
        }
        
        // FORCE DELETE the advertise request (permanent)
        $advertiseRequest->forceDelete();
        
        DB::commit();
        
        Log::info('User permanently deleted their advertise request', [
            'user_id' => $user->id,
            'request_id' => $id,
            'request_details' => $requestInfo
        ]);
        
        return redirect()->route('user.advertisements')
            ->with('success', 'Advertisement permanently deleted successfully.');
            
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('User advertise permanent delete error: ' . $e->getMessage());
        
        return redirect()->route('user.advertisements')
            ->with('error', 'Failed to delete advertisement. Please try again.');
    }
}

/**
 * Get approved advertisements for frontend display
 */
public function getApprovedAds()
{
    try {
        $approvedAds = AdvertiseRequest::where('status', 'approved')
            ->where('payment_status', '!=', 'pending')
            ->where(function($query) {
                $query->whereNull('start_date')
                    ->orWhere('start_date', '<=', now())
                    ->where('end_date', '>=', now());
            })
            ->with(['image'])
            ->latest()
            ->get();
            
        // Organize ads by type
        $ads = [
            'banner_top' => $approvedAds->where('ad_type', 'banner-top')->first(),
            'banner_bottom' => $approvedAds->where('ad_type', 'banner-bottom')->first(),
            'sidebar' => $approvedAds->where('ad_type', 'sidebar')->first(),
            'sponsored_listing' => $approvedAds->where('ad_type', 'sponsored-listing')->take(3),
            'popup' => $approvedAds->where('ad_type', 'popup')->first(),
        ];
        
        return $ads;
        
    } catch (\Exception $e) {
        Log::error('Error fetching approved ads: ' . $e->getMessage());
        return [];
    }
}


/**
 * Process extension request - Stores in payments and images tables
 */
public function extend(Request $request, $id)
{

    try {
        $user = auth()->user();
        $advertisement = AdvertiseRequest::where('user_id', $user->id)->findOrFail($id);
        
        // Validate
        $request->validate([
            'extension_days' => 'required|integer|min:1',
            'total_amount' => 'required|numeric|min:0',
            'payment_code' => 'required|string',
            'payment_slip' => 'required|image|max:2048', 
            'contact_no' => 'required|string',
            'address' => 'nullable|string',
            'price_id' => 'required|exists:prices,id',
        ]);
        
        // VERIFY PAYMENT CODE
        $paymentCode = trim($request->payment_code);
        
        if ($user->payment_code !== $paymentCode) {
            return redirect()->back()->with('error', 'Invalid payment code.');
        }
        
        DB::beginTransaction();
        
        // 1. Upload payment slip
        $file = $request->file('payment_slip');
        $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('payment_slips', $fileName, 'public');
        
        $image = Image::create([
            'path' => $path,
            'type' => 'extend_payment_slip', 
            'related_id' => null,
            'related_table' => 'payments',
        ]);
        
        // 2. Create payment record
        $payment = Payment::create([
            'price_id' => $request->price_id,
            'user_id' => $user->id,
            'name' => $advertisement->company_name,
            'address' => $request->address ?? $advertisement->address ?? '',
            'contact_no' => $request->contact_no,
            'email' => $advertisement->email,
            'description' => "Advertisement Extension #{$advertisement->id} - {$request->extension_days} days",
            'amount' => $request->total_amount,
            'duration_days' => $request->extension_days,
            'status' => 'pending',
            'type' => 'extend',
            'payment_code_used' => $request->payment_code,
            'payment_slip_id' => $image->id,
        ]);
        
        // 3. Update image with payment id
        $image->update(['related_id' => $payment->id]);
        
        // 4. Update advertisement with extension details
        $updateData = [
            'previous_end_date' => $advertisement->end_date,  // Store the OLD end date
            'extended_days' => (int)$request->extension_days, // Cast to integer
            'extension_status' => 'pending',                   // Set status
            'payment_id' => $payment->id,                      // Link to payment
        ];
        
        // Only add address if provided
        if ($request->filled('address')) {
            $updateData['address'] = $request->address;
        }
        
        $advertisement->update($updateData);
        
        DB::commit();
        
        Log::info('Extension SUCCESS - Data saved:', [
            'ad_id' => $advertisement->id,
            'previous_end_date' => $advertisement->previous_end_date,
            'extended_days' => $advertisement->extended_days,
            'extension_status' => $advertisement->extension_status,
            'payment_id' => $advertisement->payment_id
        ]);
        
        return redirect()->route('user.advertisements')
            ->with('success', 'Extension request submitted successfully! Waiting for admin approval.');
        
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Extension error: ' . $e->getMessage());
        return redirect()->back()
            ->with('error', 'Something went wrong: ' . $e->getMessage())
            ->withInput();
    }
}

/**
 * Admin approve extension
 */
public function approveExtension($id)
{
    try {
        $ad = AdvertiseRequest::with('payment')->findOrFail($id);
        
        DB::beginTransaction();
        
        // Update payment status
        if ($ad->payment) {
            $ad->payment->update([
                'status' => 'approved',
                'approved_at' => now()
            ]);
        }
        
        // IMPORTANT: Add days to CURRENT end date
        // If end_date is in the past, add days to today
        $currentEndDate = $ad->end_date;
        
        if ($currentEndDate->isPast()) {
            // If expired, start from today
            $ad->start_date = now();
            $ad->end_date = now()->addDays($ad->extended_days);
        } else {
            // If not expired yet, add to existing end date
            $ad->end_date = $currentEndDate->addDays($ad->extended_days);
        }
        
        $ad->extension_status = 'approved';
        $ad->payment_status = 'paid';
        $ad->save();
        
        DB::commit();
        
        return redirect()->back()
            ->with('success', 'Extension approved! New end date: ' . $ad->end_date->format('Y-m-d'));
        
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Extension approval error: ' . $e->getMessage());
        return redirect()->back()
            ->with('error', 'Failed to approve extension: ' . $e->getMessage());
    }
}

/**
 * ADMIN: Show all extension requests
 */
public function extensionRequests(Request $request)
{
    // Get all advertisements that have extension requests
    $query = AdvertiseRequest::with(['user', 'payment.paymentSlip', 'image'])
        ->whereNotNull('extended_days')
        ->whereNotNull('extension_status');
    
    // Get statistics
    $totalExtensions = AdvertiseRequest::whereNotNull('extended_days')->count();
    $pendingExtensions = AdvertiseRequest::where('extension_status', 'pending')
        ->whereNotNull('extended_days')
        ->count();
    $approvedExtensions = AdvertiseRequest::where('extension_status', 'approved')
        ->whereNotNull('extended_days')
        ->count();
    $rejectedExtensions = AdvertiseRequest::where('extension_status', 'rejected')
        ->whereNotNull('extended_days')
        ->count();
    
    // Apply filters
    if ($request->filled('status')) {
        $query->where('extension_status', $request->status);
    }
    
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('company_name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhereHas('user', function($userQuery) use ($search) {
                  $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
              });
        });
    }
    
    $extensions = $query->latest()->paginate(15);
    
    return view('admin.advertisement-extensions', compact(
        'extensions',
        'totalExtensions',
        'pendingExtensions',
        'approvedExtensions',
        'rejectedExtensions'
    ));
}

/**
 * ADMIN: Show single extension request details
 */
public function extensionShow($id)
{
    $advertisement = AdvertiseRequest::with(['user', 'payment.paymentSlip', 'image'])
        ->findOrFail($id);
    
    return view('admin.advertisement-extension-details', compact('advertisement'));
}

/**
 * ADMIN: Reject extension request
 */
public function rejectExtension(Request $request, $id)
{
    try {
        $ad = AdvertiseRequest::findOrFail($id);
        
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);
        
        DB::beginTransaction();
        
        // Update payment status if exists
        if ($ad->payment) {
            $ad->payment->update([
                'status' => 'rejected',
                'rejected_at' => now()
            ]);
        }
        
        $ad->extension_status = 'rejected';
        $ad->rejection_reason = $validated['rejection_reason'];
        $ad->save();
        
        DB::commit();
        
        return redirect()->route('admin.advertisement-extensions.index')
            ->with('success', 'Extension request rejected successfully.');
        
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Extension rejection error: ' . $e->getMessage());
        return redirect()->back()
            ->with('error', 'Failed to reject extension: ' . $e->getMessage());
    }
}


/**
 * Soft delete an advertisement (move to bin)
 */
/**
 * Soft delete an advertisement (move to bin)
 */
public function softDelete($id)
{
    try {
        DB::beginTransaction();
        
        $ad = AdvertiseRequest::findOrFail($id);
        
        // FIRST: Remove the payment_id reference from the advertise_request
        // This breaks the foreign key constraint relationship
        $paymentId = $ad->payment_id;
        
        if ($paymentId) {
            // Set payment_id to null first (this bypasses the FK constraint)
            $ad->payment_id = null;
            $ad->save();
            
            // NOW we can soft delete the payment
            $payment = Payment::find($paymentId);
            if ($payment) {
                $payment->delete();
            }
        }
        
        // Finally, soft delete the advertisement
        $ad->delete();
        
        DB::commit();
        
        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Advertisement moved to bin successfully'
            ]);
        }
        
        return redirect()->back()
            ->with('success', 'Advertisement moved to bin successfully');
        
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Advertisement soft delete error: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Error moving advertisement to bin: ' . $e->getMessage()
        ], 500);
    }
}
/**
 * Restore a soft deleted advertisement
 */
public function restore($id)
{
    try {
        DB::beginTransaction();
        
        $ad = AdvertiseRequest::withTrashed()->findOrFail($id);
        $ad->restore();
        
        // Restore associated payment if it exists and was soft deleted
        if ($ad->payment_id) {
            $payment = Payment::withTrashed()->find($ad->payment_id);
            if ($payment && $payment->trashed()) {
                $payment->restore();
            }
        }
        
        DB::commit();
        
        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Advertisement restored successfully'
            ]);
        }
        
        return redirect()->route('admin.bin')
            ->with('success', 'Advertisement restored successfully');
        
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Advertisement restore error: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Error restoring advertisement: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Permanently delete an advertisement (force delete)
 */
public function forceDelete($id)
{
    try {
        DB::beginTransaction();
        
        $ad = AdvertiseRequest::withTrashed()->findOrFail($id);
        
        // Delete associated image
        if ($ad->image) {
            Storage::disk('public')->delete($ad->image->path);
            $ad->image->forceDelete();
        }
        
        // Delete associated payment and its payment slip
        if ($ad->payment) {
            if ($ad->payment->paymentSlip) {
                Storage::disk('public')->delete($ad->payment->paymentSlip->path);
                $ad->payment->paymentSlip->forceDelete();
            }
            $ad->payment->forceDelete();
        }
        
        $ad->forceDelete();
        
        DB::commit();
        
        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Advertisement permanently deleted'
            ]);
        }
        
        return redirect()->route('admin.bin')
            ->with('success', 'Advertisement permanently deleted');
        
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Advertisement force delete error: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Error permanently deleting advertisement: ' . $e->getMessage()
        ], 500);
    }
}

}