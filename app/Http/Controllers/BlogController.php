<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Image;
use App\Models\Comment;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    use SoftDeletes;

    public function index()
    {
        $blogs = Blog::orderBy('created_at', 'asc')->get();
        return view('admin.blog-management', compact('blogs'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'category' => 'required|string',
                'subcategory' => 'required|string',
                'excerpt' => 'required|string',
                'content' => 'required|string',
                'status' => 'required|string',
                'author_name' => 'required|string|max:255', // ADDED
                'professional_title' => 'required|string|max:255', // ADDED
                'images.*' => 'image|mimes:jpg,jpeg,png,gif|max:2048',
                'author_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048', // ADDED
            ]);

            // Create blog record with new fields
            $blog = Blog::create([
                'title' => $request->title,
                'category' => $request->category,
                'subcategory' => $request->subcategory,
                'excerpt' => $request->excerpt,
                'content' => $request->content,
                'status' => $request->status,
                'publish_date' => $request->publish_date,
                'tags' => $request->tags,
                'author_name' => $request->author_name, // ADDED
                'professional_title' => $request->professional_title, // ADDED
            ]);

            // Save author image
            if ($request->hasFile('author_image')) {
                $authorImage = $request->file('author_image');
                $authorPath = $authorImage->store('blogs/authors', 'public');
                
                Image::create([
                    'path' => $authorPath,
                    'type' => 'author', // Changed from 'blog' to 'author'
                    'related_id' => $blog->id,
                    'related_table' => 'blog',
                ]);
            }

            // Save blog images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('blogs', 'public');
                    Image::create([
                        'path' => $path,
                        'type' => 'blog',
                        'related_id' => $blog->id,
                        'related_table' => 'blog',
                    ]);
                }
            }

            return response()->json([
                'success' => true, 
                'blog_id' => $blog->id,
                'message' => 'Blog created successfully!'
            ]);

        } catch (\Exception $e) {
            Log::error('Blog creation error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error creating blog: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $blog = Blog::withTrashed()->with(['images' => function($query) {
            $query->orderBy('type', 'asc');
        }])->find($id);
        
        if (!$blog) {
            return response()->json([
                'error' => 'Blog not found'
            ], 404);
        }
        
        // Separate author image from blog images
        $authorImage = $blog->images->where('type', 'author')->first();
        $blogImages = $blog->images->where('type', 'blog')->values()->all();
        
        return response()->json([
            'id' => $blog->id,
            'title' => $blog->title,
            'category' => $blog->category,
            'subcategory' => $blog->subcategory,
            'excerpt' => $blog->excerpt,
            'content' => $blog->content,
            'status' => $blog->status,
            'publish_date' => $blog->publish_date,
            'tags' => $blog->tags,
            'author_name' => $blog->author_name, // ADDED
            'professional_title' => $blog->professional_title, // ADDED
            'created_at' => $blog->created_at,
            'updated_at' => $blog->updated_at,
            'author_image' => $authorImage, // ADDED
            'images' => $blogImages, // Blog images only
        ]);
    }

    public function edit($id)
    {
        $blog = Blog::with(['images' => function($query) {
            $query->orderBy('type', 'asc');
        }])->findOrFail($id);
        
        // Separate author image from blog images
        $authorImage = $blog->images->where('type', 'author')->first();
        $blogImages = $blog->images->where('type', 'blog')->values()->all();
        
        return response()->json([
            'id' => $blog->id,
            'title' => $blog->title,
            'category' => $blog->category,
            'subcategory' => $blog->subcategory,
            'excerpt' => $blog->excerpt,
            'content' => $blog->content,
            'status' => $blog->status,
            'publish_date' => $blog->publish_date,
            'tags' => $blog->tags,
            'author_name' => $blog->author_name, // ADDED
            'professional_title' => $blog->professional_title, // ADDED
            'author_image' => $authorImage, // ADDED
            'images' => $blogImages, // Blog images only
        ]);
    }

    public function update(Request $request, $id)
    {
        try {
            \Log::info('=== UPDATE REQUEST DATA ===');
            \Log::info('All input:', $request->all());
            
            // Validate with new fields
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'category' => 'required|string',
                'subcategory' => 'required|string',
                'excerpt' => 'required|string',
                'content' => 'required|string',
                'status' => 'required|string',
                'author_name' => 'required|string|max:255', // ADDED
                'professional_title' => 'required|string|max:255', // ADDED
                'new_images.*' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
                'author_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048', // ADDED
            ]);

            $blog = Blog::findOrFail($id);
            
            // Update blog data including new fields
            $blog->update([
                'title' => $validated['title'],
                'category' => $validated['category'],
                'subcategory' => $validated['subcategory'],
                'excerpt' => $validated['excerpt'],
                'content' => $validated['content'],
                'status' => $validated['status'],
                'publish_date' => $request->input('publish_date'),
                'tags' => $request->input('tags'),
                'author_name' => $validated['author_name'], // ADDED
                'professional_title' => $validated['professional_title'], // ADDED
            ]);

            // Handle author image update
            if ($request->hasFile('author_image')) {
                // Delete existing author image if exists
                $existingAuthorImage = $blog->images()->where('type', 'author')->first();
                if ($existingAuthorImage) {
                    // Delete file from storage
                    Storage::disk('public')->delete($existingAuthorImage->path);
                    // Delete record from database
                    $existingAuthorImage->delete();
                }
                
                // Save new author image
                $authorImage = $request->file('author_image');
                $authorPath = $authorImage->store('blogs/authors', 'public');
                
                Image::create([
                    'path' => $authorPath,
                    'type' => 'author',
                    'related_id' => $blog->id,
                    'related_table' => 'blog',
                ]);
            }

            // Handle removed blog images
            if ($request->has('removed_images') && !empty($request->removed_images)) {
                $removedImageIds = explode(',', $request->removed_images);
                $removedImageIds = array_filter($removedImageIds);
                
                if (!empty($removedImageIds)) {
                    $imagesToDelete = Image::whereIn('id', $removedImageIds)->get();
                    
                    foreach ($imagesToDelete as $image) {
                        // Delete file from storage
                        Storage::disk('public')->delete($image->path);
                        // Delete record from database
                        $image->delete();
                    }
                }
            }

            // Handle new blog images
            if ($request->hasFile('new_images')) {
                foreach ($request->file('new_images') as $image) {
                    if ($image->isValid() && $image->getSize() > 0) {
                        $path = $image->store('blogs', 'public');
                        Image::create([
                            'path' => $path,
                            'type' => 'blog',
                            'related_id' => $blog->id,
                            'related_table' => 'blog',
                        ]);
                    }
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Blog updated successfully!'
            ]);

        } catch (\Exception $e) {
            \Log::error('Blog update error: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Error updating blog: ' . $e->getMessage()
            ], 500);
        }
    }

    public function draftBlogs()
    {
        $draftBlogs = Blog::where('status', 'Draft')->get();
        return view('admin.blog_drafts', compact('draftBlogs'));
    }

    public function publish(Blog $blog)
    {
        try {
            // Update status to Published
            $blog->update([
                'status' => 'Published',
                'publish_date' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Blog published successfully!'
            ]);

        } catch (\Exception $e) {
            \Log::error('Blog publish error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error publishing blog: ' . $e->getMessage()
            ], 500);
        }
    }

    public function bin()
    {
        $deletedBlogs = Blog::onlyTrashed()->orderBy('deleted_at', 'desc')->get();
        return view('admin.deleted-posts', compact('deletedBlogs'));
    }

    public function restore($id)
    {
        try {
            $blog = Blog::onlyTrashed()->findOrFail($id);
            $blog->restore();
            
            return response()->json([
                'success' => true,
                'message' => 'Blog restored successfully!'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Blog restore error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error restoring blog: ' . $e->getMessage()
            ], 500);
        }
    }

    public function forceDelete($id)
    {
        try {
            $blog = Blog::onlyTrashed()->findOrFail($id);
            
            // Delete associated images and their files
            foreach ($blog->images as $image) {
                Storage::disk('public')->delete($image->path);
                $image->delete();
            }
            
            $blog->forceDelete();
            
            return response()->json([
                'success' => true,
                'message' => 'Blog permanently deleted!'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Blog force delete error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error deleting blog: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Blog $blog)
    {
        try {
            $blog->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Blog moved to bin successfully!'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting blog: ' . $e->getMessage()
            ], 500);
        }
    }

    public function emptyBin()
    {
        try {
            $deletedBlogs = Blog::onlyTrashed()->get();
            $count = $deletedBlogs->count();
            
            if ($count === 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'Bin is already empty!'
                ]);
            }
            
            foreach ($deletedBlogs as $blog) {
                // Delete associated images and their files
                foreach ($blog->images as $image) {
                    Storage::disk('public')->delete($image->path);
                    $image->delete();
                }
                $blog->forceDelete();
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Bin emptied successfully! ' . $count . ' blogs permanently deleted.',
                'count' => $count
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Empty bin error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error emptying bin: ' . $e->getMessage()
            ], 500);
        }
    }

     //---------------------------------------------------------------------- Frontend -------------------------------------------------------//
 public function frontendIndex()
    {
    // Get published blogs
    $blogs = Blog::with(['images'])  
        ->where('status', 'published')
        ->orderBy('publish_date', 'desc')
        ->paginate(4);
    
    // Get featured blog (first one or latest)
    $featuredBlog = Blog::with(['images'])
        ->where('status', 'published')
        ->orderBy('publish_date', 'desc')
        ->first();
    
    return view('frontend.blog_page', [
        'blogs' => $blogs,  // Pass as 'blogs' (what view expects)
        'featuredBlog' => $featuredBlog
    ]);
    }

  //FRONTEND: Show single blog detail
 
public function frontendShow($id)
{
    // Get the published blog with all images
    $blog = Blog::with(['images' => function($query) {
        $query->orderBy('type', 'asc');
    }, 'comments']) 
        ->where('status', 'published') // Only if published
        ->findOrFail($id);
    
    // Get related posts (other published blogs in same category, excluding current)
    $relatedBlogs = Blog::with(['images' => function($query) {
            $query->where('type', 'blog');
        }])
        ->where('status', 'published')
        ->where('category', $blog->category)
        ->where('id', '!=', $blog->id)
        ->orderBy('publish_date', 'desc')
        ->limit(3)
        ->get();
    
    // Get all categories for sidebar
    $categories = Blog::where('status', 'published')
        ->select('category')
        ->distinct()
        ->pluck('category');
    
    // Get popular posts (most recent published blogs, excluding current)
    $popularBlogs = Blog::with(['images' => function($query) {
            $query->where('type', 'blog');
        }])
        ->where('status', 'published')
        ->where('id', '!=', $blog->id) // Exclude current post
        ->orderBy('publish_date', 'desc')
        ->limit(3)
        ->get();
    
    return view('frontend.blog_post_detail', [
        'blog' => $blog,
        'relatedBlogs' => $relatedBlogs,
        'categories' => $categories,
        'popularBlogs' => $popularBlogs
    ]);
}

public function storeComment(Request $request, $id)
{
    $request->validate([
        'name' => 'required|max:255',
        'email' => 'required|email',
        'comment' => 'required',
    ]);
    
    $blog = Blog::findOrFail($id);
    
    $comment = new Comment();
    $comment->blog_id = $blog->id;
    $comment->name = $request->name;
    $comment->email = $request->email;
    $comment->comment = $request->comment;
    $comment->save();
    
    return response()->json([
        'success' => true,
        'comment' => [
            'name' => $comment->name,
            'comment' => $comment->comment,
            'created_at' => $comment->created_at->format('M d, Y')
        ]
    ]);
}
}