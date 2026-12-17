<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meme extends Model
{
    protected $fillable = ['name', 'year', 'origin', 'image_path', 'sound_path'];
}
