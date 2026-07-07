<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeAssurance extends Model
{
    protected $table = 'typeassurance';
    protected $fillable = ["libelle", "description"];
}
