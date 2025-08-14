<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Class User
 *
 * @property $id
 * @property $name
 * @property $email
 * @property $email_verified_at
 * @property $password
 * @property $remember_token
 * @property $role
 * @property $is_verified
 * @property $created_at
 * @property $updated_at
 *
 * @property AuditLog[] $auditLogs
 * @property Comment[] $comments
 * @property Report[] $reports
 * @property ReportUpdate[] $reportUpdates
 * @property AuditLog[] $auditLogs
 * @property Exchange[] $exchanges
 * @property Item[] $items
 * @property Offer[] $offers
 * @property Review[] $reviews
 * @property Review[] $reviews
 * @property Skill[] $skills
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class User extends Authenticatable
{
    
    use HasApiTokens;

    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['name', 'email','password', 'role', 'is_verified'];

    public $hidden = ['password'];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
   
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
   
    
}
