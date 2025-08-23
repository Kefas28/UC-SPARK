@extends('baak.layouts.main')

@section('content-baak')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Edit Peminjaman Prasarana</h6>
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Whoops!</strong> There were some problems with your input.<br><br>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('baak.peminjaman.prasarana.update', $peminjaman->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="tgl_peminjaman" class="form-label">Tanggal Peminjaman</label>
                            <input type="date" name="tgl_peminjaman" class="form-control"
                                value="{{ $peminjaman->tgl_peminjaman }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama_peminjam" class="form-label">Nama Peminjam</label>
                            <input type="text" name="nama_peminjam" class="form-control"
                                value="{{ $peminjaman->nama_peminjam }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="nim" class="form-label">NIM</label>
                            <input type="text" name="nim" class="form-control" value="{{ $peminjaman->nim }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="semester" class="form-label">Semester</label>
                            <input type="text" name="semester" class="form-control" value="{{ $peminjaman->semester }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="prodi" class="form-label">Prodi</label>
                            <input type="text" name="prodi" class="form-control" value="{{ $peminjaman->prodi }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="kontak" class="form-label">Kontak</label>
                            <input type="text" name="kontak" class="form-control" value="{{ $peminjaman->kontak }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="ruang_id" class="form-label">Ruang</label>
                            <select name="ruang_id" class="form-control" required>
                                @foreach ($ruangs as $ruang)
                                    <option value="{{ $ruang->id }}"
                                        {{ $peminjaman->ruang_id == $ruang->id ? 'selected' : '' }}>{{ $ruang->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="keterangan_kegiatan" class="form-label">Keterangan Kegiatan</label>
                            <textarea name="keterangan_kegiatan" class="form-control" required>{{ $peminjaman->keterangan_kegiatan }}</textarea>
                        </div>
                        <!-- Ambil data dari database -->
                        @php
                            $waktu_peminjaman = old('waktu_peminjaman', $data->waktu_peminjaman ?? '');
                            $waktu_pengembalian = old('waktu_pengembalian', $data->waktu_pengembalian ?? '');
                            $selected_waktu =
                                $waktu_peminjaman && $waktu_pengembalian ? "$waktu_peminjaman-$waktu_pengembalian" : '';
                        @endphp

                        <div class="mb-3">
                            <label for="waktu_peminjaman_dropdown" class="form-label">Waktu Peminjaman</label>
                            <select class="form-control" id="waktu_peminjaman_dropdown" name="waktu_peminjaman_dropdown"
                                onchange="splitTime()">
                                <option value="">-- Pilih Waktu --</option>
                                <option value="07:30-09:30">07:30 - 09:30</option>
                                <option value="09:30-11:30">09:30 - 11:30</option>
                                <option value="09:30-11:30">11:30 - 12:30</option>
                                <option value="13:30-15:30">12:30 - 14:30</option>
                                <option value="16:30-19:30">14:30 - 16:30</option>
                            </select>
                        </div>

                        <!-- Input Hidden untuk menyimpan waktu ke dalam dua kolom -->
                        <input type="hidden" id="waktu_peminjaman" name="waktu_peminjaman"
                            value="{{ $waktu_peminjaman }}">
                        <input type="hidden" id="waktu_pengembalian" name="waktu_pengembalian"
                            value="{{ $waktu_pengembalian }}">


                        <div class="mb-3">
                            <label for="status_verifikasi" class="form-label">Status Verifikasi</label>
                            <select name="status_verifikasi" class="form-control" required>
                                <option value="pending"
                                    {{ $peminjaman->status_verifikasi == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="disetujui"
                                    {{ $peminjaman->status_verifikasi == 'disetujui' ? 'selected' : '' }}>Disetujui
                                </option>
                                <option value="ditolak"
                                    {{ $peminjaman->status_verifikasi == 'ditolak' ? 'selected' : '' }}>Tidak
                                    Disetujui</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="status_peminjaman" class="form-label">Status Peminjaman</label>
                            <select name="status_peminjaman" class="form-control" required>
                                <option value="pending"
                                    {{ $peminjaman->status_peminjaman == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="berlangsung"
                                    {{ $peminjaman->status_peminjaman == 'berlangsung' ? 'selected' : '' }}>Berlangsung
                                </option>
                                <option value="selesai"
                                    {{ $peminjaman->status_peminjaman == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <a href="{{ route('peminjaman.prasarana.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        function splitTime() {
            let selectedTime = document.getElementById("waktu_peminjaman_dropdown").value;
            if (selectedTime) {
                let times = selectedTime.split("-");
                document.getElementById("waktu_peminjaman").value = times[0]; // Simpan waktu mulai
                document.getElementById("waktu_pengembalian").value = times[1]; // Simpan waktu selesai
            } else {
                document.getElementById("waktu_peminjaman").value = "";
                document.getElementById("waktu_pengembalian").value = "";
            }
        }

        // Panggil splitTime saat halaman dimuat agar hidden input tetap terisi
        document.addEventListener("DOMContentLoaded", function() {
            splitTime();
        });
    </script>

@endsection
