@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Admin Dashboard</h1>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Users</p>
                    <p class="text-3xl font-bold text-primary-600">{{ $totalUsers }}</p>
                </div>
                <div class="text-4xl">👥</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Sellers</p>
                    <p class="text-3xl font-bold text-green-600">{{ $totalSellers }}</p>
                </div>
                <div class="text-4xl">🏪</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Books</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $totalBooks }}</p>
                </div>
                <div class="text-4xl">📚</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Orders</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $totalOrders }}</p>
                </div>
                <div class="text-4xl">📦</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Orders -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold mb-4">Recent Orders</h2>
            @if($recentOrders->count() > 0)
                <div class="space-y-3">
                    @foreach($recentOrders->take(5) as $order)
                        <div class="flex justify-between items-center py-2 border-b last:border-b-0">
                            <div>
                                <p class="font-semibold text-sm">{{ $order->order_number }}</p>
                                <p class="text-xs text-gray-600">{{ $order->user->name }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-sm">Ksh {{ number_format($order->total_amount, 2) }}</p>
                                <p class="text-xs text-gray-600">{{ $order->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-600">No orders yet.</p>
            @endif
        </div>

        <!-- Recent Books -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold mb-4">Recently Added Books</h2>
            @if($recentBooks->count() > 0)
                <div class="space-y-3">
                    @foreach($recentBooks->take(5) as $book)
                        <div class="flex justify-between items-center py-2 border-b last:border-b-0">
                            <div class="flex-1">
                                <p class="font-semibold text-sm truncate">{{ $book->title }}</p>
                                <p class="text-xs text-gray-600">by {{ $book->author }} • {{ $book->seller->user->name }}</p>
                            </div>
                            <p class="font-bold text-sm text-primary-600 ml-2">Ksh {{ number_format($book->price, 2) }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-600">No books yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection
