<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    use HasFactory;
    protected $table = 'TB_AREA';
    protected $primaryKey = 'CD_AREA';
    protected $fillable = ['DS_AREA'];
    public $timestamps = false;
}
