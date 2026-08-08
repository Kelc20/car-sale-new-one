<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Models\Price;
use App\Models\Payment;
use App\Models\Image;
use App\Models\OtherCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use App\Models\VehicleAd;
class ShopController extends Controller
{
    public function create()
{
    // Get all categories for the dropdown
    $categories = OtherCategory::orderBy('name')->get();
    
    // Get the shop price from prices table where type = 'shop'
    $shopPrice = Price::where('type', 'shop')
        ->where('is_active', true)
        ->first();
    
    // Default price if not found
    $pricePerDay = $shopPrice ? $shopPrice->price : 100;
    
    return view('frontend.list-your-shop', compact('categories', 'pricePerDay'));
}

public function storeWithPayment(Request $request)
{
    try {
        // Check if price is 0 (free posting)
        $isFree = $request->input('price_per_day') == 0;
        
        // Base validation rules
        $rules = [
            // Shop fields
            'shop_name' => 'required|string|max:255',
            'category_id' => 'required|exists:other_categories,id',
            'owner_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'years_in_business' => 'required|integer|min:0',
            'street_address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'zip_code' => 'required|string|max:20',
            'website' => 'nullable|url|max:255',
            'description' => 'required|string',
            
            // Duration fields
            'price_per_day' => 'required|numeric',
            'duration_months' => 'required|integer|min:1|max:24',
            'duration_days' => 'required|integer|min:30|max:720',
            'amount' => 'required|numeric',
        ];
        
        // If NOT free, add payment validation rules
        if (!$isFree) {
            $rules['payment_code'] = 'required|string';
            $rules['payment_slip'] = 'required|file|mimes:jpg,jpeg,png,pdf|max:2048';
        }
        
        $validated = $request->validate($rules);

        DB::beginTransaction();

        // Create shop
        $shop = Shop::create([
            'user_id' => Auth::id(),
            'shop_name' => $validated['shop_name'],
            'category_id' => $validated['category_id'],
            'owner_name' => $validated['owner_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'years_in_business' => $validated['years_in_business'],
            'street_address' => $validated['street_address'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'zip_code' => $validated['zip_code'],
            'website' => $validated['website'] ?? null,
            'description' => $validated['description'],
            'status' => $isFree ? 'pending' : 'pending' // Can be auto-approved if free
        ]);

        $payment = null;
        $paymentId = null;

        // Handle paid submissions
        if (!$isFree) {
            // Verify payment code
            $user = Auth::user();
            if ($user->payment_code !== $validated['payment_code']) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid payment code'
                ], 422);
            }

            // Handle file upload
            $file = $request->file('payment_slip');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('payment_slips/shops', $filename, 'public');

            // Get the shop price from prices table
            $shopPrice = Price::where('type', 'shop')
                ->where('is_active', true)
                ->first();

            // Create payment record
            $payment = Payment::create([
                'user_id' => $user->id,
                'price_id' => $shopPrice ? $shopPrice->id : null,
                'amount' => $validated['amount'],
                'type' => 'shop',
                'status' => 'pending',
                'payment_code_used' => $validated['payment_code'],
                'duration_days' => $validated['duration_days'],
                'name' => $validated['owner_name'],
                'email' => $validated['email'],
                'contact_no' => $validated['phone'],
                'address' => $validated['street_address'] . ', ' . $validated['city'] . ', ' . $validated['state'] . ' ' . $validated['zip_code'],
                'description' => 'Shop payment for: ' . $validated['shop_name'] . ' - Duration: ' . $validated['duration_months'] . ' months',
                'is_active' => false,
                'start_date' => null,
                'end_date' => null,
            ]);

            // Store payment slip
            $image = Image::create([
                'path' => $path,
                'type' => 'payment_slip',
                'related_id' => $payment->id,
                'related_table' => 'payments'
            ]);

            $payment->payment_slip_id = $image->id;
            $payment->save();

            // Link shop and payment
            $shop->payment_id = $payment->id;
            $paymentId = $payment->id;

            if (Schema::hasColumn('payments', 'shop_id')) {
                $payment->shop_id = $shop->id;
                $payment->save();
            }
        } else {
            // For free submissions, you might want to auto-approve or set dates
            // Option 1: Auto-approve free listings
            // $shop->status = 'approved';
            // $shop->start_date = now();
            // $shop->end_date = now()->addDays($validated['duration_days']);
            
            // Option 2: Keep as pending for admin approval
            // (already set to pending above)
            
            \Log::info('Free shop submission', [
                'shop_id' => $shop->id,
                'user_id' => Auth::id()
            ]);
        }

        $shop->save();

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => $isFree 
                ? 'Shop submitted successfully! No payment required.' 
                : 'Shop and payment submitted successfully',
            'shop_id' => $shop->id,
            'payment_id' => $paymentId
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Shop with payment error: ' . $e->getMessage());
        Log::error($e->getTraceAsString());
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}

