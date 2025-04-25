@extends('admin.layouts.app')

@section('title_page','History')
@section('content')
<!-- History Content -->
<div class="p-6 space-y-6">

    <!-- Filters -->
    <div class="bg-white rounded-2xl shadow-md p-6 space-y-4">
        <h2 class="text-lg font-semibold text-gray-800">Cari Histori</h2>
        <!-- Tombol Filter -->
        <div class="flex justify-start sm:justify-end pt-2">
            <form action="{{ route('transaksi.index') }}" method="GET"
                class="flex flex-col sm:flex-row gap-3 items-center sm:justify-end pt-2">

                <!-- Input Search -->
                <input type="text" name="search" placeholder="Cari transaksi..." value="{{ request('search') }}"
                    class="w-full sm:w-64 border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">

                <!-- Tombol Filter / Cari -->
                <button type="submit"
                    class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm px-6 py-2.5 rounded-xl shadow transition duration-200">
                    Cari
                </button>
            </form>

        </div>


        <!-- Table -->
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="p-4 border-b">
                <h2 class="text-lg font-semibold text-gray-800">Daftar Transaksi</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-gray-700">
                    <thead class="bg-gray-100 text-xs font-semibold uppercase text-gray-600 border-b">
                        <tr>
                            <th class="px-6 py-3 text-left">Id User</th>
                            <th class="px-6 py-3 text-left">Jenis Transaksi</th>
                            <th class="px-6 py-3 text-left">jumlah</th>
                            <th class="px-6 py-3 text-left">Tanggal Transaksi</th>
                            <th class="px-6 py-3 text-left">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <!-- Contoh Baris -->
                        @foreach ($data as $item)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">{{ $item->user_id }}</td>
                            <td class="px-6 py-4">{{ $item->jenis_transaksi }}</td>
                            <td
                                class="px-6 py-4 {{ $item->jenis_transaksi === 'keluar' ? 'text-red-500' : 'text-green-500' }} font-semibold">
                                {{ $item->jenis_transaksi === 'keluar' ? '- ' : '+ ' }}Rp {{ number_format($item->jumlah, 0,
                                ',', '.') }}
                            </td>
                            <td class="px-6 py-4">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $item->deskripsi }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection