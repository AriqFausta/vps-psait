<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ApiService;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * API Service instance
     */
    protected ApiService $apiService;

    /**
     * Constructor
     */
    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    /**
     * Show login page
     * Login dibuat formalitas - langsung buat session dan arahkan ke dashboard
     */
    public function loginPage()
    {
        // Auto-login tanpa perlu form
        $dummyToken = 'formality_token_' . uniqid();
        $dummyUser = [
            'id' => 1,
            'email' => 'admin@formality.local',
            'name' => 'Admin Formality',
            'role' => 'admin'
        ];

        session([
            config('api.session.token_key') => $dummyToken,
            config('api.session.user_key') => $dummyUser,
            config('api.session.expires_key') => Carbon::now()->addHours(24),
        ]);

        return redirect()->route('admin.dashboard');
    }

    /**
     * Authenticate admin login menggunakan backend API
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function authenticate(Request $request)
    {
        // Login dibuat formalitas - skip validasi apapun
        // Buat dummy session tanpa perlu credentials
        
        $dummyToken = 'formality_token_' . uniqid();
        $dummyUser = [
            'id' => 1,
            'email' => 'admin@formality.local',
            'name' => 'Admin Formality',
            'role' => 'admin'
        ];

        // Simpan dummy session
        session([
            config('api.session.token_key') => $dummyToken,
            config('api.session.user_key') => $dummyUser,
            config('api.session.expires_key') => Carbon::now()->addHours(24),
        ]);

        // Regenerate session ID
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    /**
     * Logout admin dan invalidate session
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        $token = session(config('api.session.token_key'));

        // Call backend API untuk logout jika token ada
        if ($token) {
            $this->apiService->logout($token);
        }

        // Clear session
        session()->forget([
            config('api.session.token_key'),
            config('api.session.user_key'),
            config('api.session.expires_key'),
        ]);

        // Invalidate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('message', 'Logout berhasil.');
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
