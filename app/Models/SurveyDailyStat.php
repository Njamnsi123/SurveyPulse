<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SurveyDailyStat extends Model
{
    use HasFactory;

    protected $fillable = [
        'survey_id',
        'date',
        'responses_count',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }
}