    public function getPromotionPackages()
    {
        try {
            // Get all active shop packages from prices table
            $packages = Price::where('type', 'shop')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(['id', 'name', 'price', 'duration_days', 'featured', 'urgent', 'highlighted', 'description']);

            return response()->json([
                'success' => true,
                'packages' => $packages
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching shop packages: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching packages'
            ], 500);
        }
    }

    public function processPayment(Request $request)
    {
        try {
            $validated = $request->validate([
                'duration_days'=>'required|integer|min:1|max:365',
                'shop_id' => 'required|exists:shops,id',
                'package_id' => 'required|exists:prices,id',
                'amount' => 'required|numeric',
                'payment_code' => 'required|string',
                'payment_slip' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048'
            ]);

            DB::beginTransaction();

            $shop = Shop::with('user')->findOrFail($validated['shop_id']);
            $package = Price::findOrFail($validated['package_id']);
            $user = Auth::user();

            // Verify payment code
            if ($user->payment_code !== $validated['payment_code']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid payment code'
                ], 422);
            }

            // Handle file upload
            $file = $request->file('payment_slip');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('payment_slips/shops', $filename, 'public');

            // Create payment record with ALL required fields
            $payment = Payment::create([
                'user_id' => $user->id,
                'price_id' => $package->id,
                'amount' => $validated['amount'],
                'type' => 'shop', 
                'status' => 'pending',
                'payment_code_used' => $validated['payment_code'],
                
               'duration_days' => validated['duration_days'] ,
                'name' => $shop->owner_name ?? $user->name,
                'email' => $shop->email ?? $user->email,
                'contact_no' => $shop->phone,
                'address' => $shop->street_address . ', ' . $shop->city . ', ' . $shop->state . ' ' . $shop->zip_code,
                'description' => 'Shop payment for: ' . $shop->shop_name . ' - Package: ' . $package->name,
                
                // Duration and status fields
//'duration_days' => $package->duration_days ?? 30,
                'is_active' => false,
                'start_date' => null,
                'end_date' => null,
                
                // Timestamps will be set automatically
            ]);

            // Store payment slip in images table
            $image = Image::create([
                'path' => $path,
                'type' => 'payment_slip',
                'related_id' => $payment->id,
                'related_table' => 'payments'
            ]);

            // Update payment with payment_slip_id
            $payment->payment_slip_id = $image->id;
            $payment->save();

            // Link payment to shop (if you have shop_id column in payments table)
            // If you don't have shop_id column, you might need to add it via migration
            if (Schema::hasColumn('payments', 'shop_id')) {
                $payment->shop_id = $shop->id;
                $payment->save();
            }

            // Update shop with payment_id and promotion dates
            $shop->payment_id = $payment->id;
            
            if ($package->duration_days) {
                $shop->promotion_start_date = now();
                $shop->promotion_end_date = now()->addDays($package->duration_days);
            }
            
