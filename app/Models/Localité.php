<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Localité extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'image',
        'slug',
        'title1',
        'title2',
        'title3',
        'title4',
        'text1',
        'text2',
        'text3',
        'text4',
        'text5'
    ];
    
}
