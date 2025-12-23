<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;
    protected $table = "inventories";
    protected $guarded = [];
}
protected $fillable = [
    'date', 'item_id', 'qty', 'description', 'book', 'physical', 'difference', 'opname', 'status'
];
