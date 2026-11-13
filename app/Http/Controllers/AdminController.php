<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }

    public function adminlogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:5'
        ]);

        $credentials = [
            'email' => $request->email,
            'password' => $request->password
        ];

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withInput($request->only('email'))->with('failed', 'Invalid admin email or password.');
    }

    public function dashboard()
    {
        // Reusable fallback statistics for dashboard
        $totalUsers = 1248;
        $totalDevelopers = 428;
        $totalBuyers = 820;
        $totalProjects = 356;
        $totalOrders = 1024;
        $totalRevenue = '₹2.48L';

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalDevelopers',
            'totalBuyers',
            'totalProjects',
            'totalOrders',
            'totalRevenue'
        ));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'You have been successfully logged out of the Admin Control Center.');
    }
}
