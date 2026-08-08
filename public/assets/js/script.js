// Mobile Sidebar Toggle
document.addEventListener('DOMContentLoaded', function() {
    const mobileToggle = document.getElementById('mobileToggle');
    const sidebar = document.getElementById('sidebar');

    if (mobileToggle) {
        mobileToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });

        // Close sidebar when clicking outside
        document.addEventListener('click', function(event) {
            if (!sidebar.contains(event.target) && !mobileToggle.contains(event.target)) {
                sidebar.classList.remove('active');
            }
        });
    }

    // Initialize messaging functionality
    initializeMessaging();

    // Initialize form validations
    initializeFormValidations();

    // Initialize tooltips
    initializeTooltips();
});
function togglePass(inputId, button) {
    const input = document.getElementById(inputId);
    const icon = button.querySelector('i');

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = "password";
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Messaging Functionality
function initializeMessaging() {
    const conversationItems = document.querySelectorAll('.conversation-item');
    const messageInput = document.getElementById('messageInput');

    conversationItems.forEach(item => {
        item.addEventListener('click', function() {
            // Remove active class from all items
            conversationItems.forEach(i => i.classList.remove('active'));
            
            // Add active class to clicked item
            this.classList.add('active');

            // Remove unread badge
            const badge = this.querySelector('.unread-badge');
            if (badge) {
                badge.remove();
            }

            // On mobile, show chat panel
            if (window.innerWidth <= 992) {
                document.querySelector('.conversations-panel').classList.remove('active');
                document.querySelector('.chat-panel').classList.add('active');
            }
        });
    });

    // Handle Enter key in message input
    if (messageInput) {
        messageInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });
    }
}


// Send Message Function

function sendMessage() {
    const messageInput = document.getElementById('messageInput');
    const receiverIdElement = document.getElementById('receiverId');
    const chatMessages = document.getElementById('chatMessages');

    if (!messageInput || !receiverIdElement || !chatMessages) return;

    const messageText = messageInput.value.trim();
    const receiverId = receiverIdElement.value;

    if (messageText === '') return;

    
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    
    fetch("/messages/store", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrfToken,
            "Accept": "application/json"
        },
        body: JSON.stringify({
            message: messageText,
            receiver_id: receiverId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'limit_reached') {
            
            alert("Message limit reached. Please call the seller: " + data.phone);
        } else if (data.status === 'success') {
            
            location.reload(); 
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Message sending failed. Please check your connection.');
    });
}



    // Add message to chat
    chatMessages.appendChild(messageDiv);

    // Clear input
    messageInput.value = '';

    // Scroll to bottom
    chatMessages.scrollTop = chatMessages.scrollHeight;

    // Simulate response after 2 seconds
    //setTimeout(() => {
     //   simulateResponse(chatMessages);
   // }, 2000);
//}

// Simulate Response
//function simulateResponse(chatMessages) {
   // const responses = [
       // "Thank you for your message. I'll get back to you shortly.",
       // "That sounds great! Let me check and confirm.",
       // "I appreciate your interest. When would be a good time for you?",
        //"Perfect! I'll send you the details right away.",
        //"Got it! I'll make the necessary arrangements."
   // ];

   // const randomResponse = responses[Math.floor(Math.random() * responses.length)];
    
   // const messageDiv = document.createElement('div');
    //messageDiv.className = 'message received';
    
   // const now = new Date();
   // const timeString = now.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
    
   // messageDiv.innerHTML = `
      //  <div class="message-content">
       //     <p>${randomResponse}</p>
       //     <span class="message-time">${timeString}</span>
       // </div>
   // `;

    //chatMessages.appendChild(messageDiv);
    //chatMessages.scrollTop = chatMessages.scrollHeight;
//}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

// Toggle Favorite
function toggleFavorite(button) {
    button.classList.toggle('active');
    
    // Show notification
    const isActive = button.classList.contains('active');
    showNotification(isActive ? 'Added to favorites' : 'Removed from favorites');
}

// Delete Ad
function deleteAd(button) {
    if (confirm('Are you sure you want to delete this advertisement?')) {
        const card = button.closest('.vehicle-card');
        card.style.opacity = '0';
        card.style.transform = 'scale(0.9)';
        
        setTimeout(() => {
            card.remove();
            showNotification('Advertisement deleted successfully');
        }, 300);
    }
}

// Handle Logout
function handleLogout(event) {
    event.preventDefault();
    
    if (confirm('Are you sure you want to logout?')) {
        showNotification('Logging out...');
        
        setTimeout(() => {
            window.location.href = 'index.html';
        }, 1000);
    }
}

