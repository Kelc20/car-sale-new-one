<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\VehicleAd;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserMessageController extends Controller
{
    const MESSAGE_WARNING_LIMIT = 10;
    const MESSAGE_DELETE_LIMIT = 15;
    const READ_ACCESS_HOURS = 24; // 1 day
    
public function index(Request $request)
{
    $userId = Auth::id();
    
    // FIRST: Update message counts
    $this->updateAllMessageCounts();
    
    // Get conversations that are:
    // 1. Active (status = active)
    // 2. Deleted but still within 24-hour read period (status = deleted AND read_access_until > now)
    $conversations = ContactMessage::where(function($query) use ($userId) {
        $query->where('sender_id', $userId)
              ->orWhere('receiver_id', $userId);
    })
    ->whereNull('parent_message_id')
    ->where(function($query) {
        $query->where('conversation_status', 'active')
              ->orWhere(function($q) {
                  $q->where('conversation_status', 'deleted')
                    ->where('read_access_until', '>', now()); // SHOW conversations still in 24h read period
              });
    })
    ->with(['vehicleAd', 'sender', 'receiver'])
    ->latest('last_activity_at')
    ->get()
    ->unique(function ($item) use ($userId) {
        return $item->sender_id == $userId ? $item->receiver_id : $item->sender_id;
    });
    

        $vehicleAds = VehicleAd::where(function($query) use ($userId) {
                $query->where('user_id', $userId)
                      ->orWhereExists(function ($subQuery) use ($userId) {
                          $subQuery->select(DB::raw(1))
                                   ->from('contact_messages')
                                   ->whereColumn('vehicle_ads.id', 'contact_messages.vehicle_id')
                                   ->where(function ($q) use ($userId) {
                                       $q->where('receiver_id', $userId)
                                         ->orWhere('sender_id', $userId);
                                   });
                      });
            })
            ->with('user')
            ->where('status', 'approved')
            ->get();

        $messagableUsers = User::where('id', '!=', $userId)
            ->where(function($query) use ($userId) {
                $query->whereHas('vehicleAds', function($q) use ($userId) {
                    $q->whereExists(function ($subQuery) use ($userId) {
                        $subQuery->select(DB::raw(1))
                                 ->from('contact_messages')
                                 ->whereColumn('vehicle_ads.id', 'contact_messages.vehicle_id')
                                 ->where(function ($q2) use ($userId) {
                                     $q2->where('sender_id', $userId)
                                        ->orWhere('receiver_id', $userId);
                                 });
                    });
                })
                ->orWhereHas('sentMessages', function($q) use ($userId) {
                    $q->where('receiver_id', $userId);
                })
                ->orWhereHas('receivedMessages', function($q) use ($userId) {
                    $q->where('sender_id', $userId);
                });
            })
            ->get();

        return view('userdash.messages1', compact('conversations', 'vehicleAds', 'messagableUsers'));
    }

   
    private function updateAllMessageCounts()
    {
        // Get all parent conversations
        $conversations = ContactMessage::whereNull('parent_message_id')->get();
        
        foreach ($conversations as $conversation) {
            // Count all messages in this conversation (parent + replies)
            $count = ContactMessage::where(function($query) use ($conversation) {
                $query->where('id', $conversation->id)
                      ->orWhere('parent_message_id', $conversation->id);
            })->count();
            
            // Update message count
            $conversation->message_count = $count;
            $conversation->last_activity_at = $conversation->updated_at;
            
            // If count >= 15, mark as deleted with 24 hour read access
            if ($count >= self::MESSAGE_DELETE_LIMIT && $conversation->conversation_status != 'deleted') {
                $conversation->conversation_status = 'deleted';
                $conversation->read_access_until = now()->addHours(self::READ_ACCESS_HOURS);
                $conversation->deleted_at = now();
                
                // Also update all replies
                ContactMessage::where('parent_message_id', $conversation->id)
                    ->update([
                        'conversation_status' => 'deleted',
                        'read_access_until' => $conversation->read_access_until,
                        'deleted_at' => now()
                    ]);
            }
            
            $conversation->save();
        }
    }

    public function startConversation(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'vehicle_id' => 'required|exists:vehicle_ads,id',
            'message' => 'required|string',
            'message_type' => 'nullable|in:inquiry,offer',
            'offer_price' => 'nullable|numeric|min:0',
        ]);

        // Check if conversation already exists
        $existingConversation = ContactMessage::where('sender_id', Auth::id())
            ->where('receiver_id', $request->receiver_id)
            ->where('vehicle_id', $request->vehicle_id)
            ->whereNull('parent_message_id')
            ->where(function($query) {
                $query->where('conversation_status', 'active')
                      ->orWhere(function($q) {
                          $q->where('conversation_status', 'deleted')
                            ->where('read_access_until', '>', now());
                      });
            })
            ->first();

        if ($existingConversation) {
            // Check if conversation is in read-only period
            if ($existingConversation->conversation_status === 'deleted') {
                if ($existingConversation->read_access_until > now()) {
                    return response()->json([
                        'success' => false,
                        'error' => 'This conversation reached its 15 message limit and is in read-only mode for 24 hours. Please start a new conversation.',
                        'conversation_readonly' => true
                    ], 403);
                } else {
                    return response()->json([
                        'success' => false,
                        'error' => 'This conversation has been permanently deleted.',
                        'conversation_deleted' => true
                    ], 403);
                }
            }

            // Get current message count
            $messageCount = $this->getConversationMessageCount($existingConversation->id);
            
            // Check if already at limit
            if ($messageCount >= self::MESSAGE_DELETE_LIMIT) {
                $this->deleteConversation($existingConversation->id);
                return response()->json([
                    'success' => false,
                    'error' => 'This conversation has reached its 15 message limit. You now have 24 hours to read it.',
                    'conversation_deleted' => true
                ], 403);
            }

            // Add as reply
            $message = ContactMessage::create([
                'name' => Auth::user()->name,
                'email' => Auth::user()->email,
                'phone' => Auth::user()->phone,
                'message' => $request->message,
                'vehicle_id' => $request->vehicle_id,
                'receiver_id' => $request->receiver_id,
                'sender_id' => Auth::id(),
                'parent_message_id' => $existingConversation->id,
                'message_type' => $existingConversation->message_type,
                'offer_price' => $request->offer_price ?: $existingConversation->offer_price,
                'status' => 'sent',
            ]);

            // Update conversation message count
            $newCount = $messageCount + 1;
            $existingConversation->update([
                'message_count' => $newCount,
                'last_activity_at' => now()
            ]);

            // If this message reaches the limit, mark as deleted with 24h read access
            if ($newCount >= self::MESSAGE_DELETE_LIMIT) {
                $this->deleteConversation($existingConversation->id);
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'conversation_id' => $existingConversation->id,
                    'is_new' => false,
                    'message_count' => $newCount,
                    'warning' => '⚠️ This conversation has reached its 15 message limit. You now have 24 hours to read it before it is permanently deleted.',
                    'conversation_closed' => true
                ]);
            }

            return response()->json([
                'success' => true, 
                'message' => $message,
                'conversation_id' => $existingConversation->id,
                'is_new' => false,
                'message_count' => $newCount,
                'warning' => $newCount >= self::MESSAGE_WARNING_LIMIT ? 
                    '⚠️ You have used ' . $newCount . ' of 15 messages. ' . (self::MESSAGE_DELETE_LIMIT - $newCount) . ' messages remaining.' : null
            ]);
        }

        // Create new conversation
        $message = ContactMessage::create([
            'name' => Auth::user()->name,
            'email' => Auth::user()->email,
            'phone' => Auth::user()->phone,
            'message' => $request->message,
            'vehicle_id' => $request->vehicle_id,
            'receiver_id' => $request->receiver_id,
            'sender_id' => Auth::id(),
            'message_type' => $request->message_type ?? 'inquiry',
            'offer_price' => $request->offer_price,
            'status' => 'sent',
            'message_count' => 1,
            'last_activity_at' => now(),
            'conversation_status' => 'active'
        ]);

        return response()->json([
            'success' => true, 
            'message' => $message,
            'conversation_id' => $message->id,
            'is_new' => true,
            'message_count' => 1
        ]);
    }

    public function conversation($conversationId)
{
    try {
        $message = ContactMessage::with(['vehicleAd', 'sender', 'receiver', 'replies.sender'])
            ->find($conversationId);

        // Check if conversation exists
        if (!$message) {
            return response()->json([
                'error' => 'Conversation not found',
                'conversation_deleted' => true
            ], 404);
        }

        // Check if user is part of this conversation
        if ($message->sender_id != Auth::id() && $message->receiver_id != Auth::id()) {
            return response()->json([
                'error' => 'Unauthorized',
                'conversation_deleted' => true
            ], 403);
        }

        // Check if conversation is permanently deleted (beyond 24h)
        if ($message->conversation_status === 'deleted') {
            if ($message->read_access_until && \Carbon\Carbon::parse($message->read_access_until) < now()) {
                return response()->json([
                    'error' => 'This conversation has been permanently deleted (24 hours have passed).',
                    'conversation_deleted' => true,
                    'permanently_deleted' => true
                ], 404);
            }
            
            // Still within 1-day read period - calculate time left
            $hoursLeft = 24;
            $minutesLeft = 0;
            
            if ($message->read_access_until) {
                try {
                    $readUntil = \Carbon\Carbon::parse($message->read_access_until);
                    $hoursLeft = now()->diffInHours($readUntil);
                    $minutesLeft = now()->diffInMinutes($readUntil) % 60;
                } catch (\Exception $e) {
                    // Use default
                }
            }
            
            // Mark messages as read even in read-only mode
            ContactMessage::where(function($query) use ($conversationId) {
                $query->where('id', $conversationId)
                      ->orWhere('parent_message_id', $conversationId);
            })
            ->where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);
            
            return response()->json([
                'conversation' => $message,
                'replies' => $message->replies,
                'message_count' => $message->message_count ?? $this->getConversationMessageCount($conversationId),
                'warning_limit' => self::MESSAGE_WARNING_LIMIT,
                'delete_limit' => self::MESSAGE_DELETE_LIMIT,
                'is_readonly' => true,
                'time_left' => "{$hoursLeft}h {$minutesLeft}m"
            ]);
        }

        // Mark messages as read for active conversations
        ContactMessage::where(function($query) use ($conversationId) {
            $query->where('id', $conversationId)
                  ->orWhere('parent_message_id', $conversationId);
        })
        ->where('receiver_id', Auth::id())
        ->where('is_read', false)
        ->update([
            'is_read' => true,
            'read_at' => now()
        ]);

        // Get message count for this conversation
        $messageCount = $this->getConversationMessageCount($conversationId);

        return response()->json([
            'conversation' => $message,
            'replies' => $message->replies,
            'message_count' => $messageCount,
            'warning_limit' => self::MESSAGE_WARNING_LIMIT,
            'delete_limit' => self::MESSAGE_DELETE_LIMIT,
            'is_readonly' => false
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Conversation error: ' . $e->getMessage());
        return response()->json([
            'error' => 'Failed to load conversation: ' . $e->getMessage(),
            'conversation_deleted' => true
        ], 500);
    }
}

    public function sendReply(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'conversation_id' => 'required|exists:contact_messages,id',
        ]);

        $parentMessage = ContactMessage::find($request->conversation_id);

        // Check if conversation is deleted
        if ($parentMessage->conversation_status === 'deleted') {
            if ($parentMessage->read_access_until > now()) {
                return response()->json([
                    'success' => false,
                    'error' => 'This conversation is in read-only mode. You cannot send new messages.',
                    'conversation_readonly' => true
                ], 403);
            } else {
                return response()->json([
                    'success' => false,
                    'error' => 'This conversation has been permanently deleted.',
                    'conversation_deleted' => true
                ], 403);
            }
        }

        // Check if user is part of this conversation
        if ($parentMessage->sender_id != Auth::id() && $parentMessage->receiver_id != Auth::id()) {
            abort(403);
        }

        // Get current message count
        $messageCount = $this->getConversationMessageCount($request->conversation_id);
        
        // Check if already at limit
        if ($messageCount >= self::MESSAGE_DELETE_LIMIT) {
            $this->deleteConversation($request->conversation_id);
            return response()->json([
                'success' => false,
                'error' => 'This conversation has reached its 15 message limit. You now have 24 hours to read it.',
                'conversation_deleted' => true
            ], 403);
        }

        $receiverId = $parentMessage->sender_id == Auth::id() 
            ? $parentMessage->receiver_id 
            : $parentMessage->sender_id;

        $message = ContactMessage::create([
            'name' => Auth::user()->name,
            'email' => Auth::user()->email,
            'phone' => Auth::user()->phone,
            'message' => $request->message,
            'vehicle_id' => $parentMessage->vehicle_id,
            'receiver_id' => $receiverId,
            'sender_id' => Auth::id(),
            'parent_message_id' => $parentMessage->id,
            'message_type' => $parentMessage->message_type,
            'offer_price' => $parentMessage->offer_price,
            'status' => 'sent',
        ]);

        // Update conversation message count
        $newCount = $messageCount + 1;
        $parentMessage->update([
            'message_count' => $newCount,
            'last_activity_at' => now()
        ]);

        $response = [
            'success' => true, 
            'message' => $message,
            'message_count' => $newCount
        ];

        // If this message reaches the limit
        if ($newCount >= self::MESSAGE_DELETE_LIMIT) {
            $this->deleteConversation($request->conversation_id);
            $response['warning'] = '⚠️ This conversation has reached its 15 message limit. You now have 24 hours to read it before permanent deletion.';
            $response['conversation_closed'] = true;
        }
        // Add warning if approaching limit
        elseif ($newCount >= self::MESSAGE_WARNING_LIMIT) {
            $remaining = self::MESSAGE_DELETE_LIMIT - $newCount;
            $response['warning'] = "⚠️ You have used {$newCount} of 15 messages. {$remaining} message(s) remaining before conversation closes.";
        }

        return response()->json($response);
    }

    private function getConversationMessageCount($conversationId)
    {
        $conversation = ContactMessage::find($conversationId);
        
        // Count all messages in this conversation
        $count = ContactMessage::where(function($query) use ($conversationId) {
            $query->where('id', $conversationId)
                  ->orWhere('parent_message_id', $conversationId);
        })->count();

        // Update the count in database
        $conversation->message_count = $count;
        $conversation->save();

        return $count;
    }

    private function deleteConversation($conversationId)
    {
        $conversation = ContactMessage::find($conversationId);
        
        // Set read access for 24 hours
        $readAccessUntil = now()->addHours(self::READ_ACCESS_HOURS);
        
        // Mark as deleted but keep messages for 24h read access
        $conversation->update([
            'conversation_status' => 'deleted',
            'read_access_until' => $readAccessUntil,
            'deleted_at' => now(),
            'last_activity_at' => now()
            // DO NOT change the message content
        ]);

        // Update all replies
        ContactMessage::where('parent_message_id', $conversationId)
            ->update([
                'conversation_status' => 'deleted',
                'read_access_until' => $readAccessUntil,
                'deleted_at' => now()
                // DO NOT change the message content
            ]);

        return true;
    }

    public function getUnreadCount()
    {
        $count = ContactMessage::where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->where(function($query) {
                $query->where('conversation_status', 'active')
                      ->orWhere(function($q) {
                          $q->where('conversation_status', 'deleted')
                            ->where('read_access_until', '>', now());
                      });
            })
            ->count();

        return response()->json(['count' => $count]);
    }

    public function getVehicleAdInfo($id)
    {
        $vehicleAd = VehicleAd::with('user')->findOrFail($id);
        return response()->json($vehicleAd);
    }

    // Run this every hour to permanently delete expired conversations
    public function cleanupDeletedConversations()
    {
        $expiredConversations = ContactMessage::where('conversation_status', 'deleted')
            ->where('read_access_until', '<', now())
            ->get();

        foreach ($expiredConversations as $conversation) {
            // Permanently delete
            ContactMessage::where('id', $conversation->id)
                ->orWhere('parent_message_id', $conversation->id)
                ->delete();
        }

        return count($expiredConversations);
    }
}