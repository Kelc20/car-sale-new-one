// Initialize Google Map
function initMap() {
  // San Francisco coordinates
  const sanFrancisco = { lat: 37.7749, lng: -122.4194 }

  // Create map
  const map = new window.google.maps.Map(document.getElementById("map"), {
    zoom: 12,
    center: sanFrancisco,
    styles: [
      {
        featureType: "poi",
        elementType: "labels",
        stylers: [{ visibility: "off" }],
      },
    ],
  })

  // Sample service center locations
  const locations = [
    { lat: 37.7849, lng: -122.4094, title: "Auto Service Center 1" },
    { lat: 37.7649, lng: -122.4294, title: "Auto Service Center 2" },
    { lat: 37.7549, lng: -122.4394, title: "Auto Service Center 3" },
    { lat: 37.7949, lng: -122.4494, title: "Auto Service Center 4" },
    { lat: 37.7449, lng: -122.3994, title: "Auto Service Center 5" },
  ]

  // Add markers
  locations.forEach((location) => {
    new window.google.maps.Marker({
      position: { lat: location.lat, lng: location.lng },
      map: map,
      title: location.title,
      icon: {
        url: "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 24 24'%3E%3Cpath fill='%230dcaf0' d='M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z'/%3E%3C/svg%3E",
        scaledSize: new window.google.maps.Size(32, 32),
      },
    })
  })
}

// Load Google Maps API
function loadGoogleMaps() {
  const script = document.createElement("script")
  script.src = `https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap`
  script.async = true
  script.defer = true
  document.head.appendChild(script)
}

// Check if map element exists before loading
if (document.getElementById("map")) {
  // For demo purposes, we'll create a static map image
  // In production, replace with actual Google Maps API key
  document.getElementById("map").innerHTML = `
    <iframe 
      width="100%" 
      height="400" 
      frameborder="0" 
      style="border:0; border-radius: 8px;" 
      src="https://www.openstreetmap.org/export/embed.html?bbox=-122.5194%2C37.7049%2C-122.3194%2C37.8449&layer=mapnik&marker=37.7749%2C-122.4194" 
      allowfullscreen>
    </iframe>
  `
}

// Filter tabs functionality
document.addEventListener("DOMContentLoaded", () => {
  const filterLinks = document.querySelectorAll(".filter-tabs .nav-link")

  filterLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault()

      // Remove active class from all links
      filterLinks.forEach((l) => l.classList.remove("active"))

      // Add active class to clicked link
      this.classList.add("active")

      // Here you would typically filter the service cards
      console.log("Filter applied:", this.textContent)
    })
  })

  // Pagination functionality
  const paginationButtons = document.querySelectorAll(".pagination-section button")

  paginationButtons.forEach((button) => {
    button.addEventListener("click", function () {
      if (!this.querySelector("i")) {
        // Remove active class from all buttons
        paginationButtons.forEach((b) => b.classList.remove("active"))

        // Add active class to clicked button
        this.classList.add("active")

        console.log("Page changed to:", this.textContent)
      }
    })
  })

  // Book button functionality
  const bookButtons = document.querySelectorAll(".service-card .btn-primary")

  bookButtons.forEach((button) => {
    button.addEventListener("click", function () {
      const serviceName = this.closest(".service-card-body").querySelector("h3").textContent
      alert(`Booking request for: ${serviceName}\nYou will be redirected to the booking page.`)
    })
  })

  // Search functionality
  const searchButtons = document.querySelectorAll(".search-box .btn-primary, .booking-form .btn-primary")

  searchButtons.forEach((button) => {
    button.addEventListener("click", function (e) {
      e.preventDefault()
      const searchInput = this.closest(".search-box, .booking-form").querySelector("input, select")
      if (searchInput) {
        console.log("Search/Filter for:", searchInput.value)
        alert("Search functionality would filter results based on your criteria.")
      }
    })
  })

  // CTA button functionality
  const ctaButtons = document.querySelectorAll(".cta-section .btn-primary")

  ctaButtons.forEach((button) => {
    button.addEventListener("click", () => {
      alert("Thank you for your interest! Our team will contact you shortly.")
    })
  })

  // Header buttons functionality
  const getAdviceBtn = document.querySelector(".header-buttons .btn-outline-light")
  const postAdBtn = document.querySelector(".header-buttons .btn-warning")

  if (getAdviceBtn) {
    getAdviceBtn.addEventListener("click", () => {
      alert("Our advisors are ready to help! Please call +94703245989 or email support@gmail.com")
    })
  }

  if (postAdBtn) {
    postAdBtn.addEventListener("click", () => {
      alert("You will be redirected to the Post Ad page.")
    })
  }
})
