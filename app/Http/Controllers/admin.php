<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\transaksi;
use Illuminate\Support\Facades\Auth;

class admin extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil total uang masuk dan total uang keluar
        $totalUangMasuk = transaksi::where('jenis_transaksi', 'masuk')->sum('jumlah');
        $totalUangKeluar = transaksi::where('jenis_transaksi', 'keluar')->sum('jumlah');

        $jmlhUser = User::where('role', 'User')->get()->count();
        $data = User::where('role', 'User')->get();
        return view('admin.dashboard', compact('data', 'jmlhUser', 'totalUangMasuk', 'totalUangKeluar'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.Tambah_User');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
        ]);

        if ($data) {
            User::create($data);

            return redirect()->route('admin.index')->with('success', 'Data Berhasil Ditambahkan');
        }

        return back()->with('error', 'Data Gagal Ditambahkan');

    }

    // Menampilkan halaman setting dengan data pengguna
    public function show($adminId)
    {
        $admin = User::find($adminId);
        return view('admin.settings', compact('admin'));
    }


    public function updateMyself(Request $request, $id)
    {
        // Proses pembaruan data diri admin
        // Misalnya:
        $data = $request->validate([
            'name' => 'nullable|string',
            'email' => 'nullable|email',
            'password' => 'nullable',
        ]);

        if ($data) {

            $user = User::find($id);
            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->password = $data['password'];
            $user->save();


            return back()->with('success', 'Data berhasil diperbarui');
        }

        return back()->with('error', 'Data Gagal diperbarui');
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        user::find($id)->delete();

        return back()->with('succes', 'Data Berhasil Dihapus');
    }
}
