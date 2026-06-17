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
     */
    public function loginPage()
    {
        return view('admin.login');
    }

    /**
     * Authenticate admin login menggunakan backend API
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 6 karakter'
        ]);

        // Call backend API untuk login
        $result = $this->apiService->login($request->email, $request->password);

        if (!$result['success']) {
            return redirect()->back()
                ->withInput($request->only('email'))
                ->withErrors(['login' => $result['message'] ?? 'Email atau password salah.']);
        }

        // Extract data dari response API
        $data = $result['data'];
        $token = $data['token'] ?? null;
        $user = $data['user'] ?? null;
        $expiresIn = $data['expires_in'] ?? 86400;

        if (!$token || !$user) {
            return redirect()->back()
                ->withInput($request->only('email'))
                ->withErrors(['login' => 'Response dari server tidak valid.']);
        }

        // Simpan ke session
        session([
            config('api.session.token_key') => $token,
            config('api.session.user_key') => $user,
            config('api.session.expires_key') => Carbon::now()->addSeconds($expiresIn),
        ]);

        // Regenerate session ID untuk security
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
