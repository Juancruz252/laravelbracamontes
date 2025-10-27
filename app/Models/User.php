<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    protected $table = 'tbl_usuarios';
    /**
     * Si 'cod_usuario' es la clave primaria, la necesitas especificar
     */
    protected $primaryKey = 'cod_usuario';  // Aquí establecemos que 'cod_usuario' es la clave primaria.

    /**
     * Los atributos que se pueden asignar en masa.
     * 
     * Si 'cod_usuario' no es un campo que necesitas asignar en masa,
     * lo puedes quitar de aquí. El campo 'name' y 'email' son los campos
     * por los que generalmente se autentica un usuario, pero en tu caso
     * puede que necesites solo 'cod_usuario'.
     *
     * Puedes añadir 'cod_usuario' si deseas asignarlo masivamente también.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'cod_usuario' // Si deseas permitir la asignación masiva de 'cod_usuario'.
    ];

    /**
     * Los atributos que deben ocultarse para la serialización.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Los atributos que deben ser convertidos.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',  // Para la contraseña, si la estás usando como un campo de hash.
    ];

    /**
     * Si estás usando un campo que no es `email` para la autenticación,
     * puedes personalizar la función `getAuthIdentifierName`.
     * Laravel, por defecto, usa el campo 'email' para identificar al usuario.
     * Puedes cambiar eso con este método.
     */
    public function getAuthIdentifierName()
    {
        return 'cod_usuario';  // Cambiamos el campo 'email' por 'cod_usuario'.
    }

    /**
     * Si tienes otros campos como `cod_usuario` que también necesitas para validar,
     * puedes configurar la función de esta manera para hacer una búsqueda
     * más específica.
     */
    public function getAuthIdentifier()
    {
        return $this->cod_usuario;
    }
}


