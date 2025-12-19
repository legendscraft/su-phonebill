<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use Shanmuga\LaravelEntrust\Traits\LaravelEntrustUserTrait;
use Spatie\Permission\Traits\HasRoles;

class  User extends Authenticatable  implements AuditableContract
{
    use Auditable, HasFactory, Notifiable, LaravelEntrustUserTrait,  HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'staff_number',
        'fname',
        'other_names',
        'surname',
        'department_key',
        'is_active'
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

    public function department()
    {
        return $this->hasOne(Department::class,'department_id','department_key');
    }

    public function staffpin()
    {
        return $this->hasMany(StaffPin::class,'staff_key','id');
    }

    public function phonebilllogs() {
        return $this->hasMany(PhonebillLog::class);
    }

    public static function getUserByUsername($username)
    {
        return User::where('username',$username)->first();
    }

    public function staffroles()
    {
        return $this->hasMany(UserRoleMap::class,'user_id','id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
