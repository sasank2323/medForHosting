@extends('layouts.app')

@section('title', 'Review Details - MedTransparency')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('hospitals.show', $review->hospital) }}" class="text-gray-600 hover:text-primary-600 text-sm">
            <i class="fas fa-arrow-left mr-1"></i> Back to Hospital
        </a>
    </div>

    <!-- Thread Timeline -->
    @if($threadReviews->count() > 0)
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">
                <i class="fas fa-project-diagram text-primary-600 mr-2"></i>Review Thread
            </h2>
            <div class="relative">
                <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-gray-200"></div>
                
                @foreach($threadReviews as $threadReview)
                    <div class="relative flex items-start mb-6 last:mb-0">
                        <div class="absolute left-2 w-4 h-4 bg-primary-600 rounded-full border-2 border-white"></div>
                        <div class="ml-10 bg-gray-50 rounded-lg p-4 flex-1">
                            <div class="flex items-center justify-between mb-2">
                                <a href="{{ route('hospitals.show', $threadReview->hospital) }}" class="font-medium text-primary-600 hover:text-primary-700">
                                    {{ $threadReview->hospital->name }}
                                </a>
                                <span class="text-xs text-gray-500">{{ $threadReview->created_at->format('M d, Y') }}</span>
                            </div>
                            <p class="text-sm text-gray-600">{{ $threadReview->treatment_type }}</p>
                            <div class="flex items-center mt-2">
                                <span class="text-sm text-gray-700 font-medium">₹{{ number_format($threadReview->money_spent, 2) }}</span>
                                <span class="mx-2 text-gray-300">|</span>
                                <div class="flex text-yellow-400 text-xs">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $threadReview->rating)
                                            <i class="fas fa-star"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Current Review -->
                <div class="relative flex items-start">
                    <div class="absolute left-2 w-4 h-4 bg-green-500 rounded-full border-2 border-white"></div>
                    <div class="ml-10 bg-green-50 rounded-lg p-4 flex-1 border border-green-200">
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-medium text-green-700">{{ $review->hospital->name }}</span>
                            <span class="text-xs text-gray-500">{{ $review->created_at->format('M d, Y') }}</span>
                        </div>
                        <p class="text-sm text-gray-600">{{ $review->treatment_type }}</p>
                        <span class="inline-block mt-2 px-2 py-1 bg-green-100 text-green-700 text-xs rounded">Current Review</span>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Current Review Details -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-start justify-between mb-6">
            <div class="flex items-center">
                <div class="bg-gray-100 rounded-full p-3 mr-4">
                    <i class="fas fa-user text-gray-500 text-xl"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-gray-900">{{ $review->user->name }}</h1>
                    <p class="text-sm text-gray-500">{{ $review->created_at->format('F d, Y') }}</p>
                </div>
            </div>
            <div class="flex text-yellow-400 text-lg">
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= $review->rating)
                        <i class="fas fa-star"></i>
                    @else
                        <i class="far fa-star"></i>
                    @endif
                @endfor
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500 mb-1">Hospital</p>
                <a href="{{ route('hospitals.show', $review->hospital) }}" class="font-medium text-primary-600 hover:text-primary-700">
                    {{ $review->hospital->name }}
                </a>
            </div>

            @if($review->doctor)
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-sm text-gray-500 mb-1">Doctor</p>
                    <p class="font-medium text-gray-900">{{ $review->doctor->name }}</p>
                    <p class="text-sm text-gray-600">{{ $review->doctor->specialization }}</p>
                </div>
            @endif

            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500 mb-1">Treatment Type</p>
                <p class="font-medium text-gray-900">{{ $review->treatment_type }}</p>
            </div>

            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500 mb-1">Total Cost</p>
                <p class="font-medium text-gray-900">₹{{ number_format($review->money_spent, 2) }}</p>
            </div>
        </div>

        @if($review->medicines_text)
            <div class="mb-6">
                <h3 class="text-sm font-medium text-gray-700 mb-2">Medicines Prescribed</h3>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-700">{{ $review->medicines_text }}</p>
                </div>
            </div>
        @endif

        <div class="mb-6">
            <h3 class="text-sm font-medium text-gray-700 mb-2">Review</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-gray-700">{{ $review->review_text }}</p>
            </div>
        </div>

        @if($review->medicalDocuments->count() > 0)
            <div>
                <h3 class="text-sm font-medium text-gray-700 mb-2">Uploaded Documents</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($review->medicalDocuments as $document)
                        <a href="{{ $document->file_url }}" target="_blank"
                            class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition {{ $document->isApproved() ? '' : 'opacity-50' }}">
                            <div class="bg-{{ $document->isBill() ? 'blue' : 'green' }}-100 rounded-lg p-2 mr-3">
                                <i class="fas fa-{{ $document->isBill() ? 'file-invoice-dollar' : 'file-prescription' }} text-{{ $document->isBill() ? 'blue' : 'green' }}-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $document->isBill() ? 'Bill' : 'Prescription' }}</p>
                                <p class="text-xs text-gray-500">{{ $document->verification_status }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
