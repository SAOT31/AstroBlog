<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    private function getUploadDisk()
    {
        if (env('AWS_ACCESS_KEY_ID') && env('AWS_SECRET_ACCESS_KEY') && env('AWS_BUCKET')) {
            return 's3';
        }
        return 'public';
    }

    public function index()
    {
        $posts = Post::with('category')->latest()->paginate(10);
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'category_id' => 'nullable|exists:categories,id',
            'cover_image' => 'nullable|image|max:5120', // Max 5MB
        ]);

        $slug = Str::slug($request->input('title')) . '-' . substr(uniqid(), -5);

        $coverImagePath = null;
        if ($request->hasFile('cover_image')) {
            $coverImagePath = $request->file('cover_image')->store('cover_images', $this->getUploadDisk());
        }

        Post::create([
            'blog_id' => app('current_blog')->id,
            'title' => $request->input('title'),
            'slug' => $slug,
            'content' => $request->input('content'),
            'category_id' => $request->input('category_id'),
            'cover_image_path' => $coverImagePath,
            'is_published' => $request->has('is_published'),
        ]);

        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    }

    public function edit(Post $post)
    {
        $categories = Category::orderBy('name')->get();
        return view('posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'category_id' => 'nullable|exists:categories,id',
            'cover_image' => 'nullable|image|max:5120',
        ]);

        $data = [
            'title' => $request->input('title'),
            'content' => $request->input('content'),
            'category_id' => $request->input('category_id'),
            'is_published' => $request->has('is_published'),
        ];

        if ($request->hasFile('cover_image')) {
            // Delete old image if exists
            if ($post->cover_image_path) {
                Storage::disk($this->getUploadDisk())->delete($post->cover_image_path);
            }
            $data['cover_image_path'] = $request->file('cover_image')->store('cover_images', $this->getUploadDisk());
        }

        $post->update($data);

        return redirect()->route('posts.index')->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        if ($post->cover_image_path) {
            Storage::disk($this->getUploadDisk())->delete($post->cover_image_path);
        }
        
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post deleted successfully.');
    }
}
