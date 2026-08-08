@extends('layouts.admin')

@section('title', 'Deleted Posts')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title">Deleted Posts</h2>
    <button class="btn btn-danger" onclick="emptyBin()">
        <i class="bi bi-trash"></i> Empty Bin
    </button>
</div>

{{-- Search --}}
<div class="card mb-3">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-12">
                <div class="input-group">
                    <input type="text" class="form-control" id="searchDeleted" placeholder="Search deleted posts...">
                    <button class="btn btn-outline-secondary" type="button">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Deleted Posts Table --}}
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Blog Title</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Deleted Date</th>
                        <th>Original Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="deletedTableBody">
                    @foreach($deletedBlogs as $blog)
                    <tr>
                        <td data-label="Post Title">
                            <strong>{{ $blog->title }}</strong><br>
                            <small class="text-muted">{{ $blog->category }}</small>
                        </td>
                        <td data-label="Type">
                            @if($blog->status == 'Published')
                                <span class="badge badge-sell">Published</span>
                            @else
                                <span class="badge badge-buy">Draft</span>
                            @endif
                        </td>
                        <td data-label="Category">{{ $blog->category }}</td>
                        <td data-label="Deleted Date">
                            {{ $blog->deleted_at->format('m/d/Y') }}
                        </td>
                        <td data-label="Original Date">
                            {{ $blog->created_at->format('m/d/Y') }}
                        </td>
                        <td data-label="Actions">
                            <button class="btn btn-sm btn-outline-secondary view-btn" 
                                    data-blog-id="{{ $blog->id }}" title="View">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-success restore-btn" 
                                    data-blog-id="{{ $blog->id }}" title="Restore">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger delete-permanent-btn" 
                                    data-blog-id="{{ $blog->id }}" title="Delete Permanently">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-between align-items-center mt-3">
            <small class="text-muted">Showing {{ $deletedBlogs->count() }} of {{ $deletedBlogs->count() }} deleted posts</small>
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-outline-secondary btn-sm">Previous</button>
                <button type="button" class="btn btn-outline-secondary btn-sm">Next</button>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // View button - show modal
    document.querySelectorAll('.view-btn').forEach(button => {
        button.addEventListener('click', function() {
            const blogId = this.getAttribute('data-blog-id');
            
            fetch(`/admin/blogs/${blogId}`)
                .then(response => response.json())
                .then(blog => {
                    // Populate modal with data
                    document.getElementById('viewBlogId').textContent = blog.id;
                    document.getElementById('viewBlogTitle').textContent = blog.title;
                    document.getElementById('viewBlogCategory').textContent = blog.category;
                    document.getElementById('viewBlogSubcategory').textContent = blog.subcategory;
                    document.getElementById('viewBlogAuthorName').textContent = blog.author_name || 'Not set';
                    document.getElementById('viewBlogProfessionalTitle').textContent = blog.professional_title || 'Not set';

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
                    
                    // Status badge
                    const statusBadge = document.getElementById('viewBlogStatus');
                    statusBadge.textContent = blog.status;
                    statusBadge.className = 'badge ' + 
                        (blog.status === 'Published' ? 'bg-success' : 
                         blog.status === 'Draft' ? 'bg-warning' : 
                         blog.status === 'Scheduled' ? 'bg-info' : 'bg-secondary');
                    
                    // Format dates
                    document.getElementById('viewBlogPublishDate').textContent = 
                        blog.publish_date ? new Date(blog.publish_date).toLocaleDateString() : 'Not published';
                    document.getElementById('viewBlogCreatedAt').textContent = 
                        blog.created_at ? new Date(blog.created_at).toLocaleDateString() : 'N/A';
                    
                    // Other fields
                    document.getElementById('viewBlogTags').textContent = blog.tags || 'No tags';
                    document.getElementById('viewBlogExcerpt').textContent = blog.excerpt;
                    document.getElementById('viewBlogContent').textContent = blog.content;
                    
                    // Handle images
                    const imagesContainer = document.getElementById('viewBlogImages');
                    imagesContainer.innerHTML = '';
                    
                    if (blog.images && blog.images.length > 0) {
                        blog.images.forEach(image => {
                            const imgDiv = document.createElement('div');
                            imgDiv.className = 'text-center';
                            imgDiv.innerHTML = `
                                <img src="/storage/${image.path}" 
                                     class="img-thumbnail" 
                                     style="width: 100px; height: 100px; object-fit: cover;"
                                     alt="Blog Image">
                                <div class="small text-muted mt-1">${image.path.split('/').pop()}</div>
                            `;
                            imagesContainer.appendChild(imgDiv);
                        });
                    } else {
                        imagesContainer.innerHTML = '<span class="text-muted">No images</span>';
                    }
                    
                    // Show modal
                    const viewModal = new bootstrap.Modal(document.getElementById('viewBlogModal'));
                    viewModal.show();
                })
                .catch(error => {
                    console.error('Error fetching blog:', error);
                    alert('Error loading blog details');
                });
        });
    });
    
    // Restore button
    document.querySelectorAll('.restore-btn').forEach(button => {
        button.addEventListener('click', function() {
            const blogId = this.getAttribute('data-blog-id');
            restoreBlog(blogId, this);
        });
    });
    
    // Permanent delete button
    document.querySelectorAll('.delete-permanent-btn').forEach(button => {
        button.addEventListener('click', function() {
            const blogId = this.getAttribute('data-blog-id');
            deletePermanent(blogId, this);
        });
    });
    
    // Search functionality
    document.getElementById('searchDeleted').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('#deletedTableBody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });
});

