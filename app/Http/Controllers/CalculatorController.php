<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CarBrand;
use App\Models\FilmBrand;

class CalculatorController extends Controller
{
    public function index()
    {
        $carBrands = CarBrand::orderBy('name')->get();
        $filmBrands = FilmBrand::orderBy('name')->get();
        return view('calculator.index', compact('carBrands', 'filmBrands'));
    }
}