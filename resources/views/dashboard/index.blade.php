@extends('layouts.app')

@section('title', 'My Dashboard - MedTransparency')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Dashboard Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">My Dashboard</h1>
        <p class="text-gray-600 mt-1">Welcome back, {{ auth()->user()->name }}</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="bg-primary-100 rounded-full p-3 mr-4">
                    <i class="fas fa-comments text-primary-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Reviews</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $reviews->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="bg-yellow-100 rounded-full p-3 mr-4">
                    <i class="fas fa-star text-yellow-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Average Rating</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ $reviews->count() > 0 ? number_format($reviews->avg('rating'), 1) : '0.0' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center">
                <div class="bg-green-100 rounded-full p-3 mr-4">
                    <i class="fas fa-wallet text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Spent</p>
                    <p class="text-2xl font-bold text-gray-900">
                        ₹{{ number_format($reviews->sum('money_spent'), 2) }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- My Reviews -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-6 border-b border-gray-100">
            <h2 class="text-lg font-semibold text-gray-900">
                <i class="fas fa-history text-primary-600 mr-2"></i>My Reviews
            </h2>
        </div>

        @if($reviews->count() > 0)
            <div class="divide-y divide-gray-100">
                @foreach($reviews as $review)
                    <div class="p-6 hover:bg-gray-50 transition">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center mb-2">
                                    <a href="{{ route('hospitals.show', $review->hospital) }}" class="font-medium text-primary-600 hover:text-primary-700 mr-3">
                                        {{ $review->hospital->name }}
                                    </a>
                                    <span class="text-xs text-gray-500">{{ $review->created_at->format('M d, Y') }}</span>
                                </div>

                                <div class="flex items-center space-x-4 text-sm mb-3">
                                    <span class="flex items-center text-gray-600">
                                        <i class="fas fa-stethoscope mr-1 text-gray-400"></i>
                                        {{ $review->treatment_type }}
                                    </span>
                                    <span class="flex items-center text-gray-600">
                                        <i class="fas fa-rupee-sign mr-1 text-gray-400"></i>
                                        {{ number_format($review->money_spent, 2) }}
                                    </span>
                                    <div class="flex text-yellow-400">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->rating)
                                                <i class="fas fa-star text-xs"></i>
                                            @else
                                                <i class="far fa-star text-xs"></i>
                                            @endif
                                        @endfor
                                    </div>
                                </div>

                                <p class="text-gray-700 text-sm line-clamp-2">{{ $review->review_text }}</p>

                                @if($review->medicalDocuments->count() > 0)
                                    <div class="flex flex-wrap gap-2 mt-3">
                                        @foreach($review->medicalDocuments as $document)
                                            <span class="inline-flex items-center px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">
                                                <i class="fas fa-{{ $document->isBill() ? 'file-invoice-dollar' : 'file-prescription' }} mr-1"></i>
                                                {{ $document->isBill() ? 'Bill' : 'Prescription' }}
                                                @if($document->isPending())
                                                    <span class="ml-1 text-yellow-600">(pending)</span>
                                                @endif
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                @if($review->thread)
                                    <div class="mt-3">
                                        <a href="{{ route('reviews.show', $review) }}" class="text-sm text-primary-600 hover:text-primary-700">
                                            <i class="fas fa-link mr-1"></i>View Thread ({{ count($review->getThreadIdsAttribute()) }} connected)
                                        </a>
                                    </div>
                                @endif
                            </div>

                            <div class="flex items-center space-x-2 ml-4">
                                <a href="{{ route('reviews.show', $review) }}" class="text-gray-400 hover:text-primary-600 p-2">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('reviews.destroy', $review) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-gray-400 hover:text-red-600 p-2" onclick="return confirm('Are you sure you want to delete this review?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-12 text-center">
                <div class="bg-gray-100 rounded-full p-6 inline-block mb-4">
                    <i class="fas fa-comments text-gray-400 text-4xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No reviews yet</h3>
                <p class="text-gray-600 mb-4">Start sharing your medical experiences to help others.</p>
                <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition">
                    <i class="fas fa-search mr-2"></i> Find Hospitals
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
