<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderType extends Model
{
    use HasFactory;
    protected $table = 'TB_TIP_PED';

    protected $primaryKey = 'CD_TIP_PED';
    protected $fillable = ['DS_TIP_PED', 'CD_CATEGORIA', 'CD_AREA'];
    public $timestamps = false;
}
