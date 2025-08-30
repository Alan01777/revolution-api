<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstanceGroup extends Model
{
    /** @use HasFactory<\Database\Factories\InstanceGroupFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'status',
        'description',
    ];

    /**
     * The instances that belong to the instance group.
     */
    public function instances()
    {
        return $this->belongsToMany(Instance::class, 'instance_instance_group');
    }


}
