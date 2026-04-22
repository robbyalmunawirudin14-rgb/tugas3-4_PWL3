<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;


    public $primaryKey = 'npm';

    //Non auto-increment karena npm diisi manual
    public $incrementing = false;

    //Tipe primary key
    protected $keyType = 'int';

    protected $fillable = [
        'npm',
        'username',
        'first_name',
        'last_name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // Relasi

    //Satu user bisa memiliki banyak peminjaman
    public function loans()
    {
        return $this->hasMany(Loan::class, 'user_npm', 'npm');
    }

    // Accessor

    //Nama lengkap (first_name + last_name)
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
