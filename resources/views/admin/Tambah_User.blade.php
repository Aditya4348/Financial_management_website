@extends('admin.layouts.app')

@section('title_page', 'Tambah User')
@section('content')
@if (session('error'))
    <div class="alert alert-error bg-red-500 text-white p-4 rounded-lg shadow-md mb-4">
        {{ session('error') }}
    </div>
@endif

<!-- Add User Content -->
<div class="mt-8">
    <div class="bg-white rounded-lg shadow-md">
        <div class="flex items-center justify-between border-b border-gray-200 p-4">
            <h2 class="text-lg font-semibold">Tambah User</h2>
        </div>
        <div class="p-6">
            <form method="POST" action="{{ route('admin.store') }}">
                @csrf
                <!-- Nama -->
                <div class="mb-6">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                    <input type="text" id="name" name="name"
                        class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"
                        required>
                </div>

                <!-- Email -->
                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="email" name="email"
                        class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"
                        required>
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" id="password" name="password"
                        class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md"
                        required>
                </div>

                <!-- Save Button -->
                <div class="flex justify-end">
                    <button type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-6 rounded-md transition duration-200 ease-in-out">
                        Save User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection