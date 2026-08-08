// Form data storage
let formData = {
  personal: {},
  business: {},
  professional: {},
  documents: {},
}

// Current step tracking
let currentStep = 1

// Initialize the application
document.addEventListener("DOMContentLoaded", () => {
  initializeForm()
  loadFormData()
  setupFileUploads()
  setupFormValidation()
})

// Initialize form based on current page
function initializeForm() {
  const path = window.location.pathname

  if (path.includes("business-info")) {
    currentStep = 2
  } else if (path.includes("professional-info")) {
    currentStep = 3
  } else if (path.includes("documents")) {
    currentStep = 4
  } else if (path.includes("review-submit")) {
    currentStep = 5
    populateReviewData()
  } else {
    currentStep = 1
  }

  updateProgressSteps()
}

// Load saved form data from localStorage
function loadFormData() {
  const savedData = localStorage.getItem("brokerRegistrationData")
  if (savedData) {
    formData = JSON.parse(savedData)
    populateFormFields()
  }
}

// Save form data to localStorage
function saveFormData() {
  localStorage.setItem("brokerRegistrationData", JSON.stringify(formData))
}

// Populate form fields with saved data
function populateFormFields() {
  const path = window.location.pathname

  if (path.includes("index") || path === "/") {
    // Personal Information
    if (formData.personal) {
      document.getElementById("firstName").value = formData.personal.firstName || ""
      document.getElementById("lastName").value = formData.personal.lastName || ""
      document.getElementById("email").value = formData.personal.email || ""
      document.getElementById("phone").value = formData.personal.phone || ""
    }
  } else if (path.includes("business-info")) {
    // Business Information
    if (formData.business) {
      document.getElementById("companyName").value = formData.business.companyName || ""
      document.getElementById("licenseNumber").value = formData.business.licenseNumber || ""
      document.getElementById("businessAddress").value = formData.business.businessAddress || ""
      document.getElementById("city").value = formData.business.city || ""
    }
  } else if (path.includes("professional-info")) {
    // Professional Information
    if (formData.professional) {
      document.getElementById("yearsExperience").value = formData.professional.yearsExperience || ""
      document.getElementById("selectExperience").value = formData.professional.selectExperience || ""
      document.getElementById("professionalDescription").value = formData.professional.professionalDescription || ""
    }
  }
}

// Update progress steps visual state
function updateProgressSteps() {
  const steps = document.querySelectorAll(".step")
  const stepLines = document.querySelectorAll(".step-line")

  steps.forEach((step, index) => {
    const stepNumber = index + 1
    step.classList.remove("active", "completed")

    if (stepNumber < currentStep) {
      step.classList.add("completed")
    } else if (stepNumber === currentStep) {
      step.classList.add("active")
    }
  })

  stepLines.forEach((line, index) => {
    line.classList.remove("completed")
    if (index + 1 < currentStep) {
      line.classList.add("completed")
    }
  })
}

// Form validation
function validateCurrentForm() {
  const path = window.location.pathname
  let isValid = true
  let requiredFields = []

  if (path.includes("index") || path === "/") {
    requiredFields = ["firstName", "lastName", "email", "phone"]
  } else if (path.includes("business-info")) {
    requiredFields = ["companyName", "licenseNumber", "businessAddress", "city"]
  } else if (path.includes("professional-info")) {
    requiredFields = ["yearsExperience", "selectExperience", "professionalDescription"]
  } else if (path.includes("documents")) {
    // Check if files are uploaded
    const brokerLicense = document.getElementById("brokerLicense").files[0]
    const insuranceCertificate = document.getElementById("insuranceCertificate").files[0]

    if (!brokerLicense || !insuranceCertificate) {
      alert("Please upload both required documents.")
      return false
    }
  }

  // Validate required fields
  requiredFields.forEach((fieldId) => {
    const field = document.getElementById(fieldId)
    if (field && !field.value.trim()) {
      field.classList.add("is-invalid")
      isValid = false
    } else if (field) {
      field.classList.remove("is-invalid")
    }
  })

  // Email validation
  if (requiredFields.includes("email")) {
    const email = document.getElementById("email")
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
    if (email && !emailRegex.test(email.value)) {
      email.classList.add("is-invalid")
      isValid = false
    }
  }

  // Phone validation
if (requiredFields.includes("phone")) {
  const phone = document.getElementById("phone")
  // Accepts 0712299931, +94712299931, (071) 229-9931
  const phoneRegex = /^(?:\+94|0)?\s?\(?\d{2,3}\)?[\s.-]?\d{3}[\s.-]?\d{4}$/
  
  if (phone && !phoneRegex.test(phone.value.trim())) {
    phone.classList.add("is-invalid")
    isValid = false
  }
}




  if (!isValid) {
    alert("Please fill in all required fields correctly.")
  }

  return isValid
}

