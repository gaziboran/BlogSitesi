<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Kullanıcıları, yazı, yorum, beğeni sayıları ile birlikte getir
        $users = User::withCount(['posts', 'comments', 'likes'])->get();
        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load(['posts', 'comments', 'likes']);
        return view('admin.users.show', compact('user'));
    }

    public function makeAdmin(User $user)
    {
        $user->is_admin = true;
        $user->save();
        return back()->with('success', $user->name . ' artık admin!');
    }

    public function removeAdmin(User $user)
    {
        $user->is_admin = false;
        $user->save();
        return back()->with('success', $user->name . ' artık admin değil!');
    }
} 