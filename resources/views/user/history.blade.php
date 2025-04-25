@extends('user.layouts.app')


@section('Sub_title', 'History')
@section('content')


<!-- Transactions Table -->
<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b flex justify-between items-center">
        <h2 class="text-lg font-semibold text-gray-800">All Transactions</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="text-left text-gray-500 text-sm">
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3">Jumlah</th>
                    <th class="px-6 py-3">Jenis Transaksi</th>
                    <th class="px-6 py-3">Deskripsi</th>
                    <th class="px-6 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ( $data as $item )
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm">{{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d/m/Y') }}</td>
                    <td
                        class="{{ $item->jenis_transaksi === 'keluar' ? 'text-red-500' : 'text-green-500' }} px-6 py-4 text-sm font-semibold">
                        {{ $item->jenis_transaksi === 'keluar' ? '- ' : '+ ' }} Rp{{ number_format($item->jumlah, 0,
                        ',', '.') }}
                    </td>
                    <td class="px-6 py-4 text-sm">{{ $item->jenis_transaksi }}</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">{{ $item->deskripsi
                            }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm flex gap-2">
                        <!-- Tombol Update -->
                        <a href="{{ route('user.histori.edit', $item->id) }}"
                            class="bg-yellow-400 hover:bg-yellow-500 text-white font-semibold py-1 px-3 rounded-md text-xs shadow transition duration-200">
                            Update
                        </a>

                        <!-- Tombol Delete -->
                        <form action="{{ route('user.histori.destroy', $item->id) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white font-semibold py-1 px-3 rounded-md text-xs shadow transition duration-200">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <!-- Pagination -->
    <div class="p-4 border-t flex items-center justify-between">
        <div class="text-sm text-gray-600">
            Showing 1 to 10 of 120 entries
        </div>
        <div class="mt-4">
            {{ $data->links() }}
        </div>
    </div>
</div>
</div>
@endsection