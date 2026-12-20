<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (Auth::check()) return redirect()->route(Auth::user()->role === 'Editor' ? 'admin.blogs' : 'admin');
        return view('auth.login', [
            'title' => 'Admin Login',
            'metaDescription' => 'Sign in to the Explora administration area.',
            'metaRobots' => 'noindex,nofollow',
        ]);
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->safe()->only(['email', 'password']) + ['status' => 'Active'];

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'These credentials do not match an active account.']);
        }

        $user = Auth::user();
        if (!in_array($user->role, ['Admin', 'Editor'], true)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            throw ValidationException::withMessages(['email' => 'This account does not have admin access.']);
        }

        $request->session()->regenerate();
        $fallback = $user->role === 'Admin' ? route('admin') : route('admin.blogs');
        $intended = $request->session()->pull('url.intended');
        if ($user->role === 'Editor' && $intended) {
            $intendedPath = parse_url($intended, PHP_URL_PATH) ?: '';
            if (!str_starts_with($intendedPath, '/admin/blogs') && !str_starts_with($intendedPath, '/admin/comments')) {
                $intended = null;
            }
        }

        return redirect()->to($intended ?: $fallback);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return to_route('login')->with('status', 'You have been signed out.');
    }
}
