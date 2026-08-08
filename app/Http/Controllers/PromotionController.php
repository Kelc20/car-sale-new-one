<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\VehicleAd;
use App\Models\Image;
use App\Models\Price;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PromotionController extends Controller
{
    public function getPostPromotions($adId)
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'error' => 'Not authenticated'
                ], 401);
            }
            
            // Check if ad exists
            $ad = VehicleAd::find($adId);
            
            if (!$ad) {
                return response()->json([
                    'success' => false,
                    'error' => 'Ad not found'
                ], 404);
            }
            
            // Get payments for this ad with price details
            $payments = Payment::where('vehicle_ad_id', $adId)
                ->where('type', 'promotion')
                ->with(['price' => function($query) {
                    $query->select('id', 'name', 'price', 'featured', 'urgent', 'highlighted', 'description');
                }])
                ->orderBy('created_at', 'desc')
                ->get();
            
            // Format the response with promotion type details
            $promotions = $payments->map(function($payment) use ($ad) {
                $price = $payment->price;
                
                // Determine promotion type based on price features
                $promotionTypes = [];
                if ($price) {
                    if ($price->featured) $promotionTypes[] = 'featured';
                    if ($price->urgent) $promotionTypes[] = 'urgent';
                    if ($price->highlighted) $promotionTypes[] = 'highlighted';
                }
                
                // If no specific types, default to 'standard'
                if (empty($promotionTypes)) {
                    $promotionTypes[] = 'standard';
                }
                
                // Main promotion type (first in array)
                $mainType = $promotionTypes[0];
                
                // Get appropriate icon and color for each type
                $typeBadges = [];
                foreach ($promotionTypes as $type) {
                    switch ($type) {
                        case 'featured':
                            $typeBadges[] = [
                                'name' => 'Featured',
                                'class' => 'bg-warning',
                                'icon' => 'bi-star-fill'
                            ];
                            break;
                        case 'urgent':
                            $typeBadges[] = [
                                'name' => 'Urgent',
                                'class' => 'bg-danger',
                                'icon' => 'bi-clock-fill'
                            ];
                            break;
                        case 'highlighted':
                            $typeBadges[] = [
                                'name' => 'Highlighted',
                                'class' => 'bg-success',
                                'icon' => 'bi-highlighter'
                            ];
                            break;
                        case 'standard':
                            $typeBadges[] = [
                                'name' => 'Standard',
                                'class' => 'bg-info',
                                'icon' => 'bi-rocket'
                            ];
                            break;
                    }
                }
                
                // Convert dates to Carbon instances
                $startDate = $payment->start_date ? Carbon::parse($payment->start_date) : null;
                $endDate = $payment->end_date ? Carbon::parse($payment->end_date) : null;
                
                // Calculate promotion status with expiration
                $status = $payment->status;
                $isActive = $status === 'approved' && $payment->is_active;
                $isExpired = $endDate && now() > $endDate;
                
                if ($isExpired) {
                    $status = 'expired';
                } elseif (!$payment->is_active && $status === 'approved') {
                    $status = 'suspended';
                }
                
                // Calculate days remaining if active
                $daysRemaining = 0;
                $progress = 0;
                if ($isActive && $startDate && $endDate) {
                    $now = now();
                    if ($now <= $endDate) {
                        $daysRemaining = $endDate->diffInDays($now);
                        $totalDays = $startDate->diffInDays($endDate);
                        $daysPassed = $startDate->diffInDays($now);
                        $progress = $totalDays > 0 ? min(100, ($daysPassed / $totalDays) * 100) : 0;
                    }
                }
                
                return [
                    'id' => $payment->id,
                    'promotion_name' => $price->name ?? 'Promotion',
                    'status' => $status,
                    'original_status' => $payment->status,
                    'amount' => $payment->amount,
                    'duration_days' => $payment->duration_days,
                    'created_at' => $payment->created_at->format('Y-m-d H:i:s'),
                    'approved_at' => $payment->approved_at ? $payment->approved_at->format('Y-m-d H:i:s') : null,
                    'start_date' => $startDate ? $startDate->format('Y-m-d H:i:s') : null,
                    'end_date' => $endDate ? $endDate->format('Y-m-d H:i:s') : null,
                    'is_active' => $payment->is_active,
                    'is_expired' => $isExpired,
                    'days_remaining' => $daysRemaining,
                    'progress' => round($progress),
                    'featured' => $price->featured ?? false,
                    'urgent' => $price->urgent ?? false,
                    'highlighted' => $price->highlighted ?? false,
                    'notes' => $payment->description,
                    'type' => $payment->type ?? 'promotion',
                    'promotion_types' => $promotionTypes,
                    'type_badges' => $typeBadges,
                    'main_type' => $mainType,
                    'price_details' => $price ? [
                        'name' => $price->name,
                        'original_price' => $price->price,
                        'description' => $price->description
                    ] : null,
                    'payment_code' => $payment->payment_code_used
                ];
            });
            
            return response()->json([
                'success' => true,
                'ad_info' => [
                    'id' => $ad->id,
                    'make' => $ad->make,
                    'model' => $ad->model,
                    'year' => $ad->year,
                    'user_id' => $ad->user_id,
                    'is_promoted' => $ad->is_promoted ?? false
                ],
                'promotions' => $promotions,
                'debug' => [
                    'total_promotions' => $promotions->count(),
                    'ad_belongs_to_user' => $ad->user_id == $user->id,
                    'current_user_id' => $user->id
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error in getAdPromotions:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function resubmitPromotion(Request $request, $promotionId)
    {
        return response()->json([
            'success' => false,
            'message' => 'Function not implemented yet'
        ], 501);
    }

    // Admin Dashboard
    public function index()
    {
        $payments = Payment::with(['vehicleAd', 'user', 'price'])
            ->where('type', 'promotion')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        // Calculate statistics
        $stats = [
            'active' => Payment::where('type', 'promotion')
                ->where('status', 'approved')
                ->where('is_active', true)
                ->where(function($query) {
                    $query->whereNull('end_date')
                          ->orWhere('end_date', '>', now());
                })
                ->count(),
            
            'pending' => Payment::where('type', 'promotion')
                ->where('status', 'pending')
                ->count(),
            
            'expiring' => Payment::where('type', 'promotion')
                ->where('status', 'approved')
                ->where('is_active', true)
                ->whereNotNull('end_date')
                ->where('end_date', '>', now())
                ->where('end_date', '<=', now()->addDays(3))
                ->count(),
            
            'expired' => Payment::where('type', 'promotion')
                ->where('status', 'approved')
                ->where(function($query) {
                    $query->whereNotNull('end_date')
                          ->where('end_date', '<', now())
                          ->orWhere('is_active', false);
                })->count(),
        ];
        
        return view('admin.boosted-posts', compact('payments', 'stats'));
    }

    public function filter(Request $request)
    {
        $status = $request->get('status', 'all');
        
        $query = Payment::with(['vehicleAd', 'user', 'price'])
            ->where('type', 'promotion');
            
        if ($status !== 'all') {
            // Handle special statuses
            switch ($status) {
                case 'active':
                    $query->where('status', 'approved')
                          ->where('is_active', true)
                          ->where(function($q) {
                              $q->whereNull('end_date')
                                ->orWhere('end_date', '>', now());
                          });
                    break;
                    
                case 'expired':
                    $query->where('status', 'approved')
                          ->where(function($q) {
                              $q->whereNotNull('end_date')
                                ->where('end_date', '<', now())
                                ->orWhere('is_active', false);
                          });
                    break;
                    
                case 'suspended':
                    $query->where('status', 'approved')
                          ->where('is_active', false)
                          ->where(function($q) {
                              $q->whereNull('end_date')
                                ->orWhere('end_date', '>', now());
                          });
                    break;
                    
                default:
                    $query->where('status', $status);
                    break;
            }
        }
        
        $payments = $query->orderBy('created_at', 'desc')->get();
        
        // Load the view with payments data
        return view('admin.boosted-posts-partials.table-rows', compact('payments'))->render();
    }

    public function search(Request $request)
    {
        $search = $request->get('search');
        
        $payments = Payment::with(['vehicleAd', 'user', 'price'])
            ->where('type', 'promotion')
            ->where(function($query) use ($search) {
                $query->whereHas('vehicleAd', function($q) use ($search) {
                    $q->where('make', 'like', "%{$search}%")
                      ->orWhere('model', 'like', "%{$search}%")
                      ->orWhere('year', 'like', "%{$search}%");
                })
                ->orWhereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhere('contact_no', 'like', "%{$search}%")
                ->orWhere('id', 'like', "%{$search}%")
                ->orWhere('payment_code_used', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('admin.boosted-posts-partials.table-rows', compact('payments'))->render();
    }
   

    public function getVehicleDetails($id)
    {
        $vehicle = VehicleAd::findOrFail($id);
        
        $html = '<div class="vehicle-details">';
        $html .= '<h6>' . $vehicle->make . ' ' . $vehicle->model . ' (' . $vehicle->year . ')</h6>';
        
        $html .= '<div class="row mt-2">';
        $html .= '<div class="col-6"><small class="text-muted">Category:</small><br>' . ($vehicle->category->name ?? 'N/A') . '</div>';
        $html .= '<div class="col-6"><small class="text-muted">Condition:</small><br>' . ucfirst($vehicle->condition) . '</div>';
        $html .= '</div>';
        
        $html .= '<div class="row mt-2">';
        $html .= '<div class="col-6"><small class="text-muted">Fuel Type:</small><br>' . ucfirst($vehicle->fuel_type) . '</div>';
        $html .= '<div class="col-6"><small class="text-muted">Transmission:</small><br>' . ucfirst($vehicle->transmission) . '</div>';
        $html .= '</div>';
        
        $html .= '<div class="row mt-2">';
        $html .= '<div class="col-6"><small class="text-muted">Mileage:</small><br>' . number_format($vehicle->mileage) . ' km</div>';
        $html .= '<div class="col-6"><small class="text-muted">Price:</small><br>Rs ' . number_format($vehicle->price) . '</div>';
        $html .= '</div>';
        
        if ($vehicle->description) {
            $html .= '<div class="mt-3"><small class="text-muted">Description:</small><br>' . $vehicle->description . '</div>';
        }
        
        $html .= '</div>';
        
        return response()->json(['html' => $html]);
    }

    public function getPaymentSlip($id)
    {
        // Get payment slip from images table
        $paymentSlip = Image::where('related_id', $id)
            ->where('related_table', 'payments')
            ->where('type', 'payment_slip')
            ->first();
        
        if ($paymentSlip) {
            $html = '<img src="' . asset('storage/' . $paymentSlip->path) . '" 
                         class="img-fluid rounded shadow" 
                         alt="Payment Slip"
                         style="max-height: 70vh;">
                    <div class="mt-3 text-muted small">
                        <div>Uploaded: ' . $paymentSlip->created_at->format('M d, Y H:i') . '</div>
                    </div>';
            
            return response()->json([
                'has_slip' => true,
                'html' => $html
            ]);
        }
        
        return response()->json(['has_slip' => false]);
    }
    
    // Check promotion status
    public function checkStatus($id)
    {
        $payment = Payment::findOrFail($id);
        
        $endDate = $payment->end_date ? Carbon::parse($payment->end_date) : null;
        $isExpired = $endDate && now() > $endDate;
        
        return response()->json([
            'is_active' => $payment->is_active,
            'is_expired' => $isExpired,
            'status' => $payment->status,
            'end_date' => $endDate ? $endDate->format('Y-m-d H:i:s') : null,
            'now' => now()->format('Y-m-d H:i:s')
        ]);
    }
    
    // Get promotion timeline
    public function getTimeline($id)
    {
        $payment = Payment::findOrFail($id);
        
        $daysRemaining = 0;
        $progress = 0;
        
        $startDate = $payment->start_date ? Carbon::parse($payment->start_date) : null;
        $endDate = $payment->end_date ? Carbon::parse($payment->end_date) : null;
        
        if ($startDate && $endDate) {
            $now = now();
            if ($now <= $endDate) {
                $daysRemaining = $endDate->diffInDays($now);
                $totalDays = $startDate->diffInDays($endDate);
                $daysPassed = $startDate->diffInDays($now);
                $progress = $totalDays > 0 ? min(100, ($daysPassed / $totalDays) * 100) : 0;
            }
        }
        
        return response()->json([
            'start_date' => $startDate ? $startDate->format('M d, Y') : null,
            'end_date' => $endDate ? $endDate->format('M d, Y') : null,
            'days_remaining' => $daysRemaining,
            'progress' => round($progress),
            'payment_code' => $payment->payment_code_used,
            'duration_days' => $payment->duration_days
        ]);
    }

    // Approve promotion with duration tracking
    public function approve($id)
    {
        DB::beginTransaction();
        try {
            $payment = Payment::findOrFail($id);
            
            if ($payment->status === 'approved') {
                return response()->json([
                    'success' => false,
                    'message' => 'Promotion is already approved'
                ], 400);
            }
            
            // Update payment status with dates
            $payment->status = 'approved';
            $payment->approved_at = now();
            $payment->start_date = now();
            $payment->end_date = now()->addDays($payment->duration_days);
            $payment->is_active = true;
            $payment->rejected_at = null;
            $payment->suspended_at = null;
            $payment->save();
            
            // Update vehicle ad
            $vehicleAd = VehicleAd::find($payment->vehicle_ad_id);
            if ($vehicleAd) {
                $vehicleAd->update([
                    'is_promoted' => true,
                    'promotion_end_date' => $payment->end_date
                ]);
            }
            
            DB::commit();
            
            return response()->json(['success' => true]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error approving promotion:', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function reject($id)
    {
        DB::beginTransaction();
        try {
            $payment = Payment::findOrFail($id);
            
            $payment->status = 'rejected';
            $payment->rejected_at = now();
            $payment->approved_at = null;
            $payment->suspended_at = null;
            $payment->is_active = false;
            $payment->save();
            
            // Update vehicle ad if it was promoted
            $vehicleAd = VehicleAd::find($payment->vehicle_ad_id);
            if ($vehicleAd && $vehicleAd->is_promoted) {
                $vehicleAd->update([
                    'is_promoted' => false,
                    'promotion_end_date' => null
                ]);
            }
            
            DB::commit();
            
            return response()->json(['success' => true]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    // Suspend an active promotion
    public function suspend($id)
    {
        DB::beginTransaction();
        try {
            $payment = Payment::findOrFail($id);
            
            if ($payment->status !== 'approved') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only approved promotions can be suspended'
                ], 400);
            }
            
            $endDate = $payment->end_date ? Carbon::parse($payment->end_date) : null;
            if ($endDate && now() > $endDate) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot suspend an expired promotion'
                ], 400);
            }
            
            $payment->is_active = false;
            $payment->suspended_at = now();
            $payment->save();
            
            // Update vehicle ad
            $vehicleAd = VehicleAd::find($payment->vehicle_ad_id);
            if ($vehicleAd) {
                $vehicleAd->update(['is_promoted' => false]);
            }
            
            DB::commit();
            
            return response()->json(['success' => true]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
    
    // Resume a suspended promotion
    public function resume($id)
    {
        DB::beginTransaction();
        try {
            $payment = Payment::findOrFail($id);
            
            if ($payment->status !== 'approved') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only approved promotions can be resumed'
                ], 400);
            }
            
            // Check if promotion is expired
            $endDate = $payment->end_date ? Carbon::parse($payment->end_date) : null;
            if ($endDate && now() > $endDate) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot resume an expired promotion'
                ], 400);
            }
            
            $payment->is_active = true;
            $payment->suspended_at = null;
            $payment->save();
            
            // Update vehicle ad
            $vehicleAd = VehicleAd::find($payment->vehicle_ad_id);
            if ($vehicleAd) {
                $vehicleAd->update(['is_promoted' => true]);
            }
            
            DB::commit();
            
            return response()->json(['success' => true]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
    
    // Check and update expired promotions (cron job)
    public function checkExpiredPromotions()
    {
        $expiredPayments = Payment::where('type', 'promotion')
            ->where('status', 'approved')
            ->where('is_active', true)
            ->whereNotNull('end_date')
            ->where('end_date', '<', now())
            ->get();
        
        $count = 0;
        foreach ($expiredPayments as $payment) {
            DB::beginTransaction();
            try {
                $payment->is_active = false;
                $payment->save();
                
                $vehicleAd = VehicleAd::find($payment->vehicle_ad_id);
                if ($vehicleAd) {
                    $vehicleAd->update(['is_promoted' => false]);
                }
                
                DB::commit();
                $count++;
                
                Log::info('Promotion expired and deactivated', ['payment_id' => $payment->id]);
                
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Error expiring promotion:', [
                    'payment_id' => $payment->id,
                    'error' => $e->getMessage()
                ]);
            }
        }
        
        return response()->json([
            'success' => true,
            'message' => $count . ' promotions expired and deactivated.'
        ]);
    }
    
    // Extend promotion duration
    public function extend(Request $request, $id)
    {
        $request->validate([
            'additional_days' => 'required|integer|min:1|max:30'
        ]);
        
        DB::beginTransaction();
        try {
            $payment = Payment::findOrFail($id);
            
            if ($payment->status !== 'approved') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only approved promotions can be extended'
                ], 400);
            }
            
            $additionalDays = $request->additional_days;
            
            // Get current end date or calculate from start date
            $currentEndDate = $payment->end_date ? Carbon::parse($payment->end_date) : null;
            
            if (!$currentEndDate && $payment->start_date) {
                $currentEndDate = Carbon::parse($payment->start_date)->addDays($payment->duration_days);
            } elseif (!$currentEndDate) {
                $currentEndDate = now()->addDays($payment->duration_days);
            }
            
            // Extend the promotion end date
            $newEndDate = $currentEndDate->addDays($additionalDays);
            
            $payment->end_date = $newEndDate;
            $payment->duration_days += $additionalDays;
            $payment->is_active = true;
            $payment->suspended_at = null;
            $payment->save();
            
            // Update vehicle ad
            $vehicleAd = VehicleAd::find($payment->vehicle_ad_id);
            if ($vehicleAd) {
                $vehicleAd->update([
                    'is_promoted' => true,
                    'promotion_end_date' => $newEndDate
                ]);
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Promotion extended by ' . $additionalDays . ' days',
                'new_end_date' => $newEndDate->format('Y-m-d H:i:s')
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
    
    // Get expired promotions for cleanup
    public function getExpiredPromotions()
    {
        $expiredPayments = Payment::where('type', 'promotion')
            ->where('status', 'approved')
            ->where('is_active', true)
            ->whereNotNull('end_date')
            ->where('end_date', '<', now())
            ->with(['vehicleAd', 'user'])
            ->orderBy('end_date', 'asc')
            ->get();
            
        return response()->json([
            'success' => true,
            'count' => $expiredPayments->count(),
            'promotions' => $expiredPayments->map(function($payment) {
                $endDate = $payment->end_date ? Carbon::parse($payment->end_date) : null;
                return [
                    'id' => $payment->id,
                    'vehicle' => $payment->vehicleAd ? $payment->vehicleAd->make . ' ' . $payment->vehicleAd->model : 'N/A',
                    'user' => $payment->user->name ?? 'N/A',
                    'end_date' => $endDate ? $endDate->format('Y-m-d H:i:s') : null,
                    'days_expired' => $endDate ? now()->diffInDays($endDate) : 0
                ];
            })
        ]);
    }

public function destroy($id)
{
    DB::beginTransaction();
    try {
        $payment = Payment::findOrFail($id);
        
        $vehicleAdId = $payment->vehicle_ad_id;
        
        if ($payment->status === 'approved' && $payment->is_active) {
            $otherActivePromotions = Payment::where('vehicle_ad_id', $vehicleAdId)
                ->where('id', '!=', $id)
                ->where('status', 'approved')
                ->where('is_active', true)
                ->where(function($query) {
                    $query->whereNull('end_date')
                          ->orWhere('end_date', '>', now());
                })
                ->exists();
            
            if (!$otherActivePromotions) {
                $vehicleAd = VehicleAd::find($vehicleAdId);
                if ($vehicleAd) {
                    $vehicleAd->update([
                        'is_promoted' => false,
                        'promotion_end_date' => null
                    ]);
                }
            }
        }
        
        Image::where('related_id', $id)
            ->where('related_table', 'payments')
            ->where('type', 'payment_slip')
            ->delete();
        
        $payment->delete();
        
        DB::commit();
        
        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Promotion deleted successfully'
            ]);
        }
        
        return redirect()->route('admin.boosted-posts')
            ->with('success', 'Promotion deleted successfully');
        
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error deleting promotion:', [
            'id' => $id,
            'error' => $e->getMessage()
        ]);
        
        if (request()->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting promotion: ' . $e->getMessage()
            ], 500);
        }
        
        return redirect()->back()
            ->with('error', 'Error deleting promotion: ' . $e->getMessage());
    }
}
}