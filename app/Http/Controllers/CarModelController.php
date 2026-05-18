<?php

namespace App\Http\Controllers;

use App\Models\CarModel;
use App\Models\CarBrand;
use Illuminate\Http\Request;

class CarModelController extends Controller
{
    public function index()
    {
        $search = request('search');

        $carModels = CarModel::with('carBrand')
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%')
                            ->orWhereHas('carBrand', function ($q) use ($search) {
                                $q->where('name', 'like', '%' . $search . '%');
                            });
            })
            ->paginate(14);

        return view('master.car_models.index', compact('carModels'));
    }

    public function create()
    {
        $carBrands = CarBrand::orderBy('name')->get();
        return view('master.car_models.create', compact('carBrands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'car_brand_id' => 'required|exists:car_brands,id',
        ]);
        CarModel::create($request->all());
        return redirect()->route('master.car-models.index')->with('success', 'Tipe Mobil berhasil dibuat.');
    }

    public function edit(CarModel $carModel)
    {
        $carBrands = CarBrand::orderBy('name')->get();
        return view('master.car_models.edit', compact('carModel', 'carBrands'));
    }

    public function update(Request $request, CarModel $carModel)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'car_brand_id' => 'required|exists:car_brands,id',
        ]);
        $carModel->update($request->all());
        return redirect()->route('master.car-models.index')->with('success', 'Tipe Mobil berhasil diperbarui.');
    }

    public function destroy(CarModel $carModel)
    {
        $carModel->delete();
        return redirect()->route('master.car-models.index')->with('success', 'Tipe Mobil berhasil dihapus.');
    }
}