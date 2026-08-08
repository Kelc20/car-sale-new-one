// Sidebar Toggle for Mobile
document.addEventListener("DOMContentLoaded", () => {
    const sidebarCollapse = document.getElementById("sidebarCollapse")
    const sidebar = document.getElementById("sidebar")
    const bootstrap = window.bootstrap 

    if (sidebarCollapse) {
        sidebarCollapse.addEventListener("click", (e) => {
            
            e.preventDefault();
            e.stopPropagation();
            
            sidebar.classList.toggle("active")
        })
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener("click", (event) => {
        const isClickInsideSidebar = sidebar.contains(event.target)
        const isClickOnToggle = sidebarCollapse && sidebarCollapse.contains(event.target)

        // Use a media query match for reliability over innerWidth check
        const isMobile = window.matchMedia("(max-width: 991.98px)").matches;

        if (!isClickInsideSidebar && !isClickOnToggle && isMobile) {
            sidebar.classList.remove("active")
        }
    })

    // Handle window resize: ensure sidebar is closed if window widens past mobile breakpoint
    window.addEventListener("resize", () => {
        if (window.innerWidth > 991.98) {
            sidebar.classList.remove("active")
        }
    })
    
    // ----------------------------------------------------------------------
    // Modal/UI Logic for Categories, Posts, and Advice Requests (Kept)
    // ----------------------------------------------------------------------

    // Add Subcategory Modal Logic
    document.querySelectorAll('[data-bs-target="#addSubcategoryModal"]').forEach((btn) => {
        btn.addEventListener("click", function () {
            const row = this.closest("tr")
            const categoryName = row.querySelector("strong").textContent
            const modalTitle = document.querySelector("#addSubcategoryModal .modal-title")
            if (modalTitle) {
                modalTitle.textContent = `Add Subcategory to ${categoryName}`
            }
        })
    })

    // Category Toggles (Non-sidebar Toggles)
    const categoryToggles = document.querySelectorAll(".category-toggle")
    categoryToggles.forEach((toggle) => {
        toggle.addEventListener("click", function () {
            const icon = this.querySelector("i")
            if (icon) {
                if (icon.classList.contains("bi-chevron-down")) {
                    icon.classList.remove("bi-chevron-down")
                    icon.classList.add("bi-chevron-right")
                } else {
                    icon.classList.remove("bi-chevron-right")
                    icon.classList.add("bi-chevron-down")
                }
            }
        })
    })

    // Post Details Modal Functionality
    const postDetailsModal = document.getElementById("postDetailsModal")
    const deleteConfirmModal = document.getElementById("deleteConfirmModal")

    if (postDetailsModal) {
        // View post button click
        document.querySelectorAll(".view-post-btn").forEach((btn) => {
            btn.addEventListener("click", function (e) {
                e.stopPropagation()
                const row = this.closest("tr")
                const postTitle = row.querySelector(".post-title-cell strong").textContent
                const postType = row.querySelector(".badge").textContent
                const postStatus = row.querySelectorAll(".badge")[1].textContent
                const postUser = row.querySelector(".user-cell strong").textContent
                const postDate = row.querySelectorAll("td")[3].textContent

                // Update modal content
                document.getElementById("modalPostTitle").textContent = postTitle
                document.getElementById("modalPostType").textContent = postType
                document.getElementById("modalPostStatus").textContent = postStatus
                document.getElementById("modalPostUser").textContent = postUser
                document.getElementById("modalPostDate").textContent = postDate

                // Update badge styling
                const typeBadge = document.getElementById("modalPostType")
                const statusBadge = document.getElementById("modalPostStatus")

                typeBadge.className = "badge me-2"
                if (postType === "Sell") typeBadge.classList.add("badge-sell")
                else if (postType === "Buy") typeBadge.classList.add("badge-buy")
                else if (postType === "Premium") typeBadge.classList.add("badge-premium")
                else if (postType === "Standard") typeBadge.classList.add("badge-standard")

                statusBadge.className = "badge"
                if (postStatus === "Approved") statusBadge.classList.add("badge-approved")
                else if (postStatus === "Pending") statusBadge.classList.add("badge-pending")
                else if (postStatus === "Rejected") statusBadge.classList.add("badge-rejected")

                if (bootstrap && bootstrap.Modal) {
                    const modal = new bootstrap.Modal(postDetailsModal)
                    modal.show()
                }
            })
        })

        // Delete post button click
        document.querySelectorAll(".delete-post-btn").forEach((btn) => {
            btn.addEventListener("click", (e) => {
                e.stopPropagation()
                if (bootstrap && bootstrap.Modal) {
                    const modal = new bootstrap.Modal(deleteConfirmModal)
                    modal.show()
                }
            })
        })
    }

    // Advice Request Modal Logic
    const adviceRequestModal = document.getElementById("adviceRequestModal")
    if (adviceRequestModal) {
        document.querySelectorAll(".view-advice-btn").forEach((btn) => {
            btn.addEventListener("click", function () {
                const subject = this.dataset.subject
                const category = this.dataset.category
                const user = this.dataset.user
                const date = this.dataset.date
                const status = this.dataset.status
                const type = this.dataset.type

                document.getElementById("adviceSubject").textContent = subject
                document.getElementById("adviceFrom").textContent = `From: ${user}(buyer) • ${date}`
                document.getElementById("adviceStatus").textContent = status
                document.getElementById("adviceStatus").className = `badge badge-${status.toLowerCase().replace(/ /g, "-")}`
                document.getElementById("adviceCategory").textContent = category
                document.getElementById("adviceType").textContent = type

                if (bootstrap && bootstrap.Modal) {
                    const modal = new bootstrap.Modal(adviceRequestModal)
                    modal.show()
                }
            })
        })
    }

    // Request Details Modal Logic
    const requestDetailsModal = document.getElementById("requestDetailsModal")
    if (requestDetailsModal) {
        document.querySelectorAll(".view-request-btn").forEach((btn) => {
            btn.addEventListener("click", () => {
                if (bootstrap && bootstrap.Modal) {
                    const modal = new bootstrap.Modal(requestDetailsModal)
                    modal.show()
                }
            })
        })
    }
})