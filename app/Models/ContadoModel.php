<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContadoModel extends Model
{
    use HasFactory;
    protected $table = 'contado';
    protected $fillable = ['nome', 'email'];
}
