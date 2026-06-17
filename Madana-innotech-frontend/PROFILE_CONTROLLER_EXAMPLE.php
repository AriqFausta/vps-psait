<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ApiService;
use App\Helpers\AuthHelper;

class ProfileController extends Controller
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
     * Show user profile
     * 
     * Example: How to access authenticated user data
     */
    public function show()
    {
        // Get user dari session
        $user = AuthHelper::getUser();

        if (!$user) {
            return redirect()->route('admin.login');
        }

        return view('admin.profile', [
            'user' => $user,
            'userId' => AuthHelper::getId(),
            'userName' => AuthHelper::getName(),
            'userEmail' => AuthHelper::getEmail(),
        ]);
    }

    /**
     * Show edit password form
     */
    public function editPassword()
    {
        if (!AuthHelper::isAuthenticated()) {
            return redirect()->route('admin.login');
        }

        return view('admin.edit-password');
    }

    /**
     * Update password via API
     * 
     * Example: How to make authenticated API calls
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string|min:6',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required'
        ], [
            'current_password.required' => 'Password saat ini harus diisi',
            'password.required' => 'Password baru harus diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak sesuai'
        ]);

        // Get token dari session
        $token = AuthHelper::getToken();

        if (!$token) {
            return redirect()->route('admin.login')
                ->with('error', 'Sesi Anda telah berakhir.');
        }

        // Call backend API untuk change password
        $result = $this->apiService->changePassword(
            $token,
            $request->current_password,
            $request->password
        );

        if ($result['success']) {
            return redirect()->route('admin.profile')
                ->with('success', $result['message'] ?? 'Password berhasil diubah.');
        }

        return redirect()->back()
            ->withInput($request->only('email'))
            ->withErrors(['password' => $result['message'] ?? 'Gagal mengubah password.']);
    }
}
