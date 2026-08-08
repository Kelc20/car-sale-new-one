<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use App\Models\EventApplication;
class EventController extends Controller
{
   public function index(Request $request)
{
    $search = $request->get('search');
    
    $events = Event::when($search, function($query) use ($search) {
        return $query->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%")
                    ->orWhere('location', 'LIKE', "%{$search}%");
    })
    ->orderBy('event_date', 'desc')
    ->paginate(6)
    ->appends(['search' => $search]);

    return view('admin.event-manage', compact('events')); 
}

    // Store a new event
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'location' => 'required|string',
            'max_people' => 'required|integer',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        $event = Event::create($request->only([
            'title','description','event_date','start_time','end_time','location','max_people'
        ]));

       
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('events', 'public'); 
                $event->images()->create([
                    'path' => $path,
                    'type' => 'event'
                ]);
            }
        }

        return redirect()->back()->with('success', 'Event created successfully!');
    }

    
public function show($id)
{
    $event = Event::findOrFail($id);
    return view('admin.event-show', compact('event'));
}

// Edit event
public function edit($id)
{
    $event = Event::findOrFail($id);
    return view('admin.event-edit', compact('event'));
}

// Update event
public function update(Request $request, $id)
{
    $event = Event::findOrFail($id);

    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'event_date' => 'required|date',
        'start_time' => 'required',
        'end_time' => 'required',
        'location' => 'required|string',
        'max_people' => 'required|integer',
    ]);

    $event->update($request->only([
        'title','description','event_date','start_time','end_time','location','max_people'
    ]));

    return redirect()->route('admin.events.index')->with('success', 'Event updated successfully!');
}


public function destroy($id)
{
    $event = Event::findOrFail($id);
    $event->delete(); 
    return redirect()->back()->with('success', 'Event moved to bin successfully!');
}

public function search(Request $request)
{
    $search = $request->get('search', '');

    $events = Event::where('title', 'like', "%{$search}%")
        ->orderBy('event_date', 'desc')
        ->get();


    $data = $events->map(function($event) {
        $status = '';
        $eventDate = \Carbon\Carbon::parse($event->event_date);
        if($eventDate->isToday()) $status = 'Live';
        elseif($eventDate->isFuture()) $status = 'Upcoming';
        else $status = 'Past';

        return [
            'id' => $event->id,
            'title' => $event->title,
            'location' => $event->location,
            'event_date' => $event->event_date,
            'start_time' => $event->start_time,
            'end_time' => $event->end_time,
            'max_people' => $event->max_people,
            'views' => $event->views ?? 0,
            'status' => now()->toDateString() === $event->event_date ? 'Live' : ($event->event_date > now()->toDateString() ? 'Upcoming' : 'Past'),
        ];
    });

    return response()->json(['events' => $data]);
}



// Show bin
public function bin()
{
    $events = Event::onlyTrashed()->orderBy('deleted_at', 'desc')->paginate(6);
    return view('admin.event-bin', compact('events'));
}

// Restore event from bin
public function restore($id)
{
    $event = Event::onlyTrashed()->findOrFail($id);
    $event->restore();
    return redirect()->back()->with('success', 'Event restored successfully!');
}

// Permanently delete event
public function forceDelete($id)
{
    $event = Event::onlyTrashed()->findOrFail($id);
    $event->forceDelete();
    return redirect()->back()->with('success', 'Event permanently deleted!');
}

// Empty bin
public function emptyBin()
{
    $events = Event::onlyTrashed()->get();
    foreach ($events as $event) {
        $event->forceDelete();
    }
    return redirect()->back()->with('success', 'All deleted events permanently removed!');
}

public function showDeletedJSON($id)
{
    $event = Event::onlyTrashed()->with('images')->findOrFail($id);

    return response()->json([
        'event' => $event
    ]);
}
public function searchBin(Request $request)
{
    $keyword = $request->search;

    $events = Event::onlyTrashed()
        ->where(function ($q) use ($keyword) {
            $q->where('title', 'LIKE', "%{$keyword}%")
              ->orWhere('description', 'LIKE', "%{$keyword}%");
        })
        ->get();

    return response()->json([
        'events' => $events
    ]);
}



public function indexEventApplication(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status', 'all');

        $applications = EventApplication::with(['event', 'user'])
            ->when($search, function($query) use ($search) {
                return $query->where('full_name', 'LIKE', "%{$search}%")
                            ->orWhere('email', 'LIKE', "%{$search}%")
                            ->orWhereHas('event', function($q) use ($search) {
                                $q->where('title', 'LIKE', "%{$search}%");
                            });
            })
            ->when($status !== 'all', function($query) use ($status) {
                return $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.event-applications', compact('applications'));
    }

    public function updateStatus(Request $request, $id)
    {
        $application = EventApplication::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:pending,approved,rejected'
        ]);

        $application->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Application status updated successfully!');
    }

    public function destroyEventApplication($id)
    {
        $application = EventApplication::findOrFail($id);
        $application->delete();

        return redirect()->back()->with('success', 'Application deleted successfully!');
    }

}
