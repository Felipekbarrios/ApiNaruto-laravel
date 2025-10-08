<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Naruto extends Model
{
    protected $fillable = [
        'nome',
        'aldeia',
        'rank',
        'natureza_chakra',
        'cla'
    ];
}
