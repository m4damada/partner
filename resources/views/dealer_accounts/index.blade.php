@extends('master.master-admin')
@section('title', 'Manajemen Akun Dealer')
@section('menunya')
    <h1 class="font-weight-bold" style="font-size: 24px;">Manajemen Akun Dealer</h1>
@endsection
@section('menu')
    @include('sidebar')
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Daftar Akun Dealer</h4>
                    <a href="{{ route('dealer-accounts.create') }}" class="btn btn-hblack waves-effect waves-light mb-4"><i class="mdi mdi-plus me-1"></i>Tambah Akun Dealer</a>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <div>
                        <table id="dealerAccountsTable" class="display" style="min-width: 845px">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Tanggal Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('page-scripts')
<script>
    $(document).ready(function() {
        $('#dealerAccountsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('dealer-accounts.getData') }}",

            language: {
                paginate: {
                    next: '<i class="fa fa-angle-double-right" aria-hidden="true"></i>',
                    previous: '<i class="fa fa-angle-double-left" aria-hidden="true"></i>'
                }
            },

            columns: [
                { data: null, name: 'DT_RowIndex', orderable: false, searchable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                { data: 'created_at', name: 'created_at',
                    render: function(data) {
                        return new Date(data).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
                    }
                },
                {
                  data: 'id', name: 'id', orderable: false, searchable: false,
                    render: function(data, type, row) {
                        let editUrl = `{{ route('dealer-accounts.edit', ':id') }}`.replace(':id', data);
                        let deleteUrl = `{{ route('dealer-accounts.destroy', ':id') }}`.replace(':id', data);
                        
                        let deleteForm = `
                        <form action="${deleteUrl}" method="POST" style="display:inline;" class="delete-form" data-name="${row.name}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger shadow btn-xs sharp" title="Hapus"><i class="fa fa-trash"></i></button>
                        </form>`;
                        
                        let editButton = `<a href="${editUrl}" class="btn btn-secondary shadow btn-xs sharp me-1" title="Edit"><i class="fa fa-pencil-alt"></i></a>`;

                        return `<div class="d-flex">${editButton} ${deleteForm}</div>`;
                    }
                }
            ]
        });
        $(document).on('submit', '.delete-form', function(e) {
            e.preventDefault();

            var form = this;
            var name = $(this).data('name');

            Swal.fire({
                    title: "Apakah anda Yakin Untuk Menghapus Akun "+name+"?",
                    text: "anda tidak bisa mengembalikan Akun ini!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: 'Ya, Hapus itu!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush