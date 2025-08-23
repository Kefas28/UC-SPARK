@extends('mahasiswa.layouts.main')

@section('content-mahasiswa')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Tambah Peminjaman Prasarana Baru</h6>
                    <form action="{{ route('mahasiswa.peminjaman.prasarana.store') }}" method="POST">
                        @csrf


                        <div class="form-group">
                            <label>Periode</label>
                            <input type="hidden" name="periode" value="{{ $activePeriode ? $activePeriode->id : '' }}">
                            <input type="text" class="form-control"
                                value="{{ $activePeriode ? $activePeriode->tahun_akademik : 'No Active Academic Year' }}"
                                disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Ruangan</label>
                            <input type="text" class="form-control" value="{{ $ruang->nama }}" disabled>
                            <input type="hidden" name="ruang_id" value="{{ $ruang->id }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Peminjaman</label>
                            <input type="date" class="form-control" name="tgl_peminjaman" value="{{ $tanggal }}"
                                readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Peminjam</label>
                            <input type="text" class="form-control" value="{{ $user->name }}" disabled>
                            <input type="hidden" name="user_id" value="{{ $user->id }}">
                        </div>
                        <div class="mb-3">
                            <label for="nim" class="form-label">Nama Peminjam</label>
                            <input type="text" class="form-control" id="nama_peminjam" name="nama_peminjam"
                                value="{{ old('nama_peminjam') }}">
                        </div>
                        <div class="mb-3">
                            <label for="nim" class="form-label">NIM</label>
                            <input type="text" class="form-control" id="nim" name="nim"
                                value="{{ old('nim') }}">
                        </div>
                        <div class="mb-3">
                            <label for="semester" class="form-label">Semester</label>
                            <input type="text" class="form-control" id="semester" name="semester"
                                value="{{ old('semester') }}">
                        </div>
                        <div class="mb-3">
                            <label for="prodi" class="form-label">Prodi</label>
                            <input type="text" class="form-control" id="prodi" name="prodi"
                                value="{{ old('prodi') }}">
                        </div>
                        <div class="mb-3">
                            <label for="kontak" class="form-label">Kontak</label>
                            <input type="text" class="form-control" id="kontak" name="kontak"
                                value="{{ old('kontak') }}">
                        </div>

                        <div class="mb-3">
                            <label for="keterangan_kegiatan" class="form-label">Keterangan Kegiatan</label>
                            <textarea class="form-control" id="keterangan_kegiatan" name="keterangan_kegiatan">{{ old('keterangan_kegiatan') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="preset_waktu" class="form-label">Preset Waktu Peminjaman</label>
                            <select class="form-control" id="preset_waktu" onchange="applyPreset()">
                                <option value="">-- Pilih Preset --</option>
                                <option value="07:30-16:30">Full Day (07:30 - 16:30)</option>
                                <option value="07:30-12:30">Setengah Hari Pagi (07:30 - 12:30)</option>
                                <option value="12:30-16:30">Setengah Hari Siang (12:30 - 16:30)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="waktu_peminjaman_dropdown" class="form-label">Waktu Peminjaman</label>
                            <select class="form-control" id="waktu_peminjaman_dropdown" name="waktu_peminjaman_dropdown"
                                onchange="splitTime()">
                                <option value="">-- Pilih Waktu --</option>
                                @foreach ($availableSlots as $slot)
                                    <option value="{{ $slot }}"
                                        {{ old('waktu_peminjaman_dropdown', $selectedSlot) == $slot ? 'selected' : '' }}>
                                        {{ $slot }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Input Hidden -->
                        <input type="hidden" id="waktu_peminjaman" name="waktu_peminjaman"
                            value="{{ old('waktu_peminjaman', $selectedSlot ? explode('-', $selectedSlot)[0] : '') }}">
                        <input type="hidden" id="waktu_pengembalian" name="waktu_pengembalian"
                            value="{{ old('waktu_pengembalian', $selectedSlot ? explode('-', $selectedSlot)[1] : '') }}">

                        <script>
                            function splitTime() {
                                let selectedTime = document.getElementById('waktu_peminjaman_dropdown').value;
                                if (selectedTime) {
                                    let [waktuPeminjaman, waktuPengembalian] = selectedTime.split('-');
                                    document.getElementById('waktu_peminjaman').value = waktuPeminjaman;
                                    document.getElementById('waktu_pengembalian').value = waktuPengembalian;
                                }
                            }

                            function applyPreset() {
                                let preset = document.getElementById('preset_waktu').value;
                                if (preset) {
                                    let [start, end] = preset.split('-');
                                    document.getElementById('waktu_peminjaman').value = start;
                                    document.getElementById('waktu_pengembalian').value = end;

                                    // Kosongkan dropdown slot agar tidak bentrok
                                    document.getElementById('waktu_peminjaman_dropdown').value = '';
                                }
                            }

                            // Jalankan saat halaman pertama kali dimuat
                            window.onload = function() {
                                splitTime();
                            };
                        </script>

                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
