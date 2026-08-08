<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Vehicle Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{asset('assets/css/styles.css')}}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
/* Mobile fixes - ONLY for screens below 768px */
@media (max-width: 768px) {
    /* Show conversations panel, hide chat panel by default */
    .conversations-panel {
        display: block !important;
        width: 100% !important;
    }
    
    .chat-panel {
        display: none !important;
        position: fixed !important;
        top: 70px;
        left: 0;
        right: 0;
        bottom: 0;
        background: white;
        z-index: 1000;
    }
    
    /* Show chat panel only when active */
    .chat-panel.active-mobile {
        display: flex !important;
        flex-direction: column;
    }
    
    /* Fix messages container */
    .messages-container {
        flex-direction: column !important;
        height: calc(100vh - 140px) !important;
        overflow: hidden !important;
    }
    
    /* Conversations list should scroll */
    .conversations-list {
        height: calc(100% - 60px) !important;
        overflow-y: auto !important;
    }
    
    /* Add back button to chat header */
    .chat-header {
        display: flex !important;
        align-items: center !important;
        padding: 12px 15px !important;
    }
    
    .mobile-back-btn {
        display: inline-block !important;
        font-size: 24px;
        margin-right: 10px;
        color: #0d6efd;
        background: none;
        border: none;
        padding: 5px;
    }
    
    /* Hide three dots on mobile */
    .btn-icon {
        display: none !important;
    }
    
    /* Fix chat messages area */
    .chat-messages {
        flex: 1 !important;
        overflow-y: auto !important;
        padding: 15px !important;
    }
    
    /* Fix chat input */
    .chat-input {
        padding: 10px 15px !important;
    }
}

@media (min-width: 769px) {
    .mobile-back-btn {
        display: none !important;
    }
}
</style>

</head>

<body>
@php
    // Check if user has seen the announcement in this session
    $showAnnouncement = !session()->has('seen_message_limit_announcement');
    
    // Mark as seen for this session
    if($showAnnouncement) {
        session()->put('seen_message_limit_announcement', true);
    }
@endphp

@if($showAnnouncement)
    <!-- Message Limit Announcement Modal - Auto shows on page load -->
    <div class="modal fade" id="messageLimitAnnouncementModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        Message Limit Information
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <i class="bi bi-chat-dots" style="font-size: 4rem; color: #0d6efd;"></i>
                    </div>
                    
                    <h6 class="text-center mb-3">📨 Each conversation is limited to <strong class="text-primary">15 messages</strong></h6>
                    
                    <div class="alert alert-info">
                        <div class="d-flex">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <div>
                                <strong>How it works:</strong>
                                <ul class="mb-0 mt-2">
                                    <li>✅ Messages 1-9: Normal conversation</li>
                                    <li>⚠️ Messages 10-14: Warning zone</li>
                                    <li class="text-danger fw-bold">❌ Message 15: Conversation automatically deleted</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <p class="text-muted small mb-0 text-center">
                        <i class="bi bi-arrow-repeat me-1"></i>
                        You can always start a new conversation about the same vehicle
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                        <i class="bi bi-check-circle me-1"></i>
                        Got it!
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto show the announcement modal when page loads
            setTimeout(function() {
                const announcementModal = new bootstrap.Modal(document.getElementById('messageLimitAnnouncementModal'));
                announcementModal.show();
            }, 500); // Small delay to ensure everything loads
        });
    </script>
@endif
   @include('userdash.partials.sidebar')

        <div class="content-area">
            <div class="messages-container">
                <!-- Conversations Panel -->
                <div class="conversations-panel">
                    <h3>Messages</h3>
                    <div class="conversations-list" id="conversationsList">
