<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Foundation\Auth\User as Authenticatable;

#[Fillable(['username', 'nama', 'password_hash'])]
#[Hidden(['password_hash'])]
class AdminUser extends Authenticatable
{
    protected $table = 'admin_users';

    public $timestamps = false;

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function getConnectionName(): ?string
    {
        return config('auth.admin_database_connection') ?: parent::getConnectionName();
    }

    public function getNameAttribute(): string
    {
        return $this->nama;
    }

    public function getIsAdminAttribute(): bool
    {
        return true;
    }
}
