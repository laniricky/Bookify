@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">My Profile</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile Update -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h2 class="text-xl font-bold mb-4">Profile Information</h2>
                <form method="POST" action="{{ route('buyer.profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                            @error('name')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" value="{{ auth()->user()->email }}" disabled
                                class="w-full px-4 py-2 bg-gray-100 border border-gray-300 rounded-lg cursor-not-allowed">
                            <p class="text-sm text-gray-600 mt-1">Email cannot be changed</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                            <input type="tel" name="phone" value="{{ old('phone', auth()->user()->phone) }}" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                            @error('phone')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="border-t pt-4">
                            <h3 class="font-semibold mb-3">Change Password</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Current Password</label>
                                    <input type="password" name="current_password"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                                    @error('current_password')
                                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                                    <input type="password" name="new_password"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                                    @error('new_password')
                                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
                                    <input type="password" name="new_password_confirmation"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        <button type="submit" class="bg-primary-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-700 transition">
                            Update Profile
                        </button>
                    </div>
                </form>
            </div>

            <!-- Order History -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">Order History</h2>
                @if($orders->count() > 0)
                    @foreach($orders as $order)
                        <div class="border-b pb-4 mb-4 last:border-b-0 last:mb-0">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <p class="font-semibold">Order #{{ $order->order_number }}</p>
                                    <p class="text-sm text-gray-600">{{ $order->created_at->format('F d, Y') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-primary-600">Ksh {{ number_format($order->total_amount, 2) }}</p>
                                    <span class="text-xs px-2 py-1 bg-green-100 text-green-800 rounded">{{ ucfirst($order->status) }}</span>
                                </div>
                            </div>
                            <div class="text-sm text-gray-700">
                                <p class="mb-1"><strong>Items:</strong></p>
                                @foreach($order->items as $item)
                                    <p class="ml-4">• {{ $item->book->title }} ({{ $item->quantity }}x)</p>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-gray-600">No orders yet.</p>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-20">
                <h3 class="font-bold mb-4">Account Summary</h3>
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="text-3xl">👤</div>
                        <div>
                            <p class="text-sm text-gray-600">Member since</p>
                            <p class="font-semibold">{{ auth()->user()->created_at->format('M Y') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="text-3xl">📦</div>
                        <div>
                            <p class="text-sm text-gray-600">Total Orders</p>
                            <p class="font-semibold">{{ $orders->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
