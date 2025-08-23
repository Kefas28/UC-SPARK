@extends('dosen.layouts.main')

@section('content-dosen')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-12">
                <div class="bg-light rounded h-100 p-4">
                    <h5 class="mb-4">Jadwal Mengajar</h5>
                    <div class="table-responsive">
                        <table id="example" class="table table-striped" style="width:100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Tanggal</th>
                                    <th>Mata Kuliah</th>
                                    <th>Kelas</th>
                                    <th>Ruang</th>
                                    <th>Waktu</th>
                                    <th>Status Kehadiran</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($jadwals as $jadwal)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $jadwal->tanggal->format('d/m/Y') }}</td>
                                        <td>{{ $jadwal->mata_kuliah }}</td>
                                        <td>{{ $jadwal->kelas }}</td>
                                        <td>{{ $jadwal->ruang->nama }}</td>
                                        <td>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</td>
                                        <td>
                                            @if ($jadwal->kehadiran_dosen)
                                                <span
                                                    class="badge bg-{{ $jadwal->kehadiran_dosen == 'hadir' ? 'success' : 'danger' }}">
                                                    {{ ucfirst($jadwal->kehadiran_dosen) }}
                                                </span>
                                            @else
                                                <span class="badge bg-warning">Belum dikonfirmasi</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if (!$jadwal->kehadiran_dosen)
                                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                                    data-bs-target="#kehadiranModal{{ $jadwal->id }}">
                                                    <i class="fas fa-edit"></i> Konfirmasi
                                                </button>

                                                <!-- Modal Konfirmasi Kehadiran -->
                                                <div class="modal fade" id="kehadiranModal{{ $jadwal->id }}"
                                                    tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <form
                                                                action="{{ route('dosen.jadwal.update-kehadiran', $jadwal->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Konfirmasi Kehadiran</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Status Kehadiran</label>
                                                                        <select name="kehadiran" class="form-select"
                                                                            required>
                                                                            <option value="hadir">Hadir</option>
                                                                            <option value="tidak_hadir">Tidak Hadir</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="mb-3"
                                                                        id="alasanContainer{{ $jadwal->id }}">
                                                                        <label class="form-label">Alasan Tidak Hadir</label>
                                                                        <textarea name="alasan" class="form-control" placeholder="Masukkan alasan jika tidak hadir..."></textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-bs-dismiss="modal">Batal</button>
                                                                    <button type="submit"
                                                                        class="btn btn-primary">Simpan</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                // Sembunyikan alasan awal
                $('[id^=alasanContainer]').hide();

                // Tampilkan/sembunyikan alasan berdasarkan pilihan
                $('select[name="kehadiran"]').change(function() {
                    const containerId = $(this).closest('.modal-body').find('[id^=alasanContainer]').attr('id');
                    if ($(this).val() === 'tidak_hadir') {
                        $('#' + containerId).show();
                        $('#' + containerId + ' textarea').prop('required', true);
                    } else {
                        $('#' + containerId).hide();
                        $('#' + containerId + ' textarea').prop('required', false);
                    }
                });
            });
        </script>
    @endpush
@endsection
