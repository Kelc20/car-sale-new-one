// Favorite button functionality
document.addEventListener("DOMContentLoaded", () => {
  // Handle favorite buttons
  const favoriteButtons = document.querySelectorAll(".btn-favorite")

  favoriteButtons.forEach((button) => {
    button.addEventListener("click", function (e) {
      e.preventDefault()
      const icon = this.querySelector("i")

      if (icon.classList.contains("far")) {
        icon.classList.remove("far")
        icon.classList.add("fas")
        this.style.backgroundColor = "#ff6b35"
        this.style.color = "#fff"
      } else {
        icon.classList.remove("fas")
        icon.classList.add("far")
        this.style.backgroundColor = "#fff"
        this.style.color = "#333"
      }
    })
  })

  // Handle booking form submission
  const bookingForm = document.getElementById("bookingForm")
  if (bookingForm) {
    bookingForm.addEventListener("submit", function (e) {
      e.preventDefault()

      // Get form values
      const pickupDate = this.querySelector('input[type="date"]').value
      const returnDate = this.querySelectorAll('input[type="date"]')[1].value

      // Validate dates
      if (new Date(pickupDate) >= new Date(returnDate)) {
        alert("Return date must be after pick-up date!")
        return
      }

      // Show success message
      alert("Booking request submitted successfully! We will contact you shortly.")

      // Reset form
      this.reset()
    })
  }

  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
      e.preventDefault()
      const target = document.querySelector(this.getAttribute("href"))
      if (target) {
        target.scrollIntoView({
          behavior: "smooth",
          block: "start",
        })
      }
    })
  })

  // Add active class to current page in navigation
  const currentLocation = window.location.pathname.split("/").pop()
  const navLinks = document.querySelectorAll(".navbar-nav .nav-link")

  navLinks.forEach((link) => {
    if (link.getAttribute("href") === currentLocation) {
      link.classList.add("active")
    }
  })

  // Handle search form
  const searchForm = document.querySelector(".search-box")
  if (searchForm) {
    const checkButton = searchForm.querySelector(".btn-primary")
    if (checkButton) {
      checkButton.addEventListener("click", (e) => {
        e.preventDefault()
        const searchInput = searchForm.querySelector('input[type="text"]')
        const dateInput = searchForm.querySelector('input[type="date"]')

        if (!searchInput.value || !dateInput.value) {
          alert("Please fill in all search fields")
          return
        }

        // In a real application, this would trigger a search
        console.log("Searching for:", searchInput.value, "on", dateInput.value)
      })
    }
  }

  // Category filter functionality
  const categoryLinks = document.querySelectorAll(".category-tabs .nav-link")
  categoryLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      // e.preventDefault()

      // Remove active class from all links
      // categoryLinks.forEach((l) => l.classList.remove("active"))

      // // Add active class to clicked link
      // this.classList.add("active")

      // // In a real application, this would filter the vehicles
      // console.log("Filtering by category:", this.textContent)
    })
  })

  // Image lazy loading
  const images = document.querySelectorAll("img[data-src]")
  const imageObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const img = entry.target
        img.src = img.dataset.src
        img.removeAttribute("data-src")
        observer.unobserve(img)
      }
    })
  })

  images.forEach((img) => imageObserver.observe(img))

  // Add loading animation
  window.addEventListener("load", () => {
    document.body.classList.add("loaded")
  })

  // Handle responsive navbar
  const navbarToggler = document.querySelector(".navbar-toggler")
  const navbarCollapse = document.querySelector(".navbar-collapse")

  if (navbarToggler && navbarCollapse) {
    navbarToggler.addEventListener("click", () => {
      navbarCollapse.classList.toggle("show")
    })

    // Close navbar when clicking outside
    document.addEventListener("click", (e) => {
      if (!navbarToggler.contains(e.target) && !navbarCollapse.contains(e.target)) {
        navbarCollapse.classList.remove("show")
      }
    })
  }
})

// Add scroll effect to header
let lastScroll = 0
window.addEventListener("scroll", () => {
  const currentScroll = window.pageYOffset
  const header = document.querySelector(".main-header")

  if (currentScroll > 100) {
    header.style.boxShadow = "0 2px 10px rgba(0,0,0,0.1)"
  } else {
    header.style.boxShadow = "none"
  }

  lastScroll = currentScroll
})
