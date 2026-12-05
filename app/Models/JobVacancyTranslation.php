<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobVacancyTranslation extends Model
{
    protected $fillable = [
        'job_vacancy_id',
        'lang',
        'title',
        'company_name',
        'location',
        'description',
        'responsibilities',
        'requirements',
        'salary_range',
    ];

    public function job_vacancy()
    {
        return $this->belongsTo(JobVacancy::class);
    }
}
