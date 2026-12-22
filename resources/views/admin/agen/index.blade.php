<x-admin.app-layout>

    <x-admin.breadcrumb title="Agen" :items="[['label' => 'Master Data', 'url' => '#'], 'Agen']" />

    <div class="row mb-3 mt-3">
        <div class="col-12 flex justify-end gap-3">
            <div class="col-4">
                <input type="text" id="filter-nama" class="form-control dark:bg-[#1b2431]" placeholder="Cari Nama">
            </div>
            <div class="col-4">
                <select id="filter-status" class="form-select dark:bg-[#1b2431]">
                    <option value="">-- Semua Status --</option>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>
            <div>
                <button type="button" id="btn-filter" class="btn btn-primary">Filter</button>
                <button type="button" id="btn-reset" class="btn btn-secondary">Reset</button>
            </div>
        </div>
    </div>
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
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->nama }}</td>
                            <td>
                                <div class="flex gap-1">
                                    {{ $row->no_telp }}
                                    <a href="https://api.whatsapp.com/send?phone={{ $wa }}" target="_blank"
                                        class="underline text-green-600">
                                        Klik Chat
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
                                @if ($row->is_active)
                                    <span class="bg-success text-white font-semibold text-sm rounded-full px-3 py-1">
                                        Aktif
                                    </span>
                                @else
                                    <span class="bg-secondary text-white font-semibold text-sm rounded-full px-3 py-1">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="text-white">
                                <div class="d-inline-flex align-items-center gap-2">
                                    {{-- Detail (NIK, KTP, Selfie) --}}
                                    <button type="button" data-bs-target="#detail{{ $row->id }}"
                                        data-bs-toggle="modal" title="Detail Dokumen"
                                        class="w-32-px h-32-px bg-info rounded-circle d-inline-flex align-items-center justify-content-center text-white">
                                        <iconify-icon icon="lucide:eye"></iconify-icon>
                                    </button>

                                    {{-- Edit Data --}}
                                    <button type="button" data-bs-target="#edit{{ $row->id }}"
                                        data-bs-toggle="modal" title="Edit Data"
                                        class="w-32-px h-32-px bg-primary rounded-circle d-inline-flex align-items-center justify-content-center text-white">
                                        <iconify-icon icon="lucide:edit"></iconify-icon>
                                    </button>

                                    {{-- Aktifkan / Nonaktifkan --}}
                                    <form action="{{ route('admin.agen.toggle', $row->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            title="{{ $row->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                                            onclick="return confirm('Yakin ingin {{ $row->is_active ? 'menonaktifkan' : 'mengaktifkan' }} agen {{ $row->nama }}?')"
                                            class="w-32-px h-32-px {{ $row->is_active ? 'bg-danger' : 'bg-success' }} rounded-circle d-inline-flex align-items-center justify-content-center text-white">
                                            <iconify-icon
                                                icon="{{ $row->is_active ? 'lucide:user-x' : 'lucide:user-check' }}"></iconify-icon>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Semua Modal diletakkan DI LUAR <table> dan <div class="card"> --}}
    @foreach ($data as $row)
        {{-- Modal View Alamat --}}
        <div class="modal fade" id="viewModal{{ $row->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-white dark:bg-[#1b2431]">
                    <div class="modal-header">
                        <h5 class="modal-title">Alamat - {{ $row->nama }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-1"><strong>Alamat Lengkap:</strong><br>{{ $row->alamat }}</p>
                        <p class="mb-0">
                            <strong>RT/RW:</strong> {{ $row->rt }} / {{ $row->rw }}
                            &nbsp;|&nbsp;
                            <strong>Kode Pos:</strong> {{ $row->kd_pos }}
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Detail Dokumen --}}
        <div class="modal fade" id="detail{{ $row->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content bg-white dark:bg-[#1b2431]">
                    <div class="modal-header">
                        <h5 class="modal-title">Detail Agen: {{ $row->nama }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <small class="text-muted d-block">NIK</small>
                                <strong>{{ $row->nik ?? '-' }}</strong>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted d-block">No. WhatsApp</small>
                                <strong>{{ $row->no_telp }}</strong>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <small class="text-muted d-block">Email</small>
                                <strong>{{ $row->email }}</strong>
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted d-block">Alamat</small>
                                <strong>{{ $row->alamat }} (RT {{ $row->rt }}/RW {{ $row->rw }},
                                    {{ $row->kd_pos }})</strong>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <small class="text-muted d-block mb-1">Foto KTP</small>
                                @if ($row->foto_ktp)
                                    <img src="{{ asset('storage/' . $row->foto_ktp) }}"
                                        class="img-fluid rounded border" alt="KTP">
                                @else
                                    <span class="text-muted">Belum ada</span>
                                @endif
                            </div>
                            <div class="col-md-6 mb-2">
                                <small class="text-muted d-block mb-1">Foto Selfie dengan KTP</small>
                                @if ($row->foto_selfie)
                                    <img src="{{ asset('storage/' . $row->foto_selfie) }}"
                                        class="img-fluid rounded border" alt="Selfie">
                                @else
                                    <span class="text-muted">Belum ada</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Edit Data --}}
        <div class="modal fade" id="edit{{ $row->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-white dark:bg-[#1b2431]">
                    <form action="{{ route('admin.agen.update', $row->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Data Agen</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-2">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control"
                                    value="{{ $row->nama }}" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">NIK</label>
                                <input type="text" name="nik" maxlength="16" class="form-control"
                                    value="{{ $row->nik }}">
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">No. WhatsApp</label>
                                    <input type="text" name="no_telp" class="form-control"
                                        value="{{ $row->no_telp }}" required>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ $row->email }}" required>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="2" required>{{ $row->alamat }}</textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">RT</label>
                                    <input type="text" name="rt" class="form-control"
                                        value="{{ $row->rt }}" required>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">RW</label>
                                    <input type="text" name="rw" class="form-control"
                                        value="{{ $row->rw }}" required>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="form-label">Kode Pos</label>
                                    <input type="text" name="kd_pos" maxlength="5" class="form-control"
                                        value="{{ $row->kd_pos }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    @push('scripts')
        <script>
            $(document).ready(function() {
                // Ambil instance DataTable yang sudah ada (atau inisialisasi jika belum)
                let table = $.fn.DataTable.isDataTable('#dataTable') ?
                    $('#dataTable').DataTable() :
                    $('#dataTable').DataTable();

                // Tombol Filter
                $('#btn-filter').on('click', function() {
                    let nama = $('#filter-nama').val().trim();
                    let status = $('#filter-status').val();

                    // Filter kolom Nama (index 1)
                    table.column(1).search(nama);

                    // Filter kolom Status (index 5) - exact match agar "aktif" tidak ikut cocok dengan "nonaktif"
                    if (status) {
                        table.column(5).search('^\\s*' + status + '\\s*$', true, false);
                    } else {
                        table.column(5).search('');
                    }

                    table.draw();
                });

                // Tombol Enter di input nama langsung menjalankan filter
                $('#filter-nama').on('keyup', function(e) {
                    if (e.key === 'Enter') {
                        $('#btn-filter').click();
                    }
                });

                // Tombol Reset
                $('#btn-reset').on('click', function() {
                    $('#filter-nama').val('');
                    $('#filter-status').val('');

                    table.column(1).search('');
                    table.column(5).search('');
                    table.draw();
                });
            });
        </script>
    @endpush
</x-admin.app-layout>
