<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\VehicleCategory;
use App\Models\VehicleAd;
use App\Models\Payment;
use Illuminate\Http\Request;
use App\Models\ContactMessage;
use App\Models\AdvertiseRequest;
use App\Models\User;

class UserVehicleCategoryController extends Controller
{
    
    private function getPromotedVehiclesWithTypes(Request $request, $categoryId = null)
    {
        // FIND THIS:
$payments = Payment::with(['vehicleAd.images', 'vehicleAd.category', 'price'])
    ->whereHas('vehicleAd', function ($query) use ($categoryId) {
        $query->where('type', 'sell')
              ->where('status', 'approved');
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }
    })
    ->where('status', 'approved')
    ->where('is_active', true)
    ->get();

// REPLACE WITH:
$payments = Payment::with(['vehicleAd.images', 'vehicleAd.category', 'price'])
    ->whereHas('vehicleAd', function ($query) use ($categoryId) {
        $query->where('type', 'sell')
              ->where('status', 'approved');
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }
    })
    ->whereHas('price', function ($query) {
        $query->where(function($q) {
            $q->where('featured', true)
              ->orWhere('urgent', true)
              ->orWhere('highlighted', true);
        });
    })
    ->where('type', 'promotion')   // ← only promotion payments
    ->where('status', 'approved')
    ->where('is_active', true)
    ->where('end_date', '>', now()) // ← only non-expired
    ->get();

        $promotedVehicles = collect();
        $vehicleGroups    = $payments->groupBy('vehicle_ad_id');

        foreach ($vehicleGroups as $vehicleId => $vehiclePayments) {
            $highestPriorityPayment = $this->getHighestPriorityPayment($vehiclePayments);

            if ($highestPriorityPayment && $highestPriorityPayment->vehicleAd) {
                $vehicle = $highestPriorityPayment->vehicleAd;

                if ($vehicle->type === 'sell') {
                    $priceType = $highestPriorityPayment->price;

                    $vehicle->promotion_type     = $this->getPromotionType($priceType);
                    $vehicle->promotion_priority = $this->getPromotionPriority($priceType);
                    $vehicle->payment_id         = $highestPriorityPayment->id;

                    $promotedVehicles->push($vehicle);
                }
            }
        }

        // Apply search filter to promoted vehicles
        if ($request->filled('search')) {
            $searchTerm       = strtolower($request->search);
            $promotedVehicles = $promotedVehicles->filter(function ($vehicle) use ($searchTerm) {
                return str_contains(strtolower($vehicle->title ?? ''), $searchTerm)
                    || str_contains(strtolower($vehicle->model), $searchTerm)
                    || str_contains(strtolower($vehicle->make), $searchTerm);
            });
        }

        // Apply location filter to promoted vehicles
        if ($request->filled('contact_location')) {
            $location         = strtolower($request->contact_location);
            $promotedVehicles = $promotedVehicles->filter(function ($vehicle) use ($location) {
                return str_contains(strtolower($vehicle->contact_location ?? ''), $location);
            });
        }

        // Sort by priority: Featured (3) > Urgent (2) > Highlighted (1)
        $promotedVehicles = $promotedVehicles->sortByDesc('promotion_priority');

        return $promotedVehicles->take(12);
    }


    private function getHighestPriorityPayment($payments)
    {
        $highestPriority = null;
        $highestScore    = -1;

        foreach ($payments as $payment) {
            if ($payment->price) {
                $score = $this->getPromotionPriority($payment->price);
                if ($score > $highestScore) {
                    $highestScore    = $score;
                    $highestPriority = $payment;
                }
            }
        }

        return $highestPriority;
    }

    private function getPromotionType($price)
    {
        if (!$price) return 'none';
        if ($price->featured)    return 'featured';
        if ($price->urgent)      return 'urgent';
        if ($price->highlighted) return 'highlighted';
        return 'none';
    }

    private function getPromotionPriority($price)
    {
        if (!$price) return 0;
        if ($price->featured)    return 3;
        if ($price->urgent)      return 2;
        if ($price->highlighted) return 1;
        return 0;
    }

   
    private function applyFilters($query, Request $request)
    {
       if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('make', 'LIKE', "%{$search}%")
              ->orWhere('model', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%")
              ->orWhere('contact_location', 'LIKE', "%{$search}%")
              ->orWhere('exterior_color', 'LIKE', "%{$search}%")
              ->orWhere('interior_color', 'LIKE', "%{$search}%")
              ->orWhere('fuel_type', 'LIKE', "%{$search}%")
              ->orWhere('transmission', 'LIKE', "%{$search}%")
              ->orWhere('condition', 'LIKE', "%{$search}%");
        });
        }

        // Location (partial match — same field used in blade)
        if ($request->filled('contact_location')) {
            $query->where('contact_location', 'like', '%' . $request->contact_location . '%');
        }
        // District filter
        if ($request->filled('contact_district')) {
            $query->where('contact_district', $request->contact_district);
        }

        // Price range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (int) $request->min_price);
        }
        if ($request->filled('max_price') && $request->max_price !== '') {
            $query->where('price', '<=', (int) $request->max_price);
        }

        // Year range
        if ($request->filled('year_from')) {
            $query->where('year', '>=', (int) $request->year_from);
        }
        if ($request->filled('year_to')) {
            $query->where('year', '<=', (int) $request->year_to);
        }

        // Fuel type
        if ($request->filled('fuel_type')) {
            $query->where('fuel_type', $request->fuel_type);
        }

        // Transmission
        if ($request->filled('transmission')) {
            $query->where('transmission', $request->transmission);
        }

        // Condition
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        return $query;
    }

   
    private function applySort($query, Request $request)
    {
        switch ($request->get('sort', 'latest')) {
            case 'price_asc':  $query->orderBy('price', 'asc');  break;
            case 'price_desc': $query->orderBy('price', 'desc'); break;
            case 'year_desc':  $query->orderBy('year',  'desc'); break;
            default:           $query->orderBy('created_at', 'desc'); break;
        }
        return $query;
    } 

    // ================================================================
    // INDEX — marketplace homepage
    // ================================================================

    public function index()
    {
        $categories = VehicleCategory::withCount('vehicleAds')->get();

        $buyerPosts = VehicleAd::with('user')
            ->where('type', 'buy')
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->get();

        $approvedAds = AdvertiseRequest::where('status', 'approved')
            ->whereIn('payment_status', ['paid', 'free'])
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->with('image')
            ->get();

        $ads = [
            'banner_top'    => $approvedAds->where('ad_type', 'banner-top')->first(),
            'sidebar'       => $approvedAds->where('ad_type', 'sidebar'),
            'banner_bottom' => $approvedAds->where('ad_type', 'banner-bottom'),
            'sponsored'     => $approvedAds->where('ad_type', 'sponsored-listing')->take(3),
        ];

        return view('frontend.vehicle_market_place', compact('categories', 'buyerPosts', 'ads'));
    }

    // ================================================================
    // SHOW — single category page
    // Route: GET /category/{id}
    // ================================================================

    public function show(Request $request, $id)
    {
        $category   = VehicleCategory::findOrFail($id);
        $categories = VehicleCategory::withCount('vehicleAds')->get();

        $query = VehicleAd::with(['images', 'user'])
            ->where('category_id', $id)
            ->where('status', 'approved')
            ->where('type', 'sell');

        // Apply all sidebar filters
        $query = $this->applyFilters($query, $request);
        $query = $this->applySort($query, $request);

        $vehicles         = $query->paginate(12)->withQueryString();
        $promotedVehicles = $this->getPromotedVehiclesWithTypes($request, $id);

        return view('frontend.allcategory', compact(
            'category', 'categories', 'vehicles', 'promotedVehicles'
        ));
    }

    // ================================================================
    // ALL CATEGORIES — all vehicles page
    // Route: GET /categories
    // ================================================================

    public function allCategories(Request $request)
    {
        $categories = VehicleCategory::withCount('vehicleAds')->get();
        $category   = null;

        $query = VehicleAd::with(['images', 'user'])
            ->where('status', 'approved')
            ->where('type', 'sell');

        // Apply all sidebar filters
        $query = $this->applyFilters($query, $request);
        $query = $this->applySort($query, $request);

        $vehicles         = $query->paginate(12)->withQueryString();
        $promotedVehicles = $this->getPromotedVehiclesWithTypes($request);

        return view('frontend.allcategory', compact(
            'category', 'categories', 'vehicles', 'promotedVehicles'
        ));
    }

    // ================================================================
    // VEHICLE DETAILS page
    // ================================================================

    public function vehicleDetails($id)
    {
        $vehicle = VehicleAd::with('images', 'user', 'category')->findOrFail($id);

        $activePromotions = Payment::with('price')
            ->where('vehicle_ad_id', $vehicle->id)
            ->where('status', 'approved')
            ->where('is_active', true)
            ->where('end_date', '>', now())
            ->get();

        $promotionType = 'none';
        if ($activePromotions->count() > 0) {
            $highestPriority = null;
            $highestScore    = -1;

            foreach ($activePromotions as $payment) {
                if ($payment->price) {
                    $score = $this->getPromotionPriority($payment->price);
                    if ($score > $highestScore) {
                        $highestScore    = $score;
                        $highestPriority = $payment->price;
                    }
                }
            }

            if ($highestPriority) {
                $promotionType = $this->getPromotionType($highestPriority);
            }
        }

        $related = VehicleAd::with('images')
            ->where('category_id', $vehicle->category_id)
            ->where('id', '!=', $vehicle->id)
            ->where('status', 'approved')
            ->where('type', 'sell')
            ->limit(3)
            ->get();

        return view('frontend.car-listing-page', compact('vehicle', 'related', 'promotionType'));
    }

    // ================================================================
    // CONTACT SELLER
    // ================================================================

    public function contactSeller(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|max:255',
            'message'    => 'required|string',
            'vehicle_id' => 'required|exists:vehicle_ads,id',
            'seller_id'  => 'required|exists:users,id',
        ]);

        try {
            $seller    = User::findOrFail($request->seller_id);
            $vehicle   = VehicleAd::findOrFail($request->vehicle_id);
            $senderId  = auth()->id();

            $contactMessage = ContactMessage::create([
                'name'         => $request->name,
                'email'        => $request->email,
                'phone'        => $request->phone,
                'message_type' => $request->message_type ?? 'inquiry',
                'offer_price'  => $request->offer_price,
                'message'      => $request->message,
                'vehicle_id'   => $request->vehicle_id,
                'receiver_id'  => $request->seller_id,
                'sender_id'    => $senderId,
                'status'       => 'pending',
                'is_read'      => false,
                'read_at'      => null,
            ]);

            return response()->json([
                'success'    => true,
                'message'    => 'Your message has been sent to the seller successfully!',
                'message_id' => $contactMessage->id,
            ]);

        } catch (\Exception $e) {
            \Log::error('Contact seller error: ' . $e->getMessage(), [
                'request' => $request->all(),
                'user_id' => auth()->id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to send message. Please try again later.',
            ], 500);
        }
    }

    /**
 * Check if a phone number is registered on WhatsApp
 * Note: This is a simulated check - in production you might want to use a service like WhatsApp Business API
 */
private function isWhatsAppNumber($phoneNumber)
{
    $phoneNumber = preg_replace('/[^0-9]/', '', $phoneNumber);
    
     if (preg_match('/^(7|07|947|\+947)/', $phoneNumber)) {
        return true;
    }
    
    return false;
}
}