<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VehicleAd; 
use App\Models\VehicleSubmission;

class VehicleSubmissionController extends Controller
{
    /**
     * vehicle
     */
    public function create($id)
    {
        // VehicleAd table 
        $vehicleAd = VehicleAd::findOrFail($id);
        return view('frontend.submit-vehicle-form', compact('vehicleAd'));
    }

    public function receivedOffers()
{
    $userId = auth()->id();

    
    $submissions = \App\Models\VehicleSubmission::whereHas('vehicleAd', function($query) use ($userId) {
        $query->where('user_id', $userId);
    })->with('vehicleAd')->latest()->get();

    return view('userdash.received_offers', compact('submissions'));
}

    /**
     * Modal 
     */
    public function store(Request $request)
   {
   try {
        $submission = new \App\Models\VehicleSubmission();
        
        
        $submission->vehicle_id = $request->vehicle_id;
        $submission->owner_name = $request->owner_name;
        $submission->phone = $request->phone;
        $submission->email = $request->email;
        $submission->vehicle_make = $request->vehicle_make;
        $submission->vehicle_model = $request->vehicle_model;
        $submission->year = $request->year;
        $submission->price = $request->price;
        $submission->location = $request->location;
        $submission->description = $request->description;
        
        $submission->save();

        return redirect()->back()->with('success', 'Offer submitted successfully!');

    } catch (\Exception $e) {
        
        return dd("Error: " . $e->getMessage());
    }
}
}
