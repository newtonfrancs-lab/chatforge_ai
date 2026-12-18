<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
class AuthController extends Controller
{
    // Register a new user
public function register(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email',
        'password' => 'required|string|min:8|confirmed',
    ]);

    $result = DB::transaction(function () use ($validated) {

        // Create user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Automatically create workspace
        $workspace = $user->ownedWorkspaces()->create([
            'name' => $user->name . "'s Workspace",
            'slug' => \Illuminate\Support\Str::slug($user->name)
                . '-workspace-' . $user->id,
        ]);

        // Generate authentication token
        $token = $user->createToken('ChatForgeAI')->plainTextToken;

        return [
            'user' => $user,
            'workspace' => $workspace,
            'token' => $token,
        ];
    });

    return response()->json([
        'success' => true,
        'message' => 'Account and workspace created successfully!',
        'user' => $result['user'],
        'workspace' => $result['workspace'],
        'token' => $result['token'],
    ], 201);
}


// Login existing user
public function login(Request $request)
{
    $validated = $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    $user = User::where('email', $validated['email'])->first();

    if (!$user || !Hash::check($validated['password'], $user->password)) {
        throw ValidationException::withMessages([
            'email' => ['The provided credentials are incorrect.'],
        ]);
    }

    $token = $user->createToken('ChatForgeAI')->plainTextToken;

    return response()->json([
        'success' => true,
        'message' => 'Login successful!',
        'user' => $user,
        'workspace' => $user->ownedWorkspaces()->first(),
        'token' => $token,
    ]);
}
    // Logout current user
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully!',
        ]);
    }

// Get authenticated user profile
public function profile(Request $request)
{
    $user = $request->user();

    return response()->json([
        'success' => true,
        'user' => $user,
        'workspace' => $user->ownedWorkspaces()->first(),
    ]);
}
}