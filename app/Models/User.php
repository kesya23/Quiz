<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    protected $table = 'tb_users';

    protected $primaryKey = 'user_id';

    public $timestamps = false;

    protected $fillable = [
        'user_name',
        'user_password',
        'user_namalengkap',
        'user_aktif',
    ];

    protected $hidden = [
        'user_password',
    ];

    protected function casts(): array
    {
        return [
            'user_password' => 'hashed',
            'user_aktif' => 'boolean',
        ];
    }

    /** Kolom password pada tb_users adalah user_password. */
    public function getAuthPassword(): string
    {
        return $this->user_password;
    }

    /** tb_users tidak memiliki kolom remember_token. */
    public function getRememberTokenName(): string
    {
        return '';
    }
}