@foreach($conversations as $conversation)
    @php
        $otherUser = $conversation->sender_id == auth()->id() ? $conversation->receiver : $conversation->sender;
        $vehicleAd = $conversation->vehicleAd;
        $lastMessage = $conversation->replies->last() ?? $conversation;
        $unreadCount = $conversation->replies->where('receiver_id', auth()->id())->where('is_read', false)->count() + 
                     ($conversation->receiver_id == auth()->id() && !$conversation->is_read ? 1 : 0);
        
        // Message count
        $messageCount = $conversation->message_count ?? 0;
        
        // Define warning class
        $warningClass = '';
        if ($messageCount >= 10 && $messageCount < 15) {
            $warningClass = 'warning';
        }
        
        // Fix for diffForHumans() on string error
        $lastActivityTime = null;
        if ($conversation->last_activity_at) {
            try {
                $lastActivityTime = \Carbon\Carbon::parse($conversation->last_activity_at);
            } catch (\Exception $e) {
                $lastActivityTime = null;
            }
        }
        
        $updatedTime = null;
        if ($conversation->updated_at) {
            try {
                $updatedTime = \Carbon\Carbon::parse($conversation->updated_at);
            } catch (\Exception $e) {
                $updatedTime = null;
            }
        }
        
        // Check if conversation is in read-only mode (deleted but within 24h read period)
        $isReadOnly = $conversation->conversation_status === 'deleted' && 
                     $conversation->read_access_until && 
                     \Carbon\Carbon::parse($conversation->read_access_until) > now();
        
        // Calculate time left for read-only conversations
        $timeLeft = null;
        if ($isReadOnly && $conversation->read_access_until) {
            try {
                $readUntil = \Carbon\Carbon::parse($conversation->read_access_until);
                $hoursLeft = now()->diffInHours($readUntil);
                $minutesLeft = now()->diffInMinutes($readUntil) % 60;
                $timeLeft = "{$hoursLeft}h {$minutesLeft}m";
            } catch (\Exception $e) {
                $timeLeft = "24h";
            }
        }
        
        // Check if permanently deleted (beyond 24h)
        $isPermanentlyDeleted = false;
        if ($conversation->conversation_status === 'deleted' && $conversation->read_access_until) {
            try {
                $readUntil = \Carbon\Carbon::parse($conversation->read_access_until);
                $isPermanentlyDeleted = $readUntil <= now();
            } catch (\Exception $e) {
                $isPermanentlyDeleted = false;
            }
        }
        
        // Only show if not permanently deleted
        if (!$isPermanentlyDeleted) {
    @endphp
    
    <div class="conversation-item 
                {{ $messageCount >= 15 ? 'limit-reached' : '' }} 
                {{ $isReadOnly ? 'read-only' : '' }}
                {{ $warningClass }}"
         data-conversation-id="{{ $conversation->id }}"
         data-user-id="{{ $otherUser->id }}"
         data-user-name="{{ $otherUser->name }}"
         data-vehicle-id="{{ $vehicleAd->id ?? '' }}"
         data-message-count="{{ $messageCount }}"
         data-read-only="{{ $isReadOnly ? 'true' : 'false' }}"
         onclick="loadConversation(this)">
        
        <div class="conversation-avatar">
            @php
                $avatarName = strtoupper(substr($otherUser->name, 0, 2));
                $bgColor = $otherUser->id % 2 == 0 ? 'blue' : 'teal';
            @endphp
            <div class="avatar-circle {{ $bgColor }}">{{ $avatarName }}</div>
        </div>
        
        <div class="conversation-info">
            <div class="conversation-header">
                <h5>
                    {{ $otherUser->name }}
                    @if($messageCount > 0)
                        <span class="badge {{ $messageCount >= 15 ? 'bg-danger' : ($messageCount >= 10 ? 'bg-warning text-dark' : 'bg-success') }}" 
                              style="font-size: 0.7rem;">
                            {{ $messageCount }}/15
                        </span>
                    @endif
                </h5>
                <span class="time">
                    @if($lastActivityTime)
                        {{ $lastActivityTime->diffForHumans() }}
                    @elseif($updatedTime)
                        {{ $updatedTime->diffForHumans() }}
                    @else
                        {{ $conversation->updated_at ? \Carbon\Carbon::parse($conversation->updated_at)->diffForHumans() : 'Recently' }}
                    @endif
                </span>
            </div>
            
            @if($vehicleAd)
                <p class="conversation-preview">{{ $vehicleAd->year }} {{ $vehicleAd->make }} {{ $vehicleAd->model }}</p>
            @endif
            
            <p class="last-message">
                @if($lastMessage->sender_id == auth()->id())
                    <strong>You:</strong> 
                @endif
                {{ Str::limit($lastMessage->message, 50) }}
            </p>
            
            @if($isReadOnly)
                <div class="read-only-badge">
                    <i class="bi bi-eye"></i> Read only · {{ $timeLeft ?? '24h' }} left
                </div>
            @elseif($messageCount >= 15)
                <div class="text-danger small">
                    <i class="bi bi-lock-fill"></i> Conversation closed
                </div>
            @endif
        </div>
        
        @if($unreadCount > 0 && $messageCount < 15 && !$isReadOnly)
            <span class="unread-badge">{{ $unreadCount }}</span>
        @endif
    </div>
    
    @php } @endphp
