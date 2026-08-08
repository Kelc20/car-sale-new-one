<?php
//this controller is for the user post related functions like showing the rental vehicles, showing the rental details, showing the buyer requirements and filtering the rental vehicles based on the search criteria.
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\VehicleAd;
use Illuminate\Http\Request;
use App\Models\VehicleCategory;
use App\Models\Payment;
class UserPostController extends Controller
{
    public function rentalVehicles(Request $request)
    {
        $categories = VehicleCategory::all();

        \Log::info('Rental Request:', [
            'all_params' => $request->all(),
            'category' => $request->category,
            'has_category' => $request->has('category'),
            'filled_category' => $request->filled('category'),
        ]);

        $query = VehicleAd::with(['images', 'category', 'subcategory'])
            ->where('type', 'rent')
            ->where('status', 'approved');

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
            \Log::info('Filtering by category: ' . $request->category);
        }

        if ($request->filled('search')) {
            $searchTerm = '%' . $request->search . '%';
            $query->where(function($q) use ($searchTerm) {
                $q->where('model', 'LIKE', $searchTerm)
                  ->orWhere('make', 'LIKE', $searchTerm)
                  ->orWhere('contact_location', 'LIKE', $searchTerm);
            });
        }

        $vehicles = $query->latest()->paginate(12)->withQueryString();

        // Get promoted vehicles with their promotion types
        $promotedVehicles = $this->getPromotedVehiclesWithTypes($request);

        return view('frontend.rental', compact('vehicles', 'categories', 'promotedVehicles'));
    }

   private function getPromotedVehiclesWithTypes(Request $request)
{
    $payments = Payment::with(['vehicleAd.images', 'vehicleAd.category', 'price'])
        ->whereHas('vehicleAd', function($query) {
            $query->where('type', 'rent') 
                  ->where('status', 'approved');
        })
        ->where('status', 'approved')
        ->where('is_active', true)
      //  ->where('end_date', '>', now())
        ->get();

    $promotedVehicles = collect();
    $vehicleGroups = $payments->groupBy('vehicle_ad_id');

    foreach ($vehicleGroups as $vehicleId => $vehiclePayments) {
        $highestPriorityPayment = $this->getHighestPriorityPayment($vehiclePayments);
        
        if ($highestPriorityPayment && $highestPriorityPayment->vehicleAd) {
            $vehicle = $highestPriorityPayment->vehicleAd;
            
            if ($vehicle->type === 'rent') {
                $priceType = $highestPriorityPayment->price;
                
                $vehicle->promotion_type = $this->getPromotionType($priceType);
                $vehicle->promotion_priority = $this->getPromotionPriority($priceType);
                $vehicle->payment_id = $highestPriorityPayment->id;
                
                $promotedVehicles->push($vehicle);
            }
        }
    }

    if ($request->filled('category')) {
        $promotedVehicles = $promotedVehicles->filter(function($vehicle) use ($request) {
            return $vehicle->category_id == $request->category;
        });
    }

    if ($request->filled('search')) {
        $searchTerm = strtolower($request->search);
        $promotedVehicles = $promotedVehicles->filter(function($vehicle) use ($searchTerm) {
            return str_contains(strtolower($vehicle->model), $searchTerm) ||
                   str_contains(strtolower($vehicle->make), $searchTerm) ||
                   str_contains(strtolower($vehicle->contact_location), $searchTerm);
        });
    }

    $promotedVehicles = $promotedVehicles->sortByDesc('promotion_priority');

    return $promotedVehicles->take(12);
}

    private function getHighestPriorityPayment($payments)
    {
        $highestPriority = null;
        $highestScore = -1;

        foreach ($payments as $payment) {
            if ($payment->price) {
                $score = $this->getPromotionPriority($payment->price);
                if ($score > $highestScore) {
                    $highestScore = $score;
                    $highestPriority = $payment;
                }
            }
        }

        return $highestPriority;
    }

    private function getPromotionType($price)
    {
        if (!$price) return 'none';
        
        if ($price->featured) return 'featured';
        if ($price->urgent) return 'urgent';
        if ($price->highlighted) return 'highlighted';
        
        return 'none';
    }

    private function getPromotionPriority($price)
    {
        if (!$price) return 0;
        
        // Priority order: Featured (3) > Urgent (2) > Highlighted (1) > None (0)
        if ($price->featured) return 3;
        if ($price->urgent) return 2;
        if ($price->highlighted) return 1;
        
        return 0;
    }

 public function buyerRequirements()
{
    // Only get posts where type = 'buy'
    $buyerPosts = VehicleAd::where('type', 'buy')->orderBy('created_at', 'desc')->get();

    return view('frontend.vehicle_market_place', compact('buyerPosts'));
}



    public function rentalDetail($id)
    {
        $vehicle = VehicleAd::with('images')->where('type', 'rent')->findOrFail($id);

        $similarVehicles = VehicleAd::with('images')
            ->where('type', 'rent')
            ->where('id', '!=', $id)
            ->limit(4)
            ->get();

        return view('frontend.vehicle-detail', compact('vehicle', 'similarVehicles'));
    }

    public function show($id)
    {
        $vehicle = VehicleAd::findOrFail($id);  
        return view('frontend.rent-details', compact('vehicle'));
    }

    public function showRentalDetail($id)
    {
        $vehicle = VehicleAd::with(['images', 'category', 'user']) 
            ->where('type', 'rent') 
            ->findOrFail($id); 

        return view('frontend.vehicle-detail', compact('vehicle'));
    }

   public function filter(Request $request)
    {
        $categories = VehicleCategory::all();

        $search = $request->search;
        $date = $request->date;
        $time = $request->time;
        $category = $request->category;

        // Prepare requested start and end datetime
        $requestedStart = null;
        $requestedEnd = null;

        if ($date && $time) {
            $requestedStart = "$date $time:00";
            $requestedEnd = date('Y-m-d H:i:s', strtotime($requestedStart . ' +1 hour'));
        }

        // Start query
        $query = VehicleAd::with(['images', 'category', 'subcategory'])
            ->where('type', 'rent')
            ->where('status', 'approved');

        // Filter by category
        if (!empty($category)) {
            $query->where('category_id', $category);
        }

        // Filter by search term
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('model', 'like', "%$search%")
                  ->orWhere('make', 'like', "%$search%")
                  ->orWhere('contact_location', 'like', "%$search%");
            });
        }

        // Filter by availability
        if ($requestedStart && $requestedEnd) {
            $query->whereDoesntHave('rentBookings', function ($q) use ($requestedStart, $requestedEnd) {
                $q->whereIn('status', ['confirmed', 'active', 'pending'])
                  ->where(function ($q2) use ($requestedStart, $requestedEnd) {
                      $q2->where('start_datetime', '<', $requestedEnd)
                         ->where('end_datetime', '>', $requestedStart);
                  });
            });
        }

        // Order latest first and paginate
        $vehicles = $query->latest()->paginate(12)->withQueryString();

        // Get promoted vehicles with types
        $promotedVehicles = $this->getPromotedVehiclesWithTypes($request);

        \Log::info('Filtered results:', [
            'count' => $vehicles->count(),
            'total' => $vehicles->total()
        ]);

        return view('frontend.rental', compact('vehicles', 'categories', 'promotedVehicles'));
    }
}
