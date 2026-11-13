<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Socialite;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->stateless()->redirect();
    }
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->with('failed', 'Google authentication failed or expired. Please try again.');
        }
        // dd($googleUser);

        // Check if this Google account is already connected
        $user = Registration::where('google_id', $googleUser->id)->first();

        if ($user) {
            Auth::guard('test')->login($user);

            return redirect()->route('home.index');
        }

        // Check if this email already exists
        $user = Registration::where('email', $googleUser->email)->first();
        if ($user) {
            $user->update([
                'google_id' => $googleUser->id,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ]);
            Auth::guard('test')->login($user);
            return redirect()->route('home.index');
        }

        // New Google user
        session([
            'google_user' => [
                'google_id' => $googleUser->id,
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                'image' => $googleUser->avatar,
            ],
        ]);

        return redirect()->route('user.google.role');
    }

    /**
     * Show Google Role Selection onboarding view.
     */
    public function roleSelection()
    {
        $googleUser = session('google_user');

        // In local/debug mode, provide fallback mock user data for direct previewing/testing
        if (!$googleUser) {
            // if (config('app.debug')) {
            //     $googleUser = [
            //         'name' => 'Alex Morgan',
            //         'email' => 'alex.morgan@example.com',
            //         'image' => null,
            //     ];
            // } else {
            return redirect()->route('login')->with('error', 'Please authenticate with Google first.');
        }
        return view('user.google-role', compact('googleUser'));
    }

    /**
     * Store the chosen role for the Google authenticated user and complete registration.
     */
    public function storeRole(Request $request)
    {
        $request->validate([
            'role' => 'required|in:developer,buyer',
        ], [
            'role.required' => 'Please select whether you want to use DevMarket Lite as a Developer or a Buyer.',
            'role.in' => 'Invalid role selected. Please choose Developer or Buyer.',
        ]);

        $googleUser = session('google_user');
        if (!$googleUser) {
            return redirect()->route('login')->with('error', 'Your session expired. Please sign in with Google again.');
        }

        // Check again whether the email already exists
        $existingUser = Registration::where('email', $googleUser['email'])->first();

        if ($existingUser) {
            Auth::guard('test')->login($existingUser);
            session()->forget('google_user');
            return redirect()->route('home.index');
        }


        $user = Registration::create([
            'role' => $request->role,
            'name' => $googleUser['name'] ?? 'Google User',
            'email' => $googleUser['email'],
            'google_id' => $googleUser['google_id'] ?? null,
            'phone' => 0,
            'image' => $googleUser['image'] ?? null,
            'status' => true,
            'email_verified_at' => now(),
            'password' => null,
        ]);

        session()->forget('google_user');
        Auth::guard('test')->login($user);

        return redirect()->route('home.index')->with('success', 'Welcome to DevMarket Lite! Your account has been setup.');
    }
}
