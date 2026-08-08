@extends('layouts.admin')

@section('title', 'Blog Drafts')

@section('content')
<!-- Add Summernote CSS -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">

<div class="main-content">
    <h2 class="page-title">Blog Drafts</h2>

    <div class="card">
        <div class="card-body">

            <!-- Search Bar -->
            <div class="row mb-3">
    <div class="col-12">
        <div class="input-group">  
            <input type="text" class="form-control" 
                   placeholder="Search drafts by title, category..." id="searchDrafts">
            <button class="btn btn-outline-secondary" type="button">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </div>
</div>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Blog Title</th>
                            <th>Category</th>
                            <th>Author</th>
                            <th>Last Modified</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                   <tbody id="draftsTableBody">
    @foreach($draftBlogs as $blog)
        <tr>
            <td><strong>{{ $blog->title }}</strong></td>
            <td>{{ $blog->category }}</td>
           <td>{{ $blog->author_name }}</td>
            <td>{{ $blog->updated_at->format('m/d/Y') }}</td>
            <td>
                <div class="btn-group btn-group-sm">
    <button class="btn btn-outline-primary view-btn" data-blog-id="{{ $blog->id }}">
        <i class="bi bi-eye"></i>
    </button>
    <button class="btn btn-outline-secondary edit-btn" data-blog-id="{{ $blog->id }}">
        <i class="bi bi-pencil"></i>
    </button>
    <button class="btn btn-outline-success publish-btn" data-blog-id="{{ $blog->id }}">
        <i class="bi bi-check2"></i>
    </button>
    <button class="btn btn-outline-danger delete-btn" data-blog-id="{{ $blog->id }}">
        <i class="bi bi-trash"></i>
    </button>
</div>
            </td>
        </tr>
    @endforeach
</tbody>

                </table>
            </div>

            <!-- Pagination -->
           <div class="d-flex justify-content-between align-items-center mt-3">
            <small class="text-muted">Showing {{ $draftBlogs->count() }} of {{ $draftBlogs->count() }} drafts posts</small>
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-outline-secondary btn-sm">Previous</button>
                <button type="button" class="btn btn-outline-secondary btn-sm">Next</button>
            </div>
        </div>

        </div>
    </div>
</div>

@endsection

<!-- View Blog Modal -->
<div class="modal fade" id="viewBlogModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Blog Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-2">
                    <div class="col-4 fw-bold">Blog ID</div>
                    <div class="col-8" id="viewBlogId"></div>
                </div>
                <div class="row mb-2">
                    <div class="col-4 fw-bold">Title</div>
                    <div class="col-8" id="viewBlogTitle"></div>
                </div>
                <div class="row mb-2">
                    <div class="col-4 fw-bold">Category</div>
                    <div class="col-8" id="viewBlogCategory"></div>
                </div>
                <div class="row mb-2">
                    <div class="col-4 fw-bold">Subcategory</div>
                    <div class="col-8" id="viewBlogSubcategory"></div>
                </div>

                 <div class="row mb-2">
                    <div class="col-4 fw-bold">Author Name</div>
                   <div class="col-8" id="viewBlogAuthorName"></div>
                </div>
                <div class="row mb-2">
                   <div class="col-4 fw-bold">Professional Title</div>
                   <div class="col-8" id="viewBlogProfessionalTitle"></div>
                </div>
                <div class="row mb-2">
                    <div class="col-4 fw-bold">Author Image</div>
                    <div class="col-8">
                   <div id="viewBlogAuthorImage" class="d-flex flex-wrap gap-2"></div>
                  </div>
                </div>

                <div class="row mb-2">
                    <div class="col-4 fw-bold">Status</div>
                    <div class="col-8">
                        <span class="badge" id="viewBlogStatus"></span>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-4 fw-bold">Publish Date</div>
                    <div class="col-8" id="viewBlogPublishDate"></div>
                </div>
                <div class="row mb-2">
                    <div class="col-4 fw-bold">Tags</div>
                    <div class="col-8" id="viewBlogTags"></div>
                </div>
                <div class="row mb-2">
                    <div class="col-4 fw-bold">Excerpt</div>
                    <div class="col-8" id="viewBlogExcerpt"></div>
                </div>
                <div class="row mb-3">
                    <div class="col-4 fw-bold">Content</div>
                    <div class="col-8" id="viewBlogContent" style="white-space: pre-wrap; max-height: 200px; overflow-y: auto;"></div>
                </div>
                <div class="row mb-2">
                    <div class="col-4 fw-bold">Blog Images</div>
                    <div class="col-8">
                        <div id="viewBlogImages" class="d-flex flex-wrap gap-2"></div>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-4 fw-bold">Created Date</div>
                    <div class="col-8" id="viewBlogCreatedAt"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Blog Modal -->
