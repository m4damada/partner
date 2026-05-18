<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FilmProduct extends Model
{
    use HasFactory;
    protected $fillable = ['film_brand_id', 'name'];

    public function filmBrand()
    {
        return $this->belongsTo(FilmBrand::class);
    }
}