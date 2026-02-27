<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Imports\UsersImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class AdminTendikController extends Controller
{
    public function index()
    {
        $tendiks = User::where('role', 'tendik')->get();
        return view('admin.user.tendik.index', compact('tendiks'));
    }

    public function create()
    {
        return view('admin.user.tendik.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username', // NIP/NIK sebagai username
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'ttl' => $request->ttl,
            'alamat' => $request->alamat,
            // Tendik biasanya tidak butuh angkatan & prodi, bisa dikosongkan
            'role' => 'tendik',
            'password' => Hash::make($request->username),
        ]);

        return redirect()->back()->with('success', 'Data Tendik berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $tendik = User::findOrFail($id);
        return view('admin.user.tendik.edit', compact('tendik'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username,' . $id,
        ]);

        $user = User::findOrFail($id);

        $user->update([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'ttl' => $request->ttl,
            'alamat' => $request->alamat,
        ]);

        return redirect()->back()->with('success', 'Data Tendik berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'Data Tendik berhasil dihapus!');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv',
        ]);

        Excel::import(new UsersImport(), $request->file('file'));

        return back()->with('success', 'Data Tendik berhasil diimport.');
    }
}
