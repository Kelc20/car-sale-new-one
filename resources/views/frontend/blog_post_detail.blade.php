<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Future of Electric Vehicles - Logo</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/blog_post_detail.css') }}">
</head>
<body>
 
@include('frontend.partials.header')

    <!-- Breadcrumb -->
    <div class="breadcrumb-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" >Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('blog_page') }}" >Blog</a></li>
                    <li class="breadcrumb-item active" aria-current="page">The Future of Electric Vehicles</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">Blog</h1>
            <p class="hero-subtitle">Latest insights, tips, and trends in the automotive world</p>
        </div>
    </section>

  
<!-- Main Content -->
<section class="main-content">
    <div class="container">
        <div class="row">

            <!-- MAIN ARTICLE COLUMN -->
            <div class="col-lg-8">
                
                <!-- Article Section -->
                <article class="post-content animate-on-scroll">

                    @php
                        $blogImages = $blog->images->where('type', 'blog');
                        $secondImage = $blogImages->skip(1)->first();
                        $authorImage = $blog->images->where('type', 'author')->first();
                    @endphp

                    <!-- Blog Image -->
                    @if($secondImage && $secondImage->path)
                        <img src="{{ Storage::url($secondImage->path) }}" class="post-image detail-image">
                    @else
                        @php $firstImage = $blogImages->first(); @endphp
                        @if($firstImage && $firstImage->path)
                           <img src="{{ Storage::url($firstImage->path) }}" class="post-image detail-image">
                        @else
                            <img src="{{ asset('frontend/assets/img/default-blog.jpg') }}" class="post-image detail-image">
                        @endif
                    @endif

                    <div class="post-body">
                        <div class="post-date">
                            {{ \Carbon\Carbon::parse($blog->publish_date)->format('F d, Y') }}
                        </div>

                        <h1 class="post-title">{{ $blog->title }}</h1>

                        <!-- Blog Content -->
                        <div class="post-content-html">{!! $blog->content !!}</div>

                        <!-- Author -->
                        <div class="post-author">
                            @if($authorImage && $authorImage->path)
                                <img src="{{ Storage::url($authorImage->path) }}" class="author-avatar">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($blog->author_name) }}&background=random&color=fff" class="author-avatar">
                            @endif

                            <div class="author-info">
                                <h5>Written by {{ $blog->author_name }}</h5>
                                <span>{{ $blog->professional_title }}</span>
                            </div>

                            <div class="social-share">
                                <a href="#" class="social-btn facebook" onclick="shareOnFacebook()">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="social-btn twitter" onclick="shareOnTwitter()">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="social-btn linkedin" onclick="shareOnLinkedIn()">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>

                
<!-- COMMENTS SECTION -->
<div class="comments-section animate-on-scroll">
    <h3 class="comments-title">Comments ({{ $blog->comments->count() }})</h3>

    <div id="commentsList">
        @if($blog->comments && $blog->comments->count() > 0)
            @foreach($blog->comments as $comment)
            <div class="comment-item">
                <div class="comment-avatar-container">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($comment->name) }}&background=random&color=fff" 
                         alt="{{ $comment->name }}" 
                         class="comment-avatar">
                </div>
                <div class="comment-content">
                    <div class="comment-header">
                        <h6 class="comment-author">{{ $comment->name }}</h6>
                        <div class="comment-date">{{ $comment->created_at->format('M d, Y') }}</div>
                    </div>
                    <p class="comment-text">{{ $comment->comment }}</p>
                </div>
            </div>
            @endforeach
        @else
            <div class="no-comments" id="noCommentsMessage">
                <p class="text-muted">No comments yet. Be the first to comment!</p>
            </div>
        @endif
    </div>

    <div class="comment-form">
        <h4>Leave a Comment</h4>
        
        <form id="commentForm">
            @csrf
            <input type="hidden" name="blog_id" value="{{ $blog->id }}">
            
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" id="commentName" class="form-control" required>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" id="commentEmail" class="form-control" required>
                </div>
            </div>
            
            <label class="form-label">Comment *</label>
            <textarea name="comment" id="commentText" class="form-control comment-textarea" required></textarea>
            
            <button type="submit" class="submit-btn mt-3">Post Comment</button>
        </form>
    </div>