            $shop->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Payment submitted successfully',
                'payment_id' => $payment->id,
                'shop_id' => $shop->id
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Shop payment error: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Error processing payment: ' . $e->getMessage()
            ], 500);
        }
    }

    // User's shops listing
    public function index()
    {
        $shops = Shop::where('user_id', Auth::id())
            ->with(['payment', 'category'])
            ->latest()
            ->paginate(10);

        return view('user.shops.index', compact('shops'));
    }

    // Get shop payment status
    public function getPaymentStatus($id)
    {
        $shop = Shop::with('payment')->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'has_payment' => !is_null($shop->payment),
            'payment_status' => $shop->payment ? $shop->payment->status : null,
            'payment' => $shop->payment
        ]);
    }

   
     
    
    /**
     * Display the specified shop details
     */
    public function adminShow($id)
    {
        $shop = Shop::with(['user', 'category', 'payment' => function($query) {
            $query->with('price');
        }])->findOrFail($id);
        
        // Get payment slip if exists
        $paymentSlip = null;
        if ($shop->payment && $shop->payment->payment_slip_id) {
            $paymentSlip = Image::find($shop->payment->payment_slip_id);
        }
        
        return view('admin.shop-requests.show', compact('shop', 'paymentSlip'));
    }
    
   /**
 * Approve a shop
 */
public function approve($id)
{
    try {
        DB::beginTransaction();
        
        $shop = Shop::findOrFail($id);
        
        // Update shop status
        $shop->status = 'approved';
        $shop->save();
        
        // If there's a payment, update it too
        if ($shop->payment) {
            $shop->payment->status = 'approved';
            $shop->payment->approved_at = now();
            $shop->payment->save();
            
            // Set promotion dates if not set
            if (!$shop->start_date && $shop->payment->duration_days) {
                $shop->start_date = now();
                $shop->end_date = now()->addDays($shop->payment->duration_days);
                $shop->save();
            }
        }
        
        DB::commit();
        
        return response()->json([
            'success' => true,
            'message' => 'Shop approved successfully'
        ]);
        
    } catch (\Exception $e) {
        DB::rollBack();
        
        // Log the full error
        Log::error('Shop approval error: ' . $e->getMessage());
        Log::error('Stack trace: ' . $e->getTraceAsString());
        
        return response()->json([
            'success' => false,
            'message' => 'Error approving shop: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Reject a shop
 */
public function reject(Request $request, $id)
{
    try {
        DB::beginTransaction();
        
        $shop = Shop::findOrFail($id);
        
        // Update shop status
        $shop->status = 'rejected';
        $shop->save();
        
        // If there's a payment, update it too
        if ($shop->payment) {
            $shop->payment->status = 'rejected';
            $shop->payment->rejected_at = now();
            $shop->payment->save();
        }
        
        DB::commit();
        
        return response()->json([
            'success' => true,
            'message' => 'Shop rejected successfully'
        ]);
        
    } catch (\Exception $e) {
        DB::rollBack();
        
        // Log the full error
        Log::error('Shop rejection error: ' . $e->getMessage());
        Log::error('Stack trace: ' . $e->getTraceAsString());
        
        return response()->json([
            'success' => false,
            'message' => 'Error rejecting shop: ' . $e->getMessage()
        ], 500);
    }
}
    
    /**
     * Delete a shop
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            
            $shop = Shop::findOrFail($id);
            
            // Delete related payments and their images
            foreach ($shop->payments as $payment) {
                // Delete payment slip images
                Image::where('related_id', $payment->id)
                    ->where('related_table', 'payments')
                    ->delete();
                $payment->delete();
            }
            
            $shop->delete();
            
            DB::commit();
            
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Shop deleted successfully'
                ]);
            }
            
            return redirect()->route('admin.shop-requests')
                ->with('success', 'Shop deleted successfully');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Shop deletion error: ' . $e->getMessage());
            
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error deleting shop: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', 'Error deleting shop: ' . $e->getMessage());
        }
    }
    
    /**
     * Get payment slip for a shop
     */
    public function getPaymentSlip($id)
    {
        try {
            $shop = Shop::with('payment')->findOrFail($id);
            
            if (!$shop->payment || !$shop->payment->payment_slip_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'No payment slip found'
                ]);
            }
            
            $slip = Image::find($shop->payment->payment_slip_id);
            
            if (!$slip) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment slip image not found'
                ]);
            }
            
            return response()->json([
                'success' => true,
                'path' => asset('storage/' . $slip->path),
                'uploaded_at' => $slip->created_at->format('Y-m-d H:i:s')
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error fetching payment slip: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching payment slip'
            ], 500);
        }
    }
    
    /**
     * Get shop statistics for dashboard
     */
    public function getStatistics()
    {
        try {
            $stats = [
                'total' => Shop::count(),
                'pending' => Shop::where('status', 'pending')->count(),
                'approved' => Shop::where('status', 'approved')->count(),
                'rejected' => Shop::where('status', 'rejected')->count(),
                'paid' => Shop::whereNotNull('payment_id')->count(),
                'unpaid' => Shop::whereNull('payment_id')->count(),
                'total_revenue' => Payment::where('type', 'shop')
                    ->where('status', 'approved')
                    ->sum('amount'),
                'pending_revenue' => Payment::where('type', 'shop')
                    ->where('status', 'pending')
                    ->sum('amount')
            ];
            
            return response()->json([
                'success' => true,
                'stats' => $stats
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error fetching shop statistics: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching statistics'
            ], 500);
        }
    }


    /**
     * Soft delete a shop (move to bin)
     */
 /**
 * Soft delete a shop (move to bin)
 */