function restoreBlog(blogId, button) {
    if (confirm('Restore this blog?')) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        
        fetch('/admin/blogs/' + blogId + '/restore', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Blog restored successfully!');
                // Remove row from table
                button.closest('tr').remove();
                updateCount();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error restoring blog');
        });
    }
}

function deletePermanent(blogId, button) {
    if (confirm('Permanently delete this blog?\nThis action cannot be undone!')) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        
        fetch('/admin/blogs/' + blogId + '/force-delete', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({_method: 'DELETE'})
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Blog permanently deleted!');
                // Remove row from table
                button.closest('tr').remove();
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

function emptyBin() {
    if (confirm('⚠️ EMPTY THE ENTIRE BIN? ⚠️\n\nThis will PERMANENTLY DELETE ALL deleted posts!\nThis action cannot be undone!\n\nAre you absolutely sure?')) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // Show loading
        const originalText = document.querySelector('.btn-danger i').parentNode.innerHTML;
        document.querySelector('.btn-danger').innerHTML = '<i class="bi bi-hourglass-split"></i> Emptying...';
        document.querySelector('.btn-danger').disabled = true;
        
        fetch('/admin/blogs/empty-bin', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                alert('✅ ' + data.message);
                
                // Clear the table completely
                const tableBody = document.getElementById('deletedTableBody');
                tableBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">The bin is empty</td></tr>';
                
                // Update count
                updateCount();
                
            } else {
                alert('❌ Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('❌ Error emptying bin. Please check console for details.');
        })
        .finally(() => {
            // Restore button
            document.querySelector('.btn-danger').innerHTML = originalText;
            document.querySelector('.btn-danger').disabled = false;
        });
    }
}

function updateCount() {
    const rows = document.querySelectorAll('#deletedTableBody tr:not(.empty-message)');
    const visibleRows = Array.from(rows).filter(row => row.style.display !== 'none');
    const countElement = document.querySelector('.text-muted');
    const binCountBadge = document.getElementById('binCount');
    
    if (countElement) {
        countElement.textContent = `Showing ${visibleRows.length} of ${rows.length} deleted posts`;
    }
    
    if (binCountBadge) {
        binCountBadge.textContent = rows.length;
        
        // Hide badge if count is 0
        if (rows.length === 0) {
            binCountBadge.style.display = 'none';
        } else {
            binCountBadge.style.display = 'inline-block';
        }
    }
}

</script>
@push('styles')
<link rel="stylesheet" href="{{ asset('admin/css/styles.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('admin/js/script.js') }}"></script>
@endpush