// Save current form data
function saveCurrentFormData() {
  const path = window.location.pathname

  if (path.includes("index") || path === "/") {
    // Save Personal Information
    formData.personal = {
      firstName: document.getElementById("firstName").value,
      lastName: document.getElementById("lastName").value,
      email: document.getElementById("email").value,
      phone: document.getElementById("phone").value,
    }
  } else if (path.includes("business-info")) {
    // Save Business Information
    formData.business = {
      companyName: document.getElementById("companyName").value,
      licenseNumber: document.getElementById("licenseNumber").value,
      businessAddress: document.getElementById("businessAddress").value,
      city: document.getElementById("city").value,
    }
  } else if (path.includes("professional-info")) {
    // Save Professional Information
    formData.professional = {
      yearsExperience: document.getElementById("yearsExperience").value,
      selectExperience: document.getElementById("selectExperience").value,
      professionalDescription: document.getElementById("professionalDescription").value,
    }
  }

  saveFormData()
}

// Navigation functions
function nextStep() {
  if (!validateCurrentForm()) {
    return
  }

  saveCurrentFormData()

  const pages = ["index.html", "business-info.html", "professional-info.html", "documents.html", "review-submit.html"]

  if (currentStep < pages.length) {
    window.location.href = pages[currentStep]
  }
}

function previousStep() {
  const pages = ["index.html", "business-info.html", "professional-info.html", "documents.html", "review-submit.html"]

  if (currentStep > 1) {
    window.location.href = pages[currentStep - 2]
  }
}

// File upload functionality
function setupFileUploads() {
  const fileInputs = document.querySelectorAll('input[type="file"]')

  fileInputs.forEach((input) => {
    input.addEventListener("change", handleFileSelect)
  })

  // Setup drag and drop
  const uploadAreas = document.querySelectorAll(".upload-area")
  uploadAreas.forEach((area) => {
    area.addEventListener("dragover", handleDragOver)
    area.addEventListener("dragleave", handleDragLeave)
    area.addEventListener("drop", handleFileDrop)
  })
}

function handleFileSelect(event) {
  const file = event.target.files[0]
  if (file) {
    displayFilePreview(file, event.target.id)
  }
}

function handleDragOver(event) {
  event.preventDefault()
  event.currentTarget.classList.add("dragover")
}

function handleDragLeave(event) {
  event.preventDefault()
  event.currentTarget.classList.remove("dragover")
}

function handleFileDrop(event) {
  event.preventDefault()
  event.currentTarget.classList.remove("dragover")

  const files = event.dataTransfer.files
  if (files.length > 0) {
    const fileInput = event.currentTarget.querySelector('input[type="file"]')
    fileInput.files = files
    displayFilePreview(files[0], fileInput.id)
  }
}

function displayFilePreview(file, inputId) {
  const previewContainer = document.getElementById(inputId + "Preview")
  if (previewContainer) {
    previewContainer.innerHTML = `
            <div class="file-preview">
                <i class="fas fa-file-alt"></i>
                <span class="file-name">${file.name}</span>
                <span class="file-size">(${formatFileSize(file.size)})</span>
                <i class="fas fa-times remove-file" onclick="removeFile('${inputId}')"></i>
            </div>
        `
  }
}

function removeFile(inputId) {
  const fileInput = document.getElementById(inputId)
  const previewContainer = document.getElementById(inputId + "Preview")

  fileInput.value = ""
  previewContainer.innerHTML = ""
}

function formatFileSize(bytes) {
  if (bytes === 0) return "0 Bytes"
  const k = 1024
  const sizes = ["Bytes", "KB", "MB", "GB"]
  const i = Math.floor(Math.log(bytes) / Math.log(k))
  return Number.parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + " " + sizes[i]
}

// Setup form validation
function setupFormValidation() {
  const inputs = document.querySelectorAll("input, select, textarea")
  inputs.forEach((input) => {
    input.addEventListener("blur", validateField)
    input.addEventListener("input", clearValidation)
  })
}

function validateField(event) {
  const field = event.target
  const value = field.value.trim()

  // Remove existing validation classes
  field.classList.remove("is-valid", "is-invalid")

  // Check if field is required and empty
  if (field.hasAttribute("required") && !value) {
    field.classList.add("is-invalid")
    return
  }

  // Email validation
  if (field.type === "email" && value) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
    if (!emailRegex.test(value)) {
      field.classList.add("is-invalid")
      return
    }
  }

  // Phone validation
  if (field.type === "tel" && value) {
    const phoneRegex = /^[+]?[1-9][\d]{0,15}$/
    if (!phoneRegex.test(value.replace(/\s/g, ""))) {
      field.classList.add("is-invalid")
      return
    }
  }

  // If we get here, field is valid
  if (value) {
    field.classList.add("is-valid")
  }
}

