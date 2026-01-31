<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pcmodel extends Model
{
    protected $fillable = ['pc_name','pc_qty','pc_price','pc_images'];
}
