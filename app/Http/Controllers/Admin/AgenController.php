<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agen;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class AgenController extends Controller
{
    public function index()
    {
        // Ambil semua agen yang sudah pernah disetujui (baik aktif maupun dinonaktifkan)
        $data = Agen::where('status', 'disetujui')
            ->latest()
            ->get();

        return view('admin.agen.index', compact('data'));
    }

    public function update(Request $request, string $id)
    {
        $agen = Agen::findOrFail($id);

        $validated = $request->validate([
            'nama'    => 'required|string|max:255',
            'no_telp' => 'required|digits_between:10,15',
            'email'   => 'required|email|max:255',
            'alamat'  => 'required|string',
            'rt'      => 'required|digits_between:1,5',
            'rw'      => 'required|digits_between:1,5',
            'kd_pos'  => 'required|digits:5',
            'nik'     => 'nullable|digits:16',
        ]);

        $agen->update($validated);

        Alert::success('Berhasil', 'Data agen berhasil diperbarui.');
        return redirect()->route('admin.agen');
    }

    public function toggleStatus(string $id)
    {
        $agen = Agen::findOrFail($id);
        $agen->update([
            'is_active' => !$agen->is_active,
        ]);

        $statusText = $agen->is_active ? 'diaktifkan' : 'dinonaktifkan';
        Alert::success('Berhasil', "Agen {$agen->nama} berhasil {$statusText}.");

        return redirect()->route('admin.agen');
    }
}
