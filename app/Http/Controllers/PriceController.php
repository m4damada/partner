<?php

namespace App\Http\Controllers;

use App\Models\Price;
use App\Models\CarModel;
use App\Models\CarBrand;
use App\Models\FilmProduct;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PriceController extends Controller
{
    public function index()
    {
        $search = request('search');
        $prices = Price::with(['carModel.carBrand', 'filmProduct.filmBrand']);

        if ($search) {
            $searchWords = explode(' ', $search);

            foreach ($searchWords as $word) {
                $prices->where(function ($query) use ($word) {
                    $query->whereHas('carModel', function ($q_car) use ($word) {
                        $q_car->where('name', 'like', '%' . $word . '%')
                            ->orWhereHas('carBrand', function ($q_brand) use ($word) {
                                $q_brand->where('name', 'like', '%' . $word . '%');
                            });
                    })
                    ->orWhereHas('filmProduct', function ($q_film) use ($word) {
                        $q_film->where('name', 'like', '%' . $word . '%')
                            ->orWhereHas('filmBrand', function ($q_film_brand) use ($word) {
                                $q_film_brand->where('name', 'like', '%' . $word . '%');
                            });
                    });
                });
            }
        }

        $prices = $prices->paginate(14);
            
        return view('master.prices.index', compact('prices'));
    }

    public function create()
    {
        $carBrands = CarBrand::orderBy('name')->get(); 
        $filmProducts = FilmProduct::with('filmBrand')->orderBy('name')->get();

        return view('master.prices.create', compact('carBrands', 'filmProducts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'car_model_id' => [
                'required',
                'exists:car_models,id',
                Rule::unique('prices')->where(function ($query) use ($request) {
                    return $query->where('film_product_id', $request->film_product_id);
                }),
            ],
            'film_product_id' => 'required|exists:film_products,id',
            'price_front' => 'nullable|numeric|min:0',
            'price_side' => 'nullable|numeric|min:0',
            'price_rear' => 'nullable|numeric|min:0',
        ], [
            'car_model_id.unique' => 'Kombinasi Tipe Mobil dan Produk Film ini sudah memiliki harga. Silakan edit data yang sudah ada.'
        ]);

        Price::create($request->all());

        return redirect()->route('master.prices.index')
                        ->with('success', 'Harga berhasil disimpan.');
    }

    public function edit(Price $price)
    {
        $carModels = CarModel::with('carBrand')->orderBy('name')->get();
        $filmProducts = FilmProduct::with('filmBrand')->orderBy('name')->get();
        return view('master.prices.edit', compact('price', 'carModels', 'filmProducts'));
    }

    public function update(Request $request, Price $price)
    {
        $request->validate([
            'car_model_id' => [
                'required', 'exists:car_models,id',
                Rule::unique('prices')->where(function ($query) use ($request) {
                    return $query->where('film_product_id', $request->film_product_id);
                })->ignore($price->id),
            ],
            'film_product_id' => 'required|exists:film_products,id',
            'price_front' => 'nullable|numeric|min:0',
            'price_side' => 'nullable|numeric|min:0',
            'price_rear' => 'nullable|numeric|min:0',
        ], ['car_model_id.unique' => 'Kombinasi Tipe Mobil dan Produk Film ini sudah ada.']);
        
        $price->update($request->all());
        return redirect()->route('master.prices.index')->with('success', 'Harga berhasil diperbarui.');
    }

    public function destroy(Price $price)
    {
        $price->delete();
        return redirect()->route('master.prices.index')->with('success', 'Harga berhasil dihapus.');
    }
}