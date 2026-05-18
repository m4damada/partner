<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\FilmProduct;
use App\Models\FilmBrand;
use Illuminate\Http\Request;

class FilmProductController extends Controller
{
    public function index()
    {
        $search = request('search');

        $filmProducts = FilmProduct::with('filmBrand')
            ->when($search, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%')
                            ->orWhereHas('filmBrand', function ($q) use ($search) {
                                $q->where('name', 'like', '%' . $search . '%');
                            });
            })
            ->paginate(14);

        return view('master.film_products.index', compact('filmProducts'));
    }

    public function create()
{
    $filmBrands = FilmBrand::orderBy('name')->get();
    return view('master.film_products.create', compact('filmBrands'));
}
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'film_brand_id' => 'required|exists:film_brands,id',
        ]);

        FilmProduct::create($request->all());

        return redirect()->route('master.film-products.index')
                         ->with('success', 'Produk kaca film berhasil ditambahkan.');
    }
    public function edit(FilmProduct $filmProduct)
    {
        $filmBrands = FilmBrand::orderBy('name')->get();
        return view('master.film_products.edit', compact('filmProduct', 'filmBrands'));
    }
    public function update(Request $request, FilmProduct $filmProduct)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'film_brand_id' => 'required|exists:film_brands,id',
        ]);

        $filmProduct->update($request->all());

        return redirect()->route('master.film-products.index')
                         ->with('success', 'Produk kaca film berhasil diperbarui.');
    }
    public function destroy(FilmProduct $filmProduct)
    {
        $filmProduct->delete();

        return redirect()->route('master.film-products.index')
                         ->with('success', 'Produk kaca film berhasil dihapus.');
    }
}