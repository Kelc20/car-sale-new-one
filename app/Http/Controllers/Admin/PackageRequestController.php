<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BrokerPackageRequest;
use App\Models\Price;
use Illuminate\Http\Request;
use App\Models\Image;
use Illuminate\Support\Facades\Auth;

class PackageRequestController extends Controller
{
    /**
     * Display all package requests
     */
    public function index()
    {
        $requests = BrokerPackageRequest::with(['user', 'price'])
            ->latest()
            ->paginate(20);
        
        return view('admin.package-requests.index', compact('requests'));
    }

    /**
     * Show single request details
     */
    public function show($id)
    {
        $request = BrokerPackageRequest::with(['user', 'price'])
            ->findOrFail($id);
        
        return view('admin.package-requests.show', compact('request'));
    }

    /**
     * Approve a package request
     */
     public function approve($id)
    {
        $packageRequest = BrokerPackageRequest::with(['user', 'price'])->findOrFail($id);
        
        // Step 1: Check if user already has an active package
        $this->expireAllActivePackages($packageRequest->user_id);
        
        // Step 2: Get category limits
        $categoryLimits = $packageRequest->price->category_limits 
            ? json_decode($packageRequest->price->category_limits, true) 
            : [];
        
        // Step 3: Calculate expiration date
        $package = $packageRequest->price;
        $expiresAt = now()->addDays($package->duration_days);
        
        // Step 4: Update ALL other pending requests to rejected
        $this->rejectOtherPendingRequests($packageRequest->user_id, $packageRequest->id);
        
        // Step 5: Approve this request
        $packageRequest->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => Auth::id(),
            'starts_at' => now(),
            'expires_at' => $expiresAt,
           'max_posts' => isset($categoryLimits['post']) ? $categoryLimits['post'] : 0,
            'max_ads' => isset($categoryLimits['ad']) ? $categoryLimits['ad'] : 0,
            'max_featured' => $categoryLimits['featured_post'] ?? 0,
            'posts_used' => 0,
            'ads_used' => 0,
            'featured_used' => 0
        ]);
        
        return redirect()->route('admin.package-requests.index')
            ->with('success', 'Package approved! Any previous active packages have been expired and other pending requests rejected.');
    }

    /**
     * Helper method to expire all other active packages for a user
     */
    private function expireAllActivePackages($userId)
    {
        BrokerPackageRequest::where('user_id', $userId)
            ->where('status', 'approved')
            ->update([
                'status' => 'expired',
                'expires_at' => now()
            ]);
    }

    private function rejectOtherPendingRequests($userId, $currentRequestId)
    {
        BrokerPackageRequest::where('user_id', $userId)
            ->where('id', '!=', $currentRequestId)
            ->where('status', 'pending')
            ->update([
                'status' => 'rejected',
                'rejected_at' => now(),
                'rejected_by' => Auth::id()
            ]);
    }

    /**
     * Reject a package request
     */
    public function reject($id)
    {
        $packageRequest = BrokerPackageRequest::findOrFail($id);
        
        $packageRequest->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'rejected_by' => Auth::id()
        ]);
        
        return redirect()->route('admin.package-requests.index')
            ->with('success', 'Package request rejected.');
    }
    /**
     * Delete a package request
     */
    public function destroy($id)
    {
        $packageRequest = BrokerPackageRequest::findOrFail($id);
        $packageRequest->delete();
        
        return redirect()->route('admin.package-requests.index')
            ->with('success', 'Package request deleted successfully.');
    }

    /**
     * View all active packages
     */
    public function activePackages()
    {
        $activePackages = BrokerPackageRequest::with(['user', 'price'])
            ->where('status', 'approved')
            ->where('expires_at', '>', now())
            ->latest()
            ->paginate(20);
        
        return view('admin.package-requests.active', compact('activePackages'));
    }

    /**
     * View all expired packages
     */
    public function expiredPackages()
    {
        $expiredPackages = BrokerPackageRequest::with(['user', 'price'])
            ->where(function($query) {
                $query->where('status', 'expired')
                      ->orWhere(function($q) {
                          $q->where('status', 'approved')
                            ->where('expires_at', '<=', now());
                      });
            })
            ->latest()
            ->paginate(20);
        
        return view('admin.package-requests.expired', compact('expiredPackages'));
    }

    /**
     * Manually expire a package
     */
    public function expirePackage($id)
    {
        $package = BrokerPackageRequest::findOrFail($id);
        
        $package->update([
            'status' => 'expired',
            'expires_at' => now()
        ]);
        
        return redirect()->back()
            ->with('success', 'Package expired successfully.');
    }

    /**
     * Extend a package expiration
     */
    public function extendPackage(Request $request, $id)
    {
        $request->validate([
            'extra_days' => 'required|integer|min:1|max:365'
        ]);
        
        $package = BrokerPackageRequest::findOrFail($id);
        
        // Calculate new expiration date
        $currentExpiry = $package->expires_at ?: now();
        $newExpiry = $currentExpiry->copy()->addDays($request->extra_days);
        
        $package->update([
            'expires_at' => $newExpiry
        ]);
        
        return redirect()->back()
            ->with('success', "Package extended by {$request->extra_days} days. New expiry: {$newExpiry->format('Y-m-d')}");
    }
}