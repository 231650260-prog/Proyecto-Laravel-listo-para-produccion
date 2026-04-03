<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail; // Esto ya lo tenías, está bien
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// AQUÍ ESTÁ EL CAMBIO: Se añade "implements MustVerifyEmail"
class User extends Authenticatable implements MustVerifyEmail 
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
       // 'email_verified_at' => 'datetime',
    ];
    public function favoritos()
{
    // Esto asume que tienes una tabla pivot llamada 'producto_user' 
    // o que configuraste la relación en la base de datos.
    return $this->belongsToMany(Producto::class, 'favoritos_usuarios', 'user_id', 'producto_id');
}
}