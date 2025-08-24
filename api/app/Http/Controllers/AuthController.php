<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{

    public function register(RegisterRequest $request)
    {
        // Create the user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Generate token
        $token = $user->createToken('auth_token')->plainTextToken;

        // Return token response
        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function invite(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:freelancer,client',
        ]);

        $inviter = Auth::user();

        // Create the user with a dummy password; they'll reset it
        $invited = User::create([
            'name' => 'Invited User',
            'email' => $data['email'],
            'password' => Hash::make(str()->random(32)), // Unusable
            'role' => $data['role'],
            'invited_by' => $inviter->id,
        ]);

        // Trigger built-in password reset email
        Password::sendResetLink(['email' => $invited->email]);

        return response()->json([
            'message' => 'Invitation sent. User must set their password via email.',
            'user' => $invited,
        ], 201);
    }

    public function completeOnboarding(Request $request)
    {
        $user = $request->user();
        $user->onboarded_at = now();
        $user->save();

        return response()->json(['message' => 'Onboarding completed']);
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();

        // Ensure a user can only update themselves unless admin
        if ($user->id != $id && $user->role !== 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'company' => 'nullable|string|max:255',
        ]);

        $targetUser = User::findOrFail($id);
        $targetUser->update($data);

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $targetUser,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully.']);
    }
}
