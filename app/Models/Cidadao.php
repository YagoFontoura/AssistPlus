<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cidadao extends Model
{
    use HasFactory;
    protected $table = 'TB_CIDADAO';
    protected $primaryKey = 'CD_CIDADAO';
    public $timestamps = false;

    protected $fillable = [
        'NM_CIDADAO', 'DT_NASCIMENTO', 'CEP', 'DS_CIDADE', 'DS_BAIRRO',
        'DS_ENDERECO', 'NR_IDENTIDADE', 'NR_CPF', 'ID_USUARIO',
        'NR_TELEFONE', 'NR_ENDERECO', 'ZONA_ELEITORAL', 'SECAO_ELEITORAL',
        'NM_MAE','EMAIL','DS_COMPLEMENTO'
    ];
}
