<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'password',
        'mesa_id',
        'circunscripcion_id', 
        'rol',
        'cargo',
        'activo'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'activo' => 'boolean'
        ];
    }

    /**
     * Verificar si el usuario es administrador
     */
    public function isAdmin()
    {
        return $this->rol === 'admin';
    }

    /**
     * Verificar si el usuario es presidente TSE
     */
    public function isPresidenteTSE()
    {
        return $this->rol === 'presidente_tse';
    }

    /**
     * Verificar si el usuario está activo
     */
    public function isActive()
    {
        return $this->activo;
    }

    /**
     * Relación con la mesa de sufragio
     */
    public function mesa()
    {
        return $this->belongsTo(MesaSufragio::class, 'mesa_id');
    }

    /**
     * Relación con la circunscripción
     */
    public function circunscripcion()
    {
        return $this->belongsTo(Circunscripcion::class, 'circunscripcion_id');
    }
}