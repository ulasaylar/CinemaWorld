<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hall extends Model
{
    use HasFactory;

    protected $primaryKey = 'hall_id';

    protected $fillable = ['name', 'capacity', 'features'];

    public function showtimes()
    {
        return $this->hasMany(Showtime::class, 'hall_id');
    }
}