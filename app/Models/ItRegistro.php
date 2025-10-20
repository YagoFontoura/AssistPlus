<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItRegistro extends Model
{
    use HasFactory;
    public $table = 'TB_ITREGISTRO';
    public $primaryKey = 'CD_ITREGISTRO';
    public $fillable = ['CD_REGISTRO','HISTORICO','STATUS','ID_USUARIO','DT_ITREGISTRO'];
    public $timestamps = false;
}
