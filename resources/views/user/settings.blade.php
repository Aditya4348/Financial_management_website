@extends('user.layouts.app')


@section('Sub_title', 'Settings')
@section('content')

@if (session('success'))
<div
    class="flex items-center justify-between p-4 mb-6 text-green-800 bg-green-100 border border-green-200 rounded-lg shadow transition-all duration-300 ease-in-out">
    <div class="flex items-center">
        <svg class="w-6 h-6 mr-2 text-green-600" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd"
                d="M10 18a8 8 0 100-16 8 8 0 000 16zm-1-4a1 1 0 112 0 1 1 0 01-2 0zm.293-7.707a1 1 0 011.414 0l2 2a1 1 0 01-1.414 1.414L10 9.414 8.707 10.707a1 1 0 01-1.414-1.414l2-2z"
                clip-rule="evenodd" />
        </svg>
        <span class="font-medium">{{ session('success') }}</span>
    </div>
</div>
@endif

        <!-- Settings Form -->
<form action="{{ route('user.Setting.update',  Auth::user()->id ) }}" method="POST">
    @csrf
    @method('PUT') <!-- Spoofing PUT request -->

    <div class="bg-white rounded-lg shadow mb-8">
        <div class="p-6">
            <div class="mb-8">
                <h3 class="text-lg font-medium mb-4">Profile Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input 
                            type="text" 
                            name="name" 
                            value="{{ auth()->user()->name }}" 
                            class="w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input 
                            type="email" 
                            name="email" 
                            value="{{ auth()->user()->email }}" 
                            class="w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <div class="border-t pt-6 flex justify-end">
                <a href="#" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg mr-2">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg">Save Changes</button>
            </div>
        </div>
    </div>
</form>

@endsection
