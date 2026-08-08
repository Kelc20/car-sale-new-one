<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use App\Mail\PostRejectedMail; 

use App\Models\VehicleCategory;
use App\Models\VehicleSubcategory;
use App\Models\VehicleAd;
use App\Models\Category;
use App\Models\Condition;
use App\Models\Fuel;
use App\Models\Transmission;
use App\Models\Image;
use App\Models\Payment;
use App\Models\BrokerPackageRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Shop;
class PostController extends Controller
{
   public function index()
{
    $postAds = VehicleAd::with([
        'user', 
        'category', 
        'subcategory', 
        'payments',
        'extensionRequests' => function($query) {
            $query->where('status', 'pending')
                  ->where('type', 'extend')
                  ->with('paymentSlip'); 
        }
    ])
    ->orderBy('created_at', 'desc')
    ->paginate(10);

    return view('admin.post-management', compact('postAds'));
}

    public function create()
    {
        $categories = VehicleCategory::all();
        return view('frontend.post-ad1', compact('categories'));
    }

public function store(Request $request)
{
    // Log all incoming data
    \Log::info('=== FORM SUBMISSION DEBUG ===');
    \Log::info('All request data:', $request->all());
    \Log::info('Province:', ['contact_province' => $request->input('contact_province')]);
    \Log::info('District:', ['contact_district' => $request->input('contact_district')]);
    \Log::info('Features Debug:', [
        'features' => $request->input('features'),
        'other_feature_hidden' => $request->input('other_feature_hidden'),
        'custom_features' => $request->input('custom_features'),
    ]);
    
    try {
        $user = auth()->user();
        
        // Check if user has active package
        $package = BrokerPackageRequest::where('user_id', $user->id)
            ->where('status', 'approved')
            ->where(function($query) {
                $query->where('expires_at', '>', now())
                      ->orWhereNull('expires_at');
            })
            ->first();
        
        // VALIDATION RULES
        $imageRules = $request->type === 'buy' 
            ? 'nullable|array' 
            : 'required|array|min:1';

        $request->validate([
            'type' => 'required|in:sell,rent,buy',
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|numeric|min:1900|max:' . (date('Y') + 1),
            'price' => $request->type === 'buy' ? 'nullable|numeric|min:0' : 'required|numeric|min:0',
            'min_price' => $request->type === 'buy' ? 'required|numeric|min:0' : 'nullable',
            'max_price' => $request->type === 'buy' ? 'required|numeric|min:0' : 'nullable',
            'mileage' => 'required|numeric|min:0',
            'category_id' => 'required|exists:vehicle_categories,id',
            'subcategory_id' => 'required|exists:vehicle_subcategories,id',
            'fuel_type' => 'required|string',
            'transmission' => 'required|string',
            'condition' => 'required|string',
            'description' => 'required|string',
            'contact_name' => 'required|string|max:255',
            'contact_phone' => 'required|string|max:20',
            'contact_email' => 'required|email|max:255',
            'contact_location' => 'required|string|max:255',
            'contact_province' => 'required|string|max:255',
            'contact_district' => 'required|string|max:255',
            'images' => $imageRules,
            'images.*' => 'image|max:2048',
            'no_of_seats' => 'nullable|integer|min:1',
            'buyer_requirements.*' => $request->type === 'buy' ? 'nullable|string|max:255' : 'nullable',
            'features.*' => 'nullable|string|max:255',
            'other_feature_hidden' => 'nullable|string|max:255',
            'custom_features.*' => 'nullable|string|max:255'
        ]);

        // DECISION: Package or Payment?
        if ($package && $package->posts_used < $package->max_posts) {
            // ========== USER HAS PACKAGE - CREATE AD DIRECTLY ==========
            
            // DEBUG: Log values before creating
            \Log::info('DEBUG - Creating ad with values:');
            \Log::info('Province: ' . $request->contact_province);
            \Log::info('District: ' . $request->contact_district);
            
            // Handle features - combine predefined and custom features
           // Handle features - combine predefined and custom features
            $allFeatures = [];

            // Add predefined checkbox features if any
            if ($request->has('features') && is_array($request->features)) {
                $allFeatures = array_merge($allFeatures, $request->features);
            }

            // ADD THIS: Handle comma-separated custom features input
            if ($request->filled('custom_features_input')) {
                $customFeatures = array_map('trim', explode(',', $request->custom_features_input));
                $customFeatures = array_filter($customFeatures); // remove empty strings
                $allFeatures = array_merge($allFeatures, array_values($customFeatures));
            }

            // Keep existing handlers for backward compatibility
            if ($request->filled('other_feature_hidden')) {
                $allFeatures[] = $request->other_feature_hidden;
            }

            if ($request->has('custom_features') && is_array($request->custom_features)) {
                $customFeatures = array_filter($request->custom_features);
                $allFeatures = array_merge($allFeatures, $customFeatures);
            }

            $allFeatures = array_unique($allFeatures);
                        \Log::info('All combined features:', $allFeatures);

            // Create the ad with ALL fields explicitly
            $ad = new VehicleAd();
            $ad->user_id = auth()->id();
            $ad->make = $request->make;
            $ad->model = $request->model;
            $ad->year = $request->year;
            $ad->price = $request->type === 'buy' ? null : $request->price;
            $ad->min_price = $request->type === 'buy' ? $request->min_price : null;
            $ad->max_price = $request->type === 'buy' ? $request->max_price : null;
            $ad->mileage = $request->mileage;
            $ad->category_id = $request->category_id;
            $ad->subcategory_id = $request->subcategory_id;
            $ad->fuel_type = $request->fuel_type;
            $ad->transmission = $request->transmission;
            $ad->condition = $request->condition;
            $ad->engine_size = $request->engine_size;
            $ad->exterior_color = $request->exterior_color;
            $ad->interior_color = $request->interior_color;
            $ad->description = $request->description;
            $ad->contact_name = $request->contact_name;
            $ad->contact_phone = $request->contact_phone;
            $ad->contact_email = $request->contact_email;
            $ad->contact_location = $request->contact_location;
            $ad->contact_province = $request->contact_province;
            $ad->contact_district = $request->contact_district;
            $ad->type = $request->type;
            $ad->status = 'pending';
            $ad->no_of_seats = $request->no_of_seats;
            $ad->buyer_requirements = $request->type === 'buy' ? json_encode($request->buyer_requirements) : null;
            $ad->features = !empty($allFeatures) ? json_encode($allFeatures) : null;
            
            // Save and check if successful
            if ($ad->save()) {
                \Log::info('DEBUG - Ad saved successfully with ID: ' . $ad->id);
                \Log::info('DEBUG - Saved province: ' . $ad->contact_province);
                \Log::info('DEBUG - Saved district: ' . $ad->contact_district);
                \Log::info('DEBUG - Saved features: ' . $ad->features);
            } else {
                \Log::error('DEBUG - Failed to save ad');
            }
            
            // Increment posts used
            if ($package) {
                $package->increment('posts_used');
            }
            
            // Handle images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                    $path = $image->storeAs('vehicle_ads', $filename, 'public');
                    
                    $imageRecord = new Image();
                    $imageRecord->path = $path;
                    $imageRecord->type = 'vehicle_ad';
                    $imageRecord->related_id = $ad->id;
                    $imageRecord->related_table = 'vehicle_ads';
                    $imageRecord->save();
                }
            }
            
            $typeText = $request->type === 'buy' ? 'buy request' : 'ad';
            
            // Check if request is AJAX
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => "Your {$typeText} has been posted successfully!",
                    'redirect' => route('post-ad.create'),
                    'debug' => [
                        'province' => $ad->contact_province,
                        'district' => $ad->contact_district,
                        'features' => $ad->features
                    ]
                ]);
            }
            
           return redirect()->route('post-ad.create')->with('success', "Your {$typeText} has been posted successfully and is pending approval!");
        } else {
            // ========== USER HAS NO PACKAGE - STORE IN SESSION AND REDIRECT TO PAYMENT ==========
            // Store all ad data in session (EXCEPT FILES)
            $adData = $request->except('_token', 'images');
            
                    // Handle features - combine predefined and custom features
            $allFeatures = [];

            // Add predefined checkbox features if any
            if ($request->has('features') && is_array($request->features)) {
                $allFeatures = array_merge($allFeatures, $request->features);
            }

            // ADD THIS: Handle comma-separated custom features input
            if ($request->filled('custom_features_input')) {
                $customFeatures = array_map('trim', explode(',', $request->custom_features_input));
                $customFeatures = array_filter($customFeatures); // remove empty strings
                $allFeatures = array_merge($allFeatures, array_values($customFeatures));
            }

            // Keep existing handlers for backward compatibility
            if ($request->filled('other_feature_hidden')) {
                $allFeatures[] = $request->other_feature_hidden;
            }

            if ($request->has('custom_features') && is_array($request->custom_features)) {
                $customFeatures = array_filter($request->custom_features);
                $allFeatures = array_merge($allFeatures, $customFeatures);
            }

            $allFeatures = array_unique($allFeatures);
            $adData['features'] = $allFeatures;
            
            // Handle temporary image storage - STORE PATHS ONLY, NOT THE FILE OBJECTS
            if ($request->hasFile('images')) {
                $tempImages = [];
                foreach ($request->file('images') as $image) {
                    // Store in temp directory and save the path
                    $filename = 'temp_' . time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                    $path = $image->storeAs('temp_vehicle_ads', $filename, 'public');
                    $tempImages[] = $path;
                }
                $adData['temp_images'] = $tempImages;
            }
            
            // Store buyer_requirements as array if present
            if ($request->has('buyer_requirements')) {
                $adData['buyer_requirements'] = $request->buyer_requirements;
            }
            
            // Store in session
            session(['pending_ad' => $adData]);
            
            // Check if request is AJAX
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'requires_payment' => true,
                    'redirect' => route('payment.page'),
                    'message' => 'Please complete payment to post your ad.'
                ]);
            }
            
            return redirect()->route('payment.page')->with('info', 'Please complete payment to post your ad.');
        }
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        }
        throw $e;
    } catch (\Exception $e) {
        \Log::error('Post creation error: ' . $e->getMessage());
        \Log::error($e->getTraceAsString());
        
        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again. Error: ' . $e->getMessage()
            ], 500);
        }
        
        return redirect()->back()
            ->with('error', 'Something went wrong! Please try again. Error: ' . $e->getMessage())
            ->withInput();
    }
}

private function createAd($request)
{
    return VehicleAd::create([
        'user_id' => auth()->id(),
        'make' => $request->make,
        'model' => $request->model,
        'year' => $request->year,
        'price' => $request->type === 'buy' ? null : $request->price,
        'min_price' => $request->type === 'buy' ? $request->min_price : null,
        'max_price' => $request->type === 'buy' ? $request->max_price : null,
        'mileage' => $request->mileage,
        'category_id' => $request->category_id,
        'subcategory_id' => $request->subcategory_id,
        'fuel_type' => $request->fuel_type,
        'transmission' => $request->transmission,
        'condition' => $request->condition,
        'engine_size' => $request->engine_size,
        'exterior_color' => $request->exterior_color,
        'interior_color' => $request->interior_color,
        'description' => $request->description,
        'contact_name' => $request->contact_name,
        'contact_phone' => $request->contact_phone,
        'contact_email' => $request->contact_email,
        'contact_location' => $request->contact_location,
        'contact_province' => $request->contact_province,
        'contact_district' => $request->contact_district,
        'type' => $request->type,
        'status' => 'pending',
        'no_of_seats' => $request->no_of_seats,
        'buyer_requirements' => $request->type === 'buy' ? json_encode($request->buyer_requirements) : null,
        'features' => $request->features ? json_encode($request->features) : null,
    ]);
}

private function uploadImages($images, $adId)
{
    foreach ($images as $image) {
        $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $path = $image->storeAs('vehicle_ads', $filename, 'public');

        Image::create([
            'path' => $path,
            'type' => 'vehicle_ad',
            'related_id' => $adId,
            'related_table' => 'vehicle_ads',
        ]);
    }
}

public function show($id)
{
    try {
        $post = VehicleAd::with([
            'user', 
            'category', 
            'subcategory', 
            'images',
            'payments'  
        ])->findOrFail($id);
        
        // Decode buyer_requirements if it's a JSON string
        if ($post->buyer_requirements && is_string($post->buyer_requirements)) {
            $post->buyer_requirements = json_decode($post->buyer_requirements, true);
        }
        
        // Decode features if it's a JSON string
        if ($post->features && is_string($post->features)) {
            $post->features = json_decode($post->features, true);
        }
        
        // Add payment data to the response
        $postData = $post->toArray();
        
        if ($post->payments) {  
            $payment = $post->payments; 
            
            $postData['payment'] = [  
                'id' => $payment->id,
                'amount' => $payment->amount,
                'duration_days' => $payment->duration_days,
                'price_name' => $payment->price ? $payment->price->name : 'N/A',
                'price_per_day' => $payment->price ? $payment->price->price : 0,
                'status' => $payment->status,
                'payment_code_used' => $payment->payment_code_used,
                'payment_slip' => $payment->paymentSlip ? [
                    'id' => $payment->paymentSlip->id,
                    'path' => $payment->paymentSlip->path,
                    'url' => asset('storage/' . $payment->paymentSlip->path)
                ] : null,
                'name' => $payment->name,
                'address' => $payment->address,
                'contact_no' => $payment->contact_no,
                'email' => $payment->email,
                'start_date' => $payment->start_date,
                'end_date' => $payment->end_date,
                'created_at' => $payment->created_at
            ];
        } else {
            $postData['payment'] = null;
        }
        
        return response()->json($postData);
        
    } catch (\Exception $e) {
        \Log::error('Error loading post details: ' . $e->getMessage());
        return response()->json(['error' => 'Failed to load post details'], 500);
    }
}

