@extends('layouts.app')

@section('title', 'Edit Status')

@section('content')
<div class="py-6">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800">Edit Status</h2>
            </div>
            <form action="{{ route('statuses.update', $status) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Status Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $status->name) }}"
                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                           placeholder="Enter status name">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('statuses.index') }}" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded-md">Cancel</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection