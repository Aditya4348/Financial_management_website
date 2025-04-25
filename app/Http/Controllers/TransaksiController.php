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

            return redirect()->route('')->with('', '');
        }

        return redirect()->route('')->with('', '');
    }

    /**
     * Display the specified resource.
     */
    public function show(transaksi $transaksi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(transaksi $transaksi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, transaksi $transaksi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(transaksi $transaksi)
    {
        transaksi::find($transaksi)->delete();
        return back()->with('','');
    }
}
