@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="row">
            <div class="col">
                <div class="bg-light rounded h-100 p-4">
                    <h5 class="mb-4">Tambah User</h5>
                    <form method="POST" action="{{ route('user.store') }}">
                        @csrf

                        <div class="mb-3 row">
                            <label for="role" class="col-md-4 col-form-label">Role</label>
                            <div class="col-md-8">
                                <select id="role" class="form-control" name="role" required
                                    onchange="showRoleFields()">
                                    <option value="">Pilih Role</option>
                                    <option value="mahasiswa">Mahasiswa</option>
                                    <option value="dosen">Dosen</option>
                                    <option value="baak">Baak</option>
                                    <option value="staf">STAF</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label for="name" class="col-md-4 col-form-label">Nama</label>
                            <div class="col-md-8">
                                <input id="name" type="text" class="form-control" name="name" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3 row" id="nidn-field" style="display:none;">
                            <label for="nidn" class="col-md-4 col-form-label">NIDN</label>
                            <div class="col-md-12">
                                <input id="nidn" type="text" class="form-control" name="nidn" placeholder="NIDN">
                            </div>
                        </div>

                        <div class="mb-3 row" id="nip-baak-field" style="display:none;">
                            <label for="nip-baak" class="col-md-4 col-form-label">NIP</label>
                            <div class="col-md-12">
                                <input id="nip-baak" type="text" class="form-control" name="nip" placeholder="NIP">
                            </div>
                        </div>

                        <div class="mb-3 row" id="nip-field" style="display:none;">
                            <label for="nip" class="col-md-4 col-form-label">NIP</label>
                            <div class="col-md-12">
                                <input id="nip" type="text" class="form-control" name="nip" placeholder="NIP">
                            </div>
                        </div>

                        <div class="mb-3 row" id="nim-field" style="display:none;">
                            <label for="nim" class="col-md-4 col-form-label">NIM</label>
                            <div class="col-md-12">
                                <input id="nim" type="text" class="form-control" name="nim" placeholder="NIM">
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label for="password" class="col-md-4 col-form-label">Password</label>
                            <div class="col-md-8">
                                <input id="password" type="password" class="form-control" name="password" required>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label for="status" class="col-md-4 col-form-label">Status</label>
                            <div class="col-md-8">
                                <select id="status" class="form-control" name="status" required>
                                    <option value="">Pilih Status</option>
                                    <option value="active">Active</option>
                                    <option value="pending">Pending</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showRoleFields() {
            var role = document.getElementById('role').value;
            document.getElementById('nidn-field').style.display = (role === 'dosen') ? 'block' : 'none';
            document.getElementById('nip-field').style.display = (role === 'baak' || role === 'staf') ? 'block' : 'none';
            document.getElementById('nim-field').style.display = (role === 'mahasiswa') ? 'block' : 'none';
        }
    </script>
@endsection
