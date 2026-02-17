@extends('layouts.app')

@section('title', 'Store Settings')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6 border-b">
            <h2 class="text-2xl font-bold font-serif text-gray-900">Store Settings</h2>
            <p class="text-sm text-gray-600">Customize your bookstore's appearance</p>
        </div>

        <form method="POST" action="{{ route('seller.profile.update') }}" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Banner Image -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Banner Image</label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:bg-gray-50 transition relative">
                    <input type="file" name="banner" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    <div class="space-y-1">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="text-sm text-gray-600">
                            <span class="font-medium text-primary-600">Upload a banner</span> or drag and drop
                        </div>
                        <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                    </div>
                </div>
                @if($seller->banner_path)
                    <div class="mt-2">
                        <p class="text-xs text-gray-500 mb-1">Current Banner:</p>
                        <img src="{{ asset('storage/' . $seller->banner_path) }}" alt="Current Banner" class="h-32 w-full object-cover rounded-md">
                    </div>
                @endif
            </div>

            <!-- Profile Photo -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Profile Photo (Logo)</label>
                <div class="flex items-center space-x-6">
                    <div class="shrink-0">
                        @if($seller->profile_photo_path)
                            <img class="h-16 w-16 object-cover rounded-full" src="{{ asset('storage/' . $seller->profile_photo_path) }}" alt="Current profile photo" />
                        @else
                            <div class="h-16 w-16 rounded-full bg-gray-200 flex items-center justify-center text-2xl">🏪</div>
                        @endif
                    </div>
                    <label class="block">
                        <span class="sr-only">Choose profile photo</span>
                        <input type="file" name="profile_photo" class="block w-full text-sm text-slate-500
                          file:mr-4 file:py-2 file:px-4
                          file:rounded-full file:border-0
                          file:text-sm file:font-semibold
                          file:bg-primary-50 file:text-primary-700
                          hover:file:bg-primary-100
                        "/>
                    </label>
                </div>
            </div>

            <!-- Basic Info -->
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Business Name</label>
                    <input type="text" name="business_name" value="{{ old('business_name', $seller->business_name) }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description (Bio)</label>
                    <textarea name="description" rows="3" class="w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('description', $seller->description) }}</textarea>
                </div>
            </div>

            <!-- Social Links -->
            <div class="border-t pt-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Social Media Links</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Facebook</label>
                        <input type="url" name="social_links[facebook]" value="{{ old('social_links.facebook', $seller->social_links['facebook'] ?? '') }}" placeholder="https://facebook.com/..." class="w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Instagram</label>
                        <input type="url" name="social_links[instagram]" value="{{ old('social_links.instagram', $seller->social_links['instagram'] ?? '') }}" placeholder="https://instagram.com/..." class="w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Twitter / X</label>
                        <input type="url" name="social_links[twitter]" value="{{ old('social_links.twitter', $seller->social_links['twitter'] ?? '') }}" placeholder="https://twitter.com/..." class="w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Website</label>
                        <input type="url" name="social_links[website]" value="{{ old('social_links.website', $seller->social_links['website'] ?? '') }}" placeholder="https://..." class="w-full border-gray-300 rounded-md shadow-sm focus:border-primary-500 focus:ring-primary-500">
                    </div>
                </div>
            </div>

            <div class="pt-6 flex justify-end">
                <button type="submit" class="bg-primary-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-primary-700 transition">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
