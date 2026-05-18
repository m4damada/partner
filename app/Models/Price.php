<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Price extends Model
{
    use HasFactory;
    protected $fillable = [
        'car_model_id',
        'film_product_id',
        'price_front',
        'price_side',
        'price_rear'
    ];

    public function carModel()
    {
        return $this->belongsTo(CarModel::class);
    }

    public function filmProduct()
    {
        return $this->belongsTo(FilmProduct::class);
    }
}