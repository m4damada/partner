@extends('master.master-admin')

@section('title')
    Data Pendaftaran Garansi | DrArtexFilms
@endsection

@push('page-styles')
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
<style>
    .table th, .table td {
        vertical-align: middle;
    }
    .badge {
        padding: 0.5em 0.75em;
        font-size: 0.8rem;
    }
    .copy-btn {
        font-size: 0.75rem;
    }
</style>
@endpush

@section('menunya')
    <h1 class="font-weight-bold" style="font-size: 24px;">Data Pendaftaran Garansi</h1>
@endsection

@section('menu')
    @include('sidebar')
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Daftar Kode Garansi</h4>
                <a href="{{url('input')}}" class="btn btn-secondary">+ Input Garansi</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="data-garansi" class="table dt-responsive nowrap" style="width: 100%">
                        <thead>
                            <tr>
                                {{-- ### URUTAN DAN PRIORITAS DIPERBAIKI ### --}}
                                <th>No</th>
                                <th data-priority="2">Nama Customer</th>
                                <th data-priority="1">Kode Garansi</th>
                                <th>Dealer</th>
                                <th>Jenis Mobil</th>
                                <th>Nomor Rangka</th>
                                <th>Nomor Plat</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('page-scripts')
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

<script>
$(document).ready(function() {
    $('#data-garansi').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: "{{ route('get-data-dealer') }}",
        language: {
            paginate: {
                next: '<i class="fa fa-angle-right" aria-hidden="true"></i>',
                previous: '<i class="fa fa-angle-left" aria-hidden="true"></i>'
            },
            search: "Telusuri:",
            lengthMenu: "Tampilkan _MENU_ entri"
        },
        columns: [
            {
                data: null,
                orderable: false,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            { data: 'nama', name: 'nama' },
            { 
                data: 'code',
                name: 'code',
                render: function(data, type, row) {
                    var codeText = data || '';
                    var buttonHtml = '';

                    if (row.status === 'unclaimed') {
                        buttonHtml = `
                            <button class="btn btn-outline-secondary btn-xs py-0 px-1 ms-2 copy-btn" 
                                    data-code="${codeText}" 
                                    title="Salin Kode">
                                <i class="far fa-copy"></i>
                            </button>
                        `;
                    } else {
                        buttonHtml = `
                            <button class="btn btn-outline-secondary btn-xs py-0 px-1 ms-2" disabled>
                                <i class="far fa-copy" style="opacity: 0.5;"></i>
                            </button>
                        `;
                    }

                    return `
                        <div class="d-flex justify-content-between align-items-center">
                            <span>${codeText}</span>
                            ${buttonHtml}
                        </div>
                    `;
                }
            },
            { data: 'dealer', name: 'dealer' },
            { data: 'tipe', name: 'tipe' },
            { data: 'nomor_rangka', name: 'nomor_rangka' },
            { data: 'nomor_plat', name: 'nomor_plat' },
            {
                data: 'status',
                name: 'status',
                render: function(data, type, row) {
                    if (row.status == 'claimed' || row.status == 'terverifikasi') {
                        return '<span class="badge bg-success">Terverifikasi <i class="fas fa-check-circle"></i></span>';
                    } else if (row.status == 'pending') {
                        return '<span class="badge bg-danger">Pending...</span>';
                    } else { 
                        return `<span class="badge bg-warning text-dark">Belum Klaim</span>`;
                    }
                }
            },
            {
                data: 'id',
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    return `
                        <button class="btn btn-sm btn-outline-info" title="Detail" onclick="event.preventDefault(); $.popup({ url: '/detail-dealer/${row.id}/', title: 'Detail Pendaftaran', modalSize: 'lg' })">
                            <i class="far fa-eye"></i> Detail
                        </button>
                    `;
                }
            }
        ]
    });

    $('#data-garansi tbody').on('click', '.copy-btn', function(event) {
        event.stopPropagation(); 
        
        var codeToCopy = $(this).data('code');
        var button = $(this);

        navigator.clipboard.writeText(codeToCopy).then(function() {
            var originalIcon = button.html(); 
            button.html('<i class="fas fa-check"></i>');
            button.removeClass('btn-outline-secondary').addClass('btn-success');

            setTimeout(function() {
                button.html(originalIcon);
                button.removeClass('btn-success').addClass('btn-outline-secondary');
            }, 2000);

        }).catch(function(err) {
            console.error('Gagal menyalin teks: ', err);
            alert('Gagal menyalin kode.');
        });
    });
});
</script>
@endpush