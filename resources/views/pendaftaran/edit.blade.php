<form action="{{ route('pendaftaran.update', ['id' => $data['id']]) }}" method="POST" enctype="multipart/form-data" id="edit_pendaftaran">
    @method('PUT')
    {{ csrf_field() }}

    <input type="hidden" name="id" value="{{ $data['id'] }}">
    
    {{-- ... (semua input fields dari kode Anda sebelumnya tetap sama) ... --}}
    
    <div class="form-row label-font">
        <div class="form-group col-md-12">
            <label for="code" class="form-label">Kode Garansi</label>
            <input type="text" name="code" class="form-control" id="code" value="{{ $data['code'] }}" readonly>
        </div>
    </div>
    <div class="form-row label-font">
        <div class="form-group col-md-6">
            <label for="">Nama Konsumen</label>
            <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama Lengkap Konsumen" value="{{$data['nama'] ?? ''}}" required>
        </div>
        <div class="form-group col-md-6">
            <label for="">Tanggal Lahir Konsumen</label>
            @php
                $tanggalLahirEdit = '';
                if (!empty($data['tanggal'])) {
                    try {
                        if (strlen($data['tanggal']) === 8 && is_numeric($data['tanggal'])) {
                            $tanggalLahirEdit = \Carbon\Carbon::createFromFormat('dmY', $data['tanggal'])->format('Y-m-d');
                        } else {
                            $tanggalLahirEdit = \Carbon\Carbon::parse($data['tanggal'])->format('Y-m-d');
                        }
                    } catch (\Exception $e) { $tanggalLahirEdit = ''; }
                }
            @endphp
            <input type="date" class="form-control" name="tanggal" value="{{ $tanggalLahirEdit }}" placeholder="(Opsional)">
        </div>
    </div>
    <div class="form-row label-font">
        <div class="form-group col-md-6">
            <label for="">Email Konsumen</label>
            <input type="email" class="form-control" name="email" placeholder="Masukkan Email Konsumen" value="{{$data['email'] ?? ''}}" required>
        </div>
        <div class="form-group col-md-6">
            <label for="">No. Handphone Konsumen</label>
            <input type="tel" class="form-control" name="handphone" placeholder="Masukkan No. HP Konsumen" value="{{$data['handphone'] ?? ''}}" required>
        </div>
    </div>
    <div class="form-group label-font">
        <label for="">Alamat Konsumen</label>
        <input type="text" class="form-control" name="alamat" placeholder="Masukkan Alamat Lengkap Konsumen" value="{{$data['alamat'] ?? ''}}" required>
    </div>
    
    <div class="form-group label-font">
        <label for="dealer-dropdown-edit">Nama Dealer</label>
        <select id="dealer-dropdown-edit" class="form-control select2" name="dealer_id" required>
            <option value="">-- Pilih Dealer --</option>
            @foreach ($dealers as $dealer)
                <option value="{{ $dealer->id }}" 
                    {{ ((isset($data['dealer_id']) && $data['dealer_id'] == $dealer->id) || (isset($data['dealer']) && $data['dealer'] == $dealer->name)) ? 'selected' : '' }}>
                    {{ $dealer->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group label-font">
        <label for="">Alamat Reseller</label>
        <input type="text" class="form-control" name="alamat_reseller" placeholder="Masukkan Alamat Lengkap Reseller" value="{{$data['alamat_reseller'] ?? ''}}" required>
    </div>
    <div class="form-row label-font">
        <div class="form-group col-md-6">
            <label for="">No. Handphone Reseller</label>
            <input type="tel" class="form-control" name="handphone_reseller" placeholder="Masukkan No. HP Reseller" value="{{$data['handphone_reseller'] ?? ''}}" required>
        </div>
        <div class="form-group col-md-6">
            <label for="">Tanggal Pemasangan</label>
            @php
                $tglPemasanganEdit = '';
                if (!empty($data['tgl_pemasangan'])) {
                   try { $tglPemasanganEdit = \Carbon\Carbon::parse($data['tgl_pemasangan'])->format('Y-m-d'); } 
                   catch (\Exception $e) { $tglPemasanganEdit = ''; }
                }
            @endphp
            <input type="date" class="form-control" name="tgl_pemasangan" value="{{ $tglPemasanganEdit }}" required>
        </div>
    </div>

    <div class="mb-3">
        <label for="merek-dropdown-edit" class="form-label label-font">Merek Mobil</label>
        <select id="merek-dropdown-edit" class="form-control select2" name="merek_id">
            <option value="">-- Pilih Merek Mobil --</option>
            @foreach ($mereks as $m)
            <option value="{{$m->id}}" {{ (isset($data['merek_id']) && $data['merek_id'] == $m->id) ? 'selected' : '' }}>
                {{$m->name}}
            </option>
            @endforeach
        </select>
        <br>
        <label for="tipe-dropdown-edit" class="form-label label-font">Tipe Mobil</label>
        <select id="tipe-dropdown-edit" class="form-control select2" name="tipe_id">
            <option value="">-- Pilih Tipe Mobil --</option>
            @foreach ($tipes as $m)
            <option value="{{$m->id}}" {{ (isset($data['tipe_id']) && $data['tipe_id'] == $m->id) ? 'selected' : '' }}>
                {{$m->name}}
            </option>
            @endforeach
        </select>
    </div>
    <div class="form-row label-font">
        <div class="form-group col-md-6">
            <label for="">Nomor Rangka Kendaraan</label>
            <input type="text" name="nomor_rangka" class="form-control" placeholder="Masukkan Nomor Rangka" value="{{$data['nomor_rangka'] ?? ''}}" required>
        </div>
        <div class="form-group col-md-6">
            <label for="">Nomor Plat Kendaraan</label>
            <input type="text" name="nomor_plat" class="form-control" placeholder="Masukkan Nomor Plat" value="{{$data['nomor_plat'] ?? ''}}" required>
        </div>
    </div>
    <div class="mb-3">
        <label for="ppf-edit" class="form-label label-font">PPF</label>
        <select id="ppf-edit" class="form-control select2" name="ppf_id">
            <option value="">-- Pilih PPF --</option>
            @foreach ($res_ppf as $val)
            <option value="{{$val->id_sub_roll}}" {{ (isset($data['ppf_id']) && $val->id_sub_roll == $data['ppf_id']) ? 'selected' : '' }}>
                {{$val->kode_sub_roll}} - {{$val->nama_produk}}
            </option>
            @endforeach
        </select>
    </div>
    {{-- Sisa dropdown kaca film lainnya --}}
    
    <div class="modal-footer">
        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </div>
</form>

{{-- ====================================================================== --}}
{{-- ### SKRIP BARU YANG LEBIH BAIK ### --}}
{{-- Skrip ini akan otomatis mendeteksi modal dan memperbaiki masalah search. --}}
{{-- ====================================================================== --}}
<script>
    // Skrip ini tidak perlu dibungkus $(document).ready()
    // karena ia akan langsung berjalan saat form ini di-load (misalnya via AJAX)
    try {
        var form = $('#edit_pendaftaran');
        var selectElements = form.find('.select2');
        var parentModal = form.closest('.modal');

        if (parentModal.length > 0) {
            // Jika form ada DI DALAM MODAL, kita gunakan 'dropdownParent'
            selectElements.select2({
                dropdownParent: parentModal.find('.modal-content')
            });
        } else {
            // Jika form TIDAK di dalam modal, inisialisasi secara normal
            selectElements.select2();
        }
    } catch(e) {
        console.error("Gagal menginisialisasi Select2:", e);
    }
</script>