<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    /**
     * Handle registration request from the multi-step form.
     */
    public function store(Request $request)
    {
        try {
            // ✅ Validate incoming registration data
            $validated = $request->validate([
                'username' => ['required', 'string', 'max:255', 'unique:users'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'string', 'min:6', 'confirmed'],
            ]);

            // ✅ Create new user with hashed password
            User::create([
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            // ✅ Return JSON success response for AJAX
            return response()->json([
                'success' => true,
                'message' => 'Registration successful! Redirecting to login...'
            ]);
        } catch (ValidationException $e) {
            // ❌ Validation failed — send reason
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first()
            ]);
        } catch (\Exception $e) {
            // ❌ Other errors (e.g., DB issue)
            return response()->json([
                'success' => false,
                'message' => 'Registration failed: ' . $e->getMessage()
            ]);
        }
    }
}