<div class="modal fade" id="editBlogModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Blog</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editBlogForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" id="editBlogId">
                    
                    <div class="mb-3">
                        <label for="editBlogTitle" class="form-label">Blog Title</label>
                        <input type="text" class="form-control" name="title" id="editBlogTitle" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="editBlogCategory" class="form-label">Category</label>
                            <select class="form-select" name="category" id="editBlogCategory" required>
                                <option value="">Select category</option>
                                <option value="">Select category</option>
                                <option value="Finance">Finance</option>
                                <option value="Real-Estate">Real Estate</option> 
                                <option value="Technology">Technology</option>
                                <option value="Business">Business</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="editBlogSubcategory" class="form-label">Subcategory</label>
                            <select class="form-select" name="subcategory" id="editBlogSubcategory" required>
                                <option value="">Select subcategory</option>
                                <option value="">Select subcategory</option>
                                <option value="Investment">Investment</option>
                                <option value="Loans">Loans</option> 
                                <option value="Insurance">Insurance</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="editBlogExcerpt" class="form-label">Excerpt</label>
                        <textarea class="form-control" name="excerpt" id="editBlogExcerpt" rows="2" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="editBlogContent" class="form-label">Content</label>
                        <textarea class="form-control summernote-editor" name="content" id="editBlogContent" required></textarea>
                    </div>

                    <!-- IMAGES SECTION -->
                    <div class="mb-3">
                        <label class="form-label">Current Images</label>
                        <div id="editCurrentImages" class="d-flex flex-wrap gap-2 mb-3"></div>
                        
                        <label class="form-label">Add New Images</label>
                        <input type="file" class="form-control" name="new_images[]" multiple accept="image/*">
                        <small class="text-muted">Select new images to add (optional)</small>
                    </div>

                    <div class="mb-3">
                        <label for="editBlogTags" class="form-label">Tags</label>
                        <input type="text" class="form-control" name="tags" id="editBlogTags" placeholder="Enter tags separated by commas">
                    </div>

                    <!-- NEW AUTHOR FIELDS -->
                    <div class="row mb-3">
                    <div class="col-md-6">
                       <label for="editAuthorName" class="form-label">Author Name</label>
                       <input type="text" class="form-control" name="author_name" id="editAuthorName" required>
                    </div>
                    <div class="col-md-6">
                       <label for="editProfessionalTitle" class="form-label">Professional Title</label>
                       <input type="text" class="form-control" name="professional_title" id="editProfessionalTitle" required>
                    </div>
                    </div>

                    <div class="mb-3">
                       <label class="form-label">Current Author Image</label>
                       <div id="editCurrentAuthorImage" class="mb-2"></div>
    
                       <label for="editAuthorImage" class="form-label">Update Author Image (optional)</label>
                       <input type="file" class="form-control" name="author_image" id="editAuthorImage" accept="image/*">
                       <small class="text-muted">Leave empty to keep current image</small>
                      </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="editBlogStatus" class="form-label">Status</label>
                            <select class="form-select" name="status" id="editBlogStatus" required>
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                                <option value="scheduled">Scheduled</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="editPublishDate" class="form-label">Publish Date</label>
                            <input type="date" class="form-control" name="publish_date" id="editPublishDate">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="updateBlog()">Update Blog</button>
            </div>
        </div>
    </div>
</div>

<!-- Load jQuery (required for Summernote) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Load Summernote JS -->
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