function clearValidation(event) {
  const field = event.target
  field.classList.remove("is-invalid")
}

// Populate review data
function populateReviewData() {
  // Personal Information
  const personalReview = document.getElementById("personalReview")
  if (personalReview && formData.personal) {
    personalReview.innerHTML = `
            <div class="review-data">
                <span class="review-label">First Name:</span>
                <span class="review-value">${formData.personal.firstName || "Not provided"}</span>
            </div>
            <div class="review-data">
                <span class="review-label">Last Name:</span>
                <span class="review-value">${formData.personal.lastName || "Not provided"}</span>
            </div>
            <div class="review-data">
                <span class="review-label">Email:</span>
                <span class="review-value">${formData.personal.email || "Not provided"}</span>
            </div>
            <div class="review-data">
                <span class="review-label">Phone:</span>
                <span class="review-value">${formData.personal.phone || "Not provided"}</span>
            </div>
        `
  }

  // Business Information
  const businessReview = document.getElementById("businessReview")
  if (businessReview && formData.business) {
    businessReview.innerHTML = `
            <div class="review-data">
                <span class="review-label">Company Name:</span>
                <span class="review-value">${formData.business.companyName || "Not provided"}</span>
            </div>
            <div class="review-data">
                <span class="review-label">License Number:</span>
                <span class="review-value">${formData.business.licenseNumber || "Not provided"}</span>
            </div>
            <div class="review-data">
                <span class="review-label">Business Address:</span>
                <span class="review-value">${formData.business.businessAddress || "Not provided"}</span>
            </div>
            <div class="review-data">
                <span class="review-label">City:</span>
                <span class="review-value">${formData.business.city || "Not provided"}</span>
            </div>
        `
  }

  // Professional Information
  const professionalReview = document.getElementById("professionalReview")
  if (professionalReview && formData.professional) {
    professionalReview.innerHTML = `
            <div class="review-data">
                <span class="review-label">Years of Experience:</span>
                <span class="review-value">${formData.professional.yearsExperience || "Not provided"}</span>
            </div>
            <div class="review-data">
                <span class="review-label">Experience Type:</span>
                <span class="review-value">${formData.professional.selectExperience || "Not provided"}</span>
            </div>
            <div class="review-data">
                <span class="review-label">Professional Description:</span>
                <span class="review-value">${formData.professional.professionalDescription || "Not provided"}</span>
            </div>
        `
  }
}

// Submit application
function submitApplication() {
  const submitBtn = document.querySelector(".btn-success")

  // Add loading state
  submitBtn.classList.add("loading")
  submitBtn.disabled = true

  // Simulate API call
  setTimeout(() => {
    // Remove loading state
    submitBtn.classList.remove("loading")
    submitBtn.disabled = false

    // Show success message
    showSuccessMessage()

    // Clear form data
    localStorage.removeItem("brokerRegistrationData")

    // Redirect after delay
    setTimeout(() => {
      window.location.href = "index.html"
    }, 3000)
  }, 2000)
}

function showSuccessMessage() {
  const cardBody = document.querySelector(".card-body")
  cardBody.innerHTML = `
        <div class="text-center py-5">
            <div class="success-message">
                <i class="fas fa-check-circle fa-3x mb-3"></i>
                <h3 class="text-success mb-3">Application Submitted Successfully!</h3>
                <p class="mb-3">Thank you for your broker registration application. We will review your information and contact you within 2-3 business days.</p>
                <p class="small text-muted">You will receive a confirmation email shortly with your application reference number.</p>
            </div>
            <div class="mt-4">
                <button class="btn btn-primary" onclick="window.location.href='index.html'">Submit Another Application</button>
            </div>
        </div>
    `
}

// Utility functions
function formatPhoneNumber(phoneNumber) {
  // Simple phone number formatting
  const cleaned = phoneNumber.replace(/\D/g, "")
  const match = cleaned.match(/^(\d{3})(\d{3})(\d{4})$/)
  if (match) {
    return "(" + match[1] + ") " + match[2] + "-" + match[3]
  }
  return phoneNumber
}

// Auto-format phone number as user types
document.addEventListener("DOMContentLoaded", () => {
  const phoneInputs = document.querySelectorAll('input[type="tel"]')
  phoneInputs.forEach((input) => {
    input.addEventListener("input", (e) => {
      const value = e.target.value.replace(/\D/g, "")
      const formattedValue = formatPhoneNumber(value)
      if (formattedValue !== e.target.value) {
        e.target.value = formattedValue
      }
    })
  })
})

// Handle browser back/forward buttons
window.addEventListener("popstate", (event) => {
  initializeForm()
})

// Auto-save form data periodically
setInterval(() => {
  if (document.querySelector("form")) {
    saveCurrentFormData()
  }
}, 30000) // Save every 30 seconds
