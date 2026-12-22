<?php

namespace App\Http\Controllers\Admin;

use App\Models\Agen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;

class PermintaanAgenBaruController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = DB::table('agens')
            ->where('is_active', false)
            ->get();

        return view('admin.permintaan.agen', compact('data'));
    }

    public function verifikasi(Request $request, string $id)
    {
        $agen = Agen::findOrFail($id);

        $validated = $request->validate([
            'status'  => 'required|in:disetujui,ditolak',
            'catatan' => 'required_if:status,ditolak|nullable|string|max:500',
        ], [
            'status.required'     => 'Pilih keputusan verifikasi.',
            'catatan.required_if' => 'Alasan penolakan wajib diisi jika pengajuan ditolak.',
        ]);

        if ($validated['status'] === 'disetujui') {
            $agen->update([
                'status'    => 'disetujui',
                'is_active' => true,
                'catatan'   => null,
            ]);

            Alert::success('Berhasil', 'Agen berhasil disetujui dan diaktifkan.');
        } else {
            $agen->update([
                'status'    => 'ditolak',
                'is_active' => false,
                'catatan'   => $validated['catatan'],
            ]);

            Alert::warning('Ditolak', 'Pengajuan agen ditolak.');
        }

        return redirect()->route('admin.req.agen');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
