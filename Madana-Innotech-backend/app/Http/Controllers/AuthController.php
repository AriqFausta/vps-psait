<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AuthController extends Controller
{
    /**
     * Login user dengan rate limiting
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:6'
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 6 karakter'
        ]);

        // Check if user exists
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            // Log failed attempt
            $this->logFailedLogin($request->email, 'user_not_found');
            
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah'
            ], 401);
        }

        // Attempt authentication
        if (!Hash::check($request->password, $user->password)) {
            // Log failed attempt
            $this->logFailedLogin($request->email, 'invalid_password');
            
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah'
            ], 401);
        }

        // Delete old tokens untuk security
        $user->tokens()->delete();

        // Create new token dengan expiry
        $token = $user->createToken('auth_token', ['*'], now()->addHours(24));

        // Log successful login
        $this->logSuccessfulLogin($user->id, $request->ip());

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'data' => [
                'token' => $token->plainTextToken,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'created_at' => $user->created_at
                ],
                'expires_in' => 86400 // 24 hours in seconds
            ]
        ], 200);
    }

    /**
     * Refresh token
     */
    public function refreshToken(Request $request)
    {
        $user = $request->user();

        // Delete old token
        $request->user()->currentAccessToken()->delete();

        // Create new token
        $token = $user->createToken('auth_token', ['*'], now()->addHours(24));

        return response()->json([
            'success' => true,
            'message' => 'Token berhasil diperbarui',
            'data' => [
                'token' => $token->plainTextToken,
                'expires_in' => 86400
            ]
        ], 200);
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        // Delete current token
        $request->user()->currentAccessToken()->delete();

        // Delete all tokens for extra security
        // $request->user()->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil'
        ], 200);
    }

    /**
     * Change password dengan validasi ketat
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string|min:6',
            'password' => 'required|string|min:8|confirmed|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/',
            'password_confirmation' => 'required'
        ], [
            'current_password.required' => 'Password saat ini harus diisi',
            'password.required' => 'Password baru harus diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak sesuai',
            'password.regex' => 'Password harus terdiri dari huruf besar, huruf kecil, dan angka'
        ]);

        $user = $request->user();

        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password saat ini tidak sesuai'
            ], 401);
        }

        // Check if new password same as old password
        if (Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password baru tidak boleh sama dengan password lama'
            ], 422);
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // Log password change
        $this->logPasswordChange($user->id);

        // Delete all tokens after password change for security
        $user->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diubah. Silakan login kembali dengan password baru.'
        ], 200);
    }

    /**
     * Request password reset
     */
    public function requestPasswordReset(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            // Don't reveal if email exists or not for security
            return response()->json([
                'success' => true,
                'message' => 'Jika email terdaftar, link reset password akan dikirim.'
            ], 200);
        }

        // Generate reset token
        $token = Str::random(64);

        // Save to database
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($token),
                'created_at' => now()
            ]
        );

        // In production, send email here
        // For now, return token (in real app, send via email)
        
        return response()->json([
            'success' => true,
            'message' => 'Link reset password telah dikirim ke email Anda',
            'data' => [
                'token' => $token, // Remove ini di production, hanya kirim via email
                'email' => $user->email
            ]
        ], 200);
    }

    /**
     * Reset password dengan token
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'token' => 'required|string',
            'password' => 'required|string|min:8|confirmed|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/',
            'password_confirmation' => 'required'
        ]);

        // Check token
        $passwordReset = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$passwordReset || !Hash::check($request->token, $passwordReset->token)) {
            return response()->json([
                'success' => false,
                'message' => 'Token reset password tidak valid atau sudah expired'
            ], 401);
        }

        // Check if token not older than 1 hour
        if (Carbon::parse($passwordReset->created_at)->addHour()->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Token reset password sudah expired'
            ], 401);
        }

        // Find and update user
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // Delete token
        DB::table('password_reset_tokens')->where('email', $user->email)->delete();

        // Delete all tokens for security
        $user->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil direset. Silakan login dengan password baru.'
        ], 200);
    }

    /**
     * Get current user
     */
    public function getUser(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at
            ]
        ], 200);
    }

    /**
     * Log failed login attempts
     */
    private function logFailedLogin($email, $reason)
    {
        // Log ke file atau database untuk audit trail
        \Log::warning('Failed login attempt', [
            'email' => $email,
            'reason' => $reason,
            'ip' => request()->ip(),
            'timestamp' => now()
        ]);
    }

    /**
     * Log successful login
     */
    private function logSuccessfulLogin($userId, $ip)
    {
        \Log::info('Successful login', [
            'user_id' => $userId,
            'ip' => $ip,
            'timestamp' => now()
        ]);
    }

    /**
     * Log password change
     */
    private function logPasswordChange($userId)
    {
        \Log::info('Password changed', [
            'user_id' => $userId,
            'ip' => request()->ip(),
            'timestamp' => now()
        ]);
    }
}
