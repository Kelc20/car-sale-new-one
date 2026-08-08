// Form Submission Handler
document.getElementById('shopForm').addEventListener('submit', function(e) {
    e.preventDefault();

    // Validate form
    if (!this.checkValidity() === false) {
        e.stopPropagation();
    }

    this.classList.add('was-validated');

    // If form is valid
    if (this.checkValidity() === false) {
        return;
    }

    // Get form data
    const formData = {
        shopName: document.getElementById('shopName').value,
        category: document.getElementById('category').value,
        ownerName: document.getElementById('ownerName').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        yearsInBusiness: document.getElementById('yearsInBusiness').value,
        streetAddress: document.getElementById('streetAddress').value,
        city: document.getElementById('city').value,
        state: document.getElementById('state').value,
        zipCode: document.getElementById('zipCode').value,
        website: document.getElementById('website').value,
        description: document.getElementById('description').value
    };

    // Generate Reference ID
    const referenceId = 'REF-' + Date.now() + '-' + Math.random().toString(36).substr(2, 9).toUpperCase();

    // Log form data (In real scenario, send to server)
    console.log('[v0] Form Data:', formData);
    console.log('[v0] Reference ID:', referenceId);

    // Show success message
    showSuccessMessage(referenceId);

    // Reset form
    this.reset();
    this.classList.remove('was-validated');
});

// Show Success Message
function showSuccessMessage(referenceId) {
    const form = document.getElementById('shopForm');
    const successMessage = document.getElementById('successMessage');

    // Hide form
    form.classList.add('d-none');

    // Show success message
    successMessage.classList.remove('d-none');
    document.getElementById('referenceId').textContent = referenceId;

    // Scroll to success message
    successMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });

    // Add reset button
    const resetBtn = document.createElement('button');
    resetBtn.type = 'button';
    resetBtn.className = 'btn btn-primary mt-3';
    resetBtn.textContent = 'Submit Another Application';
    resetBtn.addEventListener('click', resetForm);
    successMessage.appendChild(resetBtn);
}

// Reset Form
function resetForm() {
    const form = document.getElementById('shopForm');
    const successMessage = document.getElementById('successMessage');

    // Show form
    form.classList.remove('d-none');

    // Hide success message
    successMessage.classList.add('d-none');
    
    // Remove reset button
    const resetBtn = successMessage.querySelector('.btn-primary.mt-3');
    if (resetBtn) {
        resetBtn.remove();
    }

    // Reset form validation
    form.classList.remove('was-validated');
    form.reset();

    // Scroll to form
    form.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// Real-time validation feedback
document.querySelectorAll('.form-control, .form-select').forEach(field => {
    field.addEventListener('blur', function() {
        if (this.value.trim() !== '') {
            this.classList.add('is-valid');
        }
    });

    field.addEventListener('input', function() {
        if (this.value.trim() !== '') {
            this.classList.remove('is-invalid');
        }
    });
});

// Phone number formatting
document.getElementById('phone').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length > 0) {
        if (value.length <= 3) {
            value = value;
        } else if (value.length <= 6) {
            value = value.slice(0, 3) + '-' + value.slice(3);
        } else {
            value = value.slice(0, 3) + '-' + value.slice(3, 6) + '-' + value.slice(6, 10);
        }
    }
    e.target.value = value;
});

// Email validation
document.getElementById('email').addEventListener('blur', function() {
    const email = this.value;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    if (email && !emailRegex.test(email)) {
        this.classList.add('is-invalid');
    } else {
        this.classList.remove('is-invalid');
    }
});

// URL validation for website
document.getElementById('website').addEventListener('blur', function() {
    const website = this.value;
    
    if (website) {
        try {
            new URL(website.startsWith('http') ? website : 'http://' + website);
            this.classList.add('is-valid');
        } catch (e) {
            this.classList.add('is-invalid');
        }
    }
});