@extends('dosen.layouts.main')

@section('content-dosen')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Saran dan Masukan</h5>
                <div class="col-sm-12">
                    <div class="bg-light rounded p-4 mb-4">
                        <h6 class="mb-4">Berikan Saran/Masukan</h6>
                        <p>Anda dapat memberikan saran atau masukan di sini.</p>
                        <button type="button" class="btn btn-primary"
                            onclick="window.location='{{ route('saran-dosen.create') }}'">Buat Saran</button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Judul</th>
                                <th scope="col">Kategori</th>
                                <th scope="col">Tanggal</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($saran as $item)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ $item->judul }}</td>
                                    <td>{{ ucfirst($item->kategori) }}</td>
                                    <td>{{ $item->created_at->format('d M Y') }}</td>
                                    <td>
                                        <span class="badge
                                            @if($item->status == 'diproses') bg-warning
                                            @elseif($item->status == 'selesai') bg-success
                                            @else bg-secondary
                                            @endif">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('saran-dosen.show', $item->id) }}"
                                            class="btn btn-info btn-sm">Lihat</a>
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
