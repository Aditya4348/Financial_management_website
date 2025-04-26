@extends('user.layouts.app')


@section('Sub_title', 'Dashboard')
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


<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <!-- Income Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Total Pemasukan</h2>
            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                <i class="fas fa-arrow-down text-green-500"></i>
            </div>
        </div>
        <div class="flex items-end">
            <span class="text-3xl font-bold text-gray-800">Rp {{ number_format($totalTransaksiMasuk, 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- Expense Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Total Pengeluaran</h2>
            <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                <i class="fas fa-arrow-up text-red-500"></i>
            </div>
        </div>
        <div class="flex items-end">
            <span class="text-3xl font-bold text-gray-800">Rp {{ number_format($totalTransaksiKeluar, 0, ',', '.') }}</span>
        </div>
    </div>
</div>

<!-- Recent Transactions -->
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <h2 class="text-lg font-semibold text-gray-800">Histori Transaksi</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="text-left text-gray-500 text-sm">
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3">Jumlah</th>
                    <th class="px-6 py-3">Jenis Transaksi</th>
                    <th class="px-6 py-3">Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item )
                <tr class="border-t">
                    <td class="px-6 py-4 text-sm">{{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d/m/Y') }}</td>
                    <td
                        class="{{ $item->jenis_transaksi === 'keluar' ? 'text-red-500' : 'text-green-500' }} px-6 py-4 text-sm">
                        {{ $item->jenis_transaksi === 'keluar' ? '- ' : '+ ' }} Rp{{ number_format($item->jumlah, 0,
                        ',', '.') }}
                    </td>
                    <td class="px-6 py-4 text-sm">{{ $item->jenis_transaksi }}</td>
                    <td class="px-6 py-4 text-sm font-semibold text-green-500">{{ $item->deskripsi }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection