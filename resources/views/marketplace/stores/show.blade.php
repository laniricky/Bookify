@extends('layouts.app')

@section('title', $seller->business_name)

@section('content')
@if($seller->banner_path)
    <div class="h-64 w-full bg-cover bg-center" style="background-image: url('{{ asset('storage/' . $seller->banner_path) }}');"></div>
@else
    <div class="h-64 w-full bg-gradient-to-r from-primary-800 to-primary-600"></div>
@endif

<div class="max-w-7xl mx-auto px-4 relative -mt-16 mb-12">
    <div class="bg-white rounded-lg shadow-lg p-6 sm:p-8">
        <div class="sm:flex sm:items-end sm:space-x-8">
            <div class="relative -mt-20 sm:-mt-24 mb-4 sm:mb-0">
                @if($seller->profile_photo_path)
                    <img class="h-32 w-32 sm:h-40 sm:w-40 rounded-full ring-4 ring-white object-cover shadow-md" src="{{ asset('storage/' . $seller->profile_photo_path) }}" alt="{{ $seller->business_name }}">
                @else
                    <div class="h-32 w-32 sm:h-40 sm:w-40 rounded-full bg-white ring-4 ring-white flex items-center justify-center text-6xl shadow-md border">
                        🏪
                    </div>
                @endif
            </div>
            
            <div class="flex-1">
                <div class="sm:flex sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl sm:text-4xl font-bold font-serif text-gray-900">{{ $seller->business_name }}</h1>
                        <p class="text-lg text-gray-600">Owner: {{ $seller->user->name }}</p>
                    </div>
                    
                    @if($seller->social_links)
                        <div class="flex space-x-4 mt-4 sm:mt-0">
                            @if(isset($seller->social_links['website']))
                                <a href="{{ $seller->social_links['website'] }}" target="_blank" class="text-gray-500 hover:text-primary-600 transition">
                                    🌐 <span class="sr-only">Website</span>
                                </a>
                            @endif
                            @if(isset($seller->social_links['facebook']))
                                <a href="{{ $seller->social_links['facebook'] }}" target="_blank" class="text-gray-500 hover:text-blue-600 transition">
                                    📘 <span class="sr-only">Facebook</span>
                                </a>
                            @endif
                            @if(isset($seller->social_links['twitter']))
                                <a href="{{ $seller->social_links['twitter'] }}" target="_blank" class="text-gray-500 hover:text-blue-400 transition">
                                    🐦 <span class="sr-only">Twitter</span>
                                </a>
                            @endif
                             @if(isset($seller->social_links['instagram']))
                                <a href="{{ $seller->social_links['instagram'] }}" target="_blank" class="text-gray-500 hover:text-pink-600 transition">
                                    📸 <span class="sr-only">Instagram</span>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
                
                <div class="mt-4 flex items-center space-x-6 text-sm text-gray-500">
                    <span>Example Location, Kenya</span>
                    <span>•</span>
                    <span>Joined {{ $seller->created_at->format('M Y') }}</span>
                    <span>•</span>
                    <span>{{ $seller->books->count() }} Books Listed</span>
                </div>
            </div>
        </div>

        @if($seller->description)
            <div class="mt-8 border-t pt-6">
                <h3 class="font-bold text-gray-900 mb-2">About Us</h3>
                <p class="text-gray-700 leading-relaxed">{{ $seller->description }}</p>
            </div>
        @endif
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-12">
    <h2 class="text-2xl font-bold font-serif mb-8 border-b pb-4">Our Collection</h2>

    @if($books->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($books as $book)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition transform hover:-translate-y-1">
                    <div class="h-48 bg-gray-200 flex items-center justify-center relative group">
                        @if($book->image)
                            <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="text-4xl text-gray-400">📚</div>
                        @endif
                        
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300"></div>
                    </div>
                    
                    <div class="p-4">
                        <div class="text-xs text-primary-600 font-semibold mb-1 uppercase tracking-wide">
                            {{ $book->category->name }}
                        </div>
                        <h3 class="font-bold text-lg mb-1 truncate font-serif" title="{{ $book->title }}">
                            {{ $book->title }}
                        </h3>
                        <p class="text-sm text-gray-600 mb-3 truncate">by {{ $book->author }}</p>
                        
                        <div class="flex items-center justify-between mt-4">
                            <span class="text-xl font-bold text-primary-700">Ksh {{ number_format($book->price, 2) }}</span>
                            <a href="{{ route('marketplace.show', $book) }}" class="text-primary-600 hover:text-primary-800 font-semibold text-sm">
                                View Details →
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $books->links() }}
        </div>
    @else
        <div class="text-center py-12 bg-gray-50 rounded-lg">
            <div class="text-4xl mb-4">📚</div>
            <p class="text-gray-600">This bookstore hasn't listed any books yet.</p>
        </div>
    @endif
</div>
@endsection
