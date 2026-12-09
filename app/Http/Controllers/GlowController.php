<?php

namespace App\Http\Controllers;

use App\Models\Glow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GlowController extends Controller
{
    public function index()
{
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    $user = Auth::user();
    $glows = Glow::with('user')->orderBy('published_at', 'desc')->get();
    return view('glows.index', compact('glows','user'));
}

public function store(Request $request)
{
    if (!Auth::check()) {
        return redirect()->route('login');
    }
    $request->validate([
        'message' => 'required|string|max:255',
    ]);

    $glow = Glow::create([
        'user_id' => Auth::id(),
        'message' => $request->input('message'),
        'published_at' => now(),
    ]);

    return redirect()->route('glows.index');
}

public function update(Request $request, Glow $glow)
{
    if (Auth::id() !== $glow->user_id && Auth::user()->type_id !== 2) {
        abort(403, 'Unauthorized action.');
    }

    $request->validate([
        'message' => 'required|string|max:255',
    ]);

    $glow->update(['message' => $request->input('message')]);

    return redirect()->route('glows.index');
}

public function destroy(Glow $glow)
{
    if (Auth::id() !== $glow->user_id && Auth::user()->type_id !== 2) {
        abort(403, 'Unauthorized action.');
    }

    $glow->delete();

    return redirect()->route('glows.index');
}
public function like(Glow $glow)
{
    $user = auth()->user();
    if (!$glow->isLikedBy($user)) {
        $glow->likes()->attach($user->id);
    }
    return back();
}

public function unlike(Glow $glow)
{
    $user = auth()->user();
    if ($glow->isLikedBy($user)) {
        $glow->likes()->detach($user->id);
    }
    return back();
}
}