</div>

            </div> <!-- END col-lg-8 -->

            <!-- SIDEBAR COLUMN (RIGHT SIDE) -->
            <div class="col-lg-4">
                <div class="sidebar animate-on-scroll">

                    <!-- Search -->
                    <div class="sidebar-section">
                        <div class="search-box">
                            <input type="text" class="search-input" placeholder="Search articles...">
                            <button class="search-btn">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="sidebar-section">
                        <h4 class="sidebar-title">Categories</h4>
                        <ul class="categories-list">
                            @foreach($categories as $category)
                                <li><a href="{{ route('blog_page') }}?category={{ urlencode($category) }}">{{ $category }}</a></li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Popular Posts -->
                    <div class="sidebar-section">
                        <h4 class="sidebar-title">Popular Posts</h4>

                        @foreach($popularBlogs as $popularBlog)
                            @php $popularImage = $popularBlog->images->where('type', 'blog')->first(); @endphp

                            <div class="popular-post card-3d">
                                <img src="{{ asset('storage/' . ($popularImage->path ?? 'frontend/assets/img/default-blog.jpg')) }}"
                                     class="popular-post-image">

                                <div class="popular-post-content">
                                    <h6>
                                        <a href="{{ route('blog_detail', $popularBlog->id) }}">
                                            {{ Str::limit($popularBlog->title, 50) }}
                                        </a>
                                    </h6>

                                    <div class="popular-post-date">
                                        {{ \Carbon\Carbon::parse($popularBlog->publish_date)->format('M d, Y') }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div> <!-- END col-lg-4 -->

        </div>
    </div>
</section>


    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <!-- Logo Section -->
            <div class="footer-section logo-section">
                <h2>Logo</h2>
                <p>Your trusted marketplace for buying and selling vehicles. Connect with buyers and sellers nationwide.</p>
                
                <div class="email-subscription">
                    <input type="email" placeholder="Email">
                    <button>Subscribe</button>
                </div>

                <div class="social-links">
                    <a href="#" title="Facebook">f</a>
                    <a href="#" title="Twitter">𝕏</a>
                    <a href="#" title="Instagram">📷</a>
                </div>
            </div>

            <!-- Quick Links Section -->
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#">Buy Vehicles</a></li>
                    <li><a href="#">Sell Your Vehicle</a></li>
                    <li><a href="#">Vehicle Reviews</a></li>
                    <li><a href="#">Financing</a></li>
                    <li><a href="#">Insurance</a></li>
                </ul>
            </div>

            <!-- Categories Section -->
            <div class="footer-section">
                <h3>Categories</h3>
                <ul>
                    <li><a href="#">Cars</a></li>
                    <li><a href="#">Motorbikes</a></li>
                    <li><a href="#">Three Wheelers</a></li>
                    <li><a href="#">Buses</a></li>
                    <li><a href="#">Trucks</a></li>
                </ul>
            </div>

            <!-- Contact Us Section -->
            <div class="footer-section">
                <h3>Contact Us</h3>
                <div class="contact-item">
                    <span class="contact-item-icon">📞</span>
                    <span class="contact-item-text">+94703245899</span>
                </div>
                <div class="contact-item">
                    <span class="contact-item-icon">✉️</span>
                    <span class="contact-item-text">support@email.com</span>
                </div>
                <div class="contact-item">
                    <span class="contact-item-icon">📍</span>
                    <span class="contact-item-text">123 Auto Street, Car City, CCC</span>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navigation Functions
        function goToHome() {
            alert('Navigating to Home page');
        }

        function goToAbout() {
            alert('Navigating to About page');
        }

        function goToServices() {
            alert('Navigating to Services page');
        }

        function goToBrokers() {
            alert('Navigating to Brokers page');
        }

        function goToBlog() {
            alert('Navigating back to Blog page');
        }

        function goToLogin() {
            alert('Navigating to Login page');
        }

        function goToRegister() {
            alert('Navigating to Register page');
        }

        function getAdvice() {
            alert('Get Advice feature activated');
        }

        function postAd() {
            alert('Navigating to Post Ad page');
        }

        // Social Sharing Functions
        function shareOnFacebook() {
            const url = encodeURIComponent(window.location.href);
            const title = encodeURIComponent(document.title);
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank');
        }

        function shareOnTwitter() {
            const url = encodeURIComponent(window.location.href);
            const title = encodeURIComponent(document.title);
            window.open(`https://twitter.com/intent/tweet?url=${url}&text=${title}`, '_blank');
        }

        function shareOnLinkedIn() {
            const url = encodeURIComponent(window.location.href);
            const title = encodeURIComponent(document.title);
            window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${url}`, '_blank');
        }

        // Sidebar Functions
        function filterByCategory(category) {
            alert(`Filtering by category: ${category}`);
        }

        function filterByTag(tag) {
            alert(`Filtering by tag: ${tag}`);
        }

        function readPost(postId) {
            alert(`Reading post: ${postId}`);
        }

        // Search Function
        function searchBlog() {
            const searchTerm = document.querySelector('.search-input').value;
            if (searchTerm.trim()) {
                alert(`Searching for: ${searchTerm}`);
            }
        }

        // Footer Functions
        function buyVehicles() {
            alert('Navigating to Buy Vehicles page');
        }

        function sellYourVehicle() {
            alert('Navigating to Sell Vehicle page');
        }

        function vehicleReviews() {
            alert('Navigating to Vehicle Reviews page');
        }

        function financing() {
            alert('Navigating to Financing page');
        }

        function insurance() {
            alert('Navigating to Insurance page');
        }

        function goToCategory(category) {
            alert(`Navigating to ${category} category page`);
        }

       // Comment Form Submission
document.getElementById('commentForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    // Use the correct route - IMPORTANT!
    fetch('/blog/{{ $blog->id }}/comment', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove "no comments" message if it exists
            const noCommentsMessage = document.getElementById('noCommentsMessage');
            if (noCommentsMessage) {
                noCommentsMessage.remove();
            }
            
            // Add new comment to the top
            const commentsList = document.getElementById('commentsList');
            const newCommentHTML = `
                <div class="comment-item">
                    <div class="comment-avatar-container">
                        <img src="https://ui-avatars.com/api/?name=${encodeURIComponent(data.comment.name)}&background=random&color=fff" 
                             alt="${data.comment.name}" 
                             class="comment-avatar">
                    </div>
                    <div class="comment-content">
                        <div class="comment-header">
                            <h6 class="comment-author">${data.comment.name}</h6>
                            <div class="comment-date">${data.comment.created_at}</div>
                        </div>
                        <p class="comment-text">${data.comment.comment}</p>
                    </div>
                </div>
            `;
            
            commentsList.insertAdjacentHTML('afterbegin', newCommentHTML);
            
            // Update comment count
            const title = document.querySelector('.comments-title');
            if (title) {
                const countMatch = title.textContent.match(/\((\d+)\)/);
                if (countMatch) {
                    const newCount = parseInt(countMatch[1]) + 1;
                    title.textContent = title.textContent.replace(/\(\d+\)/, `(${newCount})`);
                } else {
                    title.textContent = `Comments (1)`;
                }
            }
            
            // Show success message
            alert('Comment posted successfully!');
            
            // Reset form
            this.reset();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to post comment. Please try again.');
    });
});

// Function to add new comment to the list
function addNewComment(name, comment) {
    // Remove "no comments" message if it exists
    const noCommentsMessage = document.getElementById('noCommentsMessage');
    if (noCommentsMessage) {
        noCommentsMessage.remove();
    }
    
    // Create comment HTML
    const commentId = 'comment-' + Date.now(); // Unique ID
    const commentHTML = `
        <div class="comment-item" id="${commentId}">
            <div class="comment-avatar-container">
                <img src="https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=random&color=fff" 
                     alt="${name}" 
                     class="comment-avatar">
            </div>
            <div class="comment-content">
                <div class="comment-header">
                    <h6 class="comment-author">${escapeHtml(name)}</h6>
                    <div class="comment-date">Just now</div>
                </div>
                <p class="comment-text">${escapeHtml(comment)}</p>
                <div class="comment-actions">
                    <a href="#" class="reply-btn" onclick="replyToComment('${commentId}')">Reply</a>
                    <span class="comment-likes">0 likes</span>
                </div>
            </div>
        </div>
    `;
    
    // Add comment to the top of the list
    const commentsList = document.getElementById('commentsList');
    commentsList.insertAdjacentHTML('afterbegin', commentHTML);
    
    // Add animation
    const newComment = document.getElementById(commentId);
    newComment.style.opacity = '0';
    newComment.style.transform = 'translateY(20px)';
    
    setTimeout(() => {
        newComment.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
        newComment.style.opacity = '1';
        newComment.style.transform = 'translateY(0)';
    }, 10);
}

// Function to show success message
function showCommentSuccess() {
    // Create success message
    const successHTML = `
        <div class="alert alert-success alert-dismissible fade show" role="alert" id="commentSuccess">
            <i class="fas fa-check-circle me-2"></i>
            Comment posted successfully! It will be reviewed before being published.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;
    
    // Add success message above comments
    const commentsSection = document.querySelector('.comments-section');
    commentsSection.insertAdjacentHTML('afterbegin', successHTML);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        const successAlert = document.getElementById('commentSuccess');
        if (successAlert) {
            successAlert.remove();
        }
    }, 5000);
}