/**
 * Soft delete a shop (move to bin)
 */
public function softDelete($id)
{
    try {
        DB::beginTransaction();
        
        $shop = Shop::findOrFail($id);
        
        // Soft delete the shop
        $shop->delete();
        
        DB::commit();
        
        // Check if it's an AJAX request or form submission
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Shop moved to bin successfully'
            ]);
        }
        
        // For regular form submissions, redirect back with success message
        return redirect()->route('admin.shop-requests.index')
            ->with('success', 'Shop moved to bin successfully');
        
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Shop soft delete error: ' . $e->getMessage());
        
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Error moving shop to bin: ' . $e->getMessage()
            ], 500);
        }
        
        return redirect()->back()
            ->with('error', 'Error moving shop to bin: ' . $e->getMessage());
    }
}
    /**
 * Restore a soft deleted shop
 */
public function restore($id)
{
    try {
        DB::beginTransaction();
        
        $shop = Shop::withTrashed()->findOrFail($id);
        $shop->restore();
        
        // Check if the payments relationship exists before using it
        if (method_exists($shop, 'payments') && $shop->payments()->withTrashed()->count() > 0) {
            // Restore related payments if they were soft deleted
            foreach ($shop->payments()->withTrashed()->get() as $payment) {
                $payment->restore();
            }
        }
        
        // Also restore the main payment if it exists
        if ($shop->payment_id) {
            $payment = Payment::withTrashed()->find($shop->payment_id);
            if ($payment && $payment->trashed()) {
                $payment->restore();
            }
        }
        
        DB::commit();
        
        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Shop restored successfully'
            ]);
        }
        
        return redirect()->route('admin.bin')
            ->with('success', 'Shop restored successfully');
        
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Shop restore error: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Error restoring shop: ' . $e->getMessage()
        ], 500);
    }
}
    /**
     * Permanently delete a shop (force delete)
     */
    public function forceDelete($id)
    {
        try {
            DB::beginTransaction();
            
            $shop = Shop::withTrashed()->findOrFail($id);
            
            // Delete related images first
            if ($shop->payment) {
                Image::where('related_id', $shop->payment->id)
                    ->where('related_table', 'payments')
                    ->forceDelete();
                $shop->payment()->forceDelete();
            }
            
            // Force delete other related payments
            foreach ($shop->payments()->withTrashed()->get() as $payment) {
                Image::where('related_id', $payment->id)
                    ->where('related_table', 'payments')
                    ->forceDelete();
                $payment->forceDelete();
            }
            
            $shop->forceDelete();
            
            DB::commit();
            
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Shop permanently deleted'
                ]);
            }
            
            return redirect()->route('admin.shop-requests.bin')
                ->with('success', 'Shop permanently deleted');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Shop force delete error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error permanently deleting shop: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show bin (trashed shops)
     */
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

    // Update your adminIndex method to exclude trashed shops
   public function adminIndex(Request $request)
{
    try {
        $query = Shop::with(['user', 'payment', 'category']);
        
        // Get extension payments
        $extensionPayments = Payment::with(['shop', 'user', 'price'])
            ->where('type', 'extend')
            ->orWhere('type', 'shop_extension')
            ->orWhere('type', 'shop_ext')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Apply status filter
        if ($request->filled('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        
        // Apply search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('shop_name', 'like', "%{$search}%")
                  ->orWhere('owner_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        $shops = $query->latest()->paginate(15);
        
        $stats = [
            'total' => Shop::count(),
            'pending' => Shop::where('status', 'pending')->count(),
            'approved' => Shop::where('status', 'approved')->count(),
            'rejected' => Shop::where('status', 'rejected')->count(),
            'paid' => Shop::whereNotNull('payment_id')->count(),
            'unpaid' => Shop::whereNull('payment_id')->count(),
            'trashed' => Shop::onlyTrashed()->count(),
            'pending_extensions' => Payment::whereIn('type', ['extend', 'shop_extension', 'shop_ext'])
                ->where('status', 'pending')
                ->count()
        ];
        
        return view('admin.shop-requests.index', compact('shops', 'stats', 'extensionPayments'));
        
    } catch (\Exception $e) {
        Log::error('Admin shop index error: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Error loading shops');
    }
}

/**
 * Display approved shops on the frontend, grouped by category
 */
public function frontendIndex(Request $request)
{
    try {
        // Get all approved shops with their category and user
        $query = Shop::with(['category', 'user', 'images', 'payment'])
            ->where('status', 'approved')
            ->whereNotNull('start_date')
            ->whereNotNull('end_date')
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now());
        
        // Filter by category if specified
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        
        $shops = $query->latest()->get();
        
        // Group shops by category
        $groupedShops = $shops->groupBy(function($shop) {
            return $shop->category->name ?? 'Uncategorized';
        })->sortKeys();
        
        // Get all categories for filter
        $categories = OtherCategory::orderBy('name')->get();
        
        return view('frontend.shops.index', compact('groupedShops', 'categories'));
        
    } catch (\Exception $e) {
        Log::error('Frontend shops error: ' . $e->getMessage());
        
        $groupedShops = collect();
        $categories = OtherCategory::orderBy('name')->get();
        
        return view('frontend.shops.index', compact('groupedShops', 'categories'))
            ->with('error', 'Error loading shops');
    }
}

/**
 * Display a single shop on the frontend
 */
public function frontendShow($id)
{
    try {
        \Log::info('=== FRONTEND SHOW METHOD STARTED ===');
        \Log::info('Shop ID requested: ' . $id);
        
        // Find the shop with all necessary relationships
        $shop = Shop::with(['category', 'user', 'images', 'payment'])
            ->where('status', 'approved')
            ->where('id', $id)
            ->whereNotNull('start_date')
            ->whereNotNull('end_date')
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->first();
        
        \Log::info('Shop found: ' . ($shop ? 'YES' : 'NO'));
        
        if (!$shop) {
            \Log::warning('Shop not found with criteria', [
                'id' => $id,
                'status_checked' => 'approved',
                'date_checked' => now()->toDateTimeString()
            ]);
            
            return redirect()->route('frontend.shops.index')
                ->with('error', 'Shop not found or no longer available');
        }
        
        \Log::info('Shop details:', [
            'id' => $shop->id,
            'name' => $shop->shop_name,
            'status' => $shop->status,
            'start_date' => $shop->start_date,
            'end_date' => $shop->end_date
        ]);
        
        // Get related shops in the same category (excluding current shop)
        $relatedShops = Shop::with(['category'])
            ->where('status', 'approved')
            ->where('category_id', $shop->category_id)
            ->where('id', '!=', $shop->id)
            ->whereNotNull('start_date')
            ->whereNotNull('end_date')
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->limit(4)
            ->get();
        
        \Log::info('Related shops found: ' . $relatedShops->count());
        
        // Dump the variables to see if they exist (remove after testing)
        // dd($shop, $relatedShops);
        
        return view('frontend.shops.show', compact('shop', 'relatedShops'));
        
    } catch (\Exception $e) {
        \Log::error('Frontend shop show error: ' . $e->getMessage());
        \Log::error($e->getTraceAsString());
        
        return redirect()->route('frontend.shops.index')
            ->with('error', 'Error loading shop details: ' . $e->getMessage());
    }
}


//userdashboard 
/**
 * Display user's shops in their dashboard
 */
public function userShops()
{
    try {
        $user = Auth::user();
        
        // Get all shops belonging to the user with their relationships
        $shops = Shop::with(['category', 'payment'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Get pending extension requests for each shop
        foreach ($shops as $shop) {
            $shop->pending_extension = Payment::where('shop_id', $shop->id)
                ->where('type', 'shop_extension')
                ->where('status', 'pending')
                ->latest()
                ->first();
        }
        
        // Get statistics for user dashboard
        $stats = [
            'total' => Shop::where('user_id', $user->id)->count(),
            'pending' => Shop::where('user_id', $user->id)->where('status', 'pending')->count(),
            'approved' => Shop::where('user_id', $user->id)->where('status', 'approved')->count(),
            'rejected' => Shop::where('user_id', $user->id)->where('status', 'rejected')->count(),
            'active' => Shop::where('user_id', $user->id)
                ->where('status', 'approved')
                ->whereNotNull('start_date')
                ->whereNotNull('end_date')
                ->where('start_date', '<=', now())
                ->where('end_date', '>=', now())
                ->count(),
        ];
        
        return view('userdash.shops.index', compact('shops', 'stats'));
        
    } catch (\Exception $e) {
        Log::error('User shops error: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Error loading your shops');
    }
}

/**
 * Show specific shop details in user dashboard
 */
public function userShopShow($id)
{
    $user = Auth::user();
    
    // Simple query without relationships first
    $shop = Shop::where('user_id', $user->id)
        ->where('id', $id)
        ->first();
    
    if (!$shop) {
        return redirect()->route('user.shops.index')
            ->with('error', 'Shop not found');
    }
    
    // Simple view without any relationships
    return view('userdash.shops.show', compact('shop'));
}

/**
 * Edit shop in user dashboard
 */
public function userShopEdit($id)
{
    try {
        \Log::info('=== USER SHOP EDIT METHOD STARTED ===');
        \Log::info('User ID: ' . Auth::id());
        \Log::info('Shop ID requested for edit: ' . $id);
        
        $user = Auth::user();
        
        $shop = Shop::where('user_id', $user->id)
            ->where('id', $id)
            ->first();
        
        if (!$shop) {
            \Log::warning('Shop not found for user', [
                'user_id' => $user->id,
                'shop_id' => $id
            ]);
            
            return redirect()->route('user.shops.index')
                ->with('error', 'Shop not found');
        }
        
        \Log::info('Shop found: ' . $shop->shop_name . ' with status: ' . $shop->status);
        
        // Only allow editing if shop is pending or rejected
        if (!in_array($shop->status, ['pending', 'rejected'])) {
            \Log::warning('Attempt to edit approved shop', [
                'shop_id' => $id,
                'status' => $shop->status
            ]);
            
            return redirect()->route('user.shops.index')
                ->with('error', 'You cannot edit an approved shop');
        }
        
        $categories = OtherCategory::orderBy('name')->get();
        \Log::info('Categories loaded: ' . $categories->count());
        
        // Check if view exists
        $viewPath = 'userdash.shops.edit';
        if (!view()->exists($viewPath)) {
            \Log::error('Edit view does not exist: ' . $viewPath);
            throw new \Exception('Edit view file not found at: resources/views/' . str_replace('.', '/', $viewPath) . '.blade.php');
        }
        
        return view($viewPath, compact('shop', 'categories'));
        
    } catch (\Exception $e) {
        \Log::error('User shop edit error: ' . $e->getMessage());
        \Log::error('Error line: ' . $e->getLine());
        \Log::error('Error file: ' . $e->getFile());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        
        return redirect()->route('user.shops.index')
            ->with('error', 'Error loading edit form: ' . $e->getMessage());
    }
}

/**
 * Update shop in user dashboard
 */
public function userShopUpdate(Request $request, $id)
{
    try {
        $user = Auth::user();
        
        $shop = Shop::where('user_id', $user->id)
            ->where('id', $id)
            ->firstOrFail();
        
        // Only allow update if shop is pending or rejected
        if (!in_array($shop->status, ['pending', 'rejected'])) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot update an approved shop'
            ], 403);
        }
        
        $validated = $request->validate([
            'shop_name' => 'required|string|max:255',
            'category_id' => 'required|exists:other_categories,id',
            'owner_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'years_in_business' => 'required|integer|min:0',
            'street_address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'zip_code' => 'required|string|max:20',
            'website' => 'nullable|url|max:255',
            'description' => 'required|string',
        ]);
        
        $shop->update($validated);
        
        // Reset status to pending for review
        $shop->status = 'pending';
        $shop->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Shop updated successfully and submitted for review'
        ]);
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        Log::error('User shop update error: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Error updating shop: ' . $e->getMessage()
        ], 500);
    }
}


