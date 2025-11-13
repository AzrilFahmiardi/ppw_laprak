<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobVacancy extends Model
{
    protected $fillable = [
        'title',
        'company',
        'location',
        'salary',
        'logo',
        'description'
    ];

    public function applications()
    {
        return $this->hasMany(Application::class, 'job_id');
    }
}
