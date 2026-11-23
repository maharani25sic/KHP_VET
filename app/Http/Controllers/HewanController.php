<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HewanController extends Controller
{
    public function index()
    {
        $hewans = Hewan::where('user_id', Auth::id())->latest()->get();
        return view('user.hewan.index', compact('hewans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_hewan'  => 'required|string|max:50',
            'jenis_hewan' => 'required|string|max:30',
            'ras_hewan'   => 'required|string|max:50',
            'umur_hewan'  => 'required|string|max:20',
        ]);

        Hewan::create([
            'user_id'     => Auth::id(),
            'nama_hewan'  => $request->nama_hewan,
            'jenis_hewan' => $request->jenis_hewan,
            'ras_hewan'   => $request->ras_hewan,
            'umur_hewan'  => $request->umur_hewan,
        ]);

        return redirect()->route('user.hewan.index')->with('success', 'Data hewan berhasil disimpan!');
    }

    public function update(Request $request, $id)
    {
        $hewan = Hewan::where('user_id', Auth::id())->where('hewan_id', $id)->firstOrFail();

        $request->validate([
            'nama_hewan'  => 'required|string|max:50',
            'jenis_hewan' => 'required|string|max:30',
            'ras_hewan'   => 'required|string|max:50',
            'umur_hewan'  => 'required|string|max:20',
        ]);

        $hewan->update($request->only([
            'nama_hewan',
            'jenis_hewan',
            'ras_hewan',
            'umur_hewan',
        ]));

        return redirect()->route('user.hewan.index')->with('success', 'Data hewan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $hewan = Hewan::where('user_id', Auth::id())->where('hewan_id', $id)->firstOrFail();
        $hewan->delete();

        return redirect()->route('user.hewan.index')->with('success', 'Data hewan berhasil dihapus!');
    }
}
