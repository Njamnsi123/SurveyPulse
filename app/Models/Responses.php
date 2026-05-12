<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Responses extends Model
{
    use HasFactory;

    protected $fillable = [
        'survey_id',
        'user_id',
        'is_completed',
        'time_taken',
        'submitted_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'is_completed' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class, 'response_id');
    }

    public function surveyQuestions()
    {
        return $this->hasManyThrough(
            Question::class,
            Survey::class,
            'id',
            'survey_id',
            'survey_id',
            'id'
        );
    }
}