<script>
// SUMMERNOTE FUNCTION
function initializeSummernote() {
    // Initialize Summernote for edit modal when it opens
    $('#editBlogModal').on('shown.bs.modal', function () {
        $('#editBlogContent').summernote({
            placeholder: 'Write blog content here...',
            tabsize: 2,
            height: 200,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['fontname', ['fontname']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture']],
                ['view', ['fullscreen', 'codeview']]
            ]
        });
    });

    // Destroy Summernote when edit modal closes
    $('#editBlogModal').on('hidden.bs.modal', function () {
        if ($('#editBlogContent').summernote('isInitialized')) {
            $('#editBlogContent').summernote('destroy');
        }
    });
}

// Wait for page to load
document.addEventListener('DOMContentLoaded', function() {
    console.log('Blog Drafts page loaded');
    
    // Initialize Summernote
    initializeSummernote();
    
    // Add click events to all buttons
    setupButtonListeners();
});

function setupButtonListeners() {
    // View buttons - show in modal
    document.querySelectorAll('.view-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const blogId = this.getAttribute('data-blog-id');
            console.log('View clicked:', blogId);
            fetchBlogData(blogId, 'view');
        });
    });
    
    // Edit buttons - FIXED: Show edit modal
    document.querySelectorAll('.edit-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const blogId = this.getAttribute('data-blog-id');
            console.log('Edit clicked:', blogId);
            
            // Fetch blog data for editing
            fetch('/admin/blogs/' + blogId, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(blogData => {
                populateEditModal(blogData);
                showModal('editBlogModal');
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error loading blog for editing');
            });
        });
    });
    
    // Publish buttons
    document.querySelectorAll('.publish-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const blogId = this.getAttribute('data-blog-id');
            console.log('Publish clicked:', blogId);
            publishBlog(blogId);
        });
    });
    
    // Delete buttons
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const blogId = this.getAttribute('data-blog-id');
            console.log('Delete clicked:', blogId);
            deleteBlog(blogId);
        });
    });
}

// Fetch blog data
function fetchBlogData(blogId, action) {
    fetch('/admin/blogs/' + blogId, {
        method: 'GET',
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (action === 'view') {
            populateViewModal(data);
            showModal('viewBlogModal');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error loading blog data');
    });
}

// Populate view modal with data
function populateViewModal(blog) {
    document.getElementById('viewBlogId').textContent = blog.id;
    document.getElementById('viewBlogTitle').textContent = blog.title;
    document.getElementById('viewBlogCategory').textContent = blog.category;
    document.getElementById('viewBlogSubcategory').textContent = blog.subcategory;
    document.getElementById('viewBlogAuthorName').textContent = blog.author_name || 'Not set';
    document.getElementById('viewBlogProfessionalTitle').textContent = blog.professional_title || 'Not set';
    document.getElementById('viewBlogStatus').innerHTML = getStatusBadge(blog.status);
    document.getElementById('viewBlogPublishDate').textContent = blog.publish_date ? 
        new Date(blog.publish_date).toLocaleDateString() : 'Not published';
    document.getElementById('viewBlogTags').textContent = blog.tags || 'No tags';
    document.getElementById('viewBlogExcerpt').textContent = blog.excerpt;
    
    // For Summernote HTML content, use innerHTML
    const contentElement = document.getElementById('viewBlogContent');
    contentElement.innerHTML = blog.content || 'No content';
    
    document.getElementById('viewBlogCreatedAt').textContent = blog.created_at ? 
        new Date(blog.created_at).toLocaleDateString() : 'N/A';
    
    // Handle images
    const imagesContainer = document.getElementById('viewBlogImages');
    imagesContainer.innerHTML = '';
    
    if (blog.images && blog.images.length > 0) {
        blog.images.forEach(image => {
            const imgDiv = document.createElement('div');
            imgDiv.className = 'text-center me-2 mb-2';
            imgDiv.innerHTML = `
                <img src="/storage/${image.path}" class="img-thumbnail" style="width:100px;height:100px;object-fit:cover;">
                <div class="small text-muted mt-1">${image.path.split('/').pop()}</div>
            `;
            imagesContainer.appendChild(imgDiv);
        });
    } else {
        imagesContainer.innerHTML = '<span class="text-muted">No images</span>';
    }

    // Display author image
const authorImageContainer = document.getElementById('viewBlogAuthorImage');
authorImageContainer.innerHTML = '';
if (blog.author_image && blog.author_image.path) {
    const imgElement = document.createElement('img');
    imgElement.src = `/storage/${blog.author_image.path}`;
    imgElement.className = 'rounded';
    imgElement.style = 'width:80px;height:80px;object-fit:cover;border:1px solid #ddd;';
    imgElement.alt = 'Author Image';
    authorImageContainer.appendChild(imgElement);
} else {
    authorImageContainer.innerHTML = '<span class="text-muted">No author image</span>';
}
}

// Populate edit modal with data - UPDATED FOR SUMMERNOTE

function populateEditModal(blog) {
    console.log('Populating edit modal with:', blog);
    
    // Set the blog ID
    document.getElementById('editBlogId').value = blog.id;
    
    // Fill form fields
    document.getElementById('editBlogTitle').value = blog.title || '';
    document.getElementById('editBlogExcerpt').value = blog.excerpt || '';
    document.getElementById('editBlogTags').value = blog.tags || '';
    document.getElementById('editAuthorName').value = blog.author_name || '';
    document.getElementById('editProfessionalTitle').value = blog.professional_title || '';
    document.getElementById('editBlogStatus').value = blog.status || 'draft';
    
    // Set publish date
    if (blog.publish_date) {
        const date = new Date(blog.publish_date);
        const formattedDate = date.toISOString().split('T')[0];
        document.getElementById('editPublishDate').value = formattedDate;
    } else {
        document.getElementById('editPublishDate').value = '';
    }
    
    // Set category and subcategory - NO WAIT NEEDED
if (blog.category) {
    document.getElementById('editBlogCategory').value = blog.category;
    console.log('Setting category to:', blog.category);
}
if (blog.subcategory) {
    document.getElementById('editBlogSubcategory').value = blog.subcategory;
    console.log('Setting subcategory to:', blog.subcategory);
}
    
    // Handle images
    const imagesContainer = document.getElementById('editCurrentImages');
    imagesContainer.innerHTML = '';
    
    if (blog.images && blog.images.length > 0) {
        blog.images.forEach(image => {
            const imgDiv = document.createElement('div');
            imgDiv.className = 'position-relative d-inline-block me-2 mb-2';
            imgDiv.innerHTML = `
                <img src="/storage/${image.path}" class="img-thumbnail" style="width:80px;height:80px;object-fit:cover;">
                <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0" 
                        onclick="removeImage(${image.id}, this)" style="padding: 2px 5px; font-size: 10px;">
                    <i class="bi bi-x"></i>
                </button>
            `;
            imagesContainer.appendChild(imgDiv);
        });
    } else {
        imagesContainer.innerHTML = '<span class="text-muted">No images</span>';
    }

    // Display author image
    const authorImageContainer = document.getElementById('editCurrentAuthorImage');
    authorImageContainer.innerHTML = '';
    if (blog.author_image && blog.author_image.path) {
        authorImageContainer.innerHTML = `
            <img src="/storage/${blog.author_image.path}" class="img-thumbnail" style="width:80px;height:80px;object-fit:cover;">
            <div class="small text-muted mt-1">Current author image</div>
        `;
    } else {
        authorImageContainer.innerHTML = '<span class="text-muted">No author image uploaded</span>';
    }

    

    // SIMPLE FIX: Set content directly in textarea
    document.getElementById('editBlogContent').value = blog.content || '';
}

// SIMPLE Summernote initialization
$(document).ready(function() {
    // When edit modal opens
    $('#editBlogModal').on('shown.bs.modal', function() {
        // Get content from textarea BEFORE initializing Summernote
        const content = document.getElementById('editBlogContent').value;
        
        // Initialize Summernote
        $('#editBlogContent').summernote({
            height: 200,
            toolbar: [
                ['style', ['bold', 'italic', 'underline']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link', 'picture']]
            ]
        });
        
        // Set the content AFTER initializing
        if (content) {
            $('#editBlogContent').summernote('code', content);
        }
    });

    // Clean up when modal closes
    $('#editBlogModal').on('hidden.bs.modal', function() {
        if ($('#editBlogContent').summernote('isInitialized')) {
            $('#editBlogContent').summernote('destroy');
        }
    });
});

// Function to remove image from edit
function removeImage(imageId, button) {
    if (confirm('Remove this image?')) {
        const imgDiv = button.closest('div');
        imgDiv.style.opacity = '0.3';
        imgDiv.style.pointerEvents = 'none';
        
        // Add hidden input to track removed images
        const removedInput = document.createElement('input');
        removedInput.type = 'hidden';
        removedInput.name = 'removed_images[]';
        removedInput.value = imageId;
        removedInput.className = 'removed-image';
        document.getElementById('editBlogForm').appendChild(removedInput);
    }
}

// Update blog function - UPDATED FOR SUMMERNOTE
function updateBlog() {
    const blogId = document.getElementById('editBlogId').value;
    const form = document.getElementById('editBlogForm');
    
    // Get Summernote content
    let summernoteContent = '';
    if ($('#editBlogContent').summernote('isInitialized')) {
        summernoteContent = $('#editBlogContent').summernote('code');
    } else {
        summernoteContent = document.getElementById('editBlogContent').value;
    }
    
    // Create FormData
    const formData = new FormData(form);
    formData.set('content', summernoteContent);
    
    // Get removed images
    const removedImages = Array.from(document.querySelectorAll('.removed-image'))
        .map(input => input.value)
        .filter(id => id);
    
    if (removedImages.length > 0) {
        formData.append('removed_images', removedImages.join(','));
    }
    
    // Get CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    // Show loading
    const updateButton = document.querySelector('#editBlogModal .btn-primary');
    const originalText = updateButton.textContent;
    updateButton.innerHTML = '<i class="bi bi-arrow-repeat spinner"></i> Updating...';
    updateButton.disabled = true;
    
    fetch('/admin/blogs/' + blogId, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Blog updated successfully!');
            // Close modal
            const modalElement = document.getElementById('editBlogModal');
            const modal = bootstrap.Modal.getInstance(modalElement);
            modal.hide();
            // Reload page to see changes
            setTimeout(() => location.reload(), 500);
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error updating blog');
    })
    .finally(() => {
        updateButton.innerHTML = originalText;
        updateButton.disabled = false;
    });
}

// Get status badge HTML
function getStatusBadge(status) {
    const statusClass = {
        'draft': 'bg-secondary',
        'published': 'bg-success',
        'pending': 'bg-warning',
        'scheduled': 'bg-info'
    }[status] || 'bg-secondary';
    
    return `<span class="badge ${statusClass}">${status}</span>`;
}

// Show modal
function showModal(modalId) {
    const modalElement = document.getElementById(modalId);
    const modal = new bootstrap.Modal(modalElement);
    modal.show();
}

// Publish Blog Function
function publishBlog(blogId) {
    if (confirm('Publish this blog?\nThis will move it from drafts to published.')) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        fetch('/admin/blogs/' + blogId + '/publish', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                _method: 'PUT'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Blog published successfully!');
                // Remove the row
                const row = document.querySelector(`[data-blog-id="${blogId}"]`).closest('tr');
                row.style.display = 'none';
                updateCount();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error publishing blog');
        });
    }
}

// Delete Blog Function
function deleteBlog(blogId) {
    if (confirm('Move this blog to bin?')) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        fetch('/admin/blogs/' + blogId, {
            method: 'POST',
            headers: {
                'X-CSRF-Token': csrfToken,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                _method: 'DELETE'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Blog moved to bin!');
                // Remove the row
                const row = document.querySelector(`[data-blog-id="${blogId}"]`).closest('tr');
                row.style.display = 'none';
                updateCount();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error deleting blog');
        });
    }
}

// Update showing count
function updateCount() {
    const visibleRows = Array.from(document.querySelectorAll('tbody tr'))
        .filter(row => row.style.display !== 'none');
    const rowCount = visibleRows.length;
    const countElement = document.querySelector('.text-muted');
    if (countElement) {
        countElement.textContent = `Showing ${rowCount} of ${rowCount} drafts`;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchDrafts');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#draftsTableBody tr');
            
            rows.forEach(row => {
                const rowText = row.textContent.toLowerCase();
                row.style.display = rowText.includes(searchTerm) ? '' : 'none';
            });
            
            updateCount();
        });
    }
});
</script>