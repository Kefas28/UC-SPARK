@extends('baak.layouts.main')

@section('content-baak')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Edit Jadwal Perkuliahan</h5>
                <form method="POST" action="{{ route('jadwal.update', $jadwal->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="mata_kuliah" class="form-label">Mata Kuliah</label>
                        <input type="text" class="form-control" id="mata_kuliah" name="mata_kuliah"
                            value="{{ $jadwal->mata_kuliah }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="dosen" class="form-label">Dosen</label>
                        <input type="text" class="form-control" id="dosen" name="dosen"
                            value="{{ $jadwal->dosen }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="kelas" class="form-label">Kelas</label>
                        <input type="text" class="form-control" id="kelas" name="kelas"
                            value="{{ $jadwal->kelas }}" required>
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
                    <input type="hidden" id="jam_mulai" name="jam_mulai" value="{{ $jam_mulai }}">
                    <input type="hidden" id="jam_selesai" name="jam_selesai" value="{{ $jam_selesai }}">

                    <div class="mb-3">
                        <label for="periode" class="form-label">Tahun Akademik</label>
                        <select class="form-select" id="periode_id" name="periode_id" required>
                            @foreach ($periode as $p)
                                <option value="{{ $p->id }}" {{ $jadwal->periode_id == $p->id ? 'selected' : '' }}>
                                    {{ $p->tahun_akademik }}
                                </option>
                            @endforeach
                        </select>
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

        // Panggil splitTime saat halaman dimuat agar hidden input tetap terisi
        document.addEventListener("DOMContentLoaded", function() {
            splitTime();
        });
    </script>
@endsection
