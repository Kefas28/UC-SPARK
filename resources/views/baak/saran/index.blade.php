@extends('baak.layouts.main')

@section('content-baak')
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5>Daftar Saran/Masukan</h5>
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton1"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Filter Status
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                            <li><a class="dropdown-item" href="?status=baru">Baru</a></li>
                            <li><a class="dropdown-item" href="?status=diproses">Diproses</a></li>
                            <li><a class="dropdown-item" href="?status=selesai">Selesai</a></li>
                            <li><a class="dropdown-item" href="{{ route('baak.saran.index') }}">Semua</a></li>
                        </ul>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Pengirim</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($saran as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->user->name }}</td>
                                <td>{{ Str::limit($item->judul, 30) }}</td>
                                <td>{{ ucfirst($item->kategori) }}</td>
                                <td>{{ $item->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge
                                        @if($item->status == 'baru') bg-primary
                                        @elseif($item->status == 'diproses') bg-warning
                                        @else bg-success @endif">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('baak.saran.show', $item->id) }}"
                                        class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-3">
                    {{ $saran->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
