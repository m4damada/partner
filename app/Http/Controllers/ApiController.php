<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CarBrand;
use App\Models\FilmBrand;
use App\Models\CarModel;
use App\Models\FilmProduct;
use App\Models\Price;

class ApiController extends Controller
{
    public function getCarModels(CarBrand $carBrand)
    {
        return response()->json($carBrand->carModels);
    }

    public function getAvailableFilms(FilmBrand $filmBrand, CarModel $carModel)
    {
        $products = $filmBrand->filmProducts;

        $productsWithPrices = $products->map(function ($product) use ($carModel) {
            $price = Price::where('film_product_id', $product->id)
                          ->where('car_model_id', $carModel->id)
                          ->first();
            $product->price_front = $price->price_front ?? 0;
            $product->price_side = $price->price_side ?? 0;
            $product->price_rear = $price->price_rear ?? 0;

            return $product;
        });

        return response()->json($productsWithPrices);
    }

    public function getFilmProducts(FilmBrand $filmBrand)
    {
        return response()->json($filmBrand->filmProducts);
    }

    public function getPrice(Request $request)
    {
        $request->validate([
            'car_model_id' => 'required|exists:car_models,id',
            'film_product_id' => 'required|exists:film_products,id',
        ]);

        $price = Price::where('car_model_id', $request->car_model_id)
                      ->where('film_product_id', $request->film_product_id)
                      ->first();

        if ($price) {
            return response()->json($price);
        }

        return response()->json([
            'price_front' => 0,
            'price_side' => 0,
            'price_rear' => 0,
        ]);
    }
}