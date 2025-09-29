<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Urun extends Model
{
    use HasFactory;

       protected $fillable = [
        'id',
        'urunName',
        'urunFiyat',
        'urunAdet',
        'urunDetay',
        'user_id',
       ];
}
