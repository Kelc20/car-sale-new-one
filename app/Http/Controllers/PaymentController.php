<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\VehicleAd;
use App\Models\Price;
use App\Models\Image;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    /**
     * Process payment with payment code validation
     */
 /**
 * Process payment with payment code validation
 */
public function processPayment(Request $request)
{
    Log::info('=== PAYMENT PROCESS STARTED ===');
    
    // Check if this is an extension payment
    if ($request->has('type') && $request->type === 'extend') {
        Log::info('Routing to extension payment handler');
        return $this->processExtensionPayment($request);
    }
    
    // Original promotion payment logic below
    try {
        $validated = $request->validate([
            'ad_id' => 'required|exists:vehicle_ads,id',
            'price_id' => 'required|exists:prices,id',
            'duration_days' => 'required|integer|min:1|max:365',
            'total_amount' => 'required|numeric|min:0',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'contact_no' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'description' => 'nullable|string|max:1000',
            'payment_slip' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'payment_code' => 'required|string',
            'terms' => 'accepted',
        ]);
        
        Log::info('✅ Form validation passed');
        
        // Check payment code manually
        $paymentCode = $validated['payment_code'];
        $userWithCode = User::where('payment_code', $paymentCode)->first();
        
        if (!$userWithCode) {
            Log::error('Invalid payment code: ' . $paymentCode);
            return response()->json([
                'success' => false,
                'message' => 'Invalid payment code. Please enter the correct payment code sent to your email.'
            ], 422);
        }
        
        Log::info('✅ Payment code verified for user: ' . $userWithCode->email);
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        Log::error('❌ Validation failed:', $e->errors());
        return response()->json([
            'success' => false,
            'message' => 'Please check all required fields.',
            'errors' => $e->errors()
        ], 422);
    }

    DB::beginTransaction();
    
    try {
        $user = auth()->user();
        
        // Get ad and price
        $ad = VehicleAd::find($request->ad_id);
        $price = Price::find($request->price_id);
        
        if (!$ad || !$price) {
            throw new \Exception('Ad or Price not found');
        }
        
        // Check ad ownership
        if ($ad->user_id != $user->id) {
            throw new \Exception('You do not own this ad');
        }
        
        // Create payment with payment code
        $payment = Payment::create([
            'price_id' => $validated['price_id'],
            'vehicle_ad_id' => $validated['ad_id'],
            'user_id' => $user->id,
            'name' => $validated['name'],
            'address' => $validated['address'],
            'contact_no' => $validated['contact_no'],
            'email' => $validated['email'],
            'description' => $validated['description'] ?? null,
            'amount' => $validated['total_amount'],
            'duration_days' => $validated['duration_days'],
            'status' => 'pending',
            'type' => 'promotion',
            'payment_code_used' => $validated['payment_code'],
        ]);
        
        // File upload
        $file = $request->file('payment_slip');
        $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('payment_slips', $fileName, 'public');
        
        // Create Image record
        $image = Image::create([
            'path' => $path,
            'type' => 'payment_slip',
            'related_id' => $payment->id,
            'related_table' => 'payments',
        ]);
        
        // Update payment with payment_slip_id
        $payment->payment_slip_id = $image->id;
        $payment->save();
        
        DB::commit();
        
        Log::info('✅ Payment completed successfully. ID: ' . $payment->id);
        
        return response()->json([
            'success' => true,
            'message' => 'Payment submitted successfully!',
            'payment_id' => $payment->id,
            'redirect_url' => route('boosted-posts2')
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        
        Log::error('❌ Payment failed: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Payment failed: ' . $e->getMessage()
        ], 500);
    }
}

   public function verifyPaymentCode(Request $request)
{
    Log::info('Verify payment code called', [
        'code' => $request->input('payment_code'),
        'user_id' => auth()->id()
    ]);
    
    $code = trim($request->input('payment_code'));
    
    if (empty($code)) {
        return response()->json([
            'success' => false,
            'message' => 'Please enter a payment code.'
        ]);
    }
    
    // Get current user
    $user = auth()->user();
    
    Log::info('User payment code', [
        'user_code' => $user->payment_code,
        'input_code' => $code,
        'match' => $user->payment_code === $code
    ]);
    
    // Check if code matches user's code
    if ($user->payment_code === $code) {
        return response()->json([
            'success' => true,
            'message' => 'Payment code verified successfully!'
        ]);
    }
    
    return response()->json([
        'success' => false,
        'message' => 'Invalid payment code. Please check the code sent to your email.'
    ]);
}



public function showExtendPage($id)
{
    $vehicleAd = VehicleAd::with(['payments' => function($query) {
        $query->where('type', 'post')
              ->where('status', 'approved')
              ->latest();
    }])->findOrFail($id);
    
    // Check if user owns the ad
    if ($vehicleAd->user_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }
    
    return view('userdash.extend-post', compact('vehicleAd'));
}
//extend post 
public function processExtensionPayment(Request $request)
{
    Log::info('=== EXTENSION PAYMENT STARTED ===');
    Log::info('Request data:', [
        'all' => $request->all(),
        'files' => $request->hasFile('payment_slip') ? 'Yes' : 'No',
        'file_details' => $request->hasFile('payment_slip') ? [
            'name' => $request->file('payment_slip')->getClientOriginalName(),
            'size' => $request->file('payment_slip')->getSize(),
            'mime' => $request->file('payment_slip')->getMimeType()
        ] : 'No file',
    ]);
    
    try {
        // Check if user is authenticated
        if (!Auth::check()) {
            Log::error('User not authenticated');
            return response()->json([
                'success' => false,
                'message' => 'Please login first'
            ], 401);
        }
        
        $user = Auth::user();
        Log::info('User authenticated', ['user_id' => $user->id, 'email' => $user->email]);
        
        $validator = Validator::make($request->all(), [
            'ad_id' => 'required|exists:vehicle_ads,id',
            'price_id' => 'required|exists:prices,id',  
            'extension_days' => 'required|integer|min:1|max:90',
            'amount' => 'required|numeric|min:0',
            'contact_no' => 'required|string',
            'payment_code' => 'required|string',
            'address' => 'nullable|string',
            'payment_slip' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($validator->fails()) {
            Log::error('Validation failed:', $validator->errors()->toArray());
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();
        Log::info('Validation passed', $validated);

        // Verify payment code
        $paymentCode = $validated['payment_code'];
        Log::info('Checking payment code', [
            'input_code' => $paymentCode,
            'user_code' => $user->payment_code
        ]);
        
        if ($user->payment_code !== $paymentCode) {
            Log::error('Invalid payment code');
            return response()->json([
                'success' => false,
                'message' => 'Invalid payment code. Please check the code sent to your email.'
            ], 422);
        }
        Log::info('✅ Payment code verified');

        // Find ad and plan
        $ad = VehicleAd::find($validated['ad_id']);
        $plan = Price::find($validated['price_id']);  // ← CHANGED from plan_id
        
        if (!$ad) {
            Log::error('Ad not found', ['ad_id' => $validated['ad_id']]);
            return response()->json([
                'success' => false,
                'message' => 'Ad not found'
            ], 404);
        }
        
        if (!$plan) {
            Log::error('Plan not found', ['price_id' => $validated['price_id']]);
            return response()->json([
                'success' => false,
                'message' => 'Plan not found'
            ], 404);
        }

        Log::info('Ad and plan found', [
            'ad' => $ad->id,
            'plan' => $plan->id,
            'ad_user_id' => $ad->user_id,
            'current_user_id' => $user->id
        ]);

        // Check ad ownership
        if ($ad->user_id !== $user->id) {
            Log::error('Ad ownership mismatch');
            return response()->json([
                'success' => false,
                'message' => 'You do not own this ad'
            ], 403);
        }

        DB::beginTransaction();
        Log::info('Transaction started');
        
        try {
            $paymentSlipId = null;
            if ($request->hasFile('payment_slip')) {
                $file = $request->file('payment_slip');
                Log::info('Processing file upload', [
                    'original_name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'mime' => $file->getMimeType()
                ]);
                
                if (!$file->isValid()) {
                    throw new \Exception('File upload failed: ' . $file->getErrorMessage());
                }
                
                $filename = time() . '_ext_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('payment_slips/extensions', $filename, 'public');
                
                if (!$path) {
                    throw new \Exception('Failed to store file');
                }
                
                Log::info('✅ File stored', ['path' => $path]);
                
                $paymentSlip = Image::create([
                    'path' => $path,
                    'type' => 'payment_slip',
                    'related_table' => 'payments',
                    'related_id' => null,  
                ]);
                
                $paymentSlipId = $paymentSlip->id;
                Log::info('✅ Payment slip image created', ['id' => $paymentSlipId]);
            } else {
                Log::error('No payment slip file in request');
                throw new \Exception('Payment slip file is required');
            }

            $currentPayment = Payment::where('vehicle_ad_id', $ad->id)
                ->where('type', 'post')
                ->where('status', 'approved')
                ->latest()
                ->first();

            Log::info('Current payment', ['payment' => $currentPayment ? $currentPayment->toArray() : null]);

          
            $startDate = now();
            if ($currentPayment && $currentPayment->end_date) {
                $currentEndDate = \Carbon\Carbon::parse($currentPayment->end_date);
                $startDate = $currentEndDate > now() ? $currentEndDate : now();
            }

            $extensionDays = (int) $validated['extension_days'];
            $endDate = (clone $startDate)->addDays($extensionDays);
            Log::info('Date calculation', [
                'start_date' => $startDate->format('Y-m-d H:i:s'),
                'end_date' => $endDate->format('Y-m-d H:i:s'),
                'days' => $validated['extension_days']
            ]);

            $payment = Payment::create([
                'price_id' => $validated['price_id'],  
                'vehicle_ad_id' => $ad->id,
                'user_id' => $user->id,
                'payment_slip_id' => $paymentSlipId,
                'name' => $user->name,
                'address' => $validated['address'] ?? $user->address ?? '',
                'contact_no' => $validated['contact_no'],
                'email' => $user->email,
                'description' => "Extension for {$ad->year} {$ad->make} {$ad->model} - {$validated['extension_days']} days",
                'amount' => $validated['amount'],
                'duration_days' => $validated['extension_days'],
                'type' => 'extend',
                'payment_code_used' => $validated['payment_code'],
                'status' => 'pending',
                'is_active' => false,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ]);

            Log::info('✅ Payment record created', ['payment_id' => $payment->id]);

            if ($paymentSlipId) {
                Image::where('id', $paymentSlipId)->update([
                    'related_id' => $payment->id
                ]);
                Log::info('✅ Payment slip updated with payment_id', ['payment_id' => $payment->id]);
            }

            DB::commit();
            Log::info('✅ Transaction committed successfully');

            return response()->json([
                'success' => true,
                'message' => 'Extension request submitted successfully! Your request is pending admin approval.',
                'payment_id' => $payment->id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('❌ Transaction failed: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            throw $e;
        }

    } catch (\Exception $e) {
        Log::error('❌ Extension payment error: ' . $e->getMessage());
        Log::error($e->getTraceAsString());

        return response()->json([
            'success' => false,
            'message' => 'Failed to process extension: ' . $e->getMessage()
        ], 500);
    }
}
}