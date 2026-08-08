<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * 
     */
    public function index($userId = null)
    {
        $authId = Auth::id();

        $unreadCount = Message::where('receiver_id', $authId)
                          ->where('is_read', false)
                          ->count();

        
        $conversations = Message::where('sender_id', $authId)
            ->orWhere('receiver_id', $authId)
            ->with(['sender', 'receiver'])
            ->latest()
            ->get()
            ->unique(function ($message) use ($authId) {
                
                return $message->sender_id == $authId ? $message->receiver_id : $message->sender_id;
            });

        $messages = collect();
        $activeContact = null;

        
        if ($userId) {
            $activeContact = User::findOrFail($userId);

            Message::where('sender_id', $userId)
               ->where('receiver_id', $authId)
               ->where('is_read', false)
               ->update(['is_read' => true]);
            
            $messages = Message::where(function($q) use ($authId, $userId) {
                $q->where('sender_id', $authId)->where('receiver_id', $userId);
            })->orWhere(function($q) use ($authId, $userId) {
                $q->where('sender_id', $userId)->where('receiver_id', $authId);
            })->orderBy('created_at', 'asc')->get();
        }

        
        return view('userdash.messages', compact('conversations', 'messages', 'activeContact','unreadCount'));
    }

    /**
     * 
     */
    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required',
            'receiver_id' => 'required|exists:users,id'
        ]);

        $sender_id = Auth::id();
        $receiver_id = $request->receiver_id;

        // 
        $count = Message::where(function($q) use ($sender_id, $receiver_id) {
            $q->where('sender_id', $sender_id)->where('receiver_id', $receiver_id);
        })->orWhere(function($q) use ($sender_id, $receiver_id) {
            $q->where('sender_id', $receiver_id)->where('receiver_id', $sender_id);
        })->count();

        // 
        if ($count >= 15) {
            $receiver = User::findOrFail($receiver_id);
            return response()->json([
                'status' => 'limit_reached',
                'phone' => $receiver->phone_number // 
            ]);
        }

        // 
        $message = Message::create([
            'sender_id' => $sender_id,
            'receiver_id' => $receiver_id,
            'message' => $request->message
        ]);

        return response()->json(['status' => 'success', 'data' => $message]);
    }
}