public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,approved,rejected'
    ]);

    $post = VehicleAd::findOrFail($id);
    $oldStatus = $post->status;
    
    // If status is being changed to approved
    if ($request->status === 'approved' && $oldStatus !== 'approved') {
        // Find the payment for this ad (could be pending or already approved)
        $payment = Payment::where('vehicle_ad_id', $post->id)
            ->whereIn('status', ['pending', 'approved']) // Check both pending and approved
            ->latest()
            ->first();
        
        if ($payment) {
            // Update payment record to approved if it's pending
            if ($payment->status !== 'approved') {
                $payment->status = 'approved';
                $payment->approved_at = now();
                $payment->is_active = 1;
                
                // If payment doesn't have start/end dates, set them
                if (!$payment->start_date) {
                    $payment->start_date = now();
                    $payment->end_date = now()->addDays($payment->duration_days);
                }
                
                $payment->save();
                
                \Log::info('Payment approved for ad', [
                    'payment_id' => $payment->id,
                    'ad_id' => $post->id
                ]);
            }
            
            // Set post dates based on payment
            $post->start_date = $payment->start_date ?? now();
            $post->end_date = $payment->end_date ?? now()->addDays($payment->duration_days);
            
        } else {
            // No payment found - check if it's a package post
            $package = BrokerPackageRequest::where('user_id', $post->user_id)
                ->where('status', 'approved')
                ->where('expires_at', '>', now())
                ->first();
                
            if ($package) {
                // Package ad - set dates based on package
                $post->start_date = now();
                $post->end_date = $package->expires_at ?? now()->addDays(30);
                
                \Log::info('Package ad approved', [
                    'ad_id' => $post->id,
                    'package_id' => $package->id
                ]);
            } else {
                // No payment and no package - set default 30 days
                $post->start_date = now();
                $post->end_date = now()->addDays(30);
                
                \Log::info('Ad approved with default duration', [
                    'ad_id' => $post->id
                ]);
            }
        }
    }
    
    // If status is being changed from approved to something else (rejected/pending)
    if ($oldStatus === 'approved' && $request->status !== 'approved') {
        // Clear the post dates
        $post->start_date = null;
        $post->end_date = null;
        
        // Also update the associated payment if exists
        $payment = Payment::where('vehicle_ad_id', $post->id)
            ->where('status', 'approved')
            ->latest()
            ->first();
            
        if ($payment) {
            // You might want to handle this based on your business logic
            // Options: keep payment as approved, or revert it
            // For now, we'll just log it
            \Log::info('Ad unapproved - payment affected', [
                'ad_id' => $post->id,
                'payment_id' => $payment->id,
                'payment_status' => $payment->status
            ]);
        }
    }

    // ===== NEW: SEND EMAIL WHEN REJECTED =====
    if ($request->status === 'rejected' && $oldStatus !== 'rejected') {
        try {
            // Get rejection reason from request if provided
            $rejectionReason = $request->input('rejection_reason', null);
            
            // Send email to user
            if ($post->user && $post->user->email) {
                Mail::to($post->user->email)->send(new PostRejectedMail($post, $rejectionReason));
                
                \Log::info('Rejection email sent', [
                    'ad_id' => $post->id,
                    'user_email' => $post->user->email
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Failed to send rejection email: ' . $e->getMessage(), [
                'ad_id' => $post->id
            ]);
        }
    }
    // ========================================
    
    $post->status = $request->status;
    $post->save();

    // Log the status change
    \Log::info('Admin changed ad status', [
        'ad_id' => $post->id,
        'old_status' => $oldStatus,
        'new_status' => $post->status,
        'start_date' => $post->start_date,
        'end_date' => $post->end_date,
        'admin_id' => auth()->id()
    ]);

    return redirect()->route('admin.posts.index')
        ->with('success', 'Post status updated successfully!');
}

    public function destroy($id)
    {
        $post = VehicleAd::findOrFail($id);
        $post->delete(); 
        return redirect()->back()->with('success', 'Post moved to bin.');
    }

    public function restore($id)
    {
        $post = VehicleAd::withTrashed()->findOrFail($id);
        $post->restore();
        return redirect()->back()->with('success', 'Post restored successfully.');
    }

    public function forceDelete($id)
    {
        $post = VehicleAd::withTrashed()->findOrFail($id);
        
        // Delete associated images
        $images = Image::where('related_id', $post->id)
            ->where('related_table', 'vehicle_ads')
            ->get();
        
        foreach ($images as $image) {
            // Delete file from storage
            if (Storage::disk('public')->exists($image->path)) {
                Storage::disk('public')->delete($image->path);
            }
            $image->delete();
        }
        
        $post->forceDelete();
        return redirect()->back()->with('success', 'Post permanently deleted.');
    }

   public function bin(Request $request)
{
    // Get soft-deleted vehicle ads
    $postsQuery = VehicleAd::onlyTrashed()
        ->with('user')
        ->select('id', 'make', 'model', 'year', 'type', 'user_id', 'deleted_at', 'created_at', 
                 DB::raw("'post' as item_type"), DB::raw("CONCAT(make, ' ', model, ' (', year, ')') as title"));
    
    // Get soft-deleted shops
    $shopsQuery = Shop::onlyTrashed()
        ->with('user')
        ->select('id', 'shop_name as make', DB::raw("'' as model"), DB::raw("NULL as year"), 
                 DB::raw("'shop' as type"), 'user_id', 'deleted_at', 'created_at',
                 DB::raw("'shop' as item_type"), 'shop_name as title');
    
    // Apply search filter
    if ($request->filled('q')) {
        $searchTerm = $request->input('q');
        
        $postsQuery->where(function($q) use ($searchTerm) {
            $q->where('make', 'like', '%' . $searchTerm . '%')
              ->orWhere('model', 'like', '%' . $searchTerm . '%')
              ->orWhereHas('user', function ($userQuery) use ($searchTerm) {
                  $userQuery->where('name', 'like', '%' . $searchTerm . '%');
              });
        });
        
        $shopsQuery->where(function($q) use ($searchTerm) {
            $q->where('shop_name', 'like', '%' . $searchTerm . '%')
              ->orWhereHas('user', function ($userQuery) use ($searchTerm) {
                  $userQuery->where('name', 'like', '%' . $searchTerm . '%');
              });
        });
    }
    
    // Apply type filter
    if ($request->filled('type')) {
        $type = $request->input('type');
        if ($type == 'shop') {
            // If filtering specifically for shops, only return shops
            $items = $shopsQuery->orderBy('deleted_at', 'desc')->paginate(10);
            $items->getCollection()->transform(function($item) {
                return $this->formatBinItem($item);
            });
            return view('admin.bin', ['items' => $items]);
        } elseif (in_array($type, ['sell', 'buy', 'rent'])) {
            $postsQuery->where('type', $type);
        }
    }
    
    // Union the queries and paginate
    $items = $postsQuery->union($shopsQuery)
        ->orderBy('deleted_at', 'desc')
        ->paginate(10);
    
    // Format the items for display
    $items->getCollection()->transform(function($item) {
        return $this->formatBinItem($item);
    });
    
    return view('admin.bin', ['items' => $items]);
}

