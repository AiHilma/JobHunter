<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $fillable = [
        'user_id',
        'remote_id',
        'title',
        'company_name',
        'location',
        'job_url',
        'status',
        'source',
        'personal_notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
