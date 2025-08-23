@extends('mahasiswa.layouts.main')

@section('content-mahasiswa')
    <!-- Home -->
    <div class="home">
        <div class="home_background_container prlx_parent">
            <div class="home_background prlx" style="background-image:url({{ url('assets/images/news_background.jpg') }})">
            </div>
        </div>
        <div class="home_content">
            <h1 class="text-white">Peminjaman Ruangan</h1>
        </div>
    </div>


    <!-- Filter Tanggal -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-4">
                <label for="filterTanggal" class="form-label">Pilih Tanggal:</label>
                <input type="date" id="filterTanggal" class="form-control"
                    value="{{ request('tanggal', date('Y-m-d')) }}">
            </div>
        </div>
    </div>

    <!-- Classroom Schedule -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-12">
                <div class="classroom_schedule">
                    <h2 class="mb-4" id="selectedDate">{{ request('tanggal', date('Y-m-d')) }}</h2>
                    <div class="classroom_schedule_table">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Ruangan</th>
                                    @foreach ($time_slots as $slot)
                                        <th>{{ $slot }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($ruangs->where('status_mahasiswa', 'bisa dipakai') as $ruang)
                                    <tr>
                                        <td>
                                            <a href="{{ route('ruang.show', $ruang->id) }}" class="text-primary">
                                                {{ $ruang->nama }}
                                            </a>
                                        </td>
                                        @foreach ($time_slots as $slot)
                                            @php
                                                $jam_mulai_slot = substr($slot, 0, 5);
                                                $jam_selesai_slot = substr($slot, -5);
                                                $peminjamanDitemukan = false;
                                            @endphp

                                            <td>
                                                {{-- Cek Jadwal Perkuliahan --}}
                                                @foreach ($jadwalPerkuliahans as $jadwal)
                                                    @if (
                                                        $jadwal->ruang_id == $ruang->id &&
                                                            $jadwal->tanggal == request('tanggal', date('Y-m-d')) &&
                                                            strtotime($jadwal->jam_mulai) <= strtotime($jam_selesai_slot) &&
                                                            strtotime($jadwal->jam_selesai) > strtotime($jam_mulai_slot))
                                                        @php $peminjamanDitemukan = true; @endphp
                                                        <button class="btn btn-danger btn-sm w-100 text-start px-2 py-1"
                                                            style="font-size: 11px; line-height: 1.2;">
                                                            <strong>{{ $jadwal->mata_kuliah }}</strong><br>
                                                            Dosen: {{ $jadwal->dosen }}<br>
                                                            <em>{{ $jadwal->kelas }}</em>
                                                        </button>
                                                        @break
                                                    @endif
                                                @endforeach

                                                {{-- Cek Peminjaman yang Disetujui --}}
                                                @foreach ($peminjamanPrasaranas as $peminjaman)
                                                    @if (
                                                        $peminjaman->ruang_id == $ruang->id &&
                                                            $peminjaman->tgl_peminjaman == request('tanggal', date('Y-m-d')) &&
                                                            $peminjaman->status_verifikasi == 'disetujui' &&
                                                            strtotime($peminjaman->waktu_peminjaman) <= strtotime($jam_selesai_slot) &&
                                                            strtotime($peminjaman->waktu_pengembalian) > strtotime($jam_mulai_slot))
                                                        @php $peminjamanDitemukan = true; @endphp

                                                        {{-- Tampilkan hanya peminjaman yang cocok --}}
                                                        <button class="btn btn-warning btn-sm w-100 text-start px-2 py-1"
                                                            style="font-size: 11px; line-height: 1.2;">
                                                            <strong>{{ $peminjaman->nama_peminjam }}</strong><br>
                                                            NIM: {{ $peminjaman->nim }}<br>
                                                            Kontak: {{ $peminjaman->kontak }}<br>
                                                            <em>{{ $peminjaman->keterangan_kegiatan }}</em>
                                                        </button>
                                                        @break
                                                    @endif
                                                @endforeach

                                                {{-- Jika Tidak Ada Peminjaman --}}
                                                @if (!$peminjamanDitemukan)
                                                    <a href="{{ route('peminjaman.create.auto', [
                                                        'ruangId' => $ruang->id,
                                                        'tanggal' => request('tanggal', date('Y-m-d')),
                                                        'selectedSlot' => $slot,
                                                    ]) }}"
                                                        class="btn btn-success btn-sm w-100 text-start px-2 py-1"
                                                        style="font-size: 11px; line-height: 1.2;">Kosong</a>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript untuk Filter Tanggal -->
    <script>
        document.getElementById('filterTanggal').addEventListener('change', function() {
            let selectedDate = this.value;
            document.getElementById('selectedDate').innerText = selectedDate;
            window.location.href = `?tanggal=${selectedDate}`;
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            let urlParams = new URLSearchParams(window.location.search);
            let selectedDate = urlParams.get('tanggal') || "{{ date('Y-m-d') }}";
            $('#filterTanggal').val(selectedDate);
            $('#selectedDate').text(selectedDate);

            $('#filterTanggal').on('change', function() {
                let newDate = $(this).val();
                $('#selectedDate').text(newDate);
                $.ajax({
                    url: "{{ route('mahasiswa.jadwal_perkuliahan') }}",
                    type: "GET",
                    data: {
                        tanggal: newDate
                    },
                    success: function(response) {
                        let newTable = $(response).find('.classroom_schedule_table').html();
                        $('.classroom_schedule_table').html(newTable);
                    }
                });
                let newUrl = window.location.pathname + "?tanggal=" + newDate;
                window.history.pushState({
                    path: newUrl
                }, "", newUrl);
            });
        });
    </script>
@endsection