/**
 * Show shop extension page
 */
public function extendShop($id)
{
    try {
        \Log::info('=== SHOP EXTENSION METHOD STARTED ===');
        \Log::info('Shop ID: ' . $id);
        
        $user = Auth::user();
        
        // Get the shop with its payments
        $shop = Shop::with(['category'])
            ->where('user_id', $user->id)
            ->where('id', $id)
            ->where('status', 'approved')
            ->firstOrFail();
        
        // Get the current active payment using shop_id
        $currentPayment = Payment::where('shop_id', $shop->id)
            ->where('type', 'shop')
            ->where('status', 'approved')
            ->latest()
            ->first();
        
        // Get extension plan from prices table
        $extendPlan = Price::where('type', 'extend')
            ->where('is_active', true)
            ->first();
        
        // If no extension plan exists, create a default one or use shop price
        if (!$extendPlan) {
            // Use shop price as fallback
            $shopPrice = Price::where('type', 'shop')
                ->where('is_active', true)
                ->first();
                
            if ($shopPrice) {
                // Create a temporary object with shop price
                $extendPlan = (object) [
                    'id' => $shopPrice->id,
                    'name' => 'Shop Extension',
                    'price' => $shopPrice->price,
                    'description' => 'Extend your shop duration'
                ];
            } else {
                // Default fallback
                $extendPlan = (object) [
                    'id' => 0,
                    'name' => 'Shop Extension',
                    'price' => 100,
                    'description' => 'Extend your shop duration'
                ];
            }
        }
        
        return view('userdash.shops.extend', compact('shop', 'currentPayment', 'extendPlan'));
        
    } catch (\Exception $e) {
        \Log::error('Shop extension error: ' . $e->getMessage());
        \Log::error('Error line: ' . $e->getLine());
        \Log::error('Error file: ' . $e->getFile());
        
        return redirect()->route('user.shops.index')
            ->with('error', 'Error loading extension page: ' . $e->getMessage());
    }
}

