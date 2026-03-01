@extends('layouts.app')

@section('title', 'Edit Doctor - MedTransparency')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ url()->previous() }}" class="text-gray-600 hover:text-primary-600 text-sm">
            <i class="fas fa-arrow-left mr-1"></i> Back
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center mb-6">
            <div class="bg-primary-100 rounded-full p-3 mr-4">
                <i class="fas fa-user-md text-primary-600 text-xl"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit Doctor</h1>
                <p class="text-gray-600">Update doctor details</p>
            </div>
        </div>

        <form method="POST" action="{{ route('monitor.doctors.update', $doctor) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="hospital_id" class="block text-sm font-medium text-gray-700 mb-1">
                    Hospital <span class="text-red-500">*</span>
                </label>
                <select id="hospital_id" name="hospital_id" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    <option value="">Select Hospital</option>
                    @foreach($hospitals as $hospital)
                        <option value="{{ $hospital->id }}" {{ old('hospital_id', $doctor->hospital_id) == $hospital->id ? 'selected' : '' }}>
                            {{ $hospital->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                    Doctor Name <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                    value="{{ old('name', $doctor->name) }}">
            </div>

            <div>
                <label for="specialization" class="block text-sm font-medium text-gray-700 mb-1">
                    Specialization <span class="text-red-500">*</span>
                </label>
                <input type="text" id="specialization" name="specialization" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                    value="{{ old('specialization', $doctor->specialization) }}">
            </div>

            <div>
                <label for="experience" class="block text-sm font-medium text-gray-700 mb-1">
                    Experience (Years) <span class="text-red-500">*</span>
                </label>
                <input type="number" id="experience" name="experience" required min="0"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                    value="{{ old('experience', $doctor->experience) }}">
            </div>

            <div class="flex justify-end space-x-4 pt-4 border-t border-gray-100">
                <a href="{{ url()->previous() }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition">
                    <i class="fas fa-save mr-2"></i> Update Doctor
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
