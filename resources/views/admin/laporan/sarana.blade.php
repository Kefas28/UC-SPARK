@extends('admin.layouts.main')

@section('content-admin')
    <br>
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Laporan Peminjaman Sarana</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.laporan.sarana.export') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="tanggal_mulai">Tanggal Mulai</label>
                                <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="tanggal_selesai">Tanggal Selesai</label>
                                <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai"
                                    required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="format">Format</label>
                                <select class="form-control" id="format" name="format" required>
                                    <option value="pdf">PDF</option>
                                    <option value="excel">Excel</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Export Laporan</button>
                </form>
            </div>
        </div>
    </div>
@endsection
