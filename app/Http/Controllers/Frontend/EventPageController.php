<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\EventApplication;
use Illuminate\Support\Facades\Auth;

class EventPageController extends Controller
{
public function index(Request $request)
{
    $tab = $request->tab ?? 'all';
    $search = trim($request->search);

    // If search param exists but is empty → reset page completely
    if ($request->has('search') && $search === '') {
        return redirect()->route('events', ['tab' => $tab]);
    }

    $query = Event::query();

    if ($search !== null && $search !== '') {
        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('location', 'like', "%{$search}%");
        });
    }

    // Apply tab filter
    if ($tab === 'live') {
        $query->whereDate('event_date', today());
    } elseif ($tab === 'upcoming') {
        $query->whereDate('event_date', '>', today());
    } elseif ($tab === 'past') {
        $query->whereDate('event_date', '<', today());
    }

    $events = $query->paginate(3)->withQueryString();

    return view('frontend.events', compact('events', 'tab'))
        ->with([
            'allCount' => Event::count(),
            'liveCount' => Event::whereDate('event_date', today())->count(),
            'upcomingCount' => Event::whereDate('event_date', '>', today())->count(),
            'pastCount' => Event::whereDate('event_date', '<', today())->count(),
        ]);
}



     public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'vehicle_interest' => 'required|string'
        ]);

       
        $event = Event::findOrFail($request->event_id);
        $currentApplications = $event->applications()->count();
        
        if ($currentApplications >= $event->max_people) {
            return redirect()->back()->with('error', 'Sorry, this event is fully booked!');
        }

       
        $existingApplication = EventApplication::where('event_id', $request->event_id)
            ->where('email', $request->email)
            ->first();

        if ($existingApplication) {
            return redirect()->back()->with('error', 'You have already applied for this event!');
        }

        // Create application
        EventApplication::create([
            'event_id' => $request->event_id,
            'user_id' => Auth::id(), 
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'vehicle_interest' => $request->vehicle_interest,
            'status' => 'pending'
        ]);

        return redirect()->back()->with('success', 'Your application has been submitted successfully!');
    }
 


}