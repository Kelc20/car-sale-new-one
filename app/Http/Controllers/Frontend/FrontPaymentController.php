<?php
//this controller used  payment for post ad blade 
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;

use App\Models\Payment;
use App\Models\Image;
use App\Models\UserPackage;
use App\Models\BrokerPackageRequest;
use App\Models\VehicleAd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Models\Price;
class FrontPaymentController extends Controller
{
    public function checkPackage(Request $request)
    {
        try {
            $user = Auth::user();
            
            Log::info('Checking package for user: ' . ($user ? $user->id : 'No user'));
            
            if (!$user) {
                return response()->json([
                    'has_package' => false, 
                    'error' => 'Not authenticated'
                ], 401);
            }
            
            // Check if user has an ACTIVE broker package
            $package = BrokerPackageRequest::where('user_id', $user->id)
                ->where('status', 'approved')
                ->where(function($query) {
                    $query->where('expires_at', '>', now())
                          ->orWhereNull('expires_at');
                })
                ->orderBy('created_at', 'desc')
                ->first();
            
            $hasPackage = !is_null($package);
            
            Log::info('Package check result for user ' . $user->id . ': ' . ($hasPackage ? 'Has package' : 'No package'));
            
            if ($package) {
                Log::info('Package details:', [
                    'id' => $package->id,
                    'status' => $package->status,
                    'expires_at' => $package->expires_at,
                    'posts_used' => $package->posts_used,
                    'max_posts' => $package->max_posts,
                    'posts_left' => $package->max_posts - $package->posts_used
                ]);
            }
            
            return response()->json([
                'has_package' => $hasPackage,
                'package' => $package ? [
                    'id' => $package->id,
                    'posts_used' => (int)$package->posts_used,
                    'max_posts' => (int)$package->max_posts,
                    'posts_left' => (int)($package->max_posts - $package->posts_used),
                    'expires_at' => $package->expires_at ? $package->expires_at->format('Y-m-d H:i:s') : null
                ] : null
            ]);
            
        } catch (\Exception $e) {
            Log::error('Package check error: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            
            return response()->json([
                'has_package' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
   public function showPaymentPage()
{
    $user = Auth::user();
    
    // Get pending ad data from session
    $adData = session('pending_ad');
    
    if (!$adData) {
        return redirect()->route('post-ad.create')
            ->with('error', 'No pending ad found. Please fill the ad form again.');
    }
    
    // Get available prices for posting - use sort_order instead of min_days
    $prices = Price::where('type', 'single_post') // Use your actual type value
        ->where('is_active', true)
        ->orderBy('sort_order', 'asc') // Use sort_order field
        ->get();
    
    return view('frontend.payment', compact('adData', 'user', 'prices'));
}
    
public function processPayment(Request $request)
{
    try {
        // Get pending ad data from session
        $adData = session('pending_ad');
        
        if (!$adData) {
            return redirect()->route('post-ad.create')
                ->with('error', 'Session expired. Please fill the ad form again.');
        }
        
        // Validate payment form
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'contact_no' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'price_id' => 'required|exists:prices,id',
            'duration_days' => 'required|integer|min:1|max:90',
            'description' => 'nullable|string',
            'payment_code_used' => 'nullable|string|max:255',
            'payment_slip' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);
        
        // Get the selected price
        $price = Price::findOrFail($request->price_id);
        
        // Calculate total amount
        $durationDays = (int) $request->duration_days;
        $amount = (float) ($price->price * $durationDays);
        
        // Handle payment slip upload
        $paymentSlipId = null;
        if ($request->hasFile('payment_slip')) {
            $file = $request->file('payment_slip');
            $filename = time() . '_' . uniqid() . '_slip.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('payment_slips', $filename, 'public');
            
            $paymentSlip = Image::create([
                'path' => $path,
                'type' => 'payment_slip',
                'related_id' => null,
                'related_table' => 'payments',
            ]);
            
            $paymentSlipId = $paymentSlip->id;
        }
        
        // Calculate dates
        $startDate = now();
        $endDate = now()->addDays($durationDays);
        
        // Create payment record
        $payment = Payment::create([
            'price_id' => $price->id,
            'user_id' => Auth::id(),
            'vehicle_ad_id' => null,
            'name' => $request->name,
            'address' => $request->address,
            'contact_no' => $request->contact_no,
            'email' => $request->email,
            'description' => $request->description,
            'amount' => $amount,
            'duration_days' => $durationDays,
            'type' => 'post',
            'payment_code_used' => $request->payment_code_used,
            'payment_slip_id' => $paymentSlipId,
            'status' => 'pending',
            'is_active' => false,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);
        
        // Update payment_slip with related_id
        if ($paymentSlipId) {
            Image::where('id', $paymentSlipId)->update([
                'related_id' => $payment->id
            ]);
        }
        
        // Create the vehicle ad from session data
        $ad = VehicleAd::create([
            'user_id' => Auth::id(),
            'make' => $adData['make'],
            'model' => $adData['model'],
            'year' => $adData['year'],
            'price' => $adData['type'] === 'buy' ? null : ($adData['price'] ?? null),
            'min_price' => $adData['type'] === 'buy' ? ($adData['min_price'] ?? null) : null,
            'max_price' => $adData['type'] === 'buy' ? ($adData['max_price'] ?? null) : null,
            'mileage' => $adData['mileage'],
            'category_id' => $adData['category_id'],
            'subcategory_id' => $adData['subcategory_id'],
            'fuel_type' => $adData['fuel_type'],
            'transmission' => $adData['transmission'],
            'condition' => $adData['condition'],
            'engine_size' => $adData['engine_size'] ?? null,
            'exterior_color' => $adData['exterior_color'] ?? null,
            'interior_color' => $adData['interior_color'] ?? null,
            'description' => $adData['description'],
            'contact_name' => $adData['contact_name'],
            'contact_phone' => $adData['contact_phone'],
            'contact_email' => $adData['contact_email'],
            'contact_location' => $adData['contact_location'],
            'contact_province' => $adData['contact_province'] ?? null,  
            'contact_district' => $adData['contact_district'] ?? null, 
            'type' => $adData['type'],
            'status' => 'pending',
            'no_of_seats' => $adData['no_of_seats'] ?? null,
            'buyer_requirements' => $adData['type'] === 'buy' && isset($adData['buyer_requirements']) 
                ? json_encode($adData['buyer_requirements']) : null,
            'features' => isset($adData['features']) ? json_encode($adData['features']) : null,
        ]);
        
        // Link payment to ad
        $payment->update(['vehicle_ad_id' => $ad->id]);
        
        // Handle vehicle images from temp storage
        if (isset($adData['temp_images']) && is_array($adData['temp_images'])) {
            foreach ($adData['temp_images'] as $tempPath) {
                if (Storage::disk('public')->exists($tempPath)) {
                    $filename = time() . '_' . uniqid() . '.' . pathinfo($tempPath, PATHINFO_EXTENSION);
                    $newPath = 'vehicle_ads/' . $filename;
                    
                    Storage::disk('public')->move($tempPath, $newPath);
                    
                    Image::create([
                        'path' => $newPath,
                        'type' => 'vehicle_ad',
                        'related_id' => $ad->id,
                        'related_table' => 'vehicle_ads',
                    ]);
                }
            }
        }
        
        // Clear session
        session()->forget('pending_ad');
        
        // Redirect back to post ad page with success message
        return redirect()->route('post-ad.create')
            ->with('success', 'Payment submitted successfully! Your ad is pending admin approval.');
        
    } catch (\Exception $e) {
        Log::error('Payment processing error: ' . $e->getMessage());
        Log::error($e->getTraceAsString());
        
        return redirect()->back()
            ->with('error', 'Payment processing failed: ' . $e->getMessage())
            ->withInput();
    }
}
    
   
}
