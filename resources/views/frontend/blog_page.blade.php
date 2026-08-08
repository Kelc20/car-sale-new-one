<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Logo</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/blog_page.css') }}">

</head>
<body>
@include('frontend.partials.header')

   
    <!-- Breadcrumb -->
    <div class="breadcrumb-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Blog</li>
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

    <!-- Filter Section -->
    <section class="filter-section">
        <div class="container">
            <div class="filter-container">
                <div class="filter-tabs">
                    <a href="#" class="filter-tab active" onclick="filterPosts('all')">All Posts</a>
                    <a href="#" class="filter-tab" onclick="filterPosts('technology')">Technology</a>
                    <a href="#" class="filter-tab" onclick="filterPosts('buying-guide')">Buying Guide</a>
                    <a href="#" class="filter-tab" onclick="filterPosts('selling-guide')">Selling Guide</a>
                    <a href="#" class="filter-tab" onclick="filterPosts('finance')">Financing</a>
                    <a href="#" class="filter-tab" onclick="filterPosts('maintenance')">Maintenance</a>
                </div>
                
                <div class="search-container">
                    <input type="text" class="search-input" id="blogSearch" placeholder="Search articles..." onkeyup="searchBlog()">
                    <button class="search-btn" onclick="searchBlog()">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Section -->
    <section class="blog-section">
        <div class="container">
            <!-- Featured Post - IMPROVED LAYOUT -->
            <div class="featured-post">
                 @if($featuredBlog)
        @php
            // Get ALL blog images for featured blog
            $featuredBlogImages = $featuredBlog->images->where('type', 'blog');
            // Use the FIRST image for list page
            $firstImage = $featuredBlogImages->first();
            $authorImage = $featuredBlog->images->where('type', 'author')->first();
        @endphp
        
        <article class="featured-blog-card">
            <div class="featured-blog-inner">
                <div class="featured-blog-image">
                    @if($firstImage && $firstImage->path)
                        <img src="{{ asset('storage/' . $firstImage->path) }}" 
                             alt="{{ $featuredBlog->title }}">
                    @else
                        <img src="{{ asset('frontend/assets/img/default-blog.jpg') }}" 
                             alt="{{ $featuredBlog->title }}">
                    @endif
                    <span class="featured-badge">Featured</span>
                </div>
                <div class="featured-blog-content">
                    <div class="featured-blog-meta-top">
                        <span class="blog-category">{{ $featuredBlog->category }}</span>
                        <span class="blog-date">
                            <i class="far fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($featuredBlog->publish_date)->format('F d, Y') }}
                        </span>
                    </div>
                    <h2 class="featured-blog-title">
                        <a href="{{ route('blog_detail', $featuredBlog->id) }}">{{ $featuredBlog->title }}</a>
                    </h2>
                    <p class="featured-blog-excerpt">
                        {{ Str::limit($featuredBlog->excerpt, 550) }}
                    </p>
                    <div class="featured-blog-footer">
                        <div class="featured-blog-author">
                            @if($authorImage && $authorImage->path)
                                <img src="{{ asset('storage/' . $authorImage->path) }}" 
                                     alt="{{ $featuredBlog->author_name }}">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($featuredBlog->author_name) }}&background=random&color=fff" 
                                     alt="{{ $featuredBlog->author_name }}">
                            @endif
                            <div>
                                <span class="author-name">{{ $featuredBlog->author_name }}</span>
                                <span class="author-title">{{ $featuredBlog->professional_title }}</span>
                            </div>
                        </div>
                        <div class="featured-blog-actions">
                            <a href="{{ route('blog_detail', $featuredBlog->id) }}" class="read-more-btn">
                                Read Article <i class="fas fa-arrow-right"></i>
                            </a>
                            <button class="share-button" 
                                    onclick="shareBlog(
                                        '{{ addslashes($featuredBlog->title) }}', 
                                        '{{ route('blog_detail', $featuredBlog->id) }}', 
                                        '{{ addslashes(strip_tags(Str::limit($featuredBlog->excerpt, 100))) }}'
                                    )">
                                <i class="fas fa-share-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </article>
                @else
                    
                @endif
            </div>

            <!-- Blog Grid - IMPROVED CARD LAYOUT -->
            <div class="blog-grid">
                @foreach($blogs as $blog)
        @if(!isset($featuredBlog) || $blog->id != $featuredBlog->id)
            @php
                // Get ALL blog images for current blog
                $blogImages = $blog->images->where('type', 'blog');
                // Use the FIRST image for list page
                $firstImage = $blogImages->first();
                $authorImage = $blog->images->where('type', 'author')->first();
            @endphp
            
            <article class="modern-blog-card" data-category="{{ strtolower(str_replace(' ', '-', $blog->category)) }}">
                <div class="modern-blog-image">
                    @if($firstImage && $firstImage->path)
                        <img src="{{ asset('storage/' . $firstImage->path) }}" 
                             alt="{{ $blog->title }}">
                    @else
                        <img src="{{ asset('frontend/assets/img/default-blog.jpg') }}" 
                             alt="{{ $blog->title }}">
                    @endif
                    <span class="blog-category-tag">{{ $blog->category }}</span>
                </div>
                <div class="modern-blog-content">
                    <div class="blog-meta-info">
                        <span class="blog-date">
                            <i class="far fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($blog->publish_date)->format('M d, Y') }}
                        </span>
                        <span class="blog-read-time"><i class="far fa-clock"></i> 5 min read</span>
                    </div>
                    <h3 class="modern-blog-title">
                        <a href="{{ route('blog_detail', $blog->id) }}">{{ $blog->title }}</a>
                    </h3>
                    <p class="modern-blog-excerpt">
                        {{ Str::limit($blog->excerpt, 120) }}
                    </p>
                    <div class="modern-blog-footer">
                        <div class="modern-blog-author">
                            @if($authorImage && $authorImage->path)
                                <img src="{{ asset('storage/' . $authorImage->path) }}" 
                                     alt="{{ $blog->author_name }}">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($blog->author_name) }}&background=random&color=fff" 
                                     alt="{{ $blog->author_name }}">
                            @endif
                            <span>{{ $blog->author_name }}</span>
                        </div>
                        <div class="modern-blog-actions">
                            <a href="{{ route('blog_detail', $blog->id) }}" class="read-more-link">
                                Read <i class="fas fa-arrow-right"></i>
                            </a>
                            <button class="share-icon-btn" 
                                    onclick="shareBlog(
                                        '{{ addslashes($blog->title) }}', 
                                        '{{ route('blog_detail', $blog->id) }}', 
                                        '{{ addslashes(strip_tags(Str::limit($blog->excerpt, 80))) }}'
                                    )">
                                <i class="fas fa-share-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </article>
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    <!-- Pagination -->
    @if($blogs->hasPages())
        <div class="pagination">
            @if($blogs->onFirstPage())
                <span class="prev disabled">&laquo; Prev</span>
            @else
                <a href="{{ $blogs->previousPageUrl() }}" class="prev">&laquo; Prev</a>
            @endif
            
            @foreach(range(1, $blogs->lastPage()) as $i)
                @if($i == $blogs->currentPage())
                    <span class="active">{{ $i }}</span>
                @else
                    <a href="{{ $blogs->url($i) }}">{{ $i }}</a>
                @endif
            @endforeach
            
            @if($blogs->hasMorePages())
                <a href="{{ $blogs->nextPageUrl() }}" class="next">Next &raquo;</a>
            @else
                <span class="next disabled">Next &raquo;</span>
            @endif
        </div>
    @endif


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
    
    <!-- Add this CSS to your blog_page.css file -->
    <style>
        /* Featured Blog Card - New Design */
        .featured-blog-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            margin-bottom: 50px;
            transition: transform 0.3s ease;
        }
        
        .featured-blog-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .featured-blog-inner {
            display: flex;
            flex-wrap: wrap;
        }
        
        .featured-blog-image {
            flex: 1 1 45%;
            position: relative;
            min-height: 350px;
            overflow: hidden;
        }
        
        .featured-blog-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .featured-blog-card:hover .featured-blog-image img {
            transform: scale(1.05);
        }
        
        .featured-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 5px 15px;
            border-radius: 25px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            z-index: 2;
        }
        
        .featured-blog-content {
            flex: 1 1 55%;
            padding: 40px;
            display: flex;
            flex-direction: column;
        }
        
        .featured-blog-meta-top {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .featured-blog-meta-top .blog-category {
            background: #f0f2f5;
            color: #4a5568;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
        }
        
        .featured-blog-meta-top .blog-date {
            color: #718096;
            font-size: 14px;
        }
        
        .featured-blog-meta-top .blog-date i {
            margin-right: 5px;
        }
        
        .featured-blog-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 15px;
            line-height: 1.3;
        }
        
        .featured-blog-title a {
            color: #2d3748;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .featured-blog-title a:hover {
            color: #667eea;
        }
        
        .featured-blog-excerpt {
            color: #718096;
            line-height: 1.7;
            margin-bottom: 25px;
            font-size: 16px;
        }
        
        .featured-blog-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid #edf2f7;
        }
        
        .featured-blog-author {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .featured-blog-author img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .featured-blog-author div {
            display: flex;
            flex-direction: column;
        }
        
        .featured-blog-author .author-name {
            font-weight: 600;
            color: #2d3748;
            font-size: 15px;
        }
        
        .featured-blog-author .author-title {
            font-size: 12px;
            color: #a0aec0;
        }
        
        .featured-blog-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .featured-blog-actions .read-more-btn {
            background: linear-gradient(135deg, #667eea 0%, #201a3a 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .featured-blog-actions .read-more-btn:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        /* Modern Blog Card - Grid Layout */
        .blog-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }
        
        .modern-blog-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .modern-blog-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        .modern-blog-image {
            position: relative;
            height: 200px;
            overflow: hidden;
        }
        
        .modern-blog-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .modern-blog-card:hover .modern-blog-image img {
            transform: scale(1.1);
        }
        
        .blog-category-tag {
            position: absolute;
            bottom: 15px;
            left: 15px;
            background: rgba(255,255,255,0.95);
            color: #2d3748;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            z-index: 2;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .modern-blog-content {
            padding: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .blog-meta-info {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 12px;
            font-size: 13px;
            color: #718096;
        }
        
        .blog-meta-info i {
            margin-right: 4px;
            font-size: 12px;
        }
        
        .modern-blog-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 12px;
            line-height: 1.4;
        }
        
        .modern-blog-title a {
            color: #2d3748;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .modern-blog-title a:hover {
            color: #667eea;
        }
        
        .modern-blog-excerpt {
            color: #718096;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
            flex: 1;
        }
        
        .modern-blog-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 15px;
            border-top: 1px solid #edf2f7;
        }
        
        .modern-blog-author {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .modern-blog-author img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .modern-blog-author span {
            font-size: 13px;
            font-weight: 500;
            color: #4a5568;
        }
        
        .modern-blog-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .read-more-link {
            color: #667eea;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: gap 0.3s ease;
        }
        
        .read-more-link:hover {
            gap: 8px;
            color: #764ba2;
        }
        
        .share-icon-btn {
            background: none;
            border: none;
            color: #a0aec0;
            cursor: pointer;
            padding: 5px;
            border-radius: 50%;
            transition: all 0.3s ease;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .share-icon-btn:hover {
            background: #f0f2f5;
            color: #667eea;
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .blog-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .featured-blog-inner {
                flex-direction: column;
            }
            
            .featured-blog-image {
                min-height: 250px;
            }
        }
        
        @media (max-width: 576px) {
            .blog-grid {
                grid-template-columns: 1fr;
            }
            
            .featured-blog-content {
                padding: 25px;
            }
            
            .featured-blog-title {
                font-size: 22px;
            }
            
            .featured-blog-footer {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
        }
    </style>

    <script>
// 1. FIX FILTER FUNCTION
function filterPosts(category) {
    // Remove active class from all tabs
    document.querySelectorAll('.filter-tab').forEach(tab => {
        tab.classList.remove('active');
    });
    
    // Add active class to clicked tab
    event.target.classList.add('active');
    
    // Get ALL blog cards (regular + featured)
    const allBlogCards = document.querySelectorAll('.modern-blog-card');
    
    allBlogCards.forEach(card => {
        if (category === 'all') {
            card.style.display = 'block';
        } else {
            // Get the category text from inside the card
            const categoryElement = card.querySelector('.blog-category-tag');
            if (categoryElement) {
                const cardCategory = categoryElement.textContent.toLowerCase().trim();
                
                // Simple match: check if clicked category exists in card's category
                if (cardCategory.includes(category.toLowerCase())) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            }
        }
    });
}

// 2. FIX SEARCH FUNCTION
function searchBlog() {
    const searchTerm = document.getElementById('blogSearch').value.toLowerCase();
    const allBlogCards = document.querySelectorAll('.modern-blog-card');
    
    allBlogCards.forEach(card => {
        const title = card.querySelector('.modern-blog-title')?.textContent.toLowerCase() || '';
        const excerpt = card.querySelector('.modern-blog-excerpt')?.textContent.toLowerCase() || '';
        const category = card.querySelector('.blog-category-tag')?.textContent.toLowerCase() || '';
        
        // Search in title OR excerpt OR category
        if (title.includes(searchTerm) || excerpt.includes(searchTerm) || category.includes(searchTerm)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
    
    // If search is empty, show all posts and reset filter
    if (searchTerm === '') {
        allBlogCards.forEach(card => {
            card.style.display = 'block';
        });
        
        // Reset to "All Posts" filter
        document.querySelectorAll('.filter-tab').forEach(tab => {
            tab.classList.remove('active');
        });
        document.querySelector('.filter-tab[onclick="filterPosts(\'all\')"]').classList.add('active');
    }
}

// 3. ENTER KEY FOR SEARCH
document.getElementById('blogSearch')?.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        searchBlog();
    }
});

// Share Blog Function
function shareBlog(title, url, description) {
    // Check if Web Share API is supported (mobile devices)
    if (navigator.share) {
        navigator.share({
            title: title,
            text: description,
            url: url,
        })
        .then(() => console.log('Blog shared successfully'))
        .catch((error) => console.log('Error sharing:', error));
    } else {
        // Fallback for desktop - show share options modal or copy link
        if (navigator.clipboard && window.isSecureContext) {
            // Copy link to clipboard
            navigator.clipboard.writeText(url)
                .then(() => {
                    alert('Link copied to clipboard!\n' + url);
                })
                .catch(err => {
                    // Fallback for older browsers
                    copyToClipboard(url);
                });
        } else {
            // Alternative method
            copyToClipboard(url);
        }
    }
}

// Fallback copy function for older browsers
function copyToClipboard(text) {
    const textArea = document.createElement("textarea");
    textArea.value = text;
    
    // Make the textarea out of viewport
    textArea.style.position = "fixed";
    textArea.style.left = "-999999px";
    textArea.style.top = "-999999px";
    document.body.appendChild(textArea);
    
    textArea.focus();
    textArea.select();
    
    try {
        document.execCommand('copy');
        alert('Link copied to clipboard!\n' + text);
    } catch (err) {
        console.error('Failed to copy:', err);
        alert('Failed to copy link. Here it is:\n' + text);
    }
    
    document.body.removeChild(textArea);
}

// Social media specific sharing functions (optional)
function shareOnFacebook(title, url) {
    const shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`;
    window.open(shareUrl, '_blank', 'width=600,height=400');
}

function shareOnTwitter(title, url) {
    const shareUrl = `https://twitter.com/intent/tweet?text=${encodeURIComponent(title)}&url=${encodeURIComponent(url)}`;
    window.open(shareUrl, '_blank', 'width=600,height=400');
}

function shareOnLinkedIn(title, url) {
    const shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(url)}`;
    window.open(shareUrl, '_blank', 'width=600,height=400');
}


</script>
</body>
</html>