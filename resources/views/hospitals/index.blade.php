@extends('layouts.app')

@section('title', 'Hospitals - MedTransparency')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Hero Section -->
    <div class="text-center py-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">
            Find Hospitals & Share Reviews
        </h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
            Search for hospitals, view doctor details, and share your medical experience to help others make informed decisions.
        </p>
    </div>

    <!-- Search Bar -->
    <div class="max-w-2xl mx-auto mb-10">
        <form action="{{ route('home') }}" method="GET" class="relative">
            <input type="text" name="search" placeholder="Search hospitals by name..."
                value="{{ request('search') }}"
                class="w-full px-4 py-3 pl-12 pr-4 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-search text-gray-400"></i>
            </div>
            @if(request('search'))
                <a href="{{ route('home') }}" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                    <i class="fas fa-times text-gray-400 hover:text-gray-600"></i>
                </a>
            @endif
        </form>
    </div>

    <!-- Results Count -->
    @if(request('search'))
        <div class="mb-6 text-gray-600">
            Found {{ $hospitals->total() }} hospital(s) matching "{{ request('search') }}"
        </div>
    @endif

    <!-- Hospitals Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($hospitals as $hospital)
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-200">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex items-center">
                            <div class="bg-primary-100 rounded-full p-3 mr-3">
                                <i class="fas fa-hospital text-primary-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 line-clamp-1">{{ $hospital->name }}</h3>
                                @if($hospital->is_verified)
                                    <span class="inline-flex items-center text-xs text-green-600">
                                        <i class="fas fa-check-circle mr-1"></i> Verified
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2 text-sm text-gray-600 mb-4">
                        <div class="flex items-center">
                            <i class="fas fa-map-marker-alt w-5 text-gray-400"></i>
                            <span>{{ $hospital->area }}, {{ $hospital->district }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-city w-5 text-gray-400"></i>
                            <span>{{ $hospital->state }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-map-pin w-5 text-gray-400"></i>
                            <span>PIN: {{ $hospital->pincode }}</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="flex items-center space-x-4 text-sm text-gray-500">
                            <span class="flex items-center">
                                <i class="fas fa-user-md mr-1"></i>
                                {{ $hospital->doctors_count ?? $hospital->doctors()->count() }} Doctors
                            </span>
                            <span class="flex items-center">
                                <i class="fas fa-star mr-1 text-yellow-400"></i>
                                {{ number_format($hospital->averageRating(), 1) }}
                            </span>
                        </div>
                        <a href="{{ route('hospitals.show', $hospital) }}" 
                            class="inline-flex items-center px-4 py-2 bg-primary-600 text-white text-sm font-medium rounded-md hover:bg-primary-700 transition">
                            View Profile
                            <i class="fas fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <div class="bg-gray-100 rounded-full p-6 inline-block mb-4">
                    <i class="fas fa-hospital text-gray-400 text-4xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No hospitals found</h3>
                <p class="text-gray-600">Try adjusting your search criteria or check back later.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $hospitals->links() }}
    </div>
</div>
@endsection