// Function to escape HTML (for security)
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Function to reply to a comment (optional feature)
function replyToComment(commentId) {
    const comment = document.getElementById(commentId);
    const commentAuthor = comment.querySelector('.comment-author').textContent;
    
    // Set reply text in textarea
    document.getElementById('commentText').value = `@${commentAuthor} `;
    document.getElementById('commentText').focus();
    
    // Scroll to comment form
    document.querySelector('.comment-form').scrollIntoView({ behavior: 'smooth' });
}

// Function to load existing comments (if you have backend API)
function loadComments() {
    // This would be for loading existing comments from your backend
    // Example:
    /*
    fetch(`/api/blogs/{{ $blog->id }}/comments`)
        .then(response => response.json())
        .then(comments => {
            if (comments.length > 0) {
                document.getElementById('noCommentsMessage').style.display = 'none';
                comments.forEach(comment => {
                    addExistingComment(comment.name, comment.text, comment.date);
                });
            }
        });
    */
}

// Function to add existing comment from backend
function addExistingComment(name, comment, date) {
    const commentHTML = `
        <div class="comment-item">
            <div class="comment-avatar-container">
                <img src="https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=random&color=fff" 
                     alt="${name}" 
                     class="comment-avatar">
            </div>
            <div class="comment-content">
                <div class="comment-header">
                    <h6 class="comment-author">${escapeHtml(name)}</h6>
                    <div class="comment-date">${date}</div>
                </div>
                <p class="comment-text">${escapeHtml(comment)}</p>
                <div class="comment-actions">
                    <a href="#" class="reply-btn">Reply</a>
                    <span class="comment-likes">0 likes</span>
                </div>
            </div>
        </div>
    `;
    
    const commentsList = document.getElementById('commentsList');
    commentsList.insertAdjacentHTML('beforeend', commentHTML);
}

