@extends ('user.layouts.app')

@section('Sub_title','Edit Histori')
@section('content')
<!-- Main Content -->
<div class="flex-1 p-8">
    <div class="bg-white rounded-lg shadow-md p-6 max-w-2xl mx-auto">
        <div class="border-b pb-4 mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Edit Transaksi</h2>
        </div>

        <form method="POST" action="{{route('user.histori.update', $data->id)}}">
            @csrf
            @method('PUT')

            <!-- Tanggal -->
            <div class="mb-6">
                <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                <input type="date" id="tanggal" name="tanggal_transaksi"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    value="{{$data->tanggal_transaksi}}">
            </div>

            <!-- Jumlah -->
            <div class="mb-6">
                <label for="jumlah" class="block text-sm font-medium text-gray-700 mb-2">Jumlah (IDR)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-gray-500">Rp</span>
                    </div>
                    <input type="number" id="jumlah" name="jumlah"
                        class="pl-10 w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        value="{{$data->jumlah}}">
                </div>
            </div>

            <!-- Jenis Transaksi -->
            <div class="mb-6">
                <label for="jenis_transaksi" class="block text-sm font-medium text-gray-700 mb-2">Jenis
                    Transaksi</label>
                <select id="jenis_transaksi" name="jenis_transaksi"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Pilih Jenis --</option>
                    <option value="masuk" {{ old('jenis_transaksi', $data->jenis_transaksi ?? '') == 'masuk' ?
                        'selected' : '' }}>Pemasukan</option>
                    <option value="keluar" {{ old('jenis_transaksi', $data->jenis_transaksi ?? '') == 'keluar' ?
                        'selected' : '' }}>Pengeluaran</option>

                </select>
            </div>

            <!-- Deskripsi -->
            <div class="mb-6">
                <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Tuliskan deskripsi transaksi...">{{$data->deskripsi}}</textarea>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex justify-end space-x-4">
                <button type="reset"
                    class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Batal
                </button>
                <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Simpan
                </button>
            </div>
        </form>
    </div @endsection