@extends('admin.layouts.app')

@section('title_page','Dashboard')

@section('content')

@if (session('success'))
    <div class="alert alert-success bg-green-500 text-white p-4 rounded-lg shadow-md mb-4">
        {{ session('success') }}
    </div>
@endif

<!-- Dashboard Content -->
<div class="p-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- total pemasukan -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500">Total pemasukan</p>
                    <h3 class="text-2xl font-bold">Rp {{ number_format($totalUangMasuk, 0, ',', '.') }}</h3>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <i class="fas fa-money-bill-wave text-green-500 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Pengeluaran -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500">Total pengeluaran</p>
                    <h3 class="text-2xl font-bold">Rp {{ number_format($totalUangKeluar, 0, ',', '.') }}</h3>
                </div>
                <div class="bg-red-100 p-3 rounded-full">
                    <i class="fas fa-receipt text-red-500 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Karyawan -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500">Total Karyawan</p>
                    <h3 class="text-2xl font-bold">{{$jmlhUser}}</h3>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="fas fa-users text-blue-500 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- User List -->
    <div class="mt-8">
        <div class="bg-white rounded-lg shadow-md">
            <div class="flex items-center justify-between border-b border-gray-200 p-4">
                <h2 class="text-lg font-semibold">Daftar User</h2>
                <!-- Tombol Tambah -->
                <a href="{{ route('admin.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md">
                    Tambah User
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                ID User
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nama
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Email
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ( $data as $item )
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item->email }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <!-- Tombol Delete -->
                                <form action="{{ route('admin.destroy', $item->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-block bg-red-500 text-white py-2 px-4 rounded-md text-sm font-semibold transition duration-200 ease-in-out hover:bg-red-600 hover:shadow-lg transform hover:scale-105">
                                        Delete
                                    </button>
                                </form>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection