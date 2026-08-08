@extends('layouts.admin')

@section('title', 'Blog Management - Admin Panel')

@section('content')

<!-- Add Summernote CSS and JS directly here -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title">Blog Management</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createBlogModal">
        <i class="bi bi-plus-circle me-2"></i>Create New Blog
    </button>
</div>

<!-- Search and Filter -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" class="form-control" placeholder="Search blogs..." id="searchBlogs">
                </div>
            </div>
            <div class="col-md-6">
                <select class="form-select" id="filterStatus">
                    <option value="">All Blog</option>
                    <option value="published">Published</option>
                    <option value="draft">Draft</option>
                    <option value="scheduled">Scheduled</option>
                </select>
            </div>
        </div>
    </div>
</div>

<!-- Blog Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Blog Title</th>
                        <th>Category</th>
                        <th>Author Name</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="blogTableBody">
                    @foreach($blogs as $blog)
                    <tr>
                        <td data-label="Blog Title">{{ $blog->title }}</td>
                        <td data-label="Category">{{ $blog->category }}</td>
                         <td data-label="Author Name">{{ $blog->author_name  }}</td>
                        <td data-label="Date">{{ $blog->created_at->format('m/d/Y') }}</td>
                        <td data-label="Status">
                            @if($blog->status == 'published')
                                <span class="badge badge-approved">Published</span>
                            @elseif($blog->status == 'draft')
                                <span class="badge badge-pending">Draft</span>
                            @else
                                <span class="badge badge-warning">Scheduled</span>
                            @endif
                        </td>
                        <td data-label="Actions">
                            <button class="btn btn-sm btn-link text-primary" onclick="viewBlog({{ $blog->id }})" title="View">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-link text-info" onclick="editBlog({{ $blog->id }})" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-link text-danger" onclick="deleteBlog({{ $blog->id }})" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        <div class="d-flex justify-content-between align-items-center">
            <p class="text-muted mb-0">Showing 5 of 10 blogs</p>
            <nav>
                <ul class="pagination mb-0">
                    <li class="page-item disabled">
                        <a class="page-link" href="#">Previous</a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<!-- Create New Blog Modal -->
<div class="modal fade" id="createBlogModal" tabindex="-1" aria-labelledby="createBlogModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createBlogModalLabel">Create New Blog</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="createBlogForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="blogTitle" class="form-label">Blog Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" id="blogTitle" placeholder="Enter blog title" required>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="blogCategory" class="form-label">Category <span class="text-danger">*</span></label>
                            <select class="form-select" name="category" id="blogCategory" required>
                                <option value="">Select category</option>
                                <option value="Finance">Finance</option>
                                <option value="Real-Estate">Real Estate</option>
                                <option value="Technology">Technology</option>
                                <option value="Business">Business</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="blogSubcategory" class="form-label">Subcategory <span class="text-danger">*</span></label>
                            <select class="form-select" name="subcategory" id="blogSubcategory" required>
                                <option value="">Select subcategory</option>
                                <option value="Investment">Investment</option>
                                <option value="Loans">Loans</option>
                                <option value="Insurance">Insurance</option>
                            </select>
                        </div>
                    </div>

                    
                    

                    <div class="mb-3">
                        <label for="blogExcerpt" class="form-label">Excerpt <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="excerpt" id="blogExcerpt" rows="2" placeholder="Brief describe your post" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="blogContent" class="form-label">Content <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="content" id="blogContent" placeholder="Write blog content here..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="featuredImage" class="form-label">Featured Image <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="featuredImageText" placeholder="Upload from device" readonly>
                            <label class="btn btn-secondary" for="featuredImage">Choose file</label>
                            <input type="file" class="d-none" name="images[]" id="featuredImage" accept="image/*">
                        </div>
                    </div>

                    <div class="mb-3">
                        <button type="button" class="btn btn-link text-decoration-none p-0" id="addAnotherImage">
                            <i class="bi bi-plus-circle me-1"></i>Add Another Image
                        </button>
                        <div id="additionalImagesContainer" class="mt-2"></div>
                    </div>

                    <div class="mb-3">
                        <label for="blogTags" class="form-label">Tags</label>
                        <input type="text" class="form-control" name="tags" id="blogTags" placeholder="Enter tags separated by commas">
                    </div>


                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="authorName" class="form-label">Author Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="author_name" id="authorName" placeholder="Enter author name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="professionalTitle" class="form-label">Professional Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="professional_title" id="professionalTitle" placeholder="e.g., Auto Finance Expert" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="authorImage" class="form-label">Author Image</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="authorImageText" placeholder="Upload from device" readonly>
                            <label class="btn btn-secondary" for="authorImage">Choose file</label>
                            <input type="file" class="d-none" name="author_image" id="authorImage" accept="image/*">
                        </div>
                        <small class="text-muted">Optional: Upload author profile picture</small>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="blogStatus" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" name="status" id="blogStatus" required>
                                <option value="">Select status</option>
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                                <option value="scheduled">Scheduled</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="publishDate" class="form-label">Publish Date</label>
                            <input type="date" class="form-control" name="publish_date" id="publishDate">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="createBlog()">Create Blog</button>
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
                <!-- NEW AUTHOR FIELDS IN VIEW -->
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
                        <div id="viewAuthorImage" class="d-flex flex-wrap gap-2"></div>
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
                                <option value="Investment">Investment</option>
                                <option value="Loans">Loans</option>
                                <option value="Insurance">Insurance</option>
                            </select>
                        </div>
                    </div>

                    <!-- NEW AUTHOR FIELDS IN EDIT -->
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

                    <div class="mb-3">
                        <label for="editBlogExcerpt" class="form-label">Excerpt</label>
                        <textarea class="form-control" name="excerpt" id="editBlogExcerpt" rows="2" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="editBlogContent" class="form-label">Content</label>
                        <textarea class="form-control" name="content" id="editBlogContent" required></textarea>
                    </div>

                    <!-- IMAGES SECTION -->
                    <div class="mb-3">
                        <label class="form-label">Current Blog Images</label>
                        <div id="editCurrentImages" class="d-flex flex-wrap gap-2 mb-3"></div>
                        
                        <label class="form-label">Add New Blog Images</label>
                        <input type="file" class="form-control" name="new_images[]" multiple accept="image/*">
                        <small class="text-muted">Select new images to add (optional)</small>
                    </div>

                    <div class="mb-3">
                        <label for="editBlogTags" class="form-label">Tags</label>
                        <input type="text" class="form-control" name="tags" id="editBlogTags" placeholder="Enter tags separated by commas">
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

@push('scripts')

<script src="{{ asset('assests/js/script.js') }}"></script>
<script src="{{ asset('admin/js/script.js') }}"></script>
<script>
    // Handle featured image file selection
    document.getElementById('featuredImage').addEventListener('change', function(e) {
        const fileName = e.target.files[0]?.name || 'Upload from device';
        document.getElementById('featuredImageText').value = fileName;
    });


function initSummernote() {
    // Initialize for create modal when it opens
    $('#createBlogModal').on('shown.bs.modal', function () {
        $('#blogContent').summernote({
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

    // Initialize for edit modal when it opens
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

    // Destroy summernote when modals close to prevent conflicts
    $('#createBlogModal').on('hidden.bs.modal', function () {
        if ($('#blogContent').summernote('isInitialized')) {
            $('#blogContent').summernote('destroy');
        }
    });

    $('#editBlogModal').on('hidden.bs.modal', function () {
        if ($('#editBlogContent').summernote('isInitialized')) {
            $('#editBlogContent').summernote('destroy');
        }
    });
}

// Initialize when document is ready
$(document).ready(function() {
    initSummernote();
});

// Handle featured image file selection
document.getElementById('featuredImage')?.addEventListener('change', function(e) {
    const fileName = e.target.files[0]?.name || 'Upload from device';
    document.getElementById('featuredImageText').value = fileName;
});

// Handle author image file selection
document.getElementById('authorImage')?.addEventListener('change', function(e) {
    const fileName = e.target.files[0]?.name || 'Upload from device';
    document.getElementById('authorImageText').value = fileName;
});

// Add another image functionality
let imageCount = 0;
document.getElementById('addAnotherImage')?.addEventListener('click', function() {
    imageCount++;
    const container = document.getElementById('additionalImagesContainer');
    const imageDiv = document.createElement('div');
    imageDiv.className = 'input-group mb-2';
    imageDiv.innerHTML = `
        <input type="text" class="form-control" id="additionalImageText${imageCount}" placeholder="Upload from device" readonly>
        <label class="btn btn-secondary" for="additionalImage${imageCount}">Choose file</label>
        <input type="file" class="d-none" name="images[]" id="additionalImage${imageCount}" accept="image/*">
        <button type="button" class="btn btn-danger" onclick="this.parentElement.remove()">
            <i class="bi bi-x"></i>
        </button>
    `;
    container.appendChild(imageDiv);
    
    // Add event listener for the new file input
    document.getElementById(`additionalImage${imageCount}`).addEventListener('change', function(e) {
        const fileName = e.target.files[0]?.name || 'Upload from device';
        document.getElementById(`additionalImageText${imageCount}`).value = fileName;
    });
});

// Create blog function - UPDATED FOR SUMMERNOTE
function createBlog() {
    const form = document.getElementById('createBlogForm');
    
    // Get Summernote content and set it to textarea
    if ($('#blogContent').summernote('isInitialized')) {
        const summernoteContent = $('#blogContent').summernote('code');
        document.getElementById('blogContent').value = summernoteContent;
    }

    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    const formData = new FormData(form);

    fetch('{{ route("blogs.store") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(async response => {
        const data = await response.json();
        
        if (!response.ok) {
            throw new Error(data.message || 'Server error');
        }
        
        return data;
    })
    .then(data => {
        if (data.success) {
            alert('Blog created successfully!');
            bootstrap.Modal.getInstance(document.getElementById('createBlogModal')).hide();
            form.reset();
            // Reset Summernote
            if ($('#blogContent').summernote('isInitialized')) {
                $('#blogContent').summernote('reset');
            }
            document.getElementById('featuredImageText').value = '';
            document.getElementById('authorImageText').value = '';
            document.getElementById('additionalImagesContainer').innerHTML = '';
            imageCount = 0;
            // Reload page to show new blog
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error creating blog: ' + error.message);
    });
}

// View blog function - UPDATED WITH NEW FIELDS
function viewBlog(blogId) {
    fetch(`/admin/blogs/${blogId}`)
        .then(res => res.json())
        .then(blog => {
            // Fill the Bootstrap modal with data
            document.getElementById('viewBlogId').textContent = blog.id;
            document.getElementById('viewBlogTitle').textContent = blog.title;
            document.getElementById('viewBlogCategory').textContent = blog.category;
            document.getElementById('viewBlogSubcategory').textContent = blog.subcategory;
            document.getElementById('viewBlogAuthorName').textContent = blog.author_name || 'Admin';
            document.getElementById('viewBlogProfessionalTitle').textContent = blog.professional_title || '-';
            document.getElementById('viewBlogExcerpt').textContent = blog.excerpt;
            
            // For Summernote content (HTML), use innerHTML instead of textContent
            const contentElement = document.getElementById('viewBlogContent');
            contentElement.innerHTML = blog.content || 'No content';
            
            document.getElementById('viewBlogTags').textContent = blog.tags || 'No tags';
            document.getElementById('viewBlogPublishDate').textContent = blog.publish_date ? new Date(blog.publish_date).toLocaleDateString() : 'Not set';
            document.getElementById('viewBlogCreatedAt').textContent = new Date(blog.created_at).toLocaleDateString();
            
            // Set status badge
            const statusBadge = document.getElementById('viewBlogStatus');
            statusBadge.textContent = blog.status;
            statusBadge.className = 'badge ' + (blog.status === 'published' ? 'bg-success' : 
                                              blog.status === 'draft' ? 'bg-warning' : 
                                              blog.status === 'scheduled' ? 'bg-info' : 'bg-secondary');
            
            // Display author image
            const authorImageContainer = document.getElementById('viewAuthorImage');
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
            
            // Display blog images
            const imagesContainer = document.getElementById('viewBlogImages');
            imagesContainer.innerHTML = '';
            if (blog.images && blog.images.length > 0) {
                blog.images.forEach(img => {
                    const imgElement = document.createElement('img');
                    imgElement.src = `/storage/${img.path}`;
                    imgElement.className = 'rounded';
                    imgElement.style = 'width:80px;height:80px;object-fit:cover;border:1px solid #ddd;margin:2px;';
                    imgElement.alt = 'Blog Image';
                    imagesContainer.appendChild(imgElement);
                });
            } else {
                imagesContainer.innerHTML = '<span class="text-muted">No blog images</span>';
            }
            
            // Show Bootstrap modal
            const viewModal = new bootstrap.Modal(document.getElementById('viewBlogModal'));
            viewModal.show();
        })
        .catch(err => {
            console.error(err);
            alert('Failed to fetch blog data');
        });
}

// Edit blog function - UPDATED WITH NEW FIELDS
function editBlog(blogId) {
    // Reset removed images array
    window.removedImages = [];
    
    fetch(`/admin/blogs/${blogId}`)
        .then(res => res.json())
        .then(blog => {
            console.log('Blog data:', blog);
            
            // Fill form fields
            document.getElementById('editBlogId').value = blog.id;
            document.getElementById('editBlogTitle').value = blog.title || '';
            document.getElementById('editBlogCategory').value = blog.category || '';
            document.getElementById('editBlogSubcategory').value = blog.subcategory || '';
            document.getElementById('editAuthorName').value = blog.author_name || '';
            document.getElementById('editProfessionalTitle').value = blog.professional_title || '';
            document.getElementById('editBlogExcerpt').value = blog.excerpt || '';
            document.getElementById('editBlogTags').value = blog.tags || '';
            document.getElementById('editBlogStatus').value = blog.status || 'draft';
            
            // Fix date format for input[type=date]
            if (blog.publish_date) {
                const date = new Date(blog.publish_date);
                const formattedDate = date.toISOString().split('T')[0];
                document.getElementById('editPublishDate').value = formattedDate;
            } else {
                document.getElementById('editPublishDate').value = '';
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

            // Display current blog images
            const imagesContainer = document.getElementById('editCurrentImages');
            imagesContainer.innerHTML = '';
            
            if (blog.images && blog.images.length > 0) {
                blog.images.forEach(img => {
                    const imageDiv = document.createElement('div');
                    imageDiv.className = 'position-relative d-inline-block';
                    imageDiv.innerHTML = `
                        <img src="/storage/${img.path}" 
                             class="rounded" 
                             style="width:100px;height:100px;object-fit:cover;border:1px solid #ddd;"
                             alt="Blog Image">
                        <button type="button" 
                                class="btn btn-sm btn-danger position-absolute top-0 end-0"
                                onclick="removeImage(${img.id}, this)">
                            &times;
                        </button>
                    `;
                    imagesContainer.appendChild(imageDiv);
                });
            } else {
                imagesContainer.innerHTML = '<p class="text-muted">No blog images</p>';
            }

            // Show modal first
            const editModal = new bootstrap.Modal(document.getElementById('editBlogModal'));
            editModal.show();
            
            // Set Summernote content after modal is shown
            $('#editBlogModal').one('shown.bs.modal', function() {
                setTimeout(() => {
                    $('#editBlogContent').summernote('code', blog.content || '');
                }, 100);
            });
        })
        .catch(err => {
            console.error('Error fetching blog:', err);
            alert('Failed to fetch blog data');
        });
}

// Function to remove image
function removeImage(imageId, button) {
    if (confirm('Are you sure you want to remove this image?')) {
        // Remove from UI
        button.closest('.position-relative').remove();
        
        // Store removed image IDs for server processing
        if (!window.removedImages) {
            window.removedImages = [];
        }
        window.removedImages.push(imageId);
        
        // Update hidden field
        updateRemovedImagesField();
    }
}

// Function to update hidden field with removed image IDs
function updateRemovedImagesField() {
    let removedField = document.getElementById('removedImagesField');
    if (!removedField) {
        removedField = document.createElement('input');
        removedField.type = 'hidden';
        removedField.name = 'removed_images';
        removedField.id = 'removedImagesField';
        document.getElementById('editBlogForm').appendChild(removedField);
    }
    removedField.value = window.removedImages ? window.removedImages.join(',') : '';
}

// Update blog function - UPDATED WITH NEW FIELDS
function updateBlog() {
    const blogId = document.getElementById('editBlogId').value;
    const form = document.getElementById('editBlogForm');
    
    // Get Summernote content and set it to textarea
    let summernoteContent = '';
    if ($('#editBlogContent').summernote('isInitialized')) {
        summernoteContent = $('#editBlogContent').summernote('code');
    } else {
        summernoteContent = document.getElementById('editBlogContent').value;
    }
    
    // Create FormData for sending (supports file uploads)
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
    
    fetch(`/admin/blogs/${blogId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken
        },
        body: formData
    })
    .then(async response => {
        const contentType = response.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            const text = await response.text();
            console.error('Non-JSON response:', text);
            throw new Error('Server returned HTML instead of JSON. Status: ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        console.log('Update response:', data);
        if (data.success) {
            alert('Blog updated successfully!');
            bootstrap.Modal.getInstance(document.getElementById('editBlogModal')).hide();
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(err => {
        console.error('Error:', err);
        alert('Server error: ' + err.message);
    })
    .finally(() => {
        updateButton.innerHTML = originalText;
        updateButton.disabled = false;
    });
}

// Delete blog function
function deleteBlog(blogId) {
    if (confirm('Are you sure you want to delete this blog? It will be moved to the Bin.')) {
        fetch(`/admin/blogs/${blogId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const row = document.querySelector(`button[onclick="deleteBlog(${blogId})"]`).closest('tr');
                row.style.opacity = '0.5';
                setTimeout(() => {
                    row.remove();
                    alert('Blog moved to Bin successfully!');
                }, 300);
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

// Search functionality
document.getElementById('searchBlogs')?.addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('#blogTableBody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});

// Filter by status
document.getElementById('filterStatus')?.addEventListener('change', function(e) {
    const status = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('#blogTableBody tr');
    
    if (status === '') {
        rows.forEach(row => row.style.display = '');
        return;
    }
    
    rows.forEach(row => {
        const badge = row.querySelector('.badge');
        const badgeText = badge?.textContent.toLowerCase() || '';
        row.style.display = badgeText.includes(status) ? '' : 'none';
    });
});
</script>
@endpush