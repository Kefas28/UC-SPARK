@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Data Kuisioner Mahasiswa</h5>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="/admin/hasil_penilaian">Data Kuisioner</a></div>
                    <div class="breadcrumb-item">Penilaian Mahasiswa</div>
                </div>
                <br>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example" class="table table-striped" style="width:100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pengguna</th>
                                    <th>Status Pengisian Kuisioner</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center">1.</td>
                                    <td>{{ $user->name }}</td>
                                    <td>
                                        @if ($userHasFilled)
                                            Sudah mengisi
                                        @else
                                            <a href="{{ route('mahasiswa.penilaian.create', ['user' => $user->id]) }}"
                                                class="btn btn-icon btn-primary">Isi Penilaian</a>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
