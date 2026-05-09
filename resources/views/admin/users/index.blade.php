@extends('layouts.app')

@section('content')

<h1 class="h3 mb-2 text-gray-800">Data Karyawan</h1>
<p class="mb-4">
    DataTables example (SB Admin 2)
</p>

<div class="card shadow mb-4">

    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            Data Karyawan
        </h6>

        <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Data
        </a>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">

                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Kantor</th>
                        <th>Umur</th>
                        <th>Tanggal Masuk</th>
                        <th>Gaji</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>1</td>
                        <td>Tiger Nixon</td>
                        <td>System Architect</td>
                        <td>Edinburgh</td>
                        <td>61</td>
                        <td>2011/04/25</td>
                        <td>$320,800</td>

                        <td>
                            <a href="#" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <a href="#" class="btn btn-danger btn-sm">
                                Hapus
                            </a>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>
</div>

@endsection

@push('styles')
<link href="{{ asset('bootstrap/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script src="{{ asset('bootstrap/vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('bootstrap/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

<script>
$(document).ready(function() {
    $('#dataTable').DataTable();
});
</script>
@endpush