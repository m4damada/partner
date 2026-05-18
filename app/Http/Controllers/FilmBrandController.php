<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\FilmBrand;
use Illuminate\Http\Request;

class FilmBrandController extends Controller
{
    public function index()
    {
        $search = request('search');

        $filmBrands = FilmBrand::query()
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%');
            })
            ->paginate(14);

        return view('master.film_brands.index', compact('filmBrands'));
    }
    public function create()
    {
        return view('master.film_brands.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:film_brands,name',
        ]);

        FilmBrand::create($request->all());

        return redirect()->route('master.film-brands.index')
                         ->with('success', 'Merek kaca film berhasil ditambahkan.');
    }
    public function edit(FilmBrand $filmBrand)
    {
        return view('master.film_brands.edit', compact('filmBrand'));
    }
    public function update(Request $request, FilmBrand $filmBrand)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:film_brands,name,' . $filmBrand->id,
        ]);

        $filmBrand->update($request->all());

        return redirect()->route('master.film-brands.index')
                         ->with('success', 'Merek kaca film berhasil diperbarui.');
    }
    public function destroy(FilmBrand $filmBrand)
    {
        if ($filmBrand->filmProducts()->count() > 0) {
            return redirect()->route('master.film-brands.index')
                             ->with('error', 'Merek ini tidak dapat dihapus karena memiliki produk terkait.');
        }

        $filmBrand->delete();

        return redirect()->route('master.film-brands.index')
                         ->with('success', 'Merek kaca film berhasil dihapus.');
    }
}