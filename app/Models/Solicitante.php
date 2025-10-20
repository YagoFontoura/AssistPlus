<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Solicitante extends Model
{
    use HasFactory;
    protected $table = 'TB_SOLIC';
    protected $primaryKey = 'CD_SOLICITANTE';
    public $timestamps = false;
    protected $fillable = ['NM_SOLICITANTE','DS_LOCAL_TRABALHO','DS_PROFISSAO'];
}
