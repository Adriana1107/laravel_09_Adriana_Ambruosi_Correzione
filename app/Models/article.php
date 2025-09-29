<?php

namespace App\Models;

use App\Models\article;
use Illuminate\Database\Eloquent\Model;

class article extends Model
{
    protected $fillable = [
        'name', 'price', 'description', 'img'
    ];
}