@endforeach
                        
                        @if($conversations->isEmpty())
                            <div class="text-center py-4">
                                <p>No messages yet. Start a conversation!</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Chat Panel -->
                <div class="chat-panel" id="chatPanel">
                    <div class="chat-header">
                        <div class="chat-user-info" id="chatUserInfo">
                            <div class="avatar-circle blue">--</div>
                            <div>
                                <h5>Select a conversation</h5>
                                <p>Choose a conversation to start messaging</p>
                            </div>
                        </div>
                        <button class="btn-icon">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                    </div>

                    <div class="chat-messages" id="chatMessages">
                        <!-- Messages will be loaded here -->
                    </div>

                    <div class="chat-input" id="chatInput" style="display: none;">
                        <button class="btn-icon">
                            <i class="bi bi-paperclip"></i>
                        </button>
                        <input type="text" id="messageInput" placeholder="Type your message..." class="form-control">
                        <button class="btn-send" onclick="sendReply()">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- New Message Modal -->
    <div class="modal fade" id="newMessageModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">New Message</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="newMessageForm">
                        <div class="mb-3">
                            <label class="form-label">To</label>
                            <select class="form-select" id="receiverSelect" required>
                                <option value="">Select a user</option>
                                @foreach($messagableUsers as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Vehicle Ad</label>
                            <select class="form-select" id="vehicleSelect" required onchange="loadVehicleAdInfo(this.value)">
                                <option value="">Select a vehicle ad</option>
                                @foreach($vehicleAds as $vehicleAd)
                                    <option value="{{ $vehicleAd->id }}">
                                        {{ $vehicleAd->year }} {{ $vehicleAd->make }} {{ $vehicleAd->model }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3" id="vehicleAdInfo" style="display: none;">
                            <div class="card">
                                <div class="card-body">
                                    <h6 id="vehicleAdTitle"></h6>
                                    <p class="mb-1"><small>Price: $<span id="vehicleAdPrice"></span></small></p>
                                    <p class="mb-0"><small>Seller: <span id="vehicleAdSeller"></span></small></p>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message Type</label>
                            <select class="form-select" id="messageType">
                                <option value="inquiry">General Inquiry</option>
                                <option value="offer">Make an Offer</option>
                            </select>
                        </div>
                        <div class="mb-3" id="offerPriceGroup" style="display: none;">
                            <label class="form-label">Offer Price ($)</label>
                            <input type="number" class="form-control" id="offerPrice" step="0.01" min="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" id="newMessage" rows="4" placeholder="Type your message here..." required></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="sendNewMessage()">Send Message</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let currentConversationId = null;
    let currentReceiverId = null;
    let currentVehicleId = null;
    let modalInstance = null;
    const MESSAGE_WARNING_LIMIT = 10;
    const MESSAGE_DELETE_LIMIT = 15;

    document.addEventListener('DOMContentLoaded', function() {
        updateUnreadCount();
        setInterval(updateUnreadCount, 30000);
        
        modalInstance = new bootstrap.Modal(document.getElementById('newMessageModal'));
        
        const messageTypeSelect = document.getElementById('messageType');
        if (messageTypeSelect) {
            messageTypeSelect.addEventListener('change', function() {
                document.getElementById('offerPriceGroup').style.display = 
                    this.value === 'offer' ? 'block' : 'none';
            });
        }
        
        const messageSearch = document.getElementById('messageSearch');
        if (messageSearch) {
            messageSearch.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const items = document.querySelectorAll('.conversation-item');
                
                items.forEach(item => {
                    const userName = item.querySelector('h5')?.textContent.toLowerCase() || '';
                    const vehicleInfo = item.querySelector('.conversation-preview')?.textContent.toLowerCase() || '';
                    const message = item.querySelector('.last-message')?.textContent.toLowerCase() || '';
                    
                    if (userName.includes(searchTerm) || 
                        vehicleInfo.includes(searchTerm) || 
                        message.includes(searchTerm)) {
                        item.style.display = 'flex';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        }
        
        const messageInput = document.getElementById('messageInput');
        if (messageInput) {
            messageInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    sendReply();
                }
            });
        }
        
        // Add CSS styles
        addStyles();
    });

    function addStyles() {
        const style = document.createElement('style');
        style.textContent = `
            .badge.bg-warning {
                background-color: #ffc107 !important;
                color: #212529 !important;
            }
            .badge.bg-danger {
                background-color: #dc3545 !important;
                color: white !important;
            }
            .badge.bg-success {
                background-color: #28a745 !important;
                color: white !important;
            }
            .badge.bg-secondary {
                background-color: #6c757d !important;
                color: white !important;
            }
            .text-warning {
                color: #ffc107 !important;
            }
            .conversation-item.warning {
                border-left: 3px solid #ffc107;
                position: relative;
            }
            .conversation-item.read-only {
                border-left: 3px solid #6c757d;
                background-color: #f8f9fa;
                opacity: 0.9;
            }
            .conversation-item.limit-reached {
                opacity: 0.9;
            }
            .read-only-badge {
                font-size: 0.7rem;
                color: #6c757d;
                margin-top: 4px;
                padding: 2px 8px;
                background-color: #e9ecef;
                border-radius: 12px;
                display: inline-block;
            }
            .read-only-badge i {
                margin-right: 3px;
            }
            .read-only-message {
                padding: 12px 16px;
                background-color: #f8f9fa;
                border-top: 1px solid #dee2e6;
                text-align: center;
                color: #6c757d;
                font-size: 0.9rem;
            }
            .read-only-message i {
                margin-right: 6px;
                color: #0d6efd;
            }
            .chat-input {
                display: flex;
                padding: 15px;
                background-color: #fff;
                border-top: 1px solid #e9ecef;
            }
            .chat-input.hidden {
                display: none !important;
            }
            .conversation-item.deleted {
                opacity: 0.9;
                pointer-events: auto;
                background-color: #f8f9fa;
            }
            .conversation-item.deleted::after {
                content: "Read Only";
                position: absolute;
                top: 50%;
                right: 10px;
                transform: translateY(-50%);
                color: #6c757d;
                font-size: 0.75rem;
                font-weight: normal;
                background-color: #e9ecef;
                padding: 2px 8px;
                border-radius: 12px;
            }
        `;
        document.head.appendChild(style);
    }

    function showMessageLimitWarning(currentCount) {
        const remaining = MESSAGE_DELETE_LIMIT - currentCount;
        let message = '';
        
        if (currentCount >= MESSAGE_DELETE_LIMIT) {
            message = 'This conversation has reached its 15 message limit and is now read-only for 24 hours.';
        } else if (currentCount >= MESSAGE_WARNING_LIMIT) {
            message = `⚠️ Message Limit Warning\n\nYou have used ${currentCount} out of ${MESSAGE_DELETE_LIMIT} messages in this conversation.\n\n`;
            if (remaining === 1) {
                message += 'This is your LAST message. After this, the conversation will be read-only for 24 hours.';
            } else {
                message += `This conversation will become read-only after ${remaining} more message(s).`;
            }
        }
        
        if (message) {
            alert(message);
        }
    }

    function loadVehicleAdInfo(vehicleAdId) {
        if (!vehicleAdId) {
            document.getElementById('vehicleAdInfo').style.display = 'none';
            return;
        }
        
        fetch(`/messages/vehicle-ad/${vehicleAdId}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('vehicleAdTitle').textContent = 
                    `${data.year} ${data.make} ${data.model}`;
                document.getElementById('vehicleAdPrice').textContent = 
                    data.price ? data.price : 'N/A';
                document.getElementById('vehicleAdSeller').textContent = 
                    data.user ? data.user.name : 'Unknown';
                document.getElementById('vehicleAdInfo').style.display = 'block';
            })
            .catch(error => {
                console.error('Error loading vehicle ad info:', error);
            });
    }

    function showNewMessageModal() {
        const form = document.getElementById('newMessageForm');
        if (form) form.reset();
        document.getElementById('vehicleAdInfo').style.display = 'none';
        document.getElementById('offerPriceGroup').style.display = 'none';
        modalInstance.show();
    }

    function sendNewMessage() {
        const receiverId = document.getElementById('receiverSelect').value;
        const vehicleId = document.getElementById('vehicleSelect').value;
        const messageType = document.getElementById('messageType').value;
        const offerPrice = document.getElementById('offerPrice').value;
        const message = document.getElementById('newMessage').value.trim();

        if (!receiverId || !vehicleId || !message) {
            alert('Please fill in all required fields');
            return;
        }

        fetch('/messages/start-conversation', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                receiver_id: receiverId,
                vehicle_id: vehicleId,
                message_type: messageType,
                offer_price: offerPrice,
                message: message
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                modalInstance.hide();
                
                if (data.warning) {
                    alert(data.warning);
                }
                
                if (data.is_new) {
                    location.reload();
                } else {
                    loadConversationById(data.conversation_id);
                }
            } else {
                if (data.conversation_deleted) {
                    alert(data.error);
                    location.reload();
                } else {
                    alert('Failed to send message: ' + (data.error || 'Unknown error'));
                }
            }
        })
        .catch(error => {
            console.error('Error sending message:', error);
            alert('An error occurred while sending the message');
        });
    }

    function loadConversation(element) {
        const conversationId = element.getAttribute('data-conversation-id');
        loadConversationById(conversationId);
    }

    function loadConversationById(conversationId) {
        document.querySelectorAll('.conversation-item').forEach(item => {
            item.classList.remove('active');
        });
        
        const activeItem = document.querySelector(`[data-conversation-id="${conversationId}"]`);
        if (activeItem) {
            activeItem.classList.add('active');
            currentReceiverId = activeItem.getAttribute('data-user-id');
            currentVehicleId = activeItem.getAttribute('data-vehicle-id');
        }
        
        currentConversationId = conversationId;
        
        fetch(`/messages/conversation/${conversationId}`)
            .then(response => response.json())
            .then(data => {
                if (data.conversation_deleted) {
                    // This is a read-only conversation - show messages, hide input
                    displayReadOnlyConversation(data);
                    return;
                }

                // Check if message count is at or over limit
                if (data.message_count >= MESSAGE_DELETE_LIMIT) {
                    displayReadOnlyConversation(data);
                } else {
                    displayActiveConversation(data);
                }
            })
            .catch(error => {
                console.error('Error loading conversation:', error);
                alert('Error loading conversation. Please try again.');
            });
    }

    function displayActiveConversation(data) {
        const chatMessages = document.getElementById('chatMessages');
        const chatInput = document.getElementById('chatInput');
        
        chatMessages.innerHTML = '';
        
        // Show chat input for active conversations
        chatInput.classList.remove('hidden');
        chatInput.style.display = 'flex';
        
        displayConversationHeader(data);
        displayConversationMessages(data);
        
        // Remove any read-only message
        const readOnlyMsg = document.querySelector('.read-only-message');
        if (readOnlyMsg) readOnlyMsg.remove();
        
        // Enable message input
        const messageInput = document.getElementById('messageInput');
        if (messageInput) {
            messageInput.disabled = false;
            messageInput.placeholder = 'Type your message...';
        }
    }

    function displayReadOnlyConversation(data) {
        const chatMessages = document.getElementById('chatMessages');
        const chatInput = document.getElementById('chatInput');
        
        chatMessages.innerHTML = '';
        
        // HIDE chat input completely for read-only conversations
        chatInput.classList.add('hidden');
        chatInput.style.display = 'none';
        
        displayConversationHeader(data);
        displayConversationMessages(data);
        
        // Remove existing read-only message if any
        const existingMsg = document.querySelector('.read-only-message');
        if (existingMsg) existingMsg.remove();
        
        // Add read-only message banner
        let readOnlyMsg = document.createElement('div');
        readOnlyMsg.className = 'read-only-message';
        
        // Format time left nicely
        let timeLeftText = '';
        if (data.time_left) {
            timeLeftText = `${data.time_left}`;
        } else if (data.message_count >= MESSAGE_DELETE_LIMIT) {
            // Calculate time left from read_access_until
            if (data.conversation && data.conversation.read_access_until) {
                try {
                    const readUntil = new Date(data.conversation.read_access_until);
                    const now = new Date();
                    const diffMs = readUntil - now;
                    const diffHrs = Math.floor(diffMs / 3600000);
                    const diffMins = Math.floor((diffMs % 3600000) / 60000);
                    timeLeftText = `${diffHrs}h ${diffMins}m`;
                } catch(e) {
                    timeLeftText = '24h';
                }
            } else {
                timeLeftText = '24h';
            }
        }
        
        if (timeLeftText) {
            readOnlyMsg.innerHTML = `<i class="bi bi-info-circle"></i> <strong>Read-only mode</strong> · This conversation reached its 15 message limit. You can view it for another <strong>${timeLeftText}</strong>.`;
        } else {
            readOnlyMsg.innerHTML = `<i class="bi bi-info-circle"></i> <strong>Read-only mode</strong> · This conversation reached its 15 message limit. You have 24 hours to view it.`;
        }
        
        // Insert after chat header or before chat input
        const chatPanel = document.querySelector('.chat-panel');
        if (chatPanel) {
            chatPanel.appendChild(readOnlyMsg);
        }
        
        // Disable message input
        const messageInput = document.getElementById('messageInput');
        if (messageInput) {
            messageInput.disabled = true;
            messageInput.placeholder = 'Conversation is read-only';
        }
    }

    function displayConversationHeader(data) {
        const otherUser = data.conversation.sender_id == {{ auth()->id() }} 
            ? data.conversation.receiver 
            : data.conversation.sender;
        
        const userInfoDiv = document.getElementById('chatUserInfo');
        userInfoDiv.innerHTML = '';
        
        const avatarDiv = document.createElement('div');
        avatarDiv.className = `avatar-circle ${otherUser.id % 2 == 0 ? 'blue' : 'teal'}`;
        avatarDiv.textContent = otherUser.name.substring(0, 2).toUpperCase();
        userInfoDiv.appendChild(avatarDiv);
        
        const infoDiv = document.createElement('div');
        
        let messageCountHtml = '';
        if (data.message_count) {
            let badgeClass = 'bg-success';
            if (data.message_count >= MESSAGE_WARNING_LIMIT) {
                badgeClass = 'bg-warning text-dark';
            }
            if (data.message_count >= MESSAGE_DELETE_LIMIT) {
                badgeClass = 'bg-danger';
            }
            messageCountHtml = `<span class="badge ${badgeClass} ms-2">${data.message_count}/${MESSAGE_DELETE_LIMIT}</span>`;
        }
        
        let statusHtml = '';
        if (data.conversation.conversation_status === 'deleted' || data.message_count >= MESSAGE_DELETE_LIMIT) {
            if (data.time_left) {
                statusHtml = `<small class="text-muted d-block"><i class="bi bi-eye"></i> Read-only · <span class="fw-bold">${data.time_left}</span> left</small>`;
            } else {
                statusHtml = `<small class="text-muted d-block"><i class="bi bi-eye"></i> Read-only · <span class="fw-bold">24 hours</span> access</small>`;
            }
        }
        
        infoDiv.innerHTML = `
            <h5>${otherUser.name} ${messageCountHtml}</h5>
            <p>${data.conversation.vehicleAd ? data.conversation.vehicleAd.year + ' ' + data.conversation.vehicleAd.make + ' ' + data.conversation.vehicleAd.model : 'No vehicle ad info'}</p>
            ${statusHtml}
        `;
        userInfoDiv.appendChild(infoDiv);
    }

    function displayConversationMessages(data) {
        const chatMessages = document.getElementById('chatMessages');
        
        // Add the parent message
        addMessageToChat(data.conversation, data.conversation.sender_id == {{ auth()->id() }});
        
        // Add all replies
        if (data.replies && data.replies.length > 0) {
            data.replies.forEach(reply => {
                addMessageToChat(reply, reply.sender_id == {{ auth()->id() }});
            });
        }
        
        chatMessages.scrollTop = chatMessages.scrollHeight;
        updateUnreadCount();
    }

    function sendReply() {
        const messageInput = document.getElementById('messageInput');
        const message = messageInput.value.trim();
        
        if (!message || !currentConversationId) {
            return;
        }

        // Check if conversation is read-only by checking the data attribute
        const activeItem = document.querySelector(`[data-conversation-id="${currentConversationId}"]`);
        if (activeItem && activeItem.getAttribute('data-read-only') === 'true') {
            alert('This conversation is in read-only mode. You cannot send messages.');
            return;
        }

        // Optimistically add message to chat
        addMessageToChat({
            message: message,
            created_at: new Date().toISOString(),
            sender_id: {{ auth()->id() }}
        }, true);

        messageInput.value = '';
        
        fetch('/messages/send-reply', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                message: message,
                conversation_id: currentConversationId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateConversationList();
                
                // Show warning if approaching limit
                if (data.warning) {
                    alert(data.warning);
                }
                
                // Check if conversation reached limit - switch to read-only mode
                if (data.message_count >= MESSAGE_DELETE_LIMIT) {
                    alert('This conversation has reached its 15 message limit and is now in read-only mode for 24 hours.');
                    
                    // Reload the conversation to show read-only mode
                    setTimeout(() => {
                        loadConversationById(currentConversationId);
                    }, 1000);
                }
                
                // Update the message count badge
                if (activeItem) {
                    const countBadge = activeItem.querySelector('.badge');
                    if (countBadge) {
                        countBadge.textContent = `${data.message_count}/15`;
                        countBadge.className = 'badge ';
                        if (data.message_count >= 15) {
                            countBadge.classList.add('bg-danger');
                        } else if (data.message_count >= 10) {
                            countBadge.classList.add('bg-warning', 'text-dark');
                        } else {
                            countBadge.classList.add('bg-success');
                        }
                    }
                }
            } else {
                if (data.conversation_deleted) {
                    alert(data.error);
                    location.reload();
                } else {
                    console.error('Failed to send reply:', data.error);
                    alert('Failed to send message: ' + (data.error || 'Unknown error'));
                }
            }
        })
        .catch(error => {
            console.error('Error sending reply:', error);
            alert('An error occurred while sending the message');
        });
    }

    function addMessageToChat(message, isSent) {
        const chatMessages = document.getElementById('chatMessages');
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${isSent ? 'sent' : 'received'}`;
        
        const time = new Date(message.created_at).toLocaleTimeString([], { 
            hour: '2-digit', 
            minute: '2-digit' 
        });
        
        const messageText = message.message || 'This message has been deleted';
        
        messageDiv.innerHTML = `
            <div class="message-content">
                <p>${messageText}</p>
                <span class="message-time">${time}</span>
            </div>
        `;
        
        chatMessages.appendChild(messageDiv);
    }

    function updateUnreadCount() {
        fetch('/messages/unread-count')
            .then(response => response.json())
            .then(data => {
                const unreadCountElement = document.getElementById('unreadCount');
                if (unreadCountElement) {
                    unreadCountElement.textContent = data.count;
                }
                const navBadge = document.querySelector('.nav-item.active .badge');
                if (navBadge) {
                    navBadge.textContent = data.count;
                }
            })
            .catch(error => console.error('Error updating unread count:', error));
    }

    function updateConversationList() {
        fetch('/messages')
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newConversationsList = doc.getElementById('conversationsList');
                
                if (newConversationsList) {
                    const oldConversationsList = document.getElementById('conversationsList');
                    oldConversationsList.innerHTML = newConversationsList.innerHTML;
                }
            })
            .catch(error => console.error('Error updating conversation list:', error));
    }

    // Check for conversations approaching limit every minute
    setInterval(function() {
        if (currentConversationId) {
            fetch(`/messages/conversation/${currentConversationId}`)
                .then(response => response.json())
                .then(data => {
                    if (!data.conversation_deleted && data.message_count >= MESSAGE_WARNING_LIMIT && data.message_count < MESSAGE_DELETE_LIMIT) {
                        const remaining = MESSAGE_DELETE_LIMIT - data.message_count;
                        if (remaining <= 2) {
                            showMessageLimitWarning(data.message_count);
                        }
                    }
                })
                .catch(error => console.error('Error checking message limit:', error));
        }
    }, 60000);
</script>
<!-- Mobile Sidebar Script and Styles -->
<style>
/* Sidebar overlay for mobile */
.sidebar-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 999;
    backdrop-filter: blur(2px);
}

.sidebar-overlay.active {
    display: block;
}

/* Mobile fixes - ONLY applies below 768px */
@media (max-width: 768px) {
    /* Fix sidebar */
    .sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
        position: fixed;
        z-index: 1000;
    }
    
    .sidebar.active {
        transform: translateX(0);
    }
    
    .mobile-toggle {
        display: flex !important;
        position: fixed;
        top: 15px;
        left: 15px;
        z-index: 1001;
    }
    
    /* Fix main content */
    .main-content, .content-area {
        margin-left: 0 !important;
        width: 100% !important;
        padding: 15px !important;
        padding-top: 80px !important;
    }
    
    /* Fix header */
    .top-header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 998;
        background: white;
        padding: 10px 15px 10px 70px !important;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    /* Messages container fix */
    .messages-container {
        flex-direction: column !important;
        height: calc(100vh - 100px) !important;
    }
    
    /* Conversations panel */
    .conversations-panel {
        width: 100% !important;
        height: 100% !important;
        border-right: none !important;
    }
    
    /* Hide chat panel initially */
    .chat-panel {
        display: none !important;
    }
    
    /* Show chat panel when active */
    .chat-panel.active-mobile {
        display: flex !important;
        flex-direction: column;
        position: fixed;
        top: 70px;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 997;
        background: white;
    }
    
    /* Back button */
    .mobile-back-btn {
        display: flex !important;
        align-items: center;
        justify-content: center;
        background: none;
        border: none;
        font-size: 24px;
        color: #667eea;
        margin-right: 10px;
        padding: 0;
        width: 40px;
        height: 40px;
    }
}

