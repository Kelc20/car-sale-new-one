<?php

namespace App\Http\Controllers;

use App\Models\Price;
use App\Models\BrokersDetail;
use App\Models\BrokerPackageRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PackageController extends Controller
{


     private function hasPendingRequest($userId)
    {
        return BrokerPackageRequest::where('user_id', $userId)
            ->where('status', 'pending')
            ->exists();
    }

    /**
     * Check if user has active package
     */
    private function hasActivePackage($userId)
    {
        return BrokerPackageRequest::where('user_id', $userId)
            ->where('status', 'approved')
            ->where(function($query) {
                $query->where('expires_at', '>', now())
                      ->orWhereNull('expires_at');
            })
            ->exists();
    }

    private function hasUsedFreePackageBefore($userId)
{
    $freePackage = Price::where('type', 'package')
        ->where('price', 0)
        ->where('is_active', true)
        ->first();
        
    if (!$freePackage) {
        return false;
    }
    
    // Check if broker has EVER been approved OR EXPIRED for free package
    return BrokerPackageRequest::where('user_id', $userId)
        ->where('price_id', $freePackage->id)
        ->whereIn('status', ['approved', 'expired'])  // ← CORRECT LINE
        ->exists();
}




    public function index()
{
    // Check if user is a logged-in broker
    $user = Auth::user();
    $isBroker = false;
    $hasActiveFreePackage = false;
    $hasPendingRequest = false;
    $freePackageRequest = null;
    $daysRemaining = 0;
    $hasUsedFreePackageBefore = false;
    
    if ($user && $user->role == 'broker') {
    $isBroker = true;
    
    // Check for ANY pending request (free OR paid)
    $hasPendingRequest = $this->hasPendingRequest($user->id);
    
    // Get broker details
    $brokerDetail = BrokersDetail::where('user_id', $user->id)->first();
    
    // Get free package (price = 0) if exists
    $freePackage = Price::where('type', 'package')
        ->where('price', 0)
        ->where('is_active', true)
        ->first();
        
    if ($freePackage && $brokerDetail) {
        // Check if broker has any request for free package
        $freePackageRequest = BrokerPackageRequest::where('user_id', $user->id)
            ->where('price_id', $freePackage->id)
            ->latest()
            ->first();
            
        if ($freePackageRequest) {
            if ($freePackageRequest->status == 'pending') {
                // Already handled by hasPendingRequest above
            } elseif ($freePackageRequest->status == 'approved' && 
                      $freePackageRequest->expires_at && 
                      now()->lessThanOrEqualTo($freePackageRequest->expires_at)) {
                $hasActiveFreePackage = true;
                $daysRemaining = now()->diffInDays($freePackageRequest->expires_at);
            }
        }

        // Check if used free package before (including expired)
        $hasUsedFreePackageBefore = $this->hasUsedFreePackageBefore($user->id);
    }
}
    
    // Get ONLY paid packages (price > 0)
    $packages = Price::where('type', 'package')
                    ->where('is_active', true)
                    ->where('price', '>', 0)  // Only paid packages
                    ->orderBy('sort_order')
                    ->paginate(6);
    
    // Group by duration for tabs
    $monthlyPackages = $packages->where('duration_days', 30)->values();
    $quarterlyPackages = $packages->where('duration_days', 90)->values();
    $yearlyPackages = $packages->where('duration_days', 365)->values();
    
    // Get free package if exists (price = 0)
    $freePackage = Price::where('type', 'package')
        ->where('price', 0)
        ->where('is_active', true)
        ->first();
    
    return view('frontend.packages.index', compact(
        'packages', 
        'monthlyPackages', 
        'quarterlyPackages', 
        'yearlyPackages',
        'freePackage',  // This could be null
        'isBroker',
        'hasActiveFreePackage',
        'hasPendingRequest',
        'freePackageRequest',
        'daysRemaining',
        'hasUsedFreePackageBefore'
    ));
}

    public function show($id)
{
    $package = Price::where('type', 'package')
        ->where('is_active', true)
        ->findOrFail($id);
        
    // Check if user is a logged-in broker
    $user = Auth::user();
    $isBroker = false;
    $hasActiveFreePackage = false;
    $hasPendingRequest = false;
    $daysRemaining = 0;
    
    // ADD THESE TWO VARIABLES:
    $hasActivePackage = false;
    $activePackageInfo = null;
    
    if ($user && $user->role == 'broker') {
        $isBroker = true;
        
        // CHECK FOR ACTIVE PACKAGE (PAID OR FREE)
        $activePackage = BrokerPackageRequest::where('user_id', $user->id)
            ->where('status', 'approved')
            ->where(function($query) {
                $query->where('expires_at', '>', now())  // Not expired
                      ->orWhereNull('expires_at');       // No expiration date
            })
            ->with('price')
            ->first();
        
        if ($activePackage) {
            $hasActivePackage = true;
            
            // Get package info
            $activePackageInfo = [
                'package' => $activePackage,
                'price' => $activePackage->price
            ];
        }
        
        // Check if this is the free package
        if ($package->price == 0) {
            $brokerDetail = BrokersDetail::where('user_id', $user->id)->first();
            
            if ($brokerDetail) {
                // Check for free package requests
                $freePackageRequest = BrokerPackageRequest::where('user_id', $user->id)
                    ->where('price_id', $package->id)
                    ->latest()
                    ->first();
                    
                if ($freePackageRequest) {
                    if ($freePackageRequest->status == 'pending') {
                        $hasPendingRequest = true;
                    } elseif ($freePackageRequest->status == 'approved' && 
                              $freePackageRequest->expires_at && 
                              now()->lessThanOrEqualTo($freePackageRequest->expires_at)) {
                        $hasActiveFreePackage = true;
                        $daysRemaining = now()->diffInDays($freePackageRequest->expires_at);
                    }
                }
            }
        }
    }
    
    // Get related packages (same type, exclude current)
    $relatedPackages = Price::where('type', 'package')
        ->where('is_active', true)
        ->where('id', '!=', $id)
        ->orderBy('sort_order')
        ->limit(3)
        ->get();
        
    return view('frontend.packages.show', compact(
        'package', 
        'relatedPackages',
        'isBroker',
        'hasActivePackage',  // ADD THIS
        'activePackageInfo', // ADD THIS
        'hasActiveFreePackage',
        'hasPendingRequest',
        'daysRemaining'
    ));
}

    /**
     * Show free package request form
     */
    public function showRequestForm($id)
    {
        $user = Auth::user();
        
        if (!$user || $user->role != 'broker') {
            return redirect()->route('packages.index')
                ->with('error', 'Only brokers can request free packages.');
        }
        
        $package = Price::where('id', $id)
            ->where('type', 'package')
            ->where('price', 0)
            ->where('is_active', true)
            ->firstOrFail();
            
        $brokerDetail = BrokersDetail::where('user_id', $user->id)->first();
        
        if (!$brokerDetail) {
            return redirect()->route('packages.index')
                ->with('error', 'Broker details not found. Please complete your broker profile first.');
        }
        
        // Check if broker has EVER used free package before (one-time only)
            $hasUsedFreePackageBefore = $this->hasUsedFreePackageBefore($user->id);
            if ($hasUsedFreePackageBefore) {
                return redirect()->route('packages.index')
                    ->with('error', 'You have already used your free package trial. Please purchase a paid package.');
            }

        
        // Check if already has active free package
        $activeRequest = BrokerPackageRequest::where('user_id', $user->id)
            ->where('price_id', $package->id)
            ->where('status', 'approved')
            ->where('expires_at', '>', now())
            ->first();
            
        if ($activeRequest) {
            return redirect()->route('packages.index')
                ->with('info', 'You already have an active free package. Expires: ' . 
                    $activeRequest->expires_at->format('M d, Y'));
        }
        
        // Check if has pending request
        $pendingRequest = BrokerPackageRequest::where('user_id', $user->id)
            ->where('price_id', $package->id)
            ->where('status', 'pending')
            ->first();
            
        if ($pendingRequest) {
            return redirect()->route('packages.index')
                ->with('info', 'You already have a pending request for free package.');
        }
        
        return view('frontend.packages.request-free', compact('package', 'brokerDetail'));
    }

    /**
     * Submit free package request
     */
  public function submitRequest(Request $request, $id)
    {
        $user = Auth::user();
        
        if (!$user || $user->role != 'broker') {
            return redirect()->route('packages.index')
                ->with('error', 'Only brokers can request free packages.');
        }
        
        // CHECK 1: If broker has any pending request
        if ($this->hasPendingRequest($user->id)) {
            return redirect()->route('packages.index')
                ->with('error', 'You already have a pending package request. Please wait for admin approval.');
        }
        
        $package = Price::where('id', $id)
            ->where('type', 'package')
            ->where('price', 0)
            ->where('is_active', true)
            ->firstOrFail();
        
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'contact_number' => 'required|string|max:20',
            'terms' => 'required|accepted'
        ]);
        
        // Check if broker has EVER used free package before
        $hasUsedFreePackageBefore = $this->hasUsedFreePackageBefore($user->id);
        if ($hasUsedFreePackageBefore) {
            return redirect()->route('packages.index')
                ->with('error', 'You have already used your free package trial. Please purchase a paid package.');
        }
        
        // Create new request
        BrokerPackageRequest::create([
            'user_id' => $user->id,
            'price_id' => $package->id,
            'status' => 'pending',
            'name' => $validated['name'],
            'email' => $validated['email'],
            'contact_number' => $validated['contact_number'],
            'is_paid' => false,
            'amount_paid' => 0,
            'posts_used' => 0,
            'ads_used' => 0,
            'max_posts' => isset(json_decode($package->category_limits, true)['post']) ? json_decode($package->category_limits, true)['post'] : 0,
            'max_ads' => isset(json_decode($package->category_limits, true)['ad']) ? json_decode($package->category_limits, true)['ad'] : 0
        ]);
        
        return redirect()->route('packages.index')
            ->with('success', 'Free package request submitted successfully! Please wait for admin approval.');
    }
    /**
     * Check if broker can access free trial (AJAX endpoint)
     */
    public function checkFreeTrialEligibility()
    {
        $user = Auth::user();
        
        if (!$user || $user->role != 'broker') {
            return response()->json([
                'eligible' => false,
                'message' => 'Only brokers are eligible for free trial.'
            ]);
        }
        
        $brokerDetail = BrokersDetail::where('user_id', $user->id)->first();
        
        if (!$brokerDetail) {
            return response()->json([
                'eligible' => false,
                'message' => 'Broker details not found.'
            ]);
        }
        
        // Get free package
        $freePackage = Price::where('type', 'package')
            ->where('price', 0)
            ->where('is_active', true)
            ->first();
            
        if (!$freePackage) {
            return response()->json([
                'eligible' => false,
                'message' => 'No free package available.'
            ]);
        }
        
        // Check for existing requests
       $packageRequest = BrokerPackageRequest::where('user_id', $user->id)
            ->where('price_id', $freePackage->id)
            ->latest()
            ->first();  
            
       if ($packageRequest) {
            if ($packageRequest->status == 'pending') {
                return response()->json([
                    'eligible' => false,
                    'message' => 'Your free package request is pending admin approval.',
                    'status' => 'pending'
                ]);
            } elseif ($packageRequest->status == 'approved') {
                if ($packageRequest->expires_at && now()->greaterThan($packageRequest->expires_at)) {
                    return response()->json([
                        'eligible' => false,
                        'message' => 'Your free package has expired.',
                        'status' => 'expired'
                    ]);
                } else {
                    $daysRemaining = now()->diffInDays($packageRequest->expires_at);
                    return response()->json([
                        'eligible' => true,
                        'message' => 'You have an active free package.',
                        'status' => 'active',
                        'days_remaining' => $daysRemaining,
                        'posts_used' => $packageRequest->posts_used,
                        'max_posts' => $packageRequest->max_posts,
                        'ads_used' => $packageRequest->ads_used,
                        'max_ads' => $packageRequest->max_ads
                    ]);
                }
            } elseif ($packageRequest->status == 'rejected') {
                return response()->json([
                    'eligible' => false,
                    'message' => 'Your free package request was rejected.',
                    'status' => 'rejected'
                ]);
            }
        } 
        
        // No existing request - eligible to apply
        return response()->json([
            'eligible' => true,
            'message' => 'You can apply for free package.',
            'status' => 'can_apply'
        ]); 
    }

    /**
 * Handle paid package purchase
 */
