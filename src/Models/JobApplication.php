<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
class JobApplication extends Model
{
    use HasFactory,HasUuids,SoftDeletes;
    protected $table = 'job_applications';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'status',
        'aigeneratedScore',
        'aigeneratedFeedback',
        'job_vacancy_id',
        'user_id',
        'resume_id',
    ];
    public $dates = [
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }

    public function jobVacancy()
    {
        return $this->belongsTo(JobVacancy::class, 'job_vacancy_id', 'id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function resume()
    {
        return $this->belongsTo(Resume::class, 'resume_id', 'id');
    }
}
