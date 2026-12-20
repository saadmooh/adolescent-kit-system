<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyResponse extends Model
{
    protected $fillable = [
        'reference_code',
        'commune_code',
        'commune_name',
        'daira_name',
        'age',
        'gender',
        'answers',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'age' => 'integer',
        'answers' => 'array',
    ];

    public function getGenderLabelAttribute(): string
    {
        return match ($this->gender) {
            'male' => 'ذكر',
            'female' => 'أنثى',
            default => '—',
        };
    }

    public function getAgeGroupAttribute(): string
    {
        return match (true) {
            $this->age <= 17 => 'أقل من 18 سنة',
            $this->age <= 24 => '18 – 24 سنة',
            $this->age <= 34 => '25 – 34 سنة',
            $this->age <= 49 => '35 – 49 سنة',
            default => '50 سنة فأكثر',
        };
    }
}
