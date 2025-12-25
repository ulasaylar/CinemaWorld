<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorited extends Model
{
    use HasFactory;
    
    protected $table = 'favorited_list';
    protected $fillable = ['user_id', 'movie_id'];
    
    public function movie()
    {
        return $this->belongsTo(Movie::class, 'movie_id');
    }
}
