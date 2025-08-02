<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Client
 *
 * @property $id
 * @property $contact_name
 * @property $contact_email
 * @property $contact_phone_number
 * @property $company_name
 * @property $company_address
 * @property $company_city
 * @property $company_zip
 * @property $company_vat
 * @property $created_at
 * @property $updated_at
 * @property $deleted_at
 *
 * @property Project[] $projects
 * @property Task[] $tasks
 * @property Project[] $projects
 * @property Task[] $tasks
 * @property Project[] $projects
 * @property Task[] $tasks
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Client extends Model
{
    use SoftDeletes;

    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['contact_name', 'contact_email', 'contact_phone_number', 'company_name', 'company_address', 'company_city', 'company_zip', 'company_vat'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function projects()
    {
        return $this->hasMany(\App\Models\Project::class, 'id', 'client_id');
    }
    
    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function tasks()
    {
        return $this->hasMany(\App\Models\Task::class, 'id', 'client_id');
    }
    
}
