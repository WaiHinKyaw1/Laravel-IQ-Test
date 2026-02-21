@extends('layouts.app')

@section('title', 'Edit Service')

@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-lg shadow">
            <!-- Header -->
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800">Edit Service #{{ $service->id }}</h2>
                <p class="text-sm text-gray-600 mt-1">Update customer and service details below</p>
            </div>

            <!-- Error Messages -->
            @if($errors->any())
                <div class="p-6 pb-0">
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                        <strong class="font-bold">Please fix the following errors:</strong>
                        <ul class="mt-2 list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('services.update', $service) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')

                <!-- Customer Information Section -->
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-800 mb-4 pb-2 border-b">Customer Information</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Customer Name -->
                        <div class="md:col-span-2">
                            <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-1">Customer Name *</label>
                            <input type="text" 
                                   name="customer_name" 
                                   id="customer_name" 
                                   value="{{ old('customer_name', $service->customer_name) }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('customer_name') border-red-500 @enderror"
                                   placeholder="Enter customer full name"
                                   required>
                        </div>

                        <!-- Customer Phone -->
                        <div>
                            <label for="customer_phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number *</label>
                            <input type="text" 
                                   name="customer_phone" 
                                   id="customer_phone" 
                                   value="{{ old('customer_phone', $service->customer_phone) }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('customer_phone') border-red-500 @enderror"
                                   placeholder="e.g., 09-123456789"
                                   required>
                        </div>

                        <!-- Customer Email -->
                        <div>
                            <label for="customer_email" class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                            <input type="email" 
                                   name="customer_email" 
                                   id="customer_email" 
                                   value="{{ old('customer_email', $service->customer_email) }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('customer_email') border-red-500 @enderror"
                                   placeholder="customer@example.com"
                                   required>
                        </div>

                        <!-- Customer Address -->
                        <div class="md:col-span-2">
                            <label for="customer_address" class="block text-sm font-medium text-gray-700 mb-1">Address *</label>
                            <textarea name="customer_address" 
                                      id="customer_address" 
                                      rows="2"
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('customer_address') border-red-500 @enderror"
                                      placeholder="Enter customer complete address"
                                      required>{{ old('customer_address', $service->customer_address) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Location Section -->
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-800 mb-4 pb-2 border-b">Location (Optional)</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Latitude -->
                        <div>
                            <label for="latitude" class="block text-sm font-medium text-gray-700 mb-1">Latitude</label>
                            <input type="text" 
                                   name="latitude" 
                                   id="latitude" 
                                   value="{{ old('latitude', $service->latitude) }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('latitude') border-red-500 @enderror"
                                   placeholder="e.g., 16.8409">
                        </div>

                        <!-- Longitude -->
                        <div>
                            <label for="longitude" class="block text-sm font-medium text-gray-700 mb-1">Longitude</label>
                            <input type="text" 
                                   name="longitude" 
                                   id="longitude" 
                                   value="{{ old('longitude', $service->longitude) }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('longitude') border-red-500 @enderror"
                                   placeholder="e.g., 96.1735">
                        </div>
                    </div>
                </div>

                <!-- Service Details Section -->
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-800 mb-4 pb-2 border-b">Service Details</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Service Type -->
                        <div>
                            <label for="service_type_id" class="block text-sm font-medium text-gray-700 mb-1">Service Type *</label>
                            <select name="service_type_id" 
                                    id="service_type_id" 
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('service_type_id') border-red-500 @enderror"
                                    required>
                                <option value="">Select Service Type</option>
                                @foreach($serviceTypes as $type)
                                    <option value="{{ $type->id }}" {{ old('service_type_id', $service->service_type_id) == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Service Team -->
                        <div>
                            <label for="service_team_id" class="block text-sm font-medium text-gray-700 mb-1">Service Team *</label>
                            <select name="service_team_id" 
                                    id="service_team_id" 
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('service_team_id') border-red-500 @enderror"
                                    required>
                                <option value="">Select Service Team</option>
                                @foreach($teams as $team)
                                    <option value="{{ $team->id }}" 
                                            {{ old('service_team_id', $service->service_team_id) == $team->id ? 'selected' : '' }}
                                            {{ $team->available_job_counts <= 0 && $team->id != $service->service_team_id ? 'disabled' : '' }}>
                                        {{ $team->name }} ({{ $team->available_job_counts }} jobs available)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Status (Admin only) -->
                        @if(auth()->user()->isAdmin())
                        <div>
                            <label for="status_id" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select name="status_id" 
                                    id="status_id" 
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @foreach($statuses as $status)
                                    <option value="{{ $status->id }}" {{ old('status_id', $service->status_id) == $status->id ? 'selected' : '' }}>
                                        {{ $status->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        <!-- Description -->
                        <div class="md:col-span-2">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description (Optional)</label>
                            <textarea name="description" 
                                      id="description" 
                                      rows="3"
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('description') border-red-500 @enderror"
                                      placeholder="Enter service description or special instructions">{{ old('description', $service->description) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <a href="{{ route('services.index') }}" 
                       class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg transition">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                        Update Service
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection