<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory;

    protected $table = 'job_applications';

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'position_applied',
        'experience_years',
        'employment_type',
        'gender',
        'skills',
        'resume_link',
        'cover_letter'
    ];
}