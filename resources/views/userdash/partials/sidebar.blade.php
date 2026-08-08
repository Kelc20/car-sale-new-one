<div class="sidebar" id="sidebar">
        <div class="logo">
            <h2>Logo</h2>
        </div>
        <nav class="nav-menu">
            <a href="{{ route('index') }}" class="nav-item active">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
            <!-- <a href="{{ route('my-ads') }}" class="nav-item">
                <i class="bi bi-megaphone"></i>
                <span>My Ads</span>
            </a> -->

            <a href="{{ route('user.advertisements') }}" class="nav-item {{ request()->routeIs('user.advertisements') ? 'active' : '' }}">
                <i class="bi bi-badge-ad"></i>
                <span>My Advertisements</span>
            </a>
                    <a href="{{ route('messages') }}" class="nav-item {{ request()->routeIs('messages') ? 'active' : '' }}">
    <i class="bi bi-chat-dots"></i>
    <span>Messages</span>
    @if(isset($unreadCount) && $unreadCount > 0)
        <span class="badge" style="background-color: red; color: white;">{{ $unreadCount }}</span>
    @endif
</a>
            <a href="{{ route('profile.edit') }}" class="nav-item">
                <i class="bi bi-person-circle"></i>
                <span>Profile</span>
            </a>
            <a href="{{ route('favorite') }}" class="nav-item">
                <i class="bi bi-heart"></i>
                <span>Favorite</span>
            </a>
            <a href="{{ route('boosted-posts2') }}" class="nav-item ">
                <i class="bi bi-rocket"></i>
                <span>Boosted Posts</span>
            </a>
           <a href="{{ route('user.offers') }}" class="nav-item">
                <i class="bi bi-chat-left-quote"></i>
                <span>Received Offers</span>
            </a>
           <a href="{{ route('user.shops.index') }}" class="nav-item {{ request()->routeIs('user.shops*') ? 'active' : '' }}">
    <i class="bi bi-shop"></i>
    <span>My Shops</span>
</a>

            <!-- My Packages - Only visible to broker role -->
            @if(auth()->user() && auth()->user()->role === 'broker')
            <a href="{{ route('broker.packages') }}" class="nav-item {{ request()->routeIs('broker.packages') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                <span>My Packages</span>
            </a>
            @endif
            
        </nav>
         <div class="logout-section">
            <a href="{{ route('settings') }}" class="nav-item">
                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>
            <a href="{{ route('help-support') }}"  class="nav-item">
                <i class="bi bi-question-circle"></i>
                <span>Help & Support</span>
            </a>
            
            <!-- Special Home Page Button -->
<a href="{{ route('home') }}" class="nav-item special-home">
    <i class="bi bi-house-door"></i>
    <span>Home Page</span>
</a>

<!-- Special Logout Button -->
<a href="#" class="nav-item special-logout" onclick="showLogoutModal(event)">
    <i class="bi bi-box-arrow-right"></i>
    <span>Logout</span>
</a>

            <div class="user-profile" style="margin-left: 10px;">
                <!-- Dynamic user image with name -->
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()?->name) }}&background=0D8ABC&color=fff" alt="User">
                <div class="user-info">
                    <!-- Dynamic user name -->
                    <h6>{{ auth()->user()?->name }}</h6>
                    <!-- Dynamic user role with proper formatting -->
                    @php
                        $role = auth()->user()?->role;
                        $roleDisplay = ucfirst($role); // Capitalize first letter
                        
                        // Add prefix based on role
                        if($role === 'seller' || $role === 'broker') {
                            $roleDisplay = $roleDisplay . ' Account';
                        } elseif($role === 'buyer') {
                            $roleDisplay = 'Buyer Account';
                        } else {
                            $roleDisplay = $roleDisplay . ' Account';
                        }
                    @endphp
                    <p>{{ $roleDisplay }}</p>
                </div>
            </div>
        </div>
    </div>

 
    <button class="mobile-toggle" id="mobileToggle">
        <i class="bi bi-list"></i>
    </button>

   <div class="main-content">
        
        <header class="top-header">
            <div class="search-bar">
                <input type="text" placeholder="Search" class="form-control">
                <i class="bi bi-search"></i>
            </div>
            <div class="header-right">
                <div class="notification-icon">
                    <i class="bi bi-bell"></i>
                    <span class="notification-badge"></span>
                </div>
                
            </div>
            
<!-- Attractive Logout Confirmation Modal -->
<div id="logoutModal" class="logout-modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-icon">
            <i class="bi bi-box-arrow-right"></i>
        </div>
        <h3>Ready to Leave?</h3>
        <p>Are you sure you want to logout from your account?</p>
        <div class="modal-buttons">
            <button onclick="closeLogoutModal()" class="btn-cancel">
                <i class="bi bi-x-circle"></i> Cancel
            </button>
            <button onclick="confirmLogout()" class="btn-logout">
                <i class="bi bi-check-circle"></i> Yes, Logout
            </button>
        </div>
    </div>
</div>
<style>
/* Attractive Modal Styles */
.logout-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(5px);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    animation: fadeIn 0.3s ease;
}

.modal-content {
    background: white;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    max-width: 400px;
    width: 90%;
    text-align: center;
    animation: slideUp 0.4s ease;
    border: 1px solid rgba(255,255,255,0.2);
}

.modal-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
}

.modal-icon i {
    font-size: 40px;
    color: white;
}

.modal-content h3 {
    font-size: 28px;
    color: #333;
    margin-bottom: 15px;
    font-weight: 600;
}

.modal-content p {
    color: #666;
    font-size: 16px;
    margin-bottom: 30px;
    line-height: 1.6;
}

.modal-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
}

.btn-cancel, .btn-logout {
    padding: 12px 30px;
    border: none;
    border-radius: 50px;
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.btn-cancel {
    background: #f1f1f1;
    color: #666;
}

.btn-cancel:hover {
    background: #e1e1e1;
    transform: translateY(-2px);
}

.btn-logout {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5253 100%);
    color: white;
    box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
}

.btn-logout:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 107, 107, 0.5);
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideUp {
    from {
        transform: translateY(50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}
/* Special Home Button */
.special-home {
    background: linear-gradient(135deg, #667eea 0%, #2d213a 100%) !important;
    color: white !important;
    border-radius: 10px !important;
    margin: 5px 0 !important;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4) !important;
}

.special-home:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6) !important;
}

.special-home i {
    color: white !important;
}

/* Special Logout Button */
.special-logout {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5253 100%) !important;
    color: white !important;
    border-radius: 10px !important;
    margin: 5px 0 !important;
    box-shadow: 0 4px 15px rgba(255, 107, 107, 0.4) !important;
}

.special-logout:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 20px rgba(255, 107, 107, 0.6) !important;
}

.special-logout i {
    color: white !important;
}
</style>
<script>
function showLogoutModal(event) {
    event.preventDefault();
    document.getElementById('logoutModal').style.display = 'flex';
}

function closeLogoutModal() {
    document.getElementById('logoutModal').style.display = 'none';
}

function confirmLogout() {
    document.getElementById('logout-form').submit();
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('logoutModal');
    if (event.target == modal) {
        closeLogoutModal();
    }
}

// Close with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeLogoutModal();
    }
});
</script>

<!-- Hidden Logout Form -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>
        </header>
