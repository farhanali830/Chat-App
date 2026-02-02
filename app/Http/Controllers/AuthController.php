<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\FirebaseChatService;
use App\Services\FileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    protected $firebaseService;
    protected $fileService;

    public function __construct(FirebaseChatService $firebaseService, FileService $fileService)
    {
        $this->firebaseService = $firebaseService;
        $this->fileService = $fileService;
        $this->middleware('guest')->except('logout');
    }

    /**
     * Show registration form
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle registration
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'profile_image' => 'nullable|image|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            // Create user in Firebase
            $firebaseUid = $this->firebaseService->createFirebaseUser([
                'email' => $request->email,
                'password' => $request->password,
                'name' => $request->name,
            ]);

            // Handle profile image
            $profileImage = null;
            if ($request->hasFile('profile_image')) {
                $upload = $this->fileService->uploadProfileImage($request->file('profile_image'), 0);
                $profileImage = $upload['path'];
            }

            // Create user in Laravel
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'firebase_uid' => $firebaseUid,
                'profile_image' => $profileImage,
                'role' => 'user',
                'is_active' => true,
            ]);

            // Update profile image with user ID
            if ($profileImage && $user->id) {
                $user->update(['profile_image' => str_replace('profile_0_', "profile_{$user->id}_", $profileImage)]);
            }

            Auth::login($user);
            return redirect()->route('dashboard')->with('success', 'Registration successful!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Registration failed: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show login form
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle login
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            // Verify with Firebase
            $signInResult = app('firebase.auth')->signInWithEmailAndPassword(
                $request->email,
                $request->password
            );

            $firebaseUser = $signInResult->data();

            // Find or create user in Laravel
            $user = User::where('firebase_uid', $firebaseUser['localId'])
                ->orWhere('email', $request->email)
                ->first();

            if (!$user) {
                $user = User::create([
                    'name' => $firebaseUser['displayName'] ?? $request->email,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'firebase_uid' => $firebaseUser['localId'],
                    'role' => 'user',
                    'is_active' => true,
                ]);
            } elseif (!$user->firebase_uid) {
                $user->update(['firebase_uid' => $firebaseUser['localId']]);
            }

            // Update last seen
            $user->update(['last_seen' => now()]);

            Auth::login($user);
            return redirect()->route('dashboard')->with('success', 'Login successful!');
        } catch (\Exception $e) {
            // Fallback: Check local database if Firebase fails
            if (Auth::attempt($request->only('email', 'password'))) {
                $user = Auth::user();
                $user->update(['last_seen' => now()]);
                return redirect()->route('dashboard')->with('success', 'Logged in locally (Firebase connection failed).');
            }

            return redirect()->back()->with('error', 'Invalid credentials')->withInput();
        }
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        if (Auth::check()) {
            Auth::user()->update(['last_seen' => now()]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logged out successfully!');
    }
}
