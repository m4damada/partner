<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FilmBrand extends Model
{
    use HasFactory;
    protected $fillable = ['name'];

    public function filmProducts()
    {
        return $this->hasMany(FilmProduct::class);
    }
}