private function formatBinItem($item)
{
    if ($item->item_type == 'post') {
        return (object)[
            'id' => $item->id,
            'title' => $item->make . ' ' . $item->model . ' (' . $item->year . ')',
            'type' => $item->type,
            'user' => $item->user,
            'deleted_at' => $item->deleted_at,
            'created_at' => $item->created_at,
            'item_type' => 'post',
            'route_restore' => 'admin.posts.restore',
            'route_forceDelete' => 'admin.posts.forceDelete'
        ];
    } else {
        return (object)[
            'id' => $item->id,
            'title' => $item->shop_name,
            'type' => 'shop',
            'user' => $item->user,
            'deleted_at' => $item->deleted_at,
            'created_at' => $item->created_at,
            'item_type' => 'shop',
            'route_restore' => 'admin.shops.restore',
            'route_forceDelete' => 'admin.shops.forceDelete'
        ];
    }
}

    public function getSubcategories($categoryId)
    {
        $subcategories = VehicleSubcategory::where('vehicle_category_id', $categoryId)->get();
        return response()->json($subcategories);
    }

   public function boostedPosts()
{
    $user = auth()->user();
    
    // Get user's vehicle ads (including soft deleted if you want)
    $vehicleAds = VehicleAd::where('user_id', $user->id)
        ->with(['category', 'images', 'payments'])
        ->latest()
        ->paginate(10);
    
    // Get user's promotion payments
    $promotionPayments = Payment::where('user_id', $user->id)
        ->where('type', 'promotion')
        ->with(['vehicleAd' => function($query) {
            $query->withTrashed(); // Include soft deleted ads
        }, 'price'])
        ->get();
    
    // Get all promotions for each ad
    $adPromotions = [];
    foreach ($vehicleAds as $ad) {
        $adPromotions[$ad->id] = Payment::where('vehicle_ad_id', $ad->id)
            ->where('user_id', $user->id)
            ->where('type', 'promotion')
            ->with('price')
            ->latest()
            ->get();
    }
    
    $extensionRequests = Payment::where('user_id', $user->id)
        ->where('type', 'extend')
        ->with(['vehicleAd' => function($query) {
            $query->withTrashed(); // Include soft deleted ads
        }, 'paymentSlip'])
        ->latest()
        ->get();
    
    return view('userdash.boosted-posts', compact(
        'vehicleAds', 
        'promotionPayments', 
        'adPromotions',
        'extensionRequests'
    ));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    $ad = VehicleAd::findOrFail($id);
    
    // Check if user owns the ad
    if ($ad->user_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }
    
    // Check if status change is requested for approved ads
    if ($ad->status === 'approved' && request()->has('status_change')) {
        // Change status to pending (only update status, not the extra columns)
        $ad->status = 'pending';
        $ad->save(); // Remove status_changed_at and status_change_reason updates
        
        // Log the status change
        \Log::info('Ad status changed to pending for editing', [
            'ad_id' => $ad->id,
            'user_id' => auth()->id(),
            'reason' => request()->get('reason', 'user_edit')
        ]);
        
        // Show success message
        session()->flash('info', 'Ad status changed to "Pending". Please make your changes and submit for re-approval.');
    }
    
    // Load necessary data for the edit form
    $categories = VehicleCategory::all();
    $subcategories = VehicleSubcategory::where('vehicle_category_id', $ad->category_id)->get();
    
    // Get existing images
    $images = Image::where('related_id', $ad->id)
        ->where('related_table', 'vehicle_ads')
        ->get();
    
    // Decode JSON fields if they exist
    if ($ad->buyer_requirements && is_string($ad->buyer_requirements)) {
        $ad->buyer_requirements = json_decode($ad->buyer_requirements, true);
    }
    
    if ($ad->features && is_string($ad->features)) {
        $ad->features = json_decode($ad->features, true);
    }
    
    return view('userdash.editPost', compact('ad', 'categories', 'subcategories', 'images'));
}

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
{
    $ad = VehicleAd::findOrFail($id);
    
    // Check if user owns the ad
    if ($ad->user_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }
    
    $rules = [
        'type' => 'required|in:sell,rent,buy',
        'make' => 'required|string|max:255',
        'model' => 'required|string|max:255',
        'year' => 'required|numeric|min:1900|max:' . (date('Y') + 1),
        'mileage' => 'required|numeric|min:0',
        'category_id' => 'required|exists:vehicle_categories,id',
        'subcategory_id' => 'required|exists:vehicle_subcategories,id',
        'fuel_type' => 'required|string',
        'transmission' => 'required|string',
        'condition' => 'required|string',
        'description' => 'required|string|min:20|max:2000',
        'contact_name' => 'required|string|max:255',
        'contact_phone' => 'required|string|max:20',
        'contact_email' => 'required|email|max:255',
        'contact_location' => 'required|string|max:255',
        'contact_province' => 'nullable|string|max:255',
        'contact_district' => 'nullable|string|max:255',
        'no_of_seats' => 'nullable|integer|min:1',
        'images' => 'nullable|array',
        'images.*' => 'image|max:2048',
    ];
    
    // Price validation based on type
    if ($request->type === 'buy') {
        $rules['min_price'] = 'required|numeric|min:0';
        $rules['max_price'] = 'required|numeric|min:0|gte:min_price';
    } else {
        $rules['price'] = 'required|numeric|min:0';
    }
    
    $validated = $request->validate($rules);
    
    try {
        // Update the ad
        $ad->fill([
            'make' => $validated['make'],
            'model' => $validated['model'],
            'year' => $validated['year'],
            'mileage' => $validated['mileage'],
            'category_id' => $validated['category_id'],
            'subcategory_id' => $validated['subcategory_id'],
            'fuel_type' => $validated['fuel_type'],
            'transmission' => $validated['transmission'],
            'condition' => $validated['condition'],
            'description' => $validated['description'],
            'contact_name' => $validated['contact_name'],
            'contact_phone' => $validated['contact_phone'],
            'contact_email' => $validated['contact_email'],
            'contact_location' => $validated['contact_location'],
            'contact_province' => $validated['contact_province'] ?? null,
            'contact_district' => $validated['contact_district'] ?? null,
            'type' => $validated['type'],
            // Automatically set status to pending when user edits
            'status' => 'pending',
            'no_of_seats' => $validated['no_of_seats'] ?? null,
        ]);
        
        // Handle price fields
        if ($validated['type'] === 'buy') {
            $ad->price = null;
            $ad->min_price = $validated['min_price'];
            $ad->max_price = $validated['max_price'];
        } else {
            $ad->price = $validated['price'];
            $ad->min_price = null;
            $ad->max_price = null;
        }
        
        // Handle additional fields
        $ad->engine_size = $request->engine_size;
        $ad->exterior_color = $request->exterior_color;
        $ad->interior_color = $request->interior_color;
        
        // Handle JSON fields
        if ($request->type === 'buy' && $request->has('buyer_requirements')) {
            $ad->buyer_requirements = json_encode($request->buyer_requirements);
        } else {
            $ad->buyer_requirements = null;
        }
        
        if ($request->has('features')) {
            $ad->features = json_encode($request->features);
        }
        
        $ad->save();
        
        // Handle image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('vehicle_ads', $filename, 'public');
                
                Image::create([
                    'path' => $path,
                    'type' => 'vehicle_ad',
                    'related_id' => $ad->id,
                    'related_table' => 'vehicle_ads',
                ]);
            }
        }
        
        // Handle image deletions
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $imageId) {
                $image = Image::find($imageId);
                if ($image && $image->related_id == $ad->id && $image->related_table == 'vehicle_ads') {
                    // Delete file from storage
                    if (Storage::disk('public')->exists($image->path)) {
                        Storage::disk('public')->delete($image->path);
                    }
                    $image->delete();
                }
            }
        }
        
        // Send notification since status is now pending
        $this->sendPendingNotification($ad);
        
        $message = 'Ad updated successfully. It is now pending admin approval.';
        
       return redirect()->route('boosted-posts2')
    ->with('success', $message);
            
    } catch (\Exception $e) {
        \Log::error('Error updating ad: ' . $e->getMessage());
        \Log::error($e->getTraceAsString());
        
        return back()->withInput()
            ->with('error', 'Error updating ad: ' . $e->getMessage());
    }
}

    /**
     * Send notification for pending ad
     */
    private function sendPendingNotification(VehicleAd $ad)
    {
        // You can implement email notification or database notification here
        // Example using Laravel notifications:
        
        /*
        $adminUsers = \App\Models\User::where('role', 'admin')->get();
        foreach ($adminUsers as $admin) {
            $admin->notify(new \App\Notifications\AdPendingApproval($ad));
        }
        */
        
        \Log::info('Ad pending approval notification should be sent', [
            'ad_id' => $ad->id,
            'title' => $ad->make . ' ' . $ad->model,
            'user_id' => $ad->user_id
        ]);
    }

    /**
     * Get user's ads for My Ads page
     */
    public function myAds()
    {
        $user = auth()->user();
        
        $ads = VehicleAd::where('user_id', $user->id)
            ->with(['category', 'subcategory', 'images'])
            ->orderBy('created_at', 'desc')
            ->paginate(5)
            ->withQueryString();
            
        return view('userdash.boosted-posts', compact('ads'));
    }

    /**
     * Show ad details
     */
    public function showAd($id)
    {
        $ad = VehicleAd::with(['category', 'subcategory', 'images', 'user'])
            ->findOrFail($id);
            
        // Decode JSON fields
        if ($ad->buyer_requirements && is_string($ad->buyer_requirements)) {
            $ad->buyer_requirements = json_decode($ad->buyer_requirements, true);
        }
        
        if ($ad->features && is_string($ad->features)) {
            $ad->features = json_decode($ad->features, true);
        }
        
        return view('frontend.ad-details', compact('ad'));
    }

    public function getAdImages($id)
{
    $ad = VehicleAd::findOrFail($id);
    
    // Check if user owns the ad
    if ($ad->user_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }
    
    $images = Image::where('related_id', $ad->id)
        ->where('related_table', 'vehicle_ads')
        ->get(['path', 'id']);
    
    return response()->json($images);
}

