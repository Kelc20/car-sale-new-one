// Function to set event data in the modal
function setEventData(title, date, location, eventId, spotsAvailable) {
    document.getElementById('modalEventName').textContent = title;
    document.getElementById('modalEventDate').textContent = date;
    document.getElementById('modalEventLocation').textContent = location;
    
    let eventIdInput = document.getElementById('eventIdInput');
    if (!eventIdInput) {
        eventIdInput = document.createElement('input');
        eventIdInput.type = 'hidden';
        eventIdInput.id = 'eventIdInput';
        eventIdInput.name = 'event_id';
        document.getElementById('applyForm').appendChild(eventIdInput);
    }
    eventIdInput.value = eventId;

    const submitBtn = document.querySelector('#applyForm button[type="submit"]');
    if (spotsAvailable <= 0) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Event Full';
    } else {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Submit Application';
    }
}

let currentShareUrl = '';

function shareEvent(title, url, description) {
   
    if (!url.startsWith('http')) {
        url = window.location.origin + url;
    }
    
    currentShareUrl = url;

    const shareData = {
        title: title,
        text: description || 'Check out this automotive event!',
        url: url
    };

    if (navigator.share && navigator.canShare && navigator.canShare(shareData)) {
        navigator.share(shareData)
            .then(() => console.log('Shared successfully'))
            .catch((error) => {
                console.log('Error sharing:', error);
                showShareModal(title, url, description);
            });
    } else {
        showShareModal(title, url, description);
    }
}


function showShareModal(title, url, description) {

    currentShareUrl = url;
    
    const encodedUrl = encodeURIComponent(url);
    const encodedTitle = encodeURIComponent(title);
    const encodedDesc = encodeURIComponent(description || 'Check out this event!');


    let modal = document.getElementById('shareModal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'shareModal';
        modal.className = 'share-modal';
        modal.innerHTML = `
            <div class="share-modal-content">
                <div class="share-modal-header">
                    <h3>Share Event</h3>
                    <button class="share-close-btn" onclick="closeShareModal()">×</button>
                </div>
                <div class="share-options">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=${encodedUrl}" 
                       target="_blank" 
                       class="share-option share-facebook">
                        <i class="fab fa-facebook"></i>
                        <span>Facebook</span>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url=${encodedUrl}&text=${encodedTitle}" 
                       target="_blank" 
                       class="share-option share-twitter">
                        <i class="fab fa-twitter"></i>
                        <span>Twitter</span>
                    </a>
                    <a href="https://wa.me/?text=${encodedTitle}%20${encodedUrl}" 
                       target="_blank" 
                       class="share-option share-whatsapp">
                        <i class="fab fa-whatsapp"></i>
                        <span>WhatsApp</span>
                    </a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url=${encodedUrl}" 
                       target="_blank" 
                       class="share-option share-linkedin">
                        <i class="fab fa-linkedin"></i>
                        <span>LinkedIn</span>
                    </a>
                    <a href="https://t.me/share/url?url=${encodedUrl}&text=${encodedTitle}" 
                       target="_blank" 
                       class="share-option share-telegram">
                        <i class="fab fa-telegram"></i>
                        <span>Telegram</span>
                    </a>
                    <a href="mailto:?subject=${encodedTitle}&body=${encodedDesc}%20${encodedUrl}" 
                       class="share-option share-email">
                        <i class="fas fa-envelope"></i>
                        <span>Email</span>
                    </a>
                    <div class="share-option share-copy" onclick="copyToClipboard()">
                        <i class="fas fa-copy"></i>
                        <span>Copy Link</span>
                    </div>
                </div>
            </div>
        `;
        document.body.appendChild(modal);

        
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeShareModal();
            }
        });
    } else {
        
        const shareOptions = modal.querySelector('.share-options');
        shareOptions.innerHTML = `
            <a href="https://www.facebook.com/sharer/sharer.php?u=${encodedUrl}" 
               target="_blank" 
               class="share-option share-facebook">
                <i class="fab fa-facebook"></i>
                <span>Facebook</span>
            </a>
            <a href="https://twitter.com/intent/tweet?url=${encodedUrl}&text=${encodedTitle}" 
               target="_blank" 
               class="share-option share-twitter">
                <i class="fab fa-twitter"></i>
                <span>Twitter</span>
            </a>
            <a href="https://wa.me/?text=${encodedTitle}%20${encodedUrl}" 
               target="_blank" 
               class="share-option share-whatsapp">
                <i class="fab fa-whatsapp"></i>
                <span>WhatsApp</span>
            </a>
            <a href="https://www.linkedin.com/sharing/share-offsite/?url=${encodedUrl}" 
               target="_blank" 
               class="share-option share-linkedin">
                <i class="fab fa-linkedin"></i>
                <span>LinkedIn</span>
            </a>
            <a href="https://t.me/share/url?url=${encodedUrl}&text=${encodedTitle}" 
               target="_blank" 
               class="share-option share-telegram">
                <i class="fab fa-telegram"></i>
                <span>Telegram</span>
            </a>
            <a href="mailto:?subject=${encodedTitle}&body=${encodedDesc}%20${encodedUrl}" 
               class="share-option share-email">
                <i class="fas fa-envelope"></i>
                <span>Email</span>
            </a>
            <div class="share-option share-copy" onclick="copyToClipboard()">
                <i class="fas fa-copy"></i>
                <span>Copy Link</span>
            </div>
        `;
    }

    modal.classList.add('active');
}


function closeShareModal() {
    const modal = document.getElementById('shareModal');
    if (modal) {
        modal.classList.remove('active');
    }
}


function copyToClipboard() {
    const url = currentShareUrl;
    
    if (!url) {
        alert('No URL to copy!');
        return;
    }

  
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(() => {
            showCopySuccess();
        }).catch(err => {
            console.error('Failed to copy:', err);
            
            fallbackCopyToClipboard(url);
        });
    } else {
        
        fallbackCopyToClipboard(url);
    }
}


function fallbackCopyToClipboard(text) {
    const textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.position = 'fixed';
    textArea.style.top = '0';
    textArea.style.left = '0';
    textArea.style.width = '2em';
    textArea.style.height = '2em';
    textArea.style.padding = '0';
    textArea.style.border = 'none';
    textArea.style.outline = 'none';
    textArea.style.boxShadow = 'none';
    textArea.style.background = 'transparent';
    
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    
    try {
        const successful = document.execCommand('copy');
        if (successful) {
            showCopySuccess();
        } else {
            alert('Failed to copy link. Please copy manually: ' + text);
        }
    } catch (err) {
        console.error('Fallback copy failed:', err);
        alert('Failed to copy link. Please copy manually: ' + text);
    }
    
    document.body.removeChild(textArea);
}


function showCopySuccess() {
    const modal = document.querySelector('.share-modal-content');
    
    
    const existingMsg = modal.querySelector('.copy-success');
    if (existingMsg) {
        existingMsg.remove();
    }
    
    const successMsg = document.createElement('div');
    successMsg.className = 'copy-success';
    successMsg.textContent = '✓ Link copied!';
    modal.appendChild(successMsg);

    setTimeout(() => {
        successMsg.remove();
    }, 2000);
}

function searchEvents() {
    const searchInput = document.getElementById("eventSearch");
    const keyword = searchInput.value.trim();
    
    const urlParams = new URLSearchParams(window.location.search);
    const currentTab = urlParams.get('tab') || 'all';
    
    const searchUrl = new URL(window.location.href);
    searchUrl.searchParams.set('tab', currentTab);
    
    if (keyword) {
        searchUrl.searchParams.set('search', keyword);
    } else {
        searchUrl.searchParams.delete('search');
    }
    
    window.location.href = searchUrl.toString();
}

// Add enter key support for search
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('eventSearch');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                searchEvents();
            }
        });
    }
});

console.log("[v0] Vehicle Events page loaded successfully");