@media (min-width: 769px) {
    .sidebar {
        transform: translateX(0) !important;
    }
    
    .mobile-toggle {
        display: none !important;
    }
    
    .sidebar-overlay {
        display: none !important;
    }
    
    .mobile-back-btn {
        display: none !important;
    }
}
</style>

<script>
// Mobile sidebar and chat toggle
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const mobileToggle = document.getElementById('mobileToggle');
    
    // Create overlay if it doesn't exist
    let overlay = document.querySelector('.sidebar-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.className = 'sidebar-overlay';
        overlay.id = 'sidebarOverlay';
        document.body.appendChild(overlay);
    }
    
    // Toggle sidebar function
    function toggleSidebar() {
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
    }
    
    // Close sidebar function
    function closeSidebar() {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
    }
    
    // Mobile toggle click
    if (mobileToggle) {
        mobileToggle.addEventListener('click', function(e) {
            e.preventDefault();
            toggleSidebar();
        });
    }
    
    // Overlay click
    overlay.addEventListener('click', function() {
        closeSidebar();
    });
    
    // Close on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && sidebar.classList.contains('active')) {
            closeSidebar();
        }
    });
    
    // Add back button to chat header
    const chatHeader = document.querySelector('.chat-header');
    if (chatHeader) {
        // Check if back button already exists
        if (!document.querySelector('.mobile-back-btn')) {
            const backBtn = document.createElement('button');
            backBtn.className = 'mobile-back-btn';
            backBtn.innerHTML = '←';
            backBtn.onclick = function() {
                document.querySelector('.chat-panel').classList.remove('active-mobile');
            };
            chatHeader.insertBefore(backBtn, chatHeader.firstChild);
        }
    }
    
    // Handle conversation click on mobile
    document.querySelectorAll('.conversation-item').forEach(item => {
        item.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                document.querySelector('.chat-panel').classList.add('active-mobile');
            }
        });
    });
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            document.querySelector('.chat-panel')?.classList.remove('active-mobile');
        }
    });
});
</script>
</body>
</html>