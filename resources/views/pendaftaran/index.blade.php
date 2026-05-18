@extends('master.master-admin')

@section('title')
    Histori Pendaftaran | DrArtexFilms
@endsection

@section('header')
@endsection

@section('navbar')
    @parent
@endsection

@section('menunya')
    <h1 class="font-weight-bold" style="font-size: 24px;">Histori Pendaftaran Garansi<h1>
@endsection

@section('menu')
    @include('sidebar')
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Data Pendaftaran Garansi</h4>
                    <!-- center modal -->
                    <div>
                        <button class="btn btn-secondary waves-effect waves-light mb-4" onclick="printDiv('cetak')"><i
                            class="fa fa-print"> </i></button>
                        <button type="button" data-url="generate-kode" class="btn btn-hblack waves-effect waves-light mb-4 generate_kode" id="" title="Generate Kode"><i class="mdi mdi-shape-circle-plus me-1"></i>Generate Kode</button>
                    </div>
                    <div class="modal fade modal" role="dialog" aria-labelledby="mySmallModalLabel"
                        aria-hidden="true" id="modalTambah">
                        <div class="modal-dialog modal-xl">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Tambah Pendaftaran Garansi</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form action="save-pendaftaran" method="POST" enctype="multipart/form-data">
                                        <div class="form-row label-font">
                                            <div class="form-group col-md-6">
                                                <label for="">Nama Konsumen</label>
                                                <input type="text" name="nama" class="form-control" id="" placeholder="Ketikkan nama lengkap konsumen" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="">Tanggal Lahir Konsumen</label>
                                                <input type="date" class="form-control" name="tanggal" id="" placeholder="Ketikkan tanggal lahir konsumen" required>
                                            </div>
                                        </div>
                                        <div class="form-row label-font">
                                            <div class="form-group col-md-6">
                                                <label for="">Email Konsumen</label>
                                                <input type="email" class="form-control" name="email" id="" placeholder="Ketikkan email konsumen" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="">No. Handphone Konsumen</label>
                                                <input type="tel" class="form-control" name="handphone" id="" placeholder="Ketikkan no. hp konsumen" required>
                                            </div>
                                        </div>
                                        <div class="form-group label-font">
                                            <label for="">Alamat Konsumen</label>
                                            <input type="text" class="form-control" name="alamat" id="" placeholder="Ketikkan alamat lengkap konsumen" required>
                                        </div>
                                        <div class="form-group label-font">
                                            <label for="" class="form-label label-font">Merek Mobil</label>
                                            <select id="" class="form-control select2" name="merk">
                                                <option value="" disabled selected option>-- Pilih merek mobil --</option>
                                                @foreach ($mereks as $m)
                                                    <option value="{{ $m->id }}">{{ $m->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group label-font">
                                            <label for="" class="form-label label-font">Tipe Mobil</label>
                                            <select id="" class="form-control select2" name="tipe">
                                                <option value="" disabled selected option>-- Pilih tipe mobil --</option>
                                                @foreach ($tipes as $m)
                                                    <option value="{{ $m->id }}">{{ $m->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-row label-font">
                                            <div class="form-group col-md-6">
                                                <label for="">Nomor Rangka Kendaraan</label>
                                                <input type="text" name="nomor_rangka" class="form-control" id="" placeholder="Masukkan nomor rangka kendaraan" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="">Nomor Plat Kendaraan</label>
                                                <input type="text" name="nomor_plat" class="form-control" id="" placeholder="Masukkan nomor plat kendaraan" required>
                                            </div>
                                        </div>
                                        <div class="form-group label-font">
                                            <label for="" class="form-label label-font">Paint Protection Film</label>
                                            <select id="" class="form-control select2" name="ppf">
                                                <option value="" disabled selected option>-- Pilih PPF --</option>
                                                @foreach ($res_ppf as $val)
                                                    @if($val->is_pakai != 1)
                                                        <option value="{{ $val->id_sub_roll }}">{{ $val->kode_sub_roll }} - {{$val->nama_produk}}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group label-font">
                                            <label for="" class="form-label label-font">Kaca Film Depan</label>
                                            <select id="" class="form-control select2" name="front_window">
                                                <option value="" disabled selected option>-- Pilih kaca film depan --</option>
                                                @foreach ($res_window as $m)
                                                    @if($m->is_pakai != 1)
                                                        <option value="{{ $m->id_sub_roll }}">{{ $m->kode_sub_roll }} - {{ $m->nama_produk }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group label-font">
                                            <label for="" class="form-label label-font">Kaca Film Samping</label>
                                            <select id="" class="form-control select2" name="side_window">
                                                <option value="" disabled selected option>-- Pilih kaca film samping --</option>
                                                @foreach ($res_window as $m)
                                                    @if($m->is_pakai != 1)
                                                        <option value="{{ $m->id_sub_roll }}">{{ $m->kode_sub_roll }} - {{ $m->nama_produk }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group label-font">
                                            <label for="" class="form-label label-font">Kaca Film Belakang</label>
                                            <select id="" class="form-control select2" name="back_window">
                                                <option value="" disabled selected option>-- Pilih kaca film belakang --</option>
                                                @foreach ($res_window as $m)
                                                    @if($m->is_pakai != 1)
                                                        <option value="{{ $m->id_sub_roll }}">{{ $m->kode_sub_roll }} - {{ $m->nama_produk }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group label-font">
                                            <label for="" class="form-label label-font">Panoramic & Rear Protection</label>
                                            <select id="" class="form-control select2" name="panoramic">
                                                <option value="" disabled selected option>-- Pilih Panoramic --</option>
                                                @foreach ($res_panoramic as $m)
                                                    @if($m->is_pakai != 1)
                                                        <option value="{{ $m->id_sub_roll }}">{{ $m->kode_sub_roll }} - {{ $m->nama_produk }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="modal-footer border-top-0 d-flex">
                                            <button type="submit" name="add" class="btn btn-twhite">Tambah Data</button>
                                        </div>
                                    </form>
                                </div>
                            </div><!-- /.modal-content -->
                        </div><!-- /.modal-dialog -->
                    </div><!-- /.modal -->
                </div>
                <div class="card-body">
                    <div class="table-responsive" id="cetak">
                        {{ csrf_field() }}
                        <table id="pendaftaran" class="display" style="width: 100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Garansi</th>
                                    <th>Nama Pemilik</th>
                                    <th>Dealer</th>
                                    <th>Merek Mobil</th>
                                    <th>Jenis Mobil</th>
                                    <th>Nomor Rangka</th>
                                    <th>Nomor Plat</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('footer')
@endsection

@push('page-scripts')
<script>
    $(document).on('click', '.generate_kode', function(e) {
        e.preventDefault();
        var link = $(this).data('url');
        var type = $(this).data('type') ?? '';
        var get_produk = $(this).data('get_produk') ?? '';

        // Menambahkan atribut 'required' pada HTML untuk validasi dasar browser
        var swalHtmlContent = `
            <div style="text-align: left; font-size: 14px;">
                <label class="label-generate-form fw-bold">Pilih jumlah Code:</label>
                <select id="jumlahData" class="form-select" required>
                    <option value="" selected disabled>-- Pilih jumlah --</option>
                    <option value="1">1 data</option>
                    <option value="10">10 data</option>
                    <option value="20">20 data</option>
                    <option value="50">50 data</option>
                    <option value="100">100 data</option>
                </select>
                <label class="label-generate-form mt-2 fw-bold">Nama Dealer:</label>
                <select id="dealer" class="form-control" style="width: 100%;" required></select>
            </div>`;

        function handleAjaxSubmit(data) {
            Swal.fire({
                title: 'Memproses...', text: 'Mohon tunggu sebentar.',
                allowOutsideClick: false, didOpen: () => { Swal.showLoading() }
            });
            $.ajax({
                url: link, method: 'GET', data: data,
                success: function(response) {
                    Swal.fire('Sukses!', 'Data berhasil di-generate.', 'success')
                        .then(() => { window.location.reload(); });
                },
            });
        }

        if (type != 'roll' && type != 'sub_roll') {
            swalHtmlContent += `
                <div style="text-align: left; font-size: 14px;">
                    <label class="label-generate-form mt-2 fw-bold">Pilih tanggal:</label>
                    <input type="date" id="tanggalData" class="form-control" required>
                </div>`;

            Swal.fire({
                title: 'Generate Kode Garansi',
                html: swalHtmlContent,
                focusConfirm: false, showCancelButton: true,
                confirmButtonText: 'Ya, Generate!', cancelButtonText: 'Batal',
                onOpen: () => {
                    $('#dealer').select2({
                        placeholder: 'Ketik untuk mencari nama dealer...',
                        dropdownParent: $('.swal2-container'),
                        ajax: {
                            url: "{{ route('select2.dealers') }}",
                            dataType: 'json', delay: 250,
                            processResults: function(data) { return { results: data }; },
                            cache: true
                        }
                    });
                },
                preConfirm: () => {

                    const jumlah = $('#jumlahData').val();
                    const dealer = $('#dealer').val();
                    const tanggal = $('#tanggalData').val();

                    if (!jumlah || !dealer || !tanggal) {
                        Swal.showValidationMessage('Harap lengkapi semua field: Jumlah, Dealer, dan Tanggal.');
                        return false;
                    }

                    var dealerSelection = $('#dealer').select2('data')[0];
                    return {
                        jumlah: jumlah,
                        dealer: dealerSelection ? dealerSelection.text : '',
                        tanggal: tanggal
                    };
                }
            }).then((result) => {
                if (result.value) { handleAjaxSubmit(result.value); }
            });

        } else {
            
            var from = (type == 'sub_roll') ? 'sub_roll' : '';
            $.ajax({
                url: get_produk,
                data: { from: from },
                method: 'GET',
                success: function(response) {
                    let produkOptions = '<option value="" selected disabled>-- Pilih produk --</option>';
                    response.forEach(function(produk) {
                        var value = (type == 'roll') ? produk.id : `${produk.id}-${produk.roll_name}`;
                        var text = (type == 'roll') ? produk.nama_produk : `${produk.roll_name} - ${produk.nama_produk}`;
                        produkOptions += `<option value="${value}">${text}</option>`;
                    });
                    swalHtmlContent += `
                        <div style="text-align: left; font-size: 14px;">
                            <label class="label-generate-form mt-2 fw-bold">Pilih produk:</label>
                            <select id="produkData" class="form-select select2" required>${produkOptions}</select>
                        </div>`;
                    
                    Swal.fire({
                        title: 'Generate Kode?',
                        html: swalHtmlContent,
                        focusConfirm: false,
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Generate Data!',
                        onOpen: () => {
                            $('#dealer').select2({
                                placeholder: 'Ketik untuk mencari nama dealer...',
                                dropdownParent: $('.swal2-container'),
                                ajax: { url: "{{ route('select2.dealers') }}", dataType: 'json', delay: 250, processResults: function(data) { return { results: data }; }, cache: true }
                            });
                            if (jQuery.fn.select2) {
                                $('#produkData').select2({ dropdownParent: $('.swal2-container') });
                            }
                        },
                        preConfirm: () => {
                            // ini validasi
                            const jumlah = $('#jumlahData').val();
                            const dealer = $('#dealer').val();
                            const produk = $('#produkData').val();

                            if (!jumlah || !dealer || !produk) {
                                Swal.showValidationMessage('Harap lengkapi semua form: Jumlah, Nama Dealer, dan Tanggal.');
                                return false; // Code Untuk Menghentikan submit :)
                            }

                            var dealerSelection = $('#dealer').select2('data')[0];
                            return {
                                jumlah: jumlah,
                                dealer: dealerSelection ? dealerSelection.text : '',
                                produk: produk,
                                type: type
                            };
                        }
                    }).then((result) => {
                        if (result.value) { handleAjaxSubmit(result.value); }
                    });
                },
                error: function() {
                    Swal.fire('Gagal!', 'Gagal generate code!', 'error');
                }
            });
        }
    });
</script>
@endpush