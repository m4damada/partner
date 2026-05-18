@extends('layouts.app2')

@section('title', 'Kalkulasi Harga Pemasangan Kaca Film')
@push('styles')
<style>
    
</style>
@endpush


@section('content')
<div class="calculator-container">
    <h2 class="mb-4 text-center">Kalkulasi Harga Window Film</h2>
    <div class="row g-5">
        {{-- Bagian Form Input Kiri --}}
        <div class="col-md-7">
            <h4 class="mb-3">1. Pilih Mobil Anda</h4>
            <div class="row g-3">
                <div class="col-sm-6">
                    <label for="car-brand" class="form-label">Merek Mobil</label>
                    <select class="form-select" id="car-brand" required>
                        <option value="">-- Pilih Merek --</option>
                        @foreach($carBrands as $brand)
                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6">
                    <label for="car-model" class="form-label">Tipe Mobil</label>
                    <select class="form-select" id="car-model" required disabled>
                        <option value="">-- Pilih Merek Dahulu --</option>
                    </select>
                </div>
            </div>

            <hr class="my-4">

            <h4 class="mb-3">2. Pilih Kaca Film</h4>
            <p class="text-muted">Pilih merek dan nama kaca film untuk setiap bagian.</p>

            {{-- Card Kaca Depan --}}
            <div class="card mb-3">
                <div class="card-header">Kaca Depan</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label">Merek Film</label>
                            <select class="form-select film-brand" data-position="front">
                                <option value="">-- Pilih Merek --</option>
                                @foreach($filmBrands as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Nama Film</label>
                            <select class="form-select film-product" id="film-product-front" data-position="front" disabled>
                                <option value="">-- Pilih Merek Film --</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Card Kaca Samping --}}
            <div class="card mb-3">
                <div class="card-header">Kaca Samping (Kanan-Kiri)</div>
                <div class="card-body">
                     <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label">Merek Film</label>
                            <select class="form-select film-brand" data-position="side">
                                <option value="">-- Pilih Merek --</option>
                                @foreach($filmBrands as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Nama Film</label>
                            <select class="form-select film-product" id="film-product-side" data-position="side" disabled>
                                <option value="">-- Pilih Merek Film --</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Card Kaca Belakang --}}
            <div class="card mb-3">
                <div class="card-header">Kaca Belakang</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label">Merek Film</label>
                            <select class="form-select film-brand" data-position="rear">
                                <option value="">-- Pilih Merek --</option>
                                @foreach($filmBrands as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Nama Film</label>
                            <select class="form-select film-product" id="film-product-rear" data-position="rear" disabled>
                                <option value="">-- Pilih Merek Film --</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-5">
            <div class="summary position-sticky" style="top: 2rem;">
                <div style="text-align:center; padding:5px; padding-bottom:25px;"><img src="{{ asset('storage/logo.png') }}" width="50%" alt="logo">  
                    <h4 class="justify-content-between align-items-center mt-2">
                        <span class="text-primary">Rincian Biaya</span>
                    </h4>
                </div> 
                <ul class="list-group mb-3">
                    <li class="list-group-item d-flex justify-content-between bg-light">
                        <div>
                            <h6 class="my-0">Nama Dealer</h6>
                        </div>
                        <span class="text-muted">{{ auth()->user()->name }}</span>
                    </li>
                        <div><h6 class="my-2">Kaca Film :</h6></div>
                        <li class="list-group-item d-flex justify-content-between lh-sm">
                        <div>
                            <h6 class="my-0">Kaca Depan</h6>
                            <small class="text-muted" id="film-name-front">Belum dipilih</small>
                        </div>
                        <span class="text-muted" id="price-display-front">Rp 0</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between lh-sm">
                        <div>
                            <h6 class="my-0">Kaca Samping</h6>
                            <small class="text-muted" id="film-name-side">Belum dipilih</small>
                        </div>
                        <span class="text-muted" id="price-display-side">Rp 0</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between lh-sm">
                        <div>
                            <h6 class="my-0">Kaca Belakang</h6>
                            <small class="text-muted" id="film-name-rear">Belum dipilih</small>
                        </div>
                        <span class="text-muted" id="price-display-rear">Rp 0</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between bg-light">
                        <span class="fw-bold">Subtotal</span>
                        <strong id="subtotal-display">Rp 0</strong>
                    </li>
                </ul>

                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="use-discount">
                    <label class="form-check-label" for="use-discount">Diskon</label>
                </div>

                <div class="input-group mt-2" id="discount-wrapper" style="display: none;">
                    <input type="number" class="form-control" id="discount-percentage" placeholder="Persentase" min="0" max="100">
                    <span class="input-group-text">%</span>
                </div>

                <hr>

                 <ul class="list-group mb-3">
                     <li class="list-group-item d-flex justify-content-between">
                        <span>Total Akhir</span>
                        <strong id="grand-total-display">Rp 0</strong>
                    </li>
                </ul>

                {{-- Step 1: Tambahkan Tombol Print --}}
                <button id="print-button" class="btn btn-primary w-100 mt-3" disabled>🖨️ Cetak</button>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {

    function initializeSelect2(selector) {
        selector.select2({ theme: 'bootstrap-5', placeholder: $(this).data('placeholder') || '-- Pilih --' });
    }
    initializeSelect2($('#car-brand'));
    initializeSelect2($('.film-brand'));
    $('#car-model, .film-product').select2({ theme: 'bootstrap-5', placeholder: '-- Isi Form Merek Dahulu --' });

    const state = {
        carModelId: null,
        prices: { front: 0, side: 0, rear: 0 },
        discountPercentage: 0
    };

    const carBrandSelect = $('#car-brand');
    const carModelSelect = $('#car-model');
    const printButton = $('#print-button');
    const formatCurrency = (value) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(value);

    carBrandSelect.on('change', function () {
        const brandId = $(this).val();
        carModelSelect.empty().prop('disabled', true);
        if (!brandId) { resetAllSelections(); return; }
        fetch(`/api/car-models/${brandId}`).then(response => response.json())
            .then(models => {
                carModelSelect.append(new Option('-- Pilih Tipe --', ''));
                models.forEach(model => { carModelSelect.append(new Option(model.name, model.id)); });
                carModelSelect.prop('disabled', false).trigger('change');
            });
    });
    carModelSelect.on('change', function() {
        state.carModelId = $(this).val();
        resetAllSelections();
    });
    
    $('.film-brand').on('change', function() {
        const filmBrandId = $(this).val();
        const position = $(this).data('position');
        const productSelect = $(`#film-product-${position}`);

        productSelect.empty().prop('disabled', true).trigger('change');

        if (!state.carModelId) {
            if (filmBrandId) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Tunggu Dulu...',
                    text: 'Silakan pilih Tipe Mobil terlebih dahulu!',
                    confirmButtonColor: '#0d6efd'
                });
                $(this).val(null).trigger('change');
            }
            return;
        }

        if (!filmBrandId) {
            return;
        }

        fetch(`/api/available-films/${filmBrandId}/${state.carModelId}`)
            .then(response => response.json())
            .then(productsWithPrices => {
                productSelect.append(new Option('-- Pilih Nama Film --', ''));
                
                productsWithPrices.forEach(product => {
                    let isDisabled = false;
                    let priceForPosition = 0;
                    
                    if (position === 'front') priceForPosition = product.price_front;
                    else if (position === 'side') priceForPosition = product.price_side;
                    else if (position === 'rear') priceForPosition = product.price_rear;
                    
                    if (priceForPosition <= 0) isDisabled = true;

                    const option = new Option(product.name, product.id);
                    if (isDisabled) $(option).prop('disabled', true);
                    
                    $(option).data('price', priceForPosition);
                    productSelect.append(option);
                });

                productSelect.prop('disabled', false).trigger('change');
            });
    });
    
    $(document).on('change', '.film-product', function() {
        const selectedOption = $(this).find('option:selected');
        const position = $(this).data('position');
        const price = selectedOption.data('price') || 0;
        
        state.prices[position] = price;
        $(`#film-name-${position}`).text(selectedOption.text());
        updateDisplay();
    });

    $('#use-discount').on('change', function() {
        $('#discount-wrapper').toggle(this.checked);
        if (!this.checked) { $('#discount-percentage').val(''); state.discountPercentage = 0; }
        updateDisplay();
    });
    $('#discount-percentage').on('input', function() {
        state.discountPercentage = parseFloat($(this).val()) || 0;
        updateDisplay();
    });
    printButton.on('click', function() {
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        $('#print-date').text(new Date().toLocaleDateString('id-ID', options));
        window.print();
    });

    function updateDisplay() {
        $('#price-display-front').text(formatCurrency(state.prices.front));
        $('#price-display-side').text(formatCurrency(state.prices.side));
        $('#price-display-rear').text(formatCurrency(state.prices.rear));
        const subtotal = state.prices.front + state.prices.side + state.prices.rear;
        $('#subtotal-display').text(formatCurrency(subtotal));
        const discountAmount = subtotal * (state.discountPercentage / 100);
        const grandTotal = subtotal - discountAmount;
        $('#grand-total-display').text(formatCurrency(grandTotal));
        printButton.prop('disabled', subtotal <= 0);
    }
    
    function resetAllSelections() {
        $('.film-product').each(function() {
            $(this).empty().prop('disabled', true).trigger('change');
            const position = $(this).data('position');
            state.prices[position] = 0;
            $(`#film-name-${position}`).text("Belum dipilih");
        });
        $('.film-brand').val(null).trigger('change');
        updateDisplay();
    }
});
</script>
@endpush