<?php

namespace App\Http\Controllers;

use App\Events\WaNotif;
use App\Models\Agen;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use RealRashid\SweetAlert\Facades\Alert;

class KeagenanController extends Controller
{
    public function index()
    {
        return view('info-keagenan');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|min:5|max:255',
            'no_telp' => 'required|digits_between:10,15',
            'email'   => 'required|email|max:255',
            'alamat'  => 'required|string',
            'rt'      => 'required|digits_between:1,5',
            'rw'      => 'required|digits_between:1,5',
            'kd_pos'  => 'required|digits:5',
        ], [
            'required' => ':attribute wajib diisi.',
            'email'    => 'Format email tidak valid.',
            'digits'   => ':attribute harus berupa angka dengan panjang yang sesuai.',
        ]);

        $agen = Agen::create([
            'nama'      => $validated['name'],
            'no_telp'   => $validated['no_telp'],
            'email'     => $validated['email'],
            'alamat'    => $validated['alamat'],
            'rt'        => $validated['rt'],
            'rw'        => $validated['rw'],
            'kd_pos'    => $validated['kd_pos'],
            'is_active' => 0,
            'status'    => 'pending_data',
        ]);

        // 1. Buat link verifikasi terenkripsi (pendek & aman)
        $param = Crypt::encryptString($agen->id);
        $link  = route('keagenan.daftar', ['regis' => $param]);

        // 2. Susun pesan WhatsApp
        $pesan = "Hallo *{$agen->nama}* salam Octanet.\n\n"
            . "Selangkah lagi untuk kamu bisa bergabung menjadi agen kami.\n\n"
            . "Silakan klik link di bawah ini untuk melengkapi data verifikasi kamu:\n"
            . "{$link}\n\n"
            . "_Ini adalah pesan otomatis - mohon untuk tidak membalas langsung ke pesan ini_";

        // 3. Picu Event WaNotif
        try {
            event(new WaNotif($agen->no_telp, $pesan));
        } catch (\Throwable $e) {
            // Catat di storage/logs/laravel.log jika API WA gagal, pendaftaran tetap sukses
            Log::error('Gagal mengirim WA Notif pendaftaran agen: ' . $e->getMessage());
        }

        Alert::alert('Pendaftaran Berhasil', 'Terima kasih telah mendaftar. Tautan verifikasi telah dikirimkan ke nomor whatsApp anda. Mohon segera lengkapi proses verifikasi.', 'success');
        return redirect('/info-keagenan#daftar-agen')->with('regis_success', true);
    }

    public function daftar(Request $request)
    {
        $token = $request->query('regis');

        if (!$token) {
            abort(404, 'Link verifikasi tidak ditemukan.');
        }

        try {
            $id = Crypt::decryptString($token);
        } catch (DecryptException $e) {
            abort(404, 'Link verifikasi tidak valid atau sudah rusak.');
        }

        $data = Agen::findOrFail($id);

        return view('daftar-agen', compact('data', 'token'));
    }

    public function verifikasi(Request $request)
    {
        $token = $request->input('token');

        if (!$token) {
            abort(404, 'Token verifikasi tidak ditemukan.');
        }

        try {
            $id = Crypt::decryptString($token);
        } catch (DecryptException $e) {
            abort(404, 'Link verifikasi tidak valid.');
        }

        $agen = Agen::findOrFail($id);

        $validated = $request->validate([
            'nik'         => 'required|digits:16',
            'foto_ktp'    => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'foto_selfie' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'nik.required'         => 'NIK wajib diisi.',
            'nik.digits'           => 'NIK harus 16 digit angka.',
            'foto_ktp.required'    => 'Foto KTP wajib diupload.',
            'foto_selfie.required' => 'Foto selfie dengan KTP wajib diupload.',
            'image'                => 'File harus berupa gambar (JPG/PNG).',
            'max'                  => 'Ukuran foto maksimal 2MB.',
        ]);

        $pathKtp    = $request->file('foto_ktp')->store('agen/ktp', 'public');
        $pathSelfie = $request->file('foto_selfie')->store('agen/selfie', 'public');

        $agen->update([
            'nik'         => $validated['nik'],
            'foto_ktp'    => $pathKtp,
            'foto_selfie' => $pathSelfie,
            'status'      => 'menunggu_verifikasi',
            'catatan'     => null,
        ]);

        Alert::success('Berhasil', 'Data verifikasi berhasil dikirim. Menunggu pengecekan admin.');
        return redirect()->route('keagenan.daftar', ['regis' => $token]);
    }
}