public function purchasePackage(Request $request, $id)
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Please login to purchase packages.');
        }

        // CHECK 1: If broker has any pending request
        if ($this->hasPendingRequest($user->id)) {
            return redirect()->back()
                ->with('error', 'You already have a pending package request. Please wait for admin approval before requesting another package.');
        }
        
        $package = Price::where('id', $id)
            ->where('type', 'package')
            ->where('is_active', true)
            ->where('price', '>', 0)
            ->firstOrFail();
        
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'contact_number' => 'required|string|max:20',
            'payment_receipt' => 'required|file|max:2048',
             'payment_code' => 'required|string|max:50',
            'terms' => 'required|accepted'
        ]);

        // Check if payment code matches user's payment code
    if (!$user->payment_code || $user->payment_code !== $request->payment_code) {
        return redirect()->back()
            ->with('error', 'Invalid payment code. Please check your email for the correct payment code.')
            ->withInput();
    }
        
        // Handle file upload
        $receiptPath = null;
        if ($request->hasFile('payment_receipt')) {
            $receiptPath = $request->file('payment_receipt')->store('payment-receipts', 'public');
        }
        
        // Create purchase request
        BrokerPackageRequest::create([
            'user_id' => $user->id,
            'price_id' => $package->id,
            'status' => 'pending',
            'name' => $validated['name'],
            'email' => $validated['email'],
            'contact_number' => $validated['contact_number'],
            'payment_receipt' => $receiptPath,
             'payment_code' => $request->payment_code,
            'is_paid' => true,
            'amount_paid' => $package->price,
            'posts_used' => 0,
            'ads_used' => 0,
            'max_posts' => isset(json_decode($package->category_limits, true)['post']) ? json_decode($package->category_limits, true)['post'] : 0,
            'max_ads' => isset(json_decode($package->category_limits, true)['ad']) ? json_decode($package->category_limits, true)['ad'] : 0
        ]);
        
        return redirect()->route('packages.index')
            ->with('success', 'Purchase request submitted successfully! We will review your payment and activate your package soon.');
    }



