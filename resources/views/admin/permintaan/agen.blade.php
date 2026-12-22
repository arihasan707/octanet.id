<x-admin.app-layout>

    <x-admin.breadcrumb title="Permintaan Agen" :items="[['label' => 'Permintaan', 'url' => '#'], 'Agen']" />

    <div class="card basic-data-table">

        <div class="card-body">
            <table class="table bordered-table mb-0" id="dataTable" data-page-length='10'>
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Nama</th>
                        <th scope="col">No Telepon</th>
                        <th scope="col">Email</th>
                        <th scope="col">Alamat</th>
                        <th>Status</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $row)
                        @php
                            $wa = preg_replace('/[^0-9]/', '', $row->no_telp);
                            if (str_starts_with($wa, '0')) {
                                $wa = '62' . substr($wa, 1);
                            }

                            $token = \Illuminate\Support\Facades\Crypt::encryptString($row->id);
                            $linkVerifikasi = route('keagenan.daftar', ['regis' => $token]);

                            $pesanWa =
                                "Hallo *{$row->nama}* salam Octanet.\n\n" .
                                "Silakan klik link di bawah ini untuk melihat / melengkapi data verifikasi kamu:\n" .
                                "{$linkVerifikasi}\n\n" .
                                '_Pesan dari Admin Octanet_';

                            $urlWaManual = "https://api.whatsapp.com/send?phone={$wa}&text=" . urlencode($pesanWa);
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->nama }}</td>
                            <td>
                                <div class="flex gap-1">
                                    {{ $row->no_telp }}
                                    <a href="{{ $urlWaManual }}" target="_blank"
                                        class="underline text-green-600">
                                        Kirim Link Verif
                                    </a>
                                </div>
                            </td>
                            <td>{{ $row->email }}</td>
                            <td>
                                <button type="button" data-bs-target="#viewModal{{ $row->id }}"
                                    data-bs-toggle="modal">
                                    <div class="px-[1rem] py-2 bg-green-500 rounded-lg text-white">View</div>
                                </button>
                            </td>
                            <td>
                                @if ($row->status === 'pending_data')
                                    <span class="bg-warning text-black font-semibold text-sm rounded-full px-3 py-1">
                                        Belum Lengkap
                                    </span>
                                @elseif ($row->status === 'menunggu_verifikasi')
                                    <span class="bg-primary text-white font-semibold text-sm rounded-full px-3 py-1">
                                        Perlu Dicek
                                    </span>
                                @elseif ($row->status === 'disetujui' && $row->is_active == 1)
                                    <span class="bg-success text-white font-semibold text-sm rounded-full px-3 py-1">
                                        Aktif
                                    </span>
                                @elseif ($row->status === 'disetujui' && $row->is_active == 0)
                                    <span class="bg-secondary text-white font-semibold text-sm rounded-full px-3 py-1">
                                        Nonaktif
                                    </span>
                                @else
                                    <span class="bg-red-500 text-white font-semibold text-sm rounded-full px-3 py-1">
                                        Ditolak
                                    </span>
                                @endif
                            </td>
                            <td class="text-white">
                                <button type="button" data-bs-target="#cek{{ $row->id }}" data-bs-toggle="modal"
                                    class="w-32-px h-32-px bg-primary rounded-circle d-inline-flex align-items-center justify-content-center">
                                    <iconify-icon icon="lucide:edit"></iconify-icon>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal view -->
    @foreach ($data as $row)
        <div class="modal fade" id="viewModal{{ $row->id }}" data-bs-backdrop="static" tabindex="-1"
            data-bs-keyboard="false" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title font-semibold text-xl">Alamat</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body overflow-auto">
                        <div class="row gy-3">
                            <div class="col-12">
                                <textarea class="form-control mb-10" disabled readonly>{{ $row->alamat }}</textarea>
                                <input class="form-control mb-10" disabled readonly value="RT {{ $row->rt }}">
                                <input class="form-control mb-10" disabled readonly value="RW {{ $row->rw }}">
                                <input class="form-control mb-10" disabled readonly
                                    value="Kode Pos {{ $row->kd_pos }}">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Modal cek -->
    @foreach ($data as $row)
        <div class="modal fade" id="cek{{ $row->id }}" data-bs-backdrop="static" tabindex="-1"
            data-bs-keyboard="false" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title font-semibold text-xl">Verifikasi Agen - {{ $row->nama }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    @if ($row->status === 'pending_data')
                        <div class="modal-body text-center py-4">
                            <h6 class="font-semibold text-lg">Calon Agen Belum Melengkapi Data</h6>
                            <p class="text-muted">Arahkan calon agen untuk membuka link verifikasi yang dikirim ke
                                WhatsApp.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm"
                                data-bs-dismiss="modal">Tutup</button>
                        </div>
                    @else
                        <form action="{{ route('admin.agen.verifikasi', $row->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="row gy-3">
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">NIK</label>
                                        <input type="text" class="form-control" value="{{ $row->nik ?? '-' }}"
                                            readonly disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Foto KTP</label>
                                        @if ($row->foto_ktp)
                                            <img src="{{ asset('storage/' . $row->foto_ktp) }}"
                                                class="img-fluid rounded border" alt="KTP">
                                        @else
                                            <p class="text-muted">Belum ada foto</p>
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Selfie dengan KTP</label>
                                        @if ($row->foto_selfie)
                                            <img src="{{ asset('storage/' . $row->foto_selfie) }}"
                                                class="img-fluid rounded border" alt="Selfie">
                                        @else
                                            <p class="text-muted">Belum ada foto</p>
                                        @endif
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Keputusan</label>
                                        <select name="status" class="form-select" required>
                                            <option value="disetujui"
                                                {{ $row->status === 'disetujui' ? 'selected' : '' }}>
                                                Setujui (Aktifkan Agen)
                                            </option>
                                            <option value="ditolak"
                                                {{ $row->status === 'ditolak' ? 'selected' : '' }}>
                                                Tolak Pengajuan
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">Catatan (wajib jika ditolak)</label>
                                        <textarea name="catatan" class="form-control" rows="2"
                                            placeholder="Contoh: Foto KTP buram, mohon upload ulang.">{{ $row->catatan }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm"
                                    data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary btn-sm">Simpan Keputusan</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @endforeach

    @push('scripts')
        <script>
            $(document).ready(function() {
                new DataTable('#dataTable');
            });
        </script>
    @endpush
</x-admin.app-layout>
