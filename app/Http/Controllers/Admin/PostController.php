<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $pendingPosts = Post::where('is_approved', false)->with('user')->latest()->get();
        $approvedPosts = Post::where('is_approved', true)->with('user')->latest()->get();
        return view('admin.posts.index', compact('pendingPosts', 'approvedPosts'));
    }

    public function approve(Post $post)
    {
        $post->is_approved = true;
        $post->save();
        return back()->with('success', 'Post onaylandı!');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return back()->with('success', 'Post silindi!');
    }
} 