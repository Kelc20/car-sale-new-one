// Tab Switching
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const tabName = this.getAttribute('data-tab');
        
        // Remove active class from all buttons
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('d-none');
        });
        
        // Add active class to clicked button
        this.classList.add('active');
        
        // Show the selected tab content
        document.getElementById(tabName + 'Form').classList.remove('d-none');
    });
});

// Boost Post Form Submission
document.getElementById('boostPostForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const post = document.getElementById('selectPost').value;
    const postText = document.getElementById('selectPost').options[document.getElementById('selectPost').selectedIndex].text;
    const duration = document.getElementById('boostDuration').value;
    
    if (!post) {
        alert('Please select a post to boost');
        return;
    }
    
    showSubmissionConfirmation('Boost Post', postText, duration);
    this.reset();
});

// Create Display Ad Form Submission
document.getElementById('createDisplayForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const title = document.getElementById('adTitle').value;
    const duration = document.getElementById('displayDuration').value;
    
    if (!title) {
        alert('Please enter an ad title');
        return;
    }
    
    showSubmissionConfirmation('Display Ad', title, duration);
    this.reset();
    document.getElementById('imagePreview').innerHTML = '';
    document.getElementById('additionalImages').innerHTML = '';
});

// Show Submission Confirmation
function showSubmissionConfirmation(type, title, duration) {
    const requestId = 'req-' + Date.now() + Math.floor(Math.random() * 1000);
    
    document.getElementById('requestId').textContent = requestId;
    document.getElementById('requestType').textContent = type;
    document.getElementById('requestTitle').textContent = title;
    document.getElementById('requestDuration').textContent = duration + ' days';
    
    document.getElementById('submittedSection').style.display = 'block';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Image Preview for Main Image
document.getElementById('adImage').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            document.getElementById('imagePreview').innerHTML = `
                <div class="position-relative">
                    <img src="${event.target.result}" alt="Preview" class="rounded">
                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0" onclick="this.parentElement.remove()">×</button>
                </div>
            `;
        };
        reader.readAsDataURL(file);
    }
});

// Add Another Image
document.getElementById('addImageBtn').addEventListener('click', function() {
    const imageCount = document.querySelectorAll('#additionalImages .image-item').length + 1;
    
    if (imageCount >= 5) {
        alert('Maximum 5 images allowed');
        return;
    }
    
    const imageHTML = `
        <div class="image-item mb-3">
            <label for="additionalImage${imageCount}" class="form-label">Additional Image ${imageCount}</label>
            <div class="input-group">
                <input type="file" class="form-control" id="additionalImage${imageCount}" accept="image/*">
                <button class="btn btn-secondary" type="button">Choose File</button>
                <button type="button" class="btn btn-danger" onclick="this.parentElement.parentElement.remove()">Remove</button>
            </div>
            <div class="preview-${imageCount} mt-2"></div>
        </div>
    `;
    
    document.getElementById('additionalImages').insertAdjacentHTML('beforeend', imageHTML);
    
    // Add event listener to new file input
    document.getElementById('additionalImage' + imageCount).addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.querySelector('.preview-' + imageCount).innerHTML = `
                    <img src="${event.target.result}" alt="Preview" class="rounded" style="max-width: 100px; max-height: 100px;">
                `;
            };
            reader.readAsDataURL(file);
        }
    });
});

// Payment Slip Preview
document.getElementById('paymentSlip').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            document.getElementById('paymentPreview').innerHTML = `
                <img src="${event.target.result}" alt="Payment Preview" class="rounded">
            `;
        };
        reader.readAsDataURL(file);
    }
});

// Upload Payment Button
document.getElementById('uploadPaymentBtn').addEventListener('click', function() {
    const paymentSlip = document.getElementById('paymentSlip').files[0];
    
    if (!paymentSlip) {
        alert('Please select a payment slip image');
        return;
    }
    
    // Simulate upload
    this.disabled = true;
    this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Uploading...';
    
    setTimeout(() => {
        alert('Payment slip uploaded successfully!');
        const modal = window.bootstrap.Modal.getInstance(document.getElementById('paymentModal'));
        modal.hide();
        
        this.disabled = false;
        this.innerHTML = 'Upload Payment';
        document.getElementById('paymentSlip').value = '';
        document.getElementById('paymentPreview').innerHTML = '';
    }, 1500);
});

// Choose File Button (for better UX)
document.getElementById('chooseFileBtn').addEventListener('click', function() {
    document.getElementById('adImage').click();
});

// Declare bootstrap variable
const bootstrap = window.bootstrap;