<?php

namespace App\Http\Controllers;

use App\Models\transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $search = $request->input('search');

    $data = transaksi::when($search, function ($query, $search) {
        return $query->where('deskripsi', 'like', "%{$search}%")
                     ->orWhere('jenis_transaksi', 'like', "%{$search}%");
    })->latest()->get();

    return view('admin.history', compact('data', 'search'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis_transaksi' => 'required|in:masuk,keluar',
            'jumlah' => 'required|double',
            'deskripsi' => 'required|string',
            'tanggal_transaksi' => 'required|date',
        ]);

        
        if ($data) {
            transaksi::create($data);

            return redirect()->route('user.dashboard')->with('succes', 'Transaksi Berhasil Ditambahkan');
        }

        return back()->with('error', 'Transaksi Gagal Ditambahkan');
    }

    
    public function destroy(transaksi $transaksi)
    {
        transaksi::find($transaksi)->delete();
        return back()->with('','');
    }
}
