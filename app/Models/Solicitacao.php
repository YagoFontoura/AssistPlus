<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ItRegistro;

class Solicitacao extends Model
{
    use HasFactory;
    public $table = 'TB_REGISTRO';
    public $primaryKey = 'CD_REGISTRO';
    public $fillable = ['CD_CIDADAO', 'CD_SOLICITACAO', 'CD_AREA', 'CD_TIP_PED', 'DS_DESCRICAO', 'ID_USUARIO', 'STATUS','DT_REGISTRO'];
    public $timestamps = false;

    public function itens()
    {
        return $this->hasMany(ItRegistro::class, 'CD_REGISTRO', 'CD_REGISTRO');
    }
}
