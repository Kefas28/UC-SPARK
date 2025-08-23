@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Daftar Inventarisir</h5>

                {{-- Notifikasi Flash Message --}}
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                {{-- Form Pilih Tanggal --}}
                <form method="GET" action="{{ route('inventarisir.index', ['ruang_id' => $ruangan->id ?? null]) }}">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="tanggal" class="form-label">Tanggal Inventarisasi:</label>
                            <input type="date" name="tanggal" id="tanggal" class="form-control"
                                value="{{ request('tanggal', now()->toDateString()) }}" required>
                        </div>
                        <div class="col-md-4 align-self-end">
                            <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
                        </div>
                    </div>
                </form>

                <div class="mb-5">
                    <h6 class="mb-3">Ruangan: {{ $ruangan->nama }}</h6>

                    <div class="table-responsive">
                        <form method="POST" action="{{ route('inventarisir.store') }}">
                            @csrf
                            <input type="hidden" name="tanggal_pemeriksaan"
                                value="{{ request('tanggal', now()->toDateString()) }}">
                            <input type="hidden" name="ruang_id" value="{{ $ruangan->id }}">

                            <div class="table-responsive">
                                <table id="example" class="table table-striped" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Sarana</th>
                                            <th>Status Kondisi</th>
                                            <th>Catatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($saranaList as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->jenisSarana->nama ?? 'Tanpa Jenis' }}</td>
                                                <td>
                                                    <select name="sarana[{{ $item->id }}][status_kondisi]"
                                                        class="form-control" required>
                                                        <option value="baik">Baik</option>
                                                        <option value="rusak">Rusak</option>
                                                        <option value="hilang">Hilang</option>
                                                        <option value="tidak digunakan">Tidak Digunakan</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" name="sarana[{{ $item->id }}][catatan]"
                                                        class="form-control" placeholder="Opsional">
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-danger">
                                                    Tidak ada sarana dalam ruangan ini.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>

                                @if ($saranaList->isNotEmpty())
                                    <button type="submit" class="btn btn-success w-100 mt-3">
                                        Simpan Inventarisir
                                    </button>
                                @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
