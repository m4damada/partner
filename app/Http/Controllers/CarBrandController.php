<?php

namespace App\Http\Controllers;
use App\Models\CarBrand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class CarBrandController extends Controller
{
    public function index()
    {
        $search = request('search');

        $carBrands = CarBrand::query()
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%');
            })
            ->paginate(14);
            
        return view('master.car_brands.index', compact('carBrands'));
    }

    public function create()
    {
        return view('master.car_brands.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:car_brands,name']);
        CarBrand::create($request->all());
        return redirect()->route('master.car-brands.index')->with('success', 'Merek Mobil berhasil dibuat.');
    }

    public function edit(CarBrand $carBrand)
    {
        return view('master.car_brands.edit', compact('carBrand'));
    }

    public function update(Request $request, CarBrand $carBrand)
    {
        $request->validate(['name' => 'required|string|max:255|unique:car_brands,name,' . $carBrand->id]);
        $carBrand->update($request->all());
        return redirect()->route('master.car-brands.index')->with('success', 'Merek Mobil berhasil diperbarui.');
    }

    public function destroy(CarBrand $carBrand)
    {
        $carBrand->delete();
        return redirect()->route('master.car-brands.index')->with('success', 'Merek Mobil berhasil dihapus.');
    }
}