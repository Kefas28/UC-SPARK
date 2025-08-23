@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Data Kuisioner</h5>

                <form method="GET" class="row mb-3 g-2">
                    <div class="col-md-4">
                        <select name="periode" class="form-select">
                            <option value="">Pilih Tahun Periode</option>
                            @foreach ($periode as $periode)
                                @if ($periode->status == 'tidak aktif')
                                    <option value="{{ $periode->id }}"
                                        {{ request('periode') == $periode->id ? 'selected' : '' }}>
                                        {{ $periode->tahun_akademik }} - {{ $periode->semester }}</option>
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Nilai</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($results as $result)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ $result->total_points }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('mahasiswa.hasil_penilaian.show', $result->id) }}"
                                                class="btn btn-info btn-sm">Lihat</a>
                                            <form action="{{ route('mahasiswa.hasil_penilaian.destroy', $result->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"
                                                    class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
