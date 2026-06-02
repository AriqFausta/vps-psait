<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Show profile page
     */
    public function show()
    {
        return view('admin.profile', [
            'user' => Auth::user()
        ]);
    }

    /**
     * Update user password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string|min:6',
            'password' => 'required|string|min:8|confirmed|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/',
            'password_confirmation' => 'required'
        ], [
            'current_password.required' => 'Password saat ini harus diisi.',
            'password.required' => 'Password baru harus diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, dan angka.'
        ]);

        // Check if current password is correct
        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        // Check if new password same as old password
        if (Hash::check($request->password, Auth::user()->password)) {
            return redirect()->back()->withErrors(['password' => 'Password baru tidak boleh sama dengan password lama.']);
        }

        // Update password
        Auth::user()->update([
            'password' => Hash::make($request->password)
        ]);

        // Logout all sessions untuk security
        Auth::logout();
        session()->invalidate();

        return redirect()->route('admin.login')->with('success', 'Password berhasil diubah. Silakan login kembali dengan password baru.');
    }

    /**
     * Show password change form
     */
    public function editPassword()
    {
        return view('admin.edit-password', [
            'user' => Auth::user()
        ]);
    }
}
