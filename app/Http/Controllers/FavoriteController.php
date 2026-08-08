<?php

namespace App\Http\Controllers;

use App\Models\UserFavorite;
use App\Models\VehicleAd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class FavoriteController extends Controller
{
    // Remove the __construct method entirely

    public function toggle(Request $request)
{
    try {
        // Get vehicle_id from request (match what JavaScript is sending)
        $vehicleId = $request->vehicle_id; // Changed from vehicle_ad_id to vehicle_id
        $userId = Auth::id();
        
        // Check if user is logged in
        if (!$userId) {
            return response()->json([
                'status' => 'error',
                'message' => 'Please login first'
            ], 401);
        }
        
        // Check if vehicle exists
        $vehicle = VehicleAd::find($vehicleId);
        if (!$vehicle) {
            return response()->json([
                'status' => 'error',
                'message' => 'Vehicle not found'
            ], 404);
        }
        
        // Check if already favorited - using vehicle_ad_id in database
        $favorite = UserFavorite::where('user_id', $userId)
                                ->where('vehicle_ad_id', $vehicleId) // Keep this as vehicle_ad_id
                                ->first();
        
        if ($favorite) {
            $favorite->delete();
            $status = 'removed';
            $message = 'Removed from favorites';
        } else {
            UserFavorite::create([
                'user_id' => $userId,
                'vehicle_ad_id' => $vehicleId // Make sure this matches your database column
            ]);
            $status = 'added';
            $message = 'Added to favorites';
        }
        
        $favoritesCount = UserFavorite::where('user_id', $userId)->count();
        
        return response()->json([
            'status' => $status,
            'message' => $message,
            'favorites_count' => $favoritesCount
        ]);
        
    } catch (\Exception $e) {
        Log::error('Favorite toggle error: ' . $e->getMessage());
        
        return response()->json([
            'status' => 'error',
            'message' => 'Something went wrong: ' . $e->getMessage()
        ], 500);
    }
}

    public function index()
    {
        try {
            $userId = Auth::id();
            
            // Get favorites with vehicle details
            $favorites = UserFavorite::with('vehicle')
                                    ->where('user_id', $userId)
                                    ->orderBy('created_at', 'desc')
                                    ->paginate(12);
            
            // Debug: Check if favorites are being retrieved
            // dd($favorites); // Uncomment this to debug
            
            return view('userdash.favorite', compact('favorites'));
            
        } catch (\Exception $e) {
            // Log the error
            \Log::error('Favorites index error: ' . $e->getMessage());
            
            // Return with empty collection if error occurs
            $favorites = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 12);
            return view('userdash.favorite', compact('favorites'));
        }
    }


    public function checkStatus(Request $request)
    {
        try {
            $userId = Auth::id();
            
            if (!$userId) {
                return response()->json(['favorites' => []]);
            }
            
            $favorites = UserFavorite::where('user_id', $userId)
                                    ->pluck('vehicle_ad_id')
                                    ->toArray();
            
            return response()->json(['favorites' => $favorites]);
            
        } catch (\Exception $e) {
            Log::error('Favorite check error: ' . $e->getMessage());
            
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong'
            ], 500);
        }
    }

 
}