// Load comments when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Uncomment if you want to load existing comments
    // loadComments();
});

        // Search on Enter key
        document.querySelector('.search-input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchBlog();
            }
        });

        // Search button click
        document.querySelector('.search-btn').addEventListener('click', function(e) {
            e.preventDefault();
            searchBlog();
        });

        // Smooth scrolling for anchor links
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

        // Reading progress indicator
        function updateReadingProgress() {
            const article = document.querySelector('.post-content');
            const scrollTop = window.pageYOffset;
            const docHeight = document.body.scrollHeight - window.innerHeight;
            const scrollPercent = scrollTop / docHeight * 100;
        }

        window.addEventListener('scroll', updateReadingProgress);

        // Copy link functionality
        function copyLink() {
            navigator.clipboard.writeText(window.location.href).then(() => {
                alert('Link copied to clipboard!');
            }).catch(() => {
                alert('Failed to copy link');
            });
        }

        // Print article functionality
        function printArticle() {
            window.print();
        }

        // Font size adjustment
        let currentFontSize = 16;
        
        function increaseFontSize() {
            if (currentFontSize < 20) {
                currentFontSize += 1;
                document.querySelector('.post-body').style.fontSize = currentFontSize + 'px';
            }
        }

        function decreaseFontSize() {
            if (currentFontSize > 12) {
                currentFontSize -= 1;
                document.querySelector('.post-body').style.fontSize = currentFontSize + 'px';
            }
        }

        // Lazy loading for images
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        }

        // ===== 3D ANIMATIONS AND SMOOTH EFFECTS =====
        
        // Scroll Animation Observer
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const scrollObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        // Observe all elements with animate-on-scroll class
        document.querySelectorAll('.animate-on-scroll').forEach(el => {
            scrollObserver.observe(el);
        });

        // 3D Card Tilt Effect for Popular Posts
        document.querySelectorAll('.card-3d').forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 10;
                const rotateY = (centerX - x) / 10;
                
                card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.05, 1.05, 1.05)`;
            });
            
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale3d(1, 1, 1)';
            });
        });

        // Parallax Effect for Hero Section
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const heroSection = document.querySelector('.hero-section');
            if (heroSection) {
                heroSection.style.transform = `translateY(${scrolled * 0.5}px)`;
            }
        });

        // Smooth Button Hover Effects
        document.querySelectorAll('.btn, .submit-btn, .social-btn, .tag-item').forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px) scale(1.05)';
            });
            
            btn.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Image Zoom Effect on Hover
        document.querySelectorAll('.post-image, .popular-post-image, .author-avatar, .comment-avatar').forEach(img => {
            img.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.1)';
            });
            
            img.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        });

        // Floating Animation for Hero Title
        const heroTitle = document.querySelector('.hero-title');
        if (heroTitle) {
            let floatDirection = 1;
            let floatPosition = 0;
            
            setInterval(() => {
                floatPosition += 0.5 * floatDirection;
                if (floatPosition > 10 || floatPosition < -10) {
                    floatDirection *= -1;
                }
                heroTitle.style.transform = `translateY(${floatPosition}px)`;
            }, 50);
        }

        // Smooth Scroll Progress Bar
        const createProgressBar = () => {
            const progressBar = document.createElement('div');
            progressBar.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                height: 3px;
                background: linear-gradient(90deg, #17a2b8, #007bff);
                width: 0%;
                z-index: 9999;
                transition: width 0.1s ease;
            `;
            document.body.appendChild(progressBar);
            
            window.addEventListener('scroll', () => {
                const scrollTop = window.pageYOffset;
                const docHeight = document.body.scrollHeight - window.innerHeight;
                const scrollPercent = (scrollTop / docHeight) * 100;
                progressBar.style.width = scrollPercent + '%';
            });
        };
        
        createProgressBar();

        // Stagger Animation for Categories and Tags
        const staggerElements = (selector, delay = 50) => {
            const elements = document.querySelectorAll(selector);
            elements.forEach((el, index) => {
                setTimeout(() => {
                    el.style.opacity = '1';
                    el.style.transform = 'translateY(0)';
                }, index * delay);
            });
        };

        // Initialize stagger animations
        window.addEventListener('load', () => {
            staggerElements('.categories-list li');
            staggerElements('.tag-item');
        });

        // Ripple Effect on Buttons
        document.querySelectorAll('.btn, .submit-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;
                
                ripple.style.cssText = `
                    position: absolute;
                    width: ${size}px;
                    height: ${size}px;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.5);
                    left: ${x}px;
                    top: ${y}px;
                    pointer-events: none;
                    animation: ripple-animation 0.6s ease-out;
                `;
                
                this.style.position = 'relative';
                this.style.overflow = 'hidden';
                this.appendChild(ripple);
                
                setTimeout(() => ripple.remove(), 600);
            });
        });

        // Add ripple animation keyframes
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple-animation {
                from {
                    transform: scale(0);
                    opacity: 1;
                }
                to {
                    transform: scale(2);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);

        // Smooth Form Input Focus Effects
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.style.transform = 'scale(1.02)';
                this.style.boxShadow = '0 5px 15px rgba(0, 123, 255, 0.3)';
            });
            
            input.addEventListener('blur', function() {
                this.style.transform = 'scale(1)';
                this.style.boxShadow = 'none';
            });
        });
    </script>
</body>
</html>