public function destroyUser($id)
{
    $ad = VehicleAd::findOrFail($id);
    
    // Check if user owns the ad
    if ($ad->user_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }
    
    // Delete associated images from storage
    $images = Image::where('related_id', $ad->id)
        ->where('related_table', 'vehicle_ads')
        ->get();
    
    foreach ($images as $image) {
        // Delete file from storage
        if (Storage::disk('public')->exists($image->path)) {
            Storage::disk('public')->delete($image->path);
        }
        $image->delete(); // Delete image record
    }
    
    // Also delete any associated promotions/payments
    $payments = Payment::where('vehicle_ad_id', $ad->id)->get();
    foreach ($payments as $payment) {
        $payment->delete();
    }
    
    // PERMANENT DELETE (not soft delete)
    $ad->forceDelete(); // This will permanently delete the record
    
    // Check if request is AJAX
    if (request()->ajax() || request()->wantsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Ad permanently deleted successfully!'
        ]);
    }
    
    return redirect()->back()->with('success', 'Ad permanently deleted successfully!');
}


//extend in admin side
public function getExtensionDetails($id)
{
    $extension = Payment::with([
        'vehicleAd', 
        'price',
        'paymentSlip'  
    ])
    ->where('type', 'extend')
    ->findOrFail($id);
    
    $currentEndDate = $extension->vehicleAd->end_date ?? now();
    $newEndDate = Carbon::parse($currentEndDate)->addDays($extension->duration_days);
    
    return response()->json([
        'id' => $extension->id,
        'post_make' => $extension->vehicleAd->make,
        'post_model' => $extension->vehicleAd->model,
        'post_year' => $extension->vehicleAd->year,
        'current_end_date' => $currentEndDate,
        'duration_days' => $extension->duration_days,
        'new_end_date' => $newEndDate,
        'amount' => $extension->amount,
        'name' => $extension->name,
        'contact_no' => $extension->contact_no,
        'email' => $extension->email,
        'payment_slip' => $extension->paymentSlip ? [
            'id' => $extension->paymentSlip->id,
            'path' => $extension->paymentSlip->path,
            'filename' => basename($extension->paymentSlip->path),
            'url' => asset('storage/' . $extension->paymentSlip->path)
        ] : null
    ]);
}

