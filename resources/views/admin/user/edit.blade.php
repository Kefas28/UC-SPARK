@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="row">
            <div class="col-md-8">
                <div class="bg-light rounded h-100 p-4">
                    <h5 class="mb-4">Edit User</h5>
                    <form method="POST" action="{{ route('user.update', $user->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3 row">
                            <label for="role" class="col-md-4 col-form-label">Role</label>
                            <div class="col-md-6">
                                <select id="role" class="form-control" name="role" required>
                                    <option value="mahasiswa" {{ $user->role == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa
                                    </option>
                                    <option value="dosen" {{ $user->role == 'dosen' ? 'selected' : '' }}>Dosen</option>
                                    <option value="baak" {{ $user->role == 'baak' ? 'selected' : '' }}>BAAK</option>
                                    <option value="staf" {{ $user->role == 'staf' ? 'selected' : '' }}>STAF</option>
                                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label for="name" class="col-md-4 col-form-label">Nama</label>
                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control" name="name"
                                    value="{{ $user->name }}" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3 row" id="nidn-field" style="{{ $user->role === 'dosen' ? '' : 'display:none;' }}">
                            <label for="nidn" class="col-md-4 col-form-label">NIDN</label>
                            <div class="col-md-6">
                                <input id="nidn" type="text" class="form-control" name="nidn"
                                    value="{{ $user->nidn }}">
                            </div>
                        </div>

                        <div class="mb-3 row" id="nip-field"
                            style="{{ in_array($user->role, ['baak', 'staf']) ? '' : 'display:none;' }}">
                            <label for="nip" class="col-md-4 col-form-label">NIP</label>
                            <div class="col-md-6">
                                <input id="nip" type="text" class="form-control" name="nip"
                                    value="{{ $user->nip }}">
                            </div>
                        </div>


                        <div class="mb-3 row" id="nim-field"
                            style="{{ $user->role === 'mahasiswa' ? '' : 'display:none;' }}">
                            <label for="nim" class="col-md-4 col-form-label">NIM</label>
                            <div class="col-md-6">
                                <input id="nim" type="text" class="form-control" name="nim"
                                    value="{{ $user->nim }}">
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label for="status" class="col-md-4 col-form-label">Status</label>
                            <div class="col-md-6">
                                <select id="status" class="form-control" name="status" required>
                                    <option value="active" {{ $user->status == 'active' ? 'selected' : '' }}>Active
                                    </option>
                                    <option value="pending" {{ $user->status == 'pending' ? 'selected' : '' }}>Pending
                                    </option>
                                    <option value="inactive" {{ $user->status == 'inactive' ? 'selected' : '' }}>Inactive
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
