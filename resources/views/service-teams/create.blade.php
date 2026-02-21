@extends('layouts.app')

@section('title', 'Create Team')

@section('content')
<div class="py-6">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800">Create New Service Team</h2>
            </div>

            <!-- Error Messages -->
            @if($errors->any())
                <div class="p-6 pb-0">
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <strong class="font-bold">Please fix the following errors:</strong>
                        <ul class="mt-2 list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('service-teams.store') }}" method="POST" class="p-6">
                @csrf
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Team Name *</label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           value="{{ old('name') }}"
                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('name') border-red-500 @enderror"
                           placeholder="e.g., Team Alpha, Support Team"
                           required
                           autofocus>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="man_power" class="block text-sm font-medium text-gray-700 mb-2">Man Power *</label>
                    <input type="number" 
                           name="man_power" 
                           id="man_power" 
                           value="{{ old('man_power') }}"
                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('man_power') border-red-500 @enderror"
                           placeholder="Number of team members"
                           min="1"
                           required>
                    @error('man_power')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="bg-blue-50 p-4 rounded-lg mb-4">
                    <h4 class="text-sm font-medium text-blue-800 mb-2">Note:</h4>
                    <p class="text-sm text-blue-600">
                        Current job counts and available job counts will be automatically managed based on service assignments.
                    </p>
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('service-teams.index') }}" 
                       class="px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-md transition">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md transition">
                        Create Team
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection