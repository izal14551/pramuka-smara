<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /*
    |--------------------------------------------------------------------------
    | Hidden Attribute
    |--------------------------------------------------------------------------
    */

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /*
    |--------------------------------------------------------------------------
    | Cast
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | ROLE LIST
    |--------------------------------------------------------------------------
    */

    public const ADMIN = [
        'pradana',
        'kerani',
    ];

    public const PENGURUS = [
        'pembina',
        'pelatih',
        'jurdat',
        'juang',
        'tekpram',
        'humas',
        'satgas',
        'danus',
        'perkap',
    ];

    /*
    |--------------------------------------------------------------------------
    | CHECK ADMIN
    |--------------------------------------------------------------------------
    */

    public function isAdmin(): bool
    {
        return in_array($this->role, [
            'Pradana',
            'Kerani',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | CHECK PENGURUS
    |--------------------------------------------------------------------------
    */

    public function isPengurus(): bool
    {
        return $this->role === 'Pengurus';
    }

    public function isPembina(): bool
    {
        return $this->role === 'Pembina';
    }

    public function isPelatih(): bool
    {
        return $this->role === 'Pelatih';
    }
    /*
    |--------------------------------------------------------------------------
    | CAN MANAGE USER
    |--------------------------------------------------------------------------
    */

    public function canManageUser(): bool
    {
        return $this->isAdmin();
    }

    /*
    |--------------------------------------------------------------------------
    | CAN EDIT DATA
    |--------------------------------------------------------------------------
    */

    public function canEditData(): bool
    {
        return $this->isAdmin();
    }

    /*
    |--------------------------------------------------------------------------
    | CAN DELETE DATA
    |--------------------------------------------------------------------------
    */

    public function canDeleteData(): bool
    {
        return $this->isAdmin();
    }

    /*
    |--------------------------------------------------------------------------
    | CAN DOWNLOAD DOCUMENT
    |--------------------------------------------------------------------------
    */

    public function canDownloadDocument(): bool
    {
        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | CAN VIEW DOCUMENT
    |--------------------------------------------------------------------------
    */

    public function canViewDocument(): bool
    {
        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD TYPE
    |--------------------------------------------------------------------------
    */

    public function dashboardView(): string
    {
        return $this->isAdmin()
            ? 'dashboard.admin'
            : 'dashboard.pengurus';
    }
}
