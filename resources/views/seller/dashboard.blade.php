@extends('layouts.app')

@section('title', 'Seller Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Seller Dashboard</h1>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Books</p>
                    <p class="text-3xl font-bold text-primary-600">{{ $totalBooks }}</p>
                </div>
                <div class="text-5xl">📚</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Orders</p>
                    <p class="text-3xl font-bold text-green-600">{{ $totalOrders }}</p>
                </div>
                <div class="text-5xl">📦</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Business</p>
                    <p class="text-xl font-bold text-gray-800 truncate">{{ $seller->business_name ?: 'N/A' }}</p>
                </div>
                <div class="text-5xl">🏪</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-bold mb-4">Quick Actions</h2>
        <div class="flex gap-4">
            <a href="{{ route('seller.books.create') }}" class="bg-primary-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-primary-700 transition">
                + Add New Book
            </a>
            <a href="{{ route('seller.books.index') }}" class="border border-primary-600 text-primary-600 px-6 py-3 rounded-lg font-semibold hover:bg-primary-50 transition">
                Manage Books
            </a>
            <a href="{{ route('seller.orders') }}" class="border border-primary-600 text-primary-600 px-6 py-3 rounded-lg font-semibold hover:bg-primary-50 transition">
                View Orders
            </a>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Recent Orders</h2>
        @if($recentOrders->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Order #</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Customer</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Items</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Total</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($recentOrders as $orderId => $orderItems)
                            @php
                                $firstItem = $orderItems->first();
                                $order = $firstItem->order;
                                $itemsTotal = $orderItems->sum('subtotal');
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm">{{ $order->order_number }}</td>
                                <td class="px-4 py-3 text-sm">
                                    <div>{{ $order->user->name }}</div>
                                    <div class="text-xs text-gray-600">{{ $order->user->phone }}</div>
                                </td>
                                <td class="px-4 py-3 text-sm">{{ $orderItems->count() }} item(s)</td>
                                <td class="px-4 py-3 text-sm font-semibold">${{ number_format($itemsTotal, 2) }}</td>
                                <td class="px-4 py-3 text-sm">{{ $order->created_at->format('M d, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-600">No orders yet.</p>
        @endif
    </div>
</div>
@endsection