/**
 * Show broker packages dashboard page
 */
public function brokerDashboard()
{
    $user = Auth::user();
    
    // Redirect if not broker
    if (!$user || $user->role !== 'broker') {
        return redirect()->route('dashboard')->with('error', 'Broker access only');
    }
    
    // Get active packages for this broker
    $activePackages = BrokerPackageRequest::where('user_id', $user->id)
        ->where('status', 'approved')
        ->where('expires_at', '>', now())
        ->with('price')
        ->get();
    
    // Get pending requests
    $pendingRequests = BrokerPackageRequest::where('user_id', $user->id)
        ->where('status', 'pending')
        ->with('price')
        ->get();
    
    // Get purchase history
    $purchaseHistory = BrokerPackageRequest::where('user_id', $user->id)
        ->whereIn('status', ['approved', 'expired', 'rejected'])
        ->orderBy('created_at', 'desc')
        ->with('price')
        ->paginate(10);
    
    // FIX: Change from $availablePackages to $packages
    $packages = Price::where('type', 'package')
        ->where('is_active', true)
        ->where('price', '>', 0)
        ->orderBy('price', 'asc')
        ->paginate(9);
    
    // Check free package status
    $freePackage = Price::where('type', 'package')
        ->where('price', 0)
        ->where('is_active', true)
        ->first();
    
    $hasActiveFreePackage = false;
    $hasPendingFreeRequest = false;
    $hasUsedFreePackageBefore = false;
    $daysRemaining = 0;
    
    if ($freePackage) {
        // Check active free package
        $activeFree = BrokerPackageRequest::where('user_id', $user->id)
            ->where('price_id', $freePackage->id)
            ->where('status', 'approved')
            ->where('expires_at', '>', now())
            ->first();
            
        if ($activeFree) {
            $hasActiveFreePackage = true;
            $daysRemaining = now()->diffInDays($activeFree->expires_at);
        }
        
        // Check pending free request
        $hasPendingFreeRequest = BrokerPackageRequest::where('user_id', $user->id)
            ->where('price_id', $freePackage->id)
            ->where('status', 'pending')
            ->exists();
        
        // Check if used free package before
        $hasUsedFreePackageBefore = BrokerPackageRequest::where('user_id', $user->id)
            ->where('price_id', $freePackage->id)
            ->whereIn('status', ['approved', 'expired'])
            ->exists();
    }
    
    // Stats
    $totalSpent = BrokerPackageRequest::where('user_id', $user->id)
        ->where('status', 'approved')
        ->where('is_paid', true)
        ->sum('amount_paid');
    
    $expiringSoon = BrokerPackageRequest::where('user_id', $user->id)
        ->where('status', 'approved')
        ->where('expires_at', '>', now())
        ->where('expires_at', '<', now()->addDays(7))
        ->count();
    
    // FIX: Change 'availablePackages' to 'packages' in compact
    return view('userdash.brokerPackages', compact(
        'activePackages',
        'pendingRequests',
        'purchaseHistory',
        'packages', // Changed from 'availablePackages' to 'packages'
        'freePackage',
        'hasActiveFreePackage',
        'hasPendingFreeRequest',
        'hasUsedFreePackageBefore',
        'daysRemaining',
        'totalSpent',
        'expiringSoon'
    ));
}

}