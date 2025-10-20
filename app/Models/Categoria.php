<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;
    protected $table = 'TB_CATEGORIA';
    protected $primaryKey = 'CD_CATEGORIA';
    public $timestamps = false;

    protected $fillable = [
        'CD_CATEGORIA',
        'DS_CATEGORIA',
    ];
}
