@extends('baak.layouts.main')

@section('content-baak')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Tambah Jadwal Perkuliahan</h5>
                <form method="POST" action="{{ route('jadwal.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="mata_kuliah" class="form-label">Mata Kuliah</label>
                        <input type="text" class="form-control" id="mata_kuliah" name="mata_kuliah" required>
                    </div>
                    <div class="mb-3">
                        <label for="dosen" class="form-label">Dosen</label>
                        <input type="text" class="form-control" id="dosen" name="dosen" required>
                    </div>
                    <div class="mb-3">
                        <label for="kelas" class="form-label">Kelas</label>
                        <input type="text" class="form-control" id="kelas" name="kelas" required>
                    </div>
                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah</label>
                        <input type="text" class="form-control" id="jumlah" name="jumlah" required>
                    </div>
                    <div class="mb-3">
                        <label for="jam_mulai_dropdown" class="form-label">Waktu Peminjaman</label>
                        <select class="form-control" id="jam_mulai_dropdown" name="jam_mulai_dropdown"
                            onchange="splitTime()">
                            <option value="">-- Pilih Waktu --</option>
                            <option value="07:30-09:30">07:30 - 09:30</option>
                            <option value="09:30-11:30">09:30 - 11:30</option>
                            <option value="11:30-12:30">11:30 - 12:30</option>
                            <option value="12:30-14:30">12:30 - 14:30</option>
                            <option value="14:30-16:30">14:30 - 16:30</option>
                        </select>
                    </div>

                    <!-- Input Hidden untuk menyimpan waktu ke dalam dua kolom -->
                    <input type="hidden" id="jam_mulai" name="jam_mulai">
                    <input type="hidden" id="jam_selesai" name="jam_selesai">

                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                    </div>
                    <div class="mb-3">
                        <label for="ruang_id" class="form-label">Ruang</label>
                        <select class="form-select" id="ruang_id" name="ruang_id" required>
                            @foreach ($ruangs as $ruang)
                                <option value="{{ $ruang->id }}">{{ $ruang->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Periode</label>
                        <input type="hidden" name="periode_id" value="{{ $activePeriode ? $activePeriode->id : '' }}">
                        <input type="text" class="form-control"
                            value="{{ $activePeriode ? $activePeriode->tahun_akademik : 'No Active Academic Year' }}"
                            disabled>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
    <script>
        function splitTime() {
            let selectedTime = document.getElementById("jam_mulai_dropdown").value;
            if (selectedTime) {
                let times = selectedTime.split("-");
                document.getElementById("jam_mulai").value = times[0]; // Simpan waktu mulai
                document.getElementById("jam_selesai").value = times[1]; // Simpan waktu selesai
            } else {
                document.getElementById("jam_mulai").value = "";
                document.getElementById("jam_selesai").value = "";
            }
        }
    </script>
@endsection
