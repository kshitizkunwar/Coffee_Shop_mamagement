<?php

namespace App\Models\Product;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    //
    // use HasFactory;
    protected $table = "products";
    protected $fillable = [
        "name",
        "image",
        "price",
        "description",
        "type",
    ];

    public $timestamps = true;
}
