<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    public $fillable = [
        'title',
        'image_url',
        'slug'    
    ];

    public function toVueCompatible()
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => route('blog.article' . $this->id),
            'image_url' => asset($this->image_url),
            'created_at' => $this->created_at->format('d/m/Y'),
            'datetime' => $this->created_at->toIso8601String(),
        ];
    }
}
