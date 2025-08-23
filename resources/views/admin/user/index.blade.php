@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Daftar User</h5>
                <a href="{{ route('user.create') }}" class="btn btn-outline-primary mb-2">Tambah User</a>
                <div class="table-responsive">
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Role</th>
                                <th>Identitas</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ ucfirst($user->role) }}</td>
                                    <td>
                                        @if ($user->role == 'mahasiswa')
                                            {{ $user->nim }}
                                        @elseif ($user->role == 'dosen')
                                            {{ $user->nidn }}
                                        @elseif ($user->role == 'baak')
                                            {{ $user->nip }}
                                        @elseif ($user->role == 'staf')
                                            {{ $user->nip }}
                                        @elseif ($user->role == 'admin')
                                            Admin
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('user.updateStatus', $user->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()"
                                                class="form-control d-inline w-auto {{ $user->status == 'active' ? 'text-success' : ($user->status == 'pending' ? 'text-warning' : 'text-danger') }}">
                                                <option value="active" {{ $user->status == 'active' ? 'selected' : '' }}>
                                                    Active</option>
                                                <option value="pending" {{ $user->status == 'pending' ? 'selected' : '' }}>
                                                    Pending</option>
                                                <option value="inactive"
                                                    {{ $user->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td>
                                        <a href="{{ route('user.show', $user->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                        <a href="{{ route('user.edit', $user->id) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('user.destroy', $user->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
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
