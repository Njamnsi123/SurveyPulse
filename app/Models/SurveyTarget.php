<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class SurveyTarget extends Model
{
    use HasFactory;

    protected $fillable = [
        'survey_id',
        'department',
    ];

    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }
}