// Show Notification
function showNotification(message) {
    // Remove existing notification
    const existingNotification = document.querySelector('.notification-toast');
    if (existingNotification) {
        existingNotification.remove();
    }

    // Create notification
    const notification = document.createElement('div');
    notification.className = 'notification-toast';
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        background-color: #2C3E50;
        color: white;
        padding: 16px 24px;
        border-radius: 8px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
        z-index: 10000;
        animation: slideIn 0.3s ease;
    `;

    document.body.appendChild(notification);

    // Remove after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// Add animation styles
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Form Validations
//function initializeFormValidations() {
    //const forms = document.querySelectorAll('form');
    
    //forms.forEach(form => {
       // form.addEventListener('submit', function(e) {
           // e.preventDefault();
            
            // Basic validation
           // const inputs = form.querySelectorAll('input[required], textarea[required]');
           // let isValid = true;
            
          //  inputs.forEach(input => {
               // if (!input.value.trim()) {
                   // isValid = false;
                  //  input.style.borderColor = 'var(--danger-color)';
                //} else {
               //     input.style.borderColor = 'var(--border-color)';
             //   }
           // });
            
           // if (isValid) {
                //showNotification('Changes saved successfully!');
                
                // Reset form styling after a delay
               // setTimeout(() => {
                  //  inputs.forEach(input => {
                  //      input.style.borderColor = 'var(--border-color)';
                  //  });
               // }, 2000);
           // } else {
          //      showNotification('Please fill in all required fields');
          //  }
       // });
    //});
//}

// Initialize Tooltips
function initializeTooltips() {
    // Add title attributes for better UX
    const elements = document.querySelectorAll('[data-tooltip]');
    
    elements.forEach(element => {
        element.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.className = 'custom-tooltip';
            tooltip.textContent = this.getAttribute('data-tooltip');
            tooltip.style.cssText = `
                position: absolute;
                background-color: #2C3E50;
                color: white;
                padding: 8px 12px;
                border-radius: 6px;
                font-size: 12px;
                z-index: 10000;
                pointer-events: none;
            `;
            
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.top = (rect.top - tooltip.offsetHeight - 8) + 'px';
            tooltip.style.left = (rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2)) + 'px';
            
            this._tooltip = tooltip;
        });
        
        element.addEventListener('mouseleave', function() {
            if (this._tooltip) {
                this._tooltip.remove();
                this._tooltip = null;
            }
        });
    });
}

// Handle Window Resize
let resizeTimer;
window.addEventListener('resize', function() {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function() {
        // Reset mobile states on resize
        if (window.innerWidth > 992) {
            document.querySelector('.sidebar')?.classList.remove('active');
            document.querySelector('.conversations-panel')?.classList.remove('active');
            document.querySelector('.chat-panel')?.classList.remove('active');
        }
    }, 250);
});

// Smooth Scroll
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Auto-save functionality for forms
let autoSaveTimer;
function setupAutoSave() {
    const formInputs = document.querySelectorAll('input, textarea, select');
    
    formInputs.forEach(input => {
        input.addEventListener('input', function() {
            clearTimeout(autoSaveTimer);
            
            autoSaveTimer = setTimeout(() => {
                // Save to localStorage
                const formData = {};
                formInputs.forEach(inp => {
                    if (inp.name) {
                        formData[inp.name] = inp.value;
                    }
                });
                
                localStorage.setItem('formDraft', JSON.stringify(formData));
                
                // Show subtle save indicator
                const saveIndicator = document.createElement('span');
                saveIndicator.textContent = 'Draft saved';
                saveIndicator.style.cssText = `
                    position: fixed;
                    top: 80px;
                    right: 30px;
                    color: var(--success-color);
                    font-size: 12px;
                    opacity: 0;
                    transition: opacity 0.3s ease;
                `;
                
                document.body.appendChild(saveIndicator);
                
                setTimeout(() => {
                    saveIndicator.style.opacity = '1';
                }, 10);
                
                setTimeout(() => {
                    saveIndicator.style.opacity = '0';
                    setTimeout(() => saveIndicator.remove(), 300);
                }, 2000);
            }, 1000);
        });
    });
}

// Initialize auto-save
setupAutoSave();

// Image Preview for File Uploads
document.querySelectorAll('input[type="file"]').forEach(input => {
    input.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const preview = document.querySelector('.photo-preview');
                if (preview) {
                    preview.innerHTML = `<img src="${e.target.result}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">`;
                }
            };
            
            reader.readAsDataURL(file);
        }
    });
});

// Search Functionality
const searchInputs = document.querySelectorAll('.search-bar input, .support-search input');
searchInputs.forEach(input => {
    input.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        // Search in FAQ items
        const faqItems = document.querySelectorAll('.accordion-item');
        faqItems.forEach(item => {
            const text = item.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
        
        // Search in vehicle cards
        const vehicleCards = document.querySelectorAll('.vehicle-card');
        vehicleCards.forEach(card => {
            const text = card.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
});

// Console log for debugging
console.log('Vehicle Marketplace Platform Initialized');
console.log('All interactive features are now active');
console.log('Vehicle Marketplace Platform Initialized with Eye Toggle');