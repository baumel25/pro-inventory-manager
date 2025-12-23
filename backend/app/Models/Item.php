<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $table   = "items";
    protected $guarded = [];
}
protected $fillable = [
    'item_code', 'item_name', 'category_id', 'rack_id', 'description', 'stock', 'image'
];
       