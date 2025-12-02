<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Application;
use App\Models\LoginHistory;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            "username" => "required",
            "password" => "required",
            "campus"   => "nullable"
        ]);

        // Find user in users table by username (or email if you prefer)
        $user = User::where('username', $request->username)
                    ->orWhere('email', $request->username)
                    ->first();

        if (! $user || $user->password !== $request->password) {
            return response()->json([
                "status" => "error",
                "message" => "Invalid credentials"
            ], 401);
        }

        // Decide role without adding columns: treat the known admin username as admin
        // Adjust this condition if you have multiple admin accounts (e.g., check email list)
        $isAdmin = strtolower($user->email) === 'admin@example.com' || strtolower($user->username) === 'admin@example.com';

        $role = $isAdmin ? 'admin' : 'student';

        // Create token
        $tokenName = $isAdmin ? 'admin-token' : 'student-token';
        $token = $user->createToken($tokenName)->plainTextToken;

        // Record login history
        LoginHistory::create([
            'user_id'     => $user->id,
            'ip_address'  => $request->ip(),
            'user_agent'  => $request->header('User-Agent'),
            'logged_in_at'=> now(),
        ]);

        // Build user payload returned to frontend
        $userPayload = [
            "id"        => $user->id,
            "username"  => $user->username,
            "full_name" => $user->name ?? ($user->full_name ?? null),
        ];

        // If you seeded campus into users table (optional), include it
        if (isset($user->campus)) {
            $userPayload['campus'] = $user->campus;
        }

        return response()->json([
            "status" => "success",
            "role"   => $role,
            "token"  => $token,
            "user"   => $userPayload
        ]);
    }

    public function me(Request $request)
    {
        return response()->json(["user" => $request->user()]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(["status" => "success"]);
    }

    public function profile(Request $request)
    {
        $student = $request->user();

        if (! $student) {
            return response()->json(["message" => "Unauthorized"], 401);
        }

        $approvedNames = Application::with("scholarship")
            ->where("student_id", $student->id)
            ->whereRaw("LOWER(status) = ?", ["approved"])
            ->orderByDesc("created_at")
            ->get()
            ->map(function ($a) {
                return $a->scholarship?->name;
            })
            ->filter()
            ->values();

        return response()->json([
            "username"           => $student->username,
            "full_name"          => $student->name ?? ($student->full_name ?? null),
            "campus"             => $student->campus ?? null,
            "course_year"        => null,
            "active_scholarship" => $approvedNames->isEmpty()
                ? null
                : $approvedNames->join(", "),
        ]);
    }
}
