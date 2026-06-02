<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Show login page
     */
    public function loginPage()
    {
        return view('admin.login');
    }

    /**
     * Authenticate admin login
     */
    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Use Laravel's built-in authentication
        if (auth()->attempt(['email' => $request->email, 'password' => $request->password])) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->back()->withErrors(['login' => 'Email atau password salah.']);
    }

    /**
     * Logout admin
     */
    public function logout()
    {
        auth()->logout();
        return redirect()->route('admin.login');
    }

    /**
     * Admin Dashboard
     */
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    /**
     * Hero Section Page
     */
    public function hero()
    {
        return view('admin.hero');
    }

    /**
     * About Page
     */
    public function about()
    {
        return view('admin.about');
    }

    /**
     * Services Page
     */
    public function services()
    {
        return view('admin.services');
    }

    /**
     * Technologies Page
     */
    public function technologies()
    {
        return view('admin.technologies');
    }

    /**
     * Portfolio Page
     */
    public function portfolio()
    {
        return view('admin.portfolio');
    }

    /**
     * Contact Info Page
     */
    public function contact()
    {
        return view('admin.contact');
    }

    /**
     * Messages Page
     */
    public function messages()
    {
        return view('admin.messages');
    }

    /**
     * Settings Page
     */
    public function settings()
    {
        return view('admin.settings');
    }
}
