@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Create New Plan</h1>
                <p class="text-gray-600 mt-1">Add a new yoga class subscription plan</p>
            </div>
            <a href="{{ route('admin.plans.index') }}" 
               class="text-red-600 hover:text-red-700 font-medium flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Back to Plans</span>
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-gradient-to-r from-orange-600 to-orange-700 px-6 py-4">
            <h2 class="text-xl font-semibold text-white">Plan Information</h2>
        </div>

        <div class="p-6">
            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 mb-6 rounded-r-lg" role="alert">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" 
                                  d="M10 18a8 8 0 100-16 8 8 0 000 
                                  16zM8.707 7.293a1 1 0 00-1.414 
                                  1.414L8.586 10l-1.293 1.293a1 
                                  1 0 101.414 1.414L10 11.414l1.293 
                                  1.293a1 1 0 001.414-1.414L11.414 
                                  10l1.293-1.293a1 1 0 00-1.414-
                                  1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <p class="font-semibold mb-2">Please fix the following errors:</p>
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form action="{{ route('admin.plans.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Plan Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Plan Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm 
                               focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
                    @error('name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Sessions & Validity -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Number of Sessions <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="sessions" value="{{ old('sessions') }}" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm 
                                   focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Validity (Days) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="validity_days" value="{{ old('validity_days') }}" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm 
                                   focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
                    </div>
                </div>

                <!-- Price -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Price (₹) <span class="text-red-500">*</span>
                    </label>
                    @if(config('app.demo_mode'))
                        <input type="text" value="***" disabled
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm bg-gray-100 cursor-not-allowed text-gray-500">
                        <input type="hidden" name="price" value="0.00">
                    @else
                        <input type="number" step="0.01" name="price" value="{{ old('price') }}" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm 
                                   focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
                    @endif
                </div>

                <!-- Recommended For -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Recommended For (Optional)
                    </label>
                    <textarea name="recommended_for" rows="3" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm 
                               focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition"
                        placeholder="e.g., Beginners, Intermediate, Advanced">{{ old('recommended_for') }}</textarea>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.plans.index') }}" 
                        class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">
                        Cancel
                    </a>
                    <button type="submit" 
                        class="px-6 py-3 bg-orange-600 hover:bg-orange-700 text-white font-medium rounded-lg shadow-md transition duration-150 flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M4 4v5h.582m15.356 2A8.001 8.001 0 
                                  004.582 9m0 0H9m11 11v-5h-.581m0 
                                  0a8.003 8.003 0 01-15.357-2m15.357 
                                  2H15"/>
                        </svg>
                        <span>Save Plan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
