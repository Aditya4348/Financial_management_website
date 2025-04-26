<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class SettingsController extends Controller
{
    
    public function index()
    {
       // Mendapatkan data pengguna yang sedang login
       $data = Auth::user(); 
 
       // Mengembalikan view dengan data pengguna
       return view('admin.settings', compact('data'));
    }

    // Metode lain untuk update settings
    public function update(Request $request)
    {
        // Mengambil data admin yang sedang login
        $admin = Auth::user();
        dd($admin);
        $data = User::find($admin->id);

        
        // Validasi input data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
        ]);

        
        
        // Update data admin
        $data->name = $validated['name'];
        $data->email = $validated['email'];

        // Simpan perubahan
        $data->save();

        return redirect()->route('admin.show',auth()->user()->id)->with('success', 'Data berhasil diperbarui!');
    }
}
