// Select option for Buy/Sell
function selectOption(option) {
    const buyBtn = document.getElementById('buyBtn');
    const sellBtn = document.getElementById('sellBtn');

    if (option === 'buy') {
        buyBtn.classList.add('active');
        sellBtn.classList.remove('active');
    } else if (option === 'sell') {
        sellBtn.classList.add('active');
        buyBtn.classList.remove('active');
    }
}

// Handle form submission
document.addEventListener('DOMContentLoaded', function() {
    const valuationBtn = document.getElementById('valuationBtn');
    const valuationForm = document.getElementById('valuationForm');

    // Add click event to valuation button
    valuationBtn.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Collect form data
        const formData = {
            year: document.getElementById('year').value,
            mileage: document.getElementById('mileage').value,
            model: document.getElementById('model').value,
            condition: document.getElementById('condition').value,
            bodyType: document.getElementById('bodyType').value,
            gearbox: document.getElementById('gearbox').value,
            fuelType: document.getElementById('fuelType').value,
            engine: document.getElementById('engine').value,
            accidentHistory: document.querySelector('input[name="accident"]:checked')?.value,
            serviceHistory: document.querySelector('input[name="service"]:checked')?.value
        };

        // Log form data (for debugging)
        console.log('Form Data:', formData);

        // You can add your link here
        // window.location.href = '/valuation-result?data=' + JSON.stringify(formData);
        
        alert('Form submitted! Add your link to the valuationBtn href attribute.');
    });

    // Add links to navigation buttons
    // Example: document.querySelector('.navbar-brand').href = '/home';
    // Example: document.querySelectorAll('.navbar-nav .nav-link')[0].href = '/about';
});

// Add smooth scrolling
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});