public function approveExtension(Request $request, $id)
{
    $extension = Payment::with('vehicleAd')
        ->where('type', 'extend')
        ->findOrFail($id);
    
    $ad = $extension->vehicleAd;
    
    // Update extension status
    $extension->status = 'approved';
    $extension->approved_at = now();
    $extension->is_active = 1;
    $extension->save();
    
    // Extend the ad's end date
    if ($ad->end_date) {
        $newEndDate = Carbon::parse($ad->end_date)->addDays($extension->duration_days);
    } else {
        $newEndDate = now()->addDays($extension->duration_days);
    }
    
    $ad->end_date = $newEndDate;
    $ad->save();
    
    // If ad was expired, set it back to approved
    if ($ad->status == 'expired') {
        $ad->status = 'approved';
        $ad->save();
    }
    
    \Log::info('Extension approved', [
        'extension_id' => $extension->id,
        'ad_id' => $ad->id,
        'new_end_date' => $newEndDate
    ]);
    
    return redirect()->route('admin.posts.index')
        ->with('success', 'Extension approved successfully. Ad end date extended.');
}

public function rejectExtension(Request $request, $id)
{
    $extension = Payment::where('type', 'extend')->findOrFail($id);
    
    $extension->status = 'rejected';
    $extension->rejected_at = now();
    $extension->is_active = 0;
    if ($request->has('rejection_reason')) {
        $extension->description = $request->rejection_reason;
    }
    $extension->save();
    
    return redirect()->route('admin.posts.index')
        ->with('success', 'Extension request rejected.');
}
 

public function getImages($id)
{
    $ad = VehicleAd::with('images')->findOrFail($id);
    
    $images = $ad->images->map(function($image) {
        return [
            'id' => $image->id,
            'path' => $image->path,
            'url' => asset('storage/' . $image->path)
        ];
    });
    
    return response()->json($images);
}

/**
 * Track view for a vehicle ad
 */
public function trackView(Request $request, $id)
{
    try {
        $ad = VehicleAd::findOrFail($id);
        
        // Increment views
        $ad->increment('views');
        
        return response()->json([
            'success' => true,
            'views' => $ad->views
        ]);
    } catch (\Exception $e) {
        \Log::error('Error tracking view: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to track view'
        ], 500);
    }
}

}