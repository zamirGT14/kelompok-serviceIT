<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TechnicianProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'specializations',
        'status',
        'bio',
        'rating_avg',
        'total_jobs_done',
    ];

    protected $casts = [
        'specializations' => 'array',
        'rating_avg' => 'float',
        'total_jobs_done' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
