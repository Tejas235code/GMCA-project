<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{   
        private $photoEmailMap = [
        'tejas'    => 't@gmail.c',
        'devansh'  => 'd@g.c',
        'pritam'   => 'pritamchanchad44@gmail.com',
    ];

    public function register(Request $request)
    {
        // basic validation
        if (User::where('email', $request->email)->exists()) {
            return back()->with('error', 'Email already registered');
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        return redirect('/');
    }
    public function login(Request $request)
    {
        $user = \App\Models\User::where('email', $request->email)->first();

        if (!$user || !\Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Invalid email or password');
        }

        \Illuminate\Support\Facades\Auth::login($user);
        return redirect('/');
    }
    public function photoLogin(Request $request)
{
    // 🚫 BLOCK if already logged in
        if (Auth::check()) {
            return redirect('/')
                ->with('error', 'You are already logged in. Please logout first.');
        }

        // Photo → Email mapping
        $photoEmailMap = [
            'tejas'   => 't@gmail.c',
            'devansh' => 'd@g.c',
            'pritam'  => 'pritamchanchad44@gmail.com',
        ];

        $key = $request->photo;

        // Validate photo key
        if (!array_key_exists($key, $photoEmailMap)) {
            return back()->with('error', 'Invalid photo login');
        }

        $email = $photoEmailMap[$key];

        // Find user
        $user = \App\Models\User::where('email', $email)->first();

        if (!$user) {
            return back()->with('error', 'User not found');
        }

        // ✅ Login user
        Auth::login($user);

        return redirect('/');
    }




}
