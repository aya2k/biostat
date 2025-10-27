<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OurPro extends Model
{
     use HasFactory;
     protected $table='our_pros'; 

    protected $fillable = [
        'title',
        'description',
        'image',
    ];
}
