<x-guest.form-daftar-layout>

    @push('styles')
        <style>
            /* Samakan background halaman & area bawah footer */
            html,
            body {
                background-color: #f4f7f9;
                /* sesuaikan dengan warna light-background template kamu */
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            main {
                flex: 1 0 auto;
            }

            footer,
            .footer {
                background-color: #f4f7f9 !important;
                /* atau transparent */
                margin-top: auto;
            }

            /* CSS kamu sebelumnya tetap di bawah ini */
            form label {
                font-weight: 600;
            }

            label.error {
                margin-top: 2px;
                padding: 6px;
                width: 100%;
                background-color: #F9E4E8;
                font-size: smaller;
                color: red;
            }

            input.error,
            select.error,
            textarea.error {
                border: 1px solid red !important;
            }

            iconify-icon.status-icon {
                font-size: 96px;
            }
        </style>
    @endpush

    <!-- Verification Section -->
    <section id="daftar-agen" class="consultation section light-background">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="cta-wrapper">
                <div class="row align-items-center">

                    {{-- Kolom Kiri: Info & Data Diri Calon Agen --}}
                    <div class="cta-content mb-2 text-center">
                        <h2 class="mb-1">Verifikasi Data Agen</h2>
                        <p>Lengkapi dokumen identitas, agar tim kami dapat memverifikasi dan mengaktifkan
                            akun agen anda.</p>
                    </div>
                    <div class="col-lg-5" data-aos="fade-up" data-aos-delay="200">

                        <div class="bg-white rounded-3 p-4 shadow-sm border mb-3">
                            <h6 class="fw-bold mb-3">Ringkasan Data Anda</h6>
                            <div class="mb-2">
                                <small class="text-muted d-block">Nama Lengkap</small>
                                <span class="fw-semibold">{{ $data->nama }}</span>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted d-block">Nomor WhatsApp</small>
                                <span class="fw-semibold">{{ $data->no_telp }}</span>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted d-block">Email</small>
                                <span class="fw-semibold">{{ $data->email }}</span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Alamat</small>
                                <span class="fw-semibold">
                                    {{ $data->alamat }} (RT {{ $data->rt }} / RW {{ $data->rw }},
                                    {{ $data->kd_pos }})
                                </span>
                            </div>
                        </div>

                        {{-- Panduan Foto KTP & Selfie --}}
                        @if (!in_array($data->status, ['menunggu_verifikasi', 'disetujui']))
                            <img src="{{ asset('assets/back/images/avatar/panduan-verifikasi.jpg') }}"
                                class="img-fluid rounded border" alt="Panduan Foto KTP dan Selfie yang Benar">
                        @endif
                    </div>

                    {{-- Kolom Kanan: Form Upload / Status Verifikasi --}}
                    <div class="col-lg-7 mt-4 mt-lg-0" data-aos="fade-up" data-aos-delay="300">
                        <div class="cta-form">

                            @if ($data->status === 'menunggu_verifikasi')
                                <div class="text-center py-4">
                                    <iconify-icon icon="solar:clock-circle-bold"
                                        class="status-icon text-primary"></iconify-icon>
                                    <h4 class="fw-bold mt-2">Data Sedang Diverifikasi</h4>
                                    <p class="text-muted mb-0">
                                        Terima kasih <strong>{{ $data->nama }}</strong>, dokumen Anda sudah kami
                                        terima dan sedang dicek oleh tim admin. Hasil verifikasi akan diinformasikan
                                        melalui WhatsApp.
                                    </p>
                                </div>
                            @elseif ($data->status === 'disetujui')
                                <div class="text-center py-4">
                                    <iconify-icon icon="lets-icons:check-fill"
                                        class="status-icon text-success"></iconify-icon>
                                    <h4 class="fw-bold text-success mt-2">Akun Agen Sudah Aktif</h4>
                                    <p class="text-muted mb-0">
                                        Selamat <strong>{{ $data->nama }}</strong>, pengajuan agen Anda telah
                                        disetujui. Tim kami akan segera menghubungi Anda.
                                    </p>
                                </div>
                            @else
                                @if ($data->status === 'ditolak' && $data->catatan)
                                    <div class="alert alert-danger mb-4">
                                        <strong>Pengajuan sebelumnya ditolak:</strong><br>
                                        {{ $data->catatan }}
                                        <div class="small mt-1">Silakan perbaiki dan upload ulang dokumen Anda di bawah
                                            ini.</div>
                                    </div>
                                @endif

                                <form id="formVerifikasiAgen" action="{{ route('keagenan.verifikasi') }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="token" value="{{ $token }}">

                                    <div class="row">
                                        <div class="col-lg-12 form-group">
                                            <label for="nik" class="form-label">NIK (Sesuai KTP)</label>
                                            <input type="text" id="nik" name="nik" maxlength="16"
                                                class="form-control @error('nik') is-invalid @enderror"
                                                value="{{ old('nik', $data->nik) }}" placeholder="16 digit angka"
                                                required>
                                            @error('nik')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-lg-12 form-group mt-3">
                                            <label for="foto_ktp" class="form-label">Foto KTP (JPG/PNG, maks
                                                2MB)</label>
                                            <input type="file" id="foto_ktp" name="foto_ktp"
                                                accept="image/png, image/jpeg"
                                                class="form-control @error('foto_ktp') is-invalid @enderror" required>
                                            @error('foto_ktp')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <img id="preview_ktp" class="img-fluid rounded border mt-2 d-none"
                                                style="max-height: 200px;" alt="Preview KTP">
                                        </div>

                                        <div class="col-lg-12 form-group mt-3">
                                            <label for="foto_selfie" class="form-label">Foto Selfie dengan KTP (JPG/PNG,
                                                maks 2MB)</label>
                                            <input type="file" id="foto_selfie" name="foto_selfie"
                                                accept="image/png, image/jpeg"
                                                class="form-control @error('foto_selfie') is-invalid @enderror"
                                                required>
                                            @error('foto_selfie')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <img id="preview_selfie" class="img-fluid rounded border mt-2 d-none"
                                                style="max-height: 200px;" alt="Preview Selfie">
                                        </div>

                                        <div class="text-center mt-4">
                                            <button type="submit">Kirim Data Verifikasi</button>
                                        </div>
                                    </div>
                                </form>
                            @endif

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            function previewImage(input, targetId) {
                const preview = document.getElementById(targetId);
                const file = input.files[0];
                if (file) {
                    preview.src = URL.createObjectURL(file);
                    preview.classList.remove('d-none');
                } else {
                    preview.src = '';
                    preview.classList.add('d-none');
                }
            }

            document.getElementById('foto_ktp')?.addEventListener('change', function() {
                previewImage(this, 'preview_ktp');
            });

            document.getElementById('foto_selfie')?.addEventListener('change', function() {
                previewImage(this, 'preview_selfie');
            });
        </script>
    @endpush

</x-guest.form-daftar-layout>
