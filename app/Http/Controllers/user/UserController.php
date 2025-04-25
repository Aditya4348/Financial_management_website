<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\transaksi;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil total uang masuk dan total uang keluar
        $totalTransaksiMasuk = transaksi::where('jenis_transaksi', 'masuk')->sum('jumlah');
        $totalTransaksiKeluar = transaksi::where('jenis_transaksi', 'keluar')->sum('jumlah');
        $data = transaksi::orderBy('created_at', 'desc')->limit(5)->get();

        return view('user.dashboard',compact('data','totalTransaksiKeluar', 'totalTransaksiMasuk'));

    }

    public function indexHistori(){
        $data = transaksi::orderBy('created_at', 'desc')->paginate(8);
        
        return view('user.history',compact('data'));
    }

    public function editHistori(string $id)
    {
        $data = transaksi::find($id);
        return view('user.edit_histori', compact('data'));
    }

    public function updateHistori(Request $request, string $id)
    {
        $validate = $request->validate([
            'jenis_transaksi' => 'nullable|in:masuk,keluar',
            'jumlah' => 'nullable|numeric',
            'deskripsi' => 'nullable|string',
            'tanggal_transaksi' => 'nullable|date',
        ]);

        if($validate){
            $data = transaksi::find($id);
            $data->jenis_transaksi = $validate['jenis_transaksi'];
            $data->jumlah = $validate['jumlah'];
            $data->deskripsi = $validate['deskripsi'];
            $data->tanggal_transaksi = $validate['tanggal_transaksi'];
            $data->save();

            return redirect()->route('user.histori')->with('succes','Data Berhasil Diupdate');
        }

        
        return back()->with('error','Data Gagal Diupdate');
    }

    public function destroyHistori(string $id)
    {
        transaksi::find($id)->delete();
        return back()->with('succes', 'Data Berhasil Dihapus');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function createTransaksi($id)
    {
        $data = transaksi::find($id);
        return view('user.transaksi', compact('$data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function storeTransaksi(Request $request)
    {
        $validate = $request->validate([
            'user_id' => 'required',
            'jenis_transaksi' => 'required|in:masuk,keluar',
            'jumlah' => 'required|numeric',
            'deskripsi' => 'required|string',
            'tanggal_transaksi' => 'required|date',
        ]);

        if($validate){
            transaksi::create($validate);

            return redirect()->route('user.dashboard')->with('succes','Data Berhasil DiTambahkan');

        }

        return back()->with('error','Data Gagal DiTambahkan');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
