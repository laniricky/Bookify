<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Show the form for editing the seller profile.
     */
    public function edit()
    {
        $seller = Auth::user()->seller;
        return view('seller.profile.edit', compact('seller'));
    }

    /**
     * Update the seller profile.
     */
    public function update(Request $request)
    {
        $seller = Auth::user()->seller;

        $request->validate([
            'business_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'profile_photo' => 'nullable|image|max:1024', // 1MB Max
            'banner' => 'nullable|image|max:2048', // 2MB Max
            'social_links.*' => 'nullable|url',
        ]);

        $data = [
            'business_name' => $request->business_name,
            'description' => $request->description,
            'social_links' => $request->social_links,
        ];

        if ($request->hasFile('profile_photo')) {
            if ($seller->profile_photo_path) {
                Storage::disk('public')->delete($seller->profile_photo_path);
            }
            $data['profile_photo_path'] = $request->file('profile_photo')->store('sellers/photos', 'public');
        }

        if ($request->hasFile('banner')) {
            if ($seller->banner_path) {
                Storage::disk('public')->delete($seller->banner_path);
            }
            $data['banner_path'] = $request->file('banner')->store('sellers/banners', 'public');
        }

        $seller->update($data);

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }
}
