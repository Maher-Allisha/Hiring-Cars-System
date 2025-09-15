<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable
{
    use Notifiable , HasRoles;

    protected $guard = 'admin';

    protected $fillable = [
                            'username', 'password', 'full_name', 'id_number', 'language', 'group',
                            'direct_manager', 'mobile_number', 'email', 'job_title',
                            'maximum_discount_contracts', 'branch_id'];

    protected $hidden = ['password', 'remember_token',];

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function branches(): HasMany
    {
        return $this->hasMany(Branch::class);
    }

}
