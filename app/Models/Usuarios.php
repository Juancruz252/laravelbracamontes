<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuarios extends Authenticatable
{
    protected $table = 'tbl_usuarios';
    protected $primaryKey = 'COD_USUARIO';
    protected $filiable = [
        'CORREO', 'CONTRASEÑA',
    ];

    use HasFactory, Notifiable;
}
