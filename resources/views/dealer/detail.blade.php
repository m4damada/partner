<form action="detail-pendaftaran" method="GET" enctype="multipart/form-data" id="detail_pendaftaran">
    {{ csrf_field() }}
    <input type="hidden" name="id" value="{{ $data['id'] }}">
    <div class="form-row label-font">
        <div class="form-group col-md-12">
            <label for="code" class="form-label">Kode Garansi</label>
            <input type="text" name="code" class="form-control" id="code" value="{{ $data['code'] }}" readonly>
        </div>
    </div>
    <div class="form-row label-font">
        <div class="form-group col-md-6">
            <label for="">Nama Konsumen</label>
            <input type="text" name="nama" class="form-control" value="{{$data['nama']}}" readonly>
        </div>
        <div class="form-group col-md-6">
            <label for="">Tanggal Lahir Konsumen</label>
            @php
                $tanggalLahir = '';
                if ($data['tanggal']) {
                    try {
                        $tanggalLahir = \Carbon\Carbon::parse($data['tanggal'])->format('d-m-Y');
                    } catch (\Exception $e) {
                        $tanggalLahir = \Carbon\Carbon::createFromFormat('dmY', $data['tanggal'])->format('d-m-Y');
                    }
                }
            @endphp
            <input type="text" class="form-control" name="tanggal" value="{{ $tanggalLahir }}" readonly>
        </div>
    </div>
    <div class="form-row label-font">
        <div class="form-group col-md-6">
            <label for="">Email Konsumen</label>
            <input type="email" class="form-control" name="email" value="{{$data['email']}}" readonly>
        </div>
        <div class="form-group col-md-6">
            <label for="">No. Handphone Konsumen</label>
            <input type="tel" class="form-control" name="handphone" value="{{$data['handphone']}}" readonly>
        </div>
    </div>
    <div class="form-group label-font">
        <label for="">Alamat Konsumen</label>
        <input type="text" class="form-control" name="alamat" value="{{$data['alamat']}}" readonly>
    </div>
    <div class="form-group label-font">
        <label for="">Nama Dealer</label>
        <input type="text" class="form-control" name="dealer" value="{{$data['dealer']}}" readonly>
    </div>
    <div class="form-group label-font">
        <label for="">Alamat Reseller</label>
        <input type="text" class="form-control" name="alamat_reseller" value="{{$data['alamat_reseller']}}" readonly>
    </div>
    <div class="form-row label-font">
        <div class="form-group col-md-6">
            <label for="">No. Handphone Reseller</label>
            <input type="tel" class="form-control" name="handphone_reseller" value="{{$data['handphone_reseller']}}" readonly>
        </div>
        <div class="form-group col-md-6">
            <label for="">Tanggal Pemasangan</label>
            <input type="text" class="form-control" name="tgl_pemasangan" value="@if($data['tgl_pemasangan']){{ \Carbon\Carbon::parse($data['tgl_pemasangan'])->format('d-m-Y') }}@endif" readonly>
        </div>
    </div>
    <div class="mb-3">
        <label for="" class="form-label label-font">Merek Mobil</label>
        <select class="form-control select2" name="merek" disabled>
            <option value="">-- Pilih Merek Mobil --</option>
            @foreach ($mereks as $m)
            <option value="{{$m->id}}" @if(isset($data['merek']) && $data['merek'] == $m->id) selected @endif>
                {{$m->name}}
            </option>
            @endforeach
        </select>
        <br>
        <label for="" class="form-label label-font">Tipe Mobil</label>
        <select class="form-control select2" name="tipe" disabled>
        <option value="">-- Pilih Tipe Mobil --</option>
            @foreach ($tipes as $m)
            <option value="{{$m->id}}" @if(isset($data['tipe']) && $data['tipe'] == $m->id) selected @endif>
                {{$m->name}}
            </option>
            @endforeach
        </select>
    </div>
    <div class="form-row label-font">
        <div class="form-group col-md-6">
            <label for="">Nomor Rangka Kendaraan</label>
            <input type="text" name="nomor_rangka" class="form-control" value="{{$data['nomor_rangka']}}" readonly>
        </div>
        <div class="form-group col-md-6">
            <label for="">Nomor Plat Kendaraan</label>
            <input type="text" name="nomor_plat" class="form-control" value="{{$data['nomor_plat']}}" readonly>
        </div>
    </div>
    <div class="mb-3">
        <label for="" class="form-label label-font">PPF</label>
        <select class="form-control select2" name="ppf" disabled>
            <option value="">-- Pilih PPF --</option>
            @foreach ($res_ppf as $val)
            <option value="{{$val->id_sub_roll}}" {{ ($val->id_sub_roll == $data['ppf'])? 'selected' : '' }}>
                {{$val->kode_sub_roll}} - {{$val->nama_produk}}
            </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="front_window" class="form-label label-font">Kaca Film Depan</label>
        <select class="form-control select2" name="front_window" disabled>
            <option value="">-- Pilih Kaca Film --</option>
            @foreach ($res_window as $m)
            <option value="{{$m->id_sub_roll}}" {{ ($m->id_sub_roll == $data['front_window'])? 'selected' : '' }}>
                {{$m->kode_sub_roll}} - {{ $m->nama_produk }}
            </option>
            @endforeach
        </select>
        <br>
        <label for="side_front_window" class="form-label label-font">Kaca Film Samping Depan</label>
        <select class="form-control select2" name="side_front_window" disabled>
            <option value="">-- Pilih Kaca Film --</option>
            @foreach ($res_window as $m)
            <option value="{{$m->id_sub_roll}}" {{ ($m->id_sub_roll == $data['side_front_window'])? 'selected' : '' }}>
                {{$m->kode_sub_roll}} - {{ $m->nama_produk }}
            </option>
            @endforeach
        </select>
        <br>
        <label for="side_back_window" class="form-label label-font">Kaca Film Samping Belakang</label>
        <select class="form-control select2" name="side_back_window" disabled>
            <option value="">-- Pilih Kaca Film --</option>
            @foreach ($res_window as $m)
            <option value="{{$m->id_sub_roll}}" {{ ($m->id_sub_roll == $data['side_back_window'])? 'selected' : '' }}>
                {{$m->kode_sub_roll}} - {{ $m->nama_produk }}
            </option>
            @endforeach
        </select>
        <br>
        <label for="back_window" class="form-label label-font">Kaca Film Belakang</label>
        <select class="form-control select2" name="back_window" disabled>
            <option value="">-- Pilih Kaca Film --</option>
            @foreach ($res_window as $m)
            <option value="{{$m->id_sub_roll}}" {{ ($m->id_sub_roll == $data['back_window'])? 'selected' : '' }}>
                {{$m->kode_sub_roll}} - {{ $m->nama_produk }}
            </option>
            @endforeach
        </select>
        <br>
        <label for="" class="form-label label-font">Panoramic & Rear Protection</label>
        <select class="form-control select2" name="panoramic" disabled>
            <option value="">-- Pilih Kaca Film --</option>
            @foreach ($res_panoramic as $m)
            <option value="{{$m->id_sub_roll}}" {{ ($m->id_sub_roll == $data['panoramic'])? 'selected' : '' }}>
                {{$m->kode_sub_roll}} - {{ $m->nama_produk }}
            </option>
            @endforeach
        </select>
    </div>
    <div class="form-group label-font">
        <label for="">Bukti Invoice</label>
        @if(!empty($data['invoice_path']))
            <div>
                <a href="{{ Storage::url($data['invoice_path']) }}" target="_blank" title="Klik untuk melihat ukuran penuh">
                    <img src="{{ Storage::url($data['invoice_path']) }}" alt="Bukti Invoice" style="max-width: 100%; height: auto; border: 1px solid #ddd; border-radius: 5px; margin-top: 5px;">
                </a>
            </div>
        @else
            <p class="form-control-static">-- Invoice tidak diunggah --</p>
        @endif
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
    </div>
</form>