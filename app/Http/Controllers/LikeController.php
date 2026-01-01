<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function store(Post $post)
    {
        // Kullanıcı zaten beğendiyse tekrar eklemesin
        if ($post->likes()->where('user_id', Auth::id())->exists()) {
            return back();
        }
        $post->likes()->create([
            'user_id' => Auth::id(),
        ]);
        return back();
    }

    public function destroy(Post $post)
    {
        $post->likes()->where('user_id', Auth::id())->delete();
        return back();
    }
} 