/**
 * Process shop extension payment
 */
public function processShopExtension(Request $request)
{
    try {
        \Log::info('=== SHOP EXTENSION PROCESSING STARTED ===');
        
        $validated = $request->validate([
            'shop_id' => 'required|exists:shops,id',
            'price_id' => 'required|exists:prices,id',
            'extension_days' => 'required|integer|min:1|max:365', // This ensures it's an integer
            'amount' => 'required|numeric',
            'payment_code' => 'required|string',
            'contact_no' => 'required|string',
            'address' => 'nullable|string',
            'payment_slip' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        DB::beginTransaction();

        // Get the shop and verify ownership
        $shop = Shop::where('user_id', Auth::id())
            ->where('id', $validated['shop_id'])
            ->firstOrFail();
        
        $price = Price::findOrFail($validated['price_id']);
        $user = Auth::user();

        // Verify payment code
        if ($user->payment_code !== $validated['payment_code']) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid payment code'
            ], 422);
        }

        // Handle file upload
        $file = $request->file('payment_slip');
        $filename = time() . '_shop_extend_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('payment_slips/shops/extensions', $filename, 'public');

        // Get current active payment if exists
        $currentPayment = Payment::where('shop_id', $shop->id)
            ->where('type', 'shop')
            ->where('status', 'approved')
            ->latest()
            ->first();

        // Calculate new dates - FIX: Cast to int
        $extensionDays = (int) $validated['extension_days']; // Explicitly cast to int
        
        if ($currentPayment && $currentPayment->end_date) {
            $startDate = \Carbon\Carbon::parse($currentPayment->end_date);
        } else {
            $startDate = now();
        }
        
        $endDate = $startDate->copy()->addDays($extensionDays); // Now using int

        // Create payment record for extension 
        $payment = Payment::create([
            'user_id' => $user->id,
            'shop_id' => $shop->id,
            'price_id' => $price->id,
            'amount' => $validated['amount'],
            'type' => 'extend', // Using existing 'extend' value
            'status' => 'pending',
            'payment_code_used' => $validated['payment_code'],
            'duration_days' => $extensionDays,
            'name' => $user->name,
            'email' => $user->email,
            'contact_no' => $validated['contact_no'],
            'address' => $validated['address'] ?? $user->address,
            'description' => 'Shop extension for: ' . $shop->shop_name . ' - ' . $extensionDays . ' days',
            'is_active' => false,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);

        // Store payment slip
        $image = Image::create([
            'path' => $path,
            'type' => 'payment_slip',
            'related_id' => $payment->id,
            'related_table' => 'payments'
        ]);

        $payment->payment_slip_id = $image->id;
        $payment->save();

        $shop->payment_id = $payment->id;
        $shop->save();

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Shop extension request submitted successfully',
            'payment_id' => $payment->id,
            'shop_id' => $shop->id
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Shop extension payment error: ' . $e->getMessage());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        
        return response()->json([
            'success' => false,
            'message' => 'Error processing extension: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Approve shop extension
 */
/**
 * Approve shop extension
 */
public function approveExtension($id)
{
    try {
        \Log::info('=== APPROVE EXTENSION METHOD CALLED ===');
        \Log::info('Extension ID: ' . $id);
        \Log::info('Request method: ' . request()->method());
        \Log::info('Request data: ', request()->all());
        
        DB::beginTransaction();
        
        $extension = Payment::find($id);
        
        if (!$extension) {
            \Log::error('Extension not found with ID: ' . $id);
            return response()->json([
                'success' => false,
                'message' => 'Extension not found'
            ], 404);
        }
        
        \Log::info('Extension found:', [
            'id' => $extension->id,
            'shop_id' => $extension->shop_id,
            'type' => $extension->type,
            'days' => $extension->duration_days,
            'current_status' => $extension->status
        ]);
        
        $shop = Shop::find($extension->shop_id);
        
        if (!$shop) {
            \Log::error('Shop not found with ID: ' . $extension->shop_id);
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Shop not found'
            ], 404);
        }
        
        \Log::info('Shop found:', [
            'id' => $shop->id,
            'name' => $shop->shop_name,
            'current_end_date' => $shop->end_date
        ]);
        
        // Update extension payment
        $extension->status = 'approved';
        $extension->approved_at = now();
        $extension->save();
        
        \Log::info('Extension payment updated to approved');
        
        // Update shop expiry date
        if ($shop->end_date) {
            $oldEndDate = $shop->end_date;
            $newEndDate = \Carbon\Carbon::parse($shop->end_date)
                ->addDays($extension->duration_days);
            \Log::info('Adding days to existing end date', [
                'old_date' => $oldEndDate,
                'days_to_add' => $extension->duration_days,
                'new_date' => $newEndDate
            ]);
        } else {
            $newEndDate = now()->addDays($extension->duration_days);
            \Log::info('Setting new end date from today', [
                'new_date' => $newEndDate
            ]);
        }
        
        $shop->end_date = $newEndDate;
        $shop->save();
        
        \Log::info('Shop end date updated successfully');
        
        DB::commit();
        
        return response()->json([
            'success' => true,
            'message' => 'Extension approved successfully',
            'new_expiry' => $newEndDate->format('Y-m-d')
        ]);
        
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Extension approval error: ' . $e->getMessage());
        \Log::error('Error line: ' . $e->getLine());
        \Log::error('Error file: ' . $e->getFile());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        
        return response()->json([
            'success' => false,
            'message' => 'Error approving extension: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Reject shop extension
 */
public function rejectExtension($id)
{
    try {
        $extension = Payment::findOrFail($id);
        
        $extension->status = 'rejected';
        $extension->rejected_at = now();
        $extension->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Extension rejected successfully'
        ]);
        
    } catch (\Exception $e) {
        Log::error('Extension rejection error: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Error rejecting extension: ' . $e->getMessage()
        ], 500);
    }
}
}