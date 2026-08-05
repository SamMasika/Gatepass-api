<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'phone'     => 'required|string|max:20',
            'email'     => 'required|string|email|unique:users',
        ]);

        // Create user
        $user = User::create([
            'name' => $request->name,
            'phone'     => $request->phone,
            'email'     => $request->email,
            // Password is set as last name (hashed)
            'password'  => Hash::make('12345678'),
        ]);

        // Return structured JSON response
        return response()->json([
            'status'  => 'success',
            'message' => 'User registered successfully',
            'code'    => 201,
            'data'    => $user
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        // Check user existence + password
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Invalid email or password',
                'code'    => 401,
            ], 401);
        }

        // 🔒 CHECK USER STATUS HERE
        if ($user->status != 1) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Account locked/deactivated. Please contact system administrator.',
                'code'    => 403,
            ], 403);
        }

        // Update login tracking (only for active users)
        $ip = $request->ip();
        $user->update([
            'last_login_at' => now(),
            'login_count'   => ($user->login_count ?? 0) + 1,
            'last_login_ip' => $ip,
        ]);

        // --- Create Access Token ---
        $accessToken = $user->createToken('access-token')->plainTextToken;
        $accessExpiresIn = 60 * 60 * 1; // 1 hour

        // --- Create Refresh Token ---
        $refreshToken = $user->createToken('refresh-token')->plainTextToken;
        $refreshExpiresIn = 60 * 60 * 24 * 7; // 7 days

        $loginTime = now()->timestamp;

        return response()->json([
            'status'  => 'success',
            'message' => 'Login successful',
            'code'    => 200,
            'data'    => [
                'token'              => $accessToken,
                'expires_in'         => $accessExpiresIn,
                'refresh_token'      => $refreshToken,
                'refresh_expires_in' => $refreshExpiresIn,
                'login_time'         => $loginTime,
                'user'               => UserResource::make($user->fresh()),
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        // Reset current_gate before logout
        // $user->update([
        //     'current_gate' => null
        // ]);

        // Revoke the current token
        $user->currentAccessToken()->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Successfully logged out',
            'code'    => 200,
        ], 200);
    }
    public function updatePassword(Request $request)
    {
        // Validate input
        $request->validate([
            'old_password' => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
            // requires new_password_confirmation
        ]);

        $user = $request->user(); // authenticated user via sanctum

        // Check if old password matches
        if (! Hash::check($request->old_password, $user->password)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'The old password is incorrect.',
                'code'    => 400,
            ], 400);
        }

        // Update with new password + mark password as changed
        $user->update([
            'password'             => Hash::make($request->new_password),
            'is_password_changed'  => true,   // ← this is the important line
        ]);

        // OPTIONAL: Logout other devices/sessions
        // Revokes all other tokens except the current one
        $user->tokens()->where('id', '!=', $user->currentAccessToken()->id)->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Password updated successfully.',
            'code'    => 200,
            'user'    => $user->fresh(), // optional: return the updated user
        ], 200);
    }

    public function me(Request $request)
    {
        $user = $request->user()->fresh();

        return response()->json([
            'status' => 'success',
            'message' => 'Authenticated user fetched successfully',
            'code' => 200,
            'data' => UserResource::make($user),
        ], 200);
    }
}
