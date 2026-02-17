<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SellerRegistrationController extends Controller
{
    // Show seller registration form
    public function showRegister()
    {
        return view('auth.seller-register');
    }

    // Handle seller registration
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'business_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Create user account
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'seller',
        ]);

        // Create seller profile
        $user->seller()->create([
            'business_name' => $request->business_name,
            'description' => $request->description,
            'status' => 'active',
        ]);

        Auth::login($user);

        return redirect('/seller/dashboard')->with('success', 'Seller account created successfully!');
    }
}
