<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'ab_user';
    public $timestamps = false;

    protected $fillable = [
        'ab_name',
        'ab_mail',
        'ab_password',
    ];

    protected $hidden = [
        'ab_password',
    ];

    /**
     * Get the password for the user.
     *
     * @return string
     */
    public function getAuthPassword()
    {
        return $this->ab_password;
    }
}
