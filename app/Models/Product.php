<?php

namespace App\Models;

use App\Repositories\ProductRepository;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;


    // Ime tabele (nije neophodno jer Laravel automatski zna da koristi "products")
    protected $table = 'products';

    // Polja koja mogu biti masovno popunjena (npr. prilikom kreiranja)
    protected $fillable = [
        'name',
        'description',
        'amount',
        'price',
        'image',
    ];

    // Ako želiš da Laravel automatski konvertuje tipove podataka
    protected $casts = [
        'price' => 'decimal:2',
        'amount' => 'integer',
    ];

    public function getImageUrlAttribute()
{
    return $this->image ? asset('storage/' . $this->image) : null